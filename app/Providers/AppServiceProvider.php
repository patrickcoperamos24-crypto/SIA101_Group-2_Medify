<?php

namespace App\Providers;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Brevo over HTTPS (port 443), so hosts that block SMTP ports still deliver mail.
        // The short timeouts stop a slow Brevo from hanging a booking request.
        Mail::extend('brevo', function () {
            return (new BrevoTransportFactory(null, HttpClient::create([
                'timeout' => 8,
                'max_duration' => 15,
            ])))->create(
                new Dsn('brevo+api', 'default', config('services.brevo.key'))
            );
        });
    }
}