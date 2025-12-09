Final steps to enable password reset, email verification, and run tests:

1. Ensure mail settings in .env (MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD) so password reset emails and verification emails can be sent.
2. Run migrations (Password resets use password_resets table). If you don't have it, run `php artisan make:migration create_password_resets_table --table=password_resets` or ensure Laravel default migration exists.
3. Install Cypress (if using): `npm install cypress --save-dev` then open with `npx cypress open`.
4. Run PHPUnit tests: `vendor/bin/phpunit`.
