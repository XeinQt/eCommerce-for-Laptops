<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TestMailtrap extends Command
{
    protected $signature = 'mail:test';
    protected $description = 'Test Mailtrap email configuration';

    public function handle()
    {
        $this->info('Testing Mailtrap configuration...');
        
        try {
            $config = config('mail');
            $this->info('Mail Driver: ' . $config['default']);
            $this->info('SMTP Host: ' . config('mail.mailers.smtp.host'));
            $this->info('SMTP Port: ' . config('mail.mailers.smtp.port'));
            $this->info('SMTP Encryption: ' . config('mail.mailers.smtp.encryption'));
            $this->info('SMTP Username: ' . (config('mail.mailers.smtp.username') ? 'Set' : 'Not Set'));
            $this->info('SMTP Password: ' . (config('mail.mailers.smtp.password') ? 'Set' : 'Not Set'));
            $this->info('From Address: ' . config('mail.from.address'));
            $this->info('From Name: ' . config('mail.from.name'));
            
            // Try to send a test email
            $this->info("\nAttempting to send test email...");
            
            Mail::raw('This is a test email from Laravel to Mailtrap.', function ($message) {
                $message->to('test@example.com')
                        ->subject('Test Email from Laravel');
            });
            
            $this->info('✅ Email sent successfully! Check your Mailtrap inbox.');
            
        } catch (\Exception $e) {
            $this->error('❌ Error sending email: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            Log::error('Mailtrap test failed: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}

