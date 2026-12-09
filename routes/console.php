<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Downloads the free DB-IP "IP to City Lite" database (CC BY 4.0, no account or key).
// DB-IP publishes a new file each month; run this monthly (it is also scheduled in app/Console/Kernel.php).
Artisan::command('geoip:update', function () {
    $target = config('services.geoip.database');
    $dir = dirname($target);

    if (! is_dir($dir) && ! mkdir($dir, 0755, true) && ! is_dir($dir)) {
        $this->error("Cannot create directory {$dir}");
        return 1;
    }

    $gzFile = $target.'.download.gz';
    $tmpFile = $target.'.download';

    // Try this month's release first, then last month's (the new file can appear a few days into the month).
    foreach ([now(), now()->subMonthNoOverflow()] as $month) {
        $url = 'https://download.db-ip.com/free/dbip-city-lite-'.$month->format('Y-m').'.mmdb.gz';
        $this->info("Downloading {$url}");

        try {
            $response = \Illuminate\Support\Facades\Http::connectTimeout(15)->timeout(600)->sink($gzFile)->get($url);
        } catch (\Throwable $e) {
            $this->warn('Download failed: '.$e->getMessage());
            continue;
        }

        if (! $response->successful()) {
            $this->warn('Not available (HTTP '.$response->status().')');
            continue;
        }

        $in = gzopen($gzFile, 'rb');
        $out = fopen($tmpFile, 'wb');
        if (! $in || ! $out) {
            $this->error('Could not open the downloaded file for decompression.');
            return 1;
        }
        while (! gzeof($in)) {
            fwrite($out, gzread($in, 1024 * 1024));
        }
        gzclose($in);
        fclose($out);
        @unlink($gzFile);

        // Make sure the file is a readable MMDB database before replacing the current one.
        try {
            $reader = new \MaxMind\Db\Reader($tmpFile);
            $type = $reader->metadata()->databaseType;
            $reader->close();
        } catch (\Throwable $e) {
            @unlink($tmpFile);
            $this->error('Downloaded file is not a valid MMDB database: '.$e->getMessage());
            return 1;
        }

        if (is_file($target)) {
            @unlink($target);
        }
        rename($tmpFile, $target);
        $this->info("Installed {$type} database at {$target}");
        return 0;
    }

    @unlink($gzFile);
    $this->error('Could not download the DB-IP database. The existing file (if any) was left unchanged.');
    return 1;
})->purpose('Download the free DB-IP City Lite geolocation database');
