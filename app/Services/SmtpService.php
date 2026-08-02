<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;

class SmtpService
{
	public function testConnection(): array
	{
	    try {

	        Mail::raw('', function ($message) {
	            $message->to(env('MAIL_FROM_ADDRESS'))
	                    ->subject('SMTP Connection Test');
	        });

	        return [
	            'success' => true,
	            'message' => 'SMTP connection successful.',
	        ];

	    } catch (\Throwable $e) {
	    	Log::warning('SMTP connection failed: '. $e->getMessage());

	        return [
	            'success' => false,
	            // 'message' => $e->getMessage(),
	            'message' => 'SMTP connection failed. Please check your SMTP configuration and credentials.',
	        ];

	    }
	}
}