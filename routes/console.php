<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('pesapal:register-ipn', function (\App\Services\Pesapal $pesapal) {
    $url = route('pesapal.ipn');
    if (!str_starts_with($url, 'https://')) {
        $this->error('Set APP_URL to the public HTTPS address first.');
        return 1;
    }
    if ($this->confirm("Register $url with Pesapal (".config('services.pesapal.environment').')?')) {
        $this->info('PESAPAL_IPN_ID='.$pesapal->registerIpn());
    }
})->purpose('Register the Pesapal notification URL once per environment');
