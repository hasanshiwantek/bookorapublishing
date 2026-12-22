<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use App\Services\GeoLocationService;
use Mail;
use PDF;
use Session;

class LeadController extends Controller
{
    //

     public function create(Request $request)
    {
            $lead=new Lead();
            $request->validate([
                'firstName' => 'required|max:155',
                'mobileNumber' => 'required',
                'emailAddress' => 'required|regex:/(.+)@(.+)\.(.+)/i',
            ],
        [
            'firstName.required' => 'This field is required.',
            'emailAddress.required' => 'This field is required.',
            'mobileNumber.required' => 'This field is required.',
            'emailAddress.regex' => 'Email Format is invalid.',
    
        ]
        );
    
            $lead->firstName=$request->firstName;
            $lead->emailAddress=$request->emailAddress;
            $lead->mobileNumber=$request->mobileNumber;
            $lead->description=$this->leadDescription($request);
            $lead->c_pkg=$request->c_pkg;

            $lead->save();

            $data["email"] = "sales@bookorapublishing.com";
            $data["title"] = "From Bookora Publishing";
            $data["body"] = "This is Demo";
            $data["lead_message"] = $lead->description;

            // Visitor & submission details (email only; not stored in the database).
            $data = array_merge($data, $this->visitorDetails($request));

            $pdf = PDF::loadView('email.lead', $data);
            
            Mail::send('email.lead', $data, function($message)use($data, $pdf) {
                $message->to($data["email"], $data["email"])
                        ->subject($data["title"])
                        ->attachData($pdf->output(), $_REQUEST['firstName'].".pdf");
            });
            return redirect('/thank-you')->withSuccess('Form Submitted Successfully');
    
        
    }

    /**
     * The lead's message. Forms that ask for a type of book (homepage contact form)
     * send it as "bookType"; there is no column for it, so it is put at the top of
     * the description. Other forms send no bookType and their description is unchanged.
     */
    private function leadDescription(Request $request): ?string
    {
        $description = $this->baseDescription($request);

        // Contact page: record the SMS consent checkbox (sent as "yes" or "no")
        $sms = is_scalar($request->smsConsent) ? strtolower(trim((string) $request->smsConsent)) : '';
        if ($sms === 'yes' || $sms === 'no') {
            $line = 'SMS consent: ' . ($sms === 'yes' ? 'Yes' : 'No');
            $details = is_scalar($description) ? trim((string) $description) : '';
            return $details !== '' ? "{$details}\n\n{$line}" : $line;
        }

        return $description;
    }

    private function baseDescription(Request $request): ?string
    {
        $description = $request->description;
        $bookType = is_scalar($request->bookType) ? trim((string) $request->bookType) : '';

        if ($bookType === '') {
            return $description;
        }

        $bookType = mb_substr($bookType, 0, 155);
        $details = is_scalar($description) ? trim((string) $description) : '';

        return "Type of Book: {$bookType}" . ($details !== '' ? "\n\n{$details}" : '');
    }

    /**
     * Collects tracking details for the notification email. Never throws: any
     * failure falls back to "Not Available" so the submission always goes through.
     */
    private function visitorDetails(Request $request): array
    {
        $na = GeoLocationService::NOT_AVAILABLE;

        // Honours the TrustProxies middleware: forwarded headers are only used
        // when the request came through a configured trusted proxy.
        $ip = $request->ip();

        try {
            $geo = app(GeoLocationService::class)->lookup($ip);
        } catch (\Throwable $e) {
            report($e);
            $geo = ['city' => $na, 'region' => $na, 'country' => $na];
        }

        $pageUrl = $this->verifiedPageUrl($request->headers->get('referer'))
            ?? $this->verifiedPageUrl($request->session()->previousUrl());

        $domain = $pageUrl
            ? parse_url($pageUrl, PHP_URL_HOST)
            : ($this->isAllowedHost($request->getHost()) ? $request->getHost() : null);

        return [
            'visitor_ip' => $ip && filter_var($ip, FILTER_VALIDATE_IP) ? $ip : $na,
            'visitor_city' => $geo['city'],
            'visitor_region' => $geo['region'],
            'visitor_country' => $geo['country'],
            'visitor_page_url' => $pageUrl ?? $na,
            'visitor_domain' => $domain ? strtolower($domain) : $na,
            'submitted_at' => now()->format('d M Y, h:i:s A T'),
        ];
    }

    /**
     * Returns the URL only if it is a well-formed http(s) URL on one of this
     * site's own domains; otherwise null.
     */
    private function verifiedPageUrl(?string $url): ?string
    {
        if (! $url || strlen($url) > 2048 || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $parts = parse_url($url);
        $scheme = strtolower($parts['scheme'] ?? '');

        if (! in_array($scheme, ['http', 'https'], true) || isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }

        return $this->isAllowedHost($parts['host'] ?? null) ? $url : null;
    }

    /**
     * Allowed: the APP_URL host and its subdomains, LEAD_ALLOWED_DOMAINS entries
     * (and their subdomains), and localhost when running locally.
     */
    private function isAllowedHost(?string $host): bool
    {
        if (! $host) {
            return false;
        }

        $host = strtolower(rtrim($host, '.'));
        $allowed = array_merge(
            [parse_url((string) config('app.url'), PHP_URL_HOST)],
            config('services.lead_tracking.allowed_domains', [])
        );

        if (app()->environment('local')) {
            $allowed = array_merge($allowed, ['localhost', '127.0.0.1']);
        }

        foreach (array_filter($allowed) as $domain) {
            $domain = strtolower(preg_replace('/^www\./i', '', rtrim($domain, '.')));

            if ($host === $domain || str_ends_with($host, '.'.$domain)) {
                return true;
            }
        }

        return false;
    }
}