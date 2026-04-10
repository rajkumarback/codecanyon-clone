@extends('admin.layout')

@section('content')
    <section class="card">
        <h1 style="margin-top: 0;">Email Configuration</h1>
        <p class="muted">SMTP details configure karein.</p>

        <style>
            .email-grid {
                display: grid;
                gap: 14px 18px;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .email-grid .full-row {
                grid-column: 1 / -1;
            }
            .password-wrap {
                display: grid;
                grid-template-columns: 1fr auto;
            }
            .password-wrap input {
                border-top-right-radius: 0;
                border-bottom-right-radius: 0;
            }
            .password-wrap button {
                border-left: 0;
                border-top-left-radius: 0;
                border-bottom-left-radius: 0;
            }
            select {
                width: 100%;
                border: 1px solid var(--border);
                border-radius: 8px;
                padding: 10px 12px;
                font-size: 0.95rem;
                color: var(--text);
                background: #0d1629;
            }
            @media (max-width: 768px) {
                .email-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>

        <form method="POST" action="{{ route('admin.email-configuration.update') }}" class="auth-form">
            @csrf
            @method('PUT')

            <div class="email-grid">
                <div>
                    <label for="mail_host">Mail Host</label>
                    <input id="mail_host" type="text" name="mail_host" value="{{ old('mail_host', $configuration->mail_host) }}" required>
                </div>

                <div>
                    <label for="mail_port">Mail Port</label>
                    <input id="mail_port" type="number" name="mail_port" value="{{ old('mail_port', $configuration->mail_port) }}" min="1" max="65535" required>
                </div>

                <div>
                    <label for="smtp_username">SMTP User Name</label>
                    <input id="smtp_username" type="text" name="smtp_username" value="{{ old('smtp_username', $configuration->smtp_username) }}">
                </div>

                <div>
                    <label for="smtp_password">SMTP Password</label>
                    <div class="password-wrap">
                        <input id="smtp_password" type="password" name="smtp_password" value="{{ old('smtp_password', $configuration->smtp_password) }}" autocomplete="new-password">
                        <button type="button" id="toggleSmtpPassword">Show</button>
                    </div>
                </div>

                <div>
                    <label for="sender_name">Sender Name</label>
                    <input id="sender_name" type="text" name="sender_name" value="{{ old('sender_name', $configuration->sender_name) }}" required>
                </div>

                <div>
                    <label for="sender_email">Email</label>
                    <input id="sender_email" type="email" name="sender_email" value="{{ old('sender_email', $configuration->sender_email) }}" required>
                </div>

                <div>
                    <label for="mail_encryption">Mail Encryption</label>
                    <select id="mail_encryption" name="mail_encryption" required>
                        <option value="ssl" {{ old('mail_encryption', $configuration->mail_encryption) === 'ssl' ? 'selected' : '' }}>SSL</option>
                        <option value="tls" {{ old('mail_encryption', $configuration->mail_encryption) === 'tls' ? 'selected' : '' }}>TLS</option>
                        <option value="none" {{ old('mail_encryption', $configuration->mail_encryption) === 'none' ? 'selected' : '' }}>None</option>
                    </select>
                </div>
            </div>

            <div class="actions" style="margin-top: 16px;">
                <button type="submit" class="btn-primary">Update</button>
            </div>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const button = document.getElementById('toggleSmtpPassword');
            const input = document.getElementById('smtp_password');

            if (!button || !input) {
                return;
            }

            button.addEventListener('click', function () {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                button.textContent = isPassword ? 'Hide' : 'Show';
            });
        });
    </script>
@endsection
