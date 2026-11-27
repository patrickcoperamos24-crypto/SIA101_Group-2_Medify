<?php

namespace Tests\Feature;

use Illuminate\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BrevoMailerTest extends TestCase
{
    public function test_brevo_mailer_can_be_built(): void
    {
        config(['services.brevo.key' => 'test-key']);

        $this->assertInstanceOf(Mailer::class, Mail::mailer('brevo'));
    }
}