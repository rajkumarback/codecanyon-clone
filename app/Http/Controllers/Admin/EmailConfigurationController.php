<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailConfiguration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EmailConfigurationController extends Controller
{
    public function edit(): View
    {
        $configuration = EmailConfiguration::query()->first();

        if (! $configuration) {
            $configuration = EmailConfiguration::query()->create([
                'mail_host' => (string) config('mail.mailers.smtp.host', ''),
                'mail_port' => (int) config('mail.mailers.smtp.port', 587),
                'smtp_username' => (string) config('mail.mailers.smtp.username', ''),
                'smtp_password' => (string) config('mail.mailers.smtp.password', ''),
                'sender_name' => (string) config('mail.from.name', ''),
                'sender_email' => (string) config('mail.from.address', ''),
                'mail_encryption' => (string) (config('mail.mailers.smtp.scheme') ?? 'tls'),
            ]);
        }

        return view('admin.email-configuration', [
            'configuration' => $configuration,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mail_host' => ['required', 'string', 'max:255'],
            'mail_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'smtp_username' => ['nullable', 'string', 'max:255'],
            'smtp_password' => ['nullable', 'string', 'max:255'],
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_email' => ['required', 'email', 'max:255'],
            'mail_encryption' => ['required', 'in:ssl,tls,none'],
        ]);

        $configuration = EmailConfiguration::query()->first() ?? new EmailConfiguration();

        $configuration->fill([
            'mail_host' => $validated['mail_host'],
            'mail_port' => $validated['mail_port'],
            'smtp_username' => $validated['smtp_username'] ?? null,
            'sender_name' => $validated['sender_name'],
            'sender_email' => $validated['sender_email'],
            'mail_encryption' => $validated['mail_encryption'],
        ]);

        if ($request->filled('smtp_password')) {
            $configuration->smtp_password = $validated['smtp_password'];
        }

        $configuration->save();
        $configuration->refresh();

        $this->updateEnvFile([
            'MAIL_MAILER' => 'smtp',
            'MAIL_SCHEME' => $validated['mail_encryption'] === 'none' ? null : $validated['mail_encryption'],
            'MAIL_HOST' => $validated['mail_host'],
            'MAIL_PORT' => (string) $validated['mail_port'],
            'MAIL_USERNAME' => $validated['smtp_username'] ?: null,
            'MAIL_PASSWORD' => $configuration->smtp_password ?: null,
            'MAIL_FROM_ADDRESS' => $validated['sender_email'],
            'MAIL_FROM_NAME' => $validated['sender_name'],
        ]);

        return back()->with('success', 'Email configuration updated successfully.');
    }

    /**
     * @param  array<string, string|null>  $pairs
     */
    private function updateEnvFile(array $pairs): void
    {
        $envPath = base_path('.env');

        if (! File::exists($envPath) || ! File::isWritable($envPath)) {
            return;
        }

        $content = File::get($envPath);

        foreach ($pairs as $key => $value) {
            $line = $key.'='.$this->formatEnvValue($value);
            $pattern = '/^'.preg_quote($key, '/').'=.*$/m';

            if (preg_match($pattern, $content)) {
                $content = (string) preg_replace($pattern, $line, $content);
                continue;
            }

            $content = rtrim($content).PHP_EOL.$line.PHP_EOL;
        }

        File::put($envPath, $content);
    }

    private function formatEnvValue(?string $value): string
    {
        if ($value === null || $value === '') {
            return 'null';
        }

        $normalized = trim($value);

        if (in_array(strtolower($normalized), ['true', 'false', 'null'], true)) {
            return strtolower($normalized);
        }

        if (preg_match('/[\s#"\'=]/', $value) === 1) {
            return '"'.Str::replace('"', '\\"', $value).'"';
        }

        return $value;
    }
}
