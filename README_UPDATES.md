# Updates applied

1. Registered TravelRequestPolicy in AuthServiceProvider (app/Providers/AuthServiceProvider.php)
2. Created simple gates for approve-supervisor and approve-md.
3. Added drag & drop receipts JS (resources/js/receipts.js) and an expenses create view that uses it.
4. Added email templates: travel_report and approval_notification.
5. Added queue migrations for jobs and failed_jobs so you can run `php artisan migrate` to create the tables for database queue.
6. To enable the JS asset, run your Vite build (`npm run dev`) — receipts.js path assumes Vite build to public/build.

## Next steps after pulling these updates into your Laravel app

- Run `composer require laravel/breeze --dev` then `php artisan breeze:install` or install Jetstream if preferred.
- Run `composer require spatie/laravel-permission barryvdh/laravel-dompdf`.
- Run `php artisan migrate --seed` to apply migrations (including jobs and failed_jobs).
- Start queue worker: `php artisan queue:work --tries=3`.
- Configure MAIL_* in .env and test emails using mailtrap or SMTP server.
