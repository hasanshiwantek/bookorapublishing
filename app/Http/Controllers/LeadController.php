<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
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
            $lead->description=$request->description;
            $lead->c_pkg=$request->c_pkg;
    
            $lead->save();
    
            $data["email"] = "sales@bookorapublishing.com";
            $data["title"] = "From Bookora Publishing";
            $data["body"] = "This is Demo";
            $pdf = PDF::loadView('email.lead', $data);
            
            Mail::send('email.lead', $data, function($message)use($data, $pdf) {
                $message->to($data["email"], $data["email"])
                        ->subject($data["title"])
                        ->attachData($pdf->output(), $_REQUEST['firstName'].".pdf");
            });
            return redirect('/thank-you')->withSuccess('Form Submitted Successfully');
    
        
    }
}