<?php

namespace App\Providers;

use App\Models\EmailConfiguration;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        try {
            if (! Schema::hasTable('email_configurations')) {
                return;
            }

            $emailConfiguration = EmailConfiguration::query()->first();

            if (! $emailConfiguration) {
                return;
            }

            Config::set('mail.default', 'smtp');
            Config::set('mail.mailers.smtp.host', $emailConfiguration->mail_host);
            Config::set('mail.mailers.smtp.port', $emailConfiguration->mail_port);
            Config::set('mail.mailers.smtp.username', $emailConfiguration->smtp_username);
            Config::set('mail.mailers.smtp.password', $emailConfiguration->smtp_password);
            Config::set(
                'mail.mailers.smtp.scheme',
                $emailConfiguration->mail_encryption === 'none' ? null : $emailConfiguration->mail_encryption
            );
            Config::set('mail.from.address', $emailConfiguration->sender_email);
            Config::set('mail.from.name', $emailConfiguration->sender_name);
        } catch (Throwable $exception) {
            // Ignore database errors during early boot/migration phases.
        }
    }
}
