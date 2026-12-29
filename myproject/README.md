<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Local development

From the `myproject` directory, create the local SQLite database and apply the migrations:

```bash
touch database/database.sqlite
php artisan migrate
```

The SQLite database is local and is not committed; the migrations are tracked in the repository. Start the Laravel and Vite servers in separate terminals:

```bash
php artisan serve --host=0.0.0.0 --port=8000
npm run dev -- --host 0.0.0.0
```

Open port 8000 for the Laravel app. Vite runs on port 5173.

## Creating accounts

After running the migrations, seed the local database to create the development administrator:

```bash
php artisan db:seed
```

The local seed data uses `superadmin@example.com` with password `password`; this is for development only and must not be used in a deployed environment. Start the app and Vite as shown above, sign in, and open **Manage Accounts** (at `/superadmin/manage-accounts` for a super admin or `/systemadmin/manage-accounts` for a system admin).

Fill in the requested account details and choose a temporary password of at least 12 characters. Choose an LGU for an LGU account. Super admins may assign any existing role, including system administrator; system admins may create LDMED Chief, LDMED Employee, and LGU accounts, but cannot create super or system administrator accounts. New accounts are active immediately. The temporary password is saved as a secure hash in `users.Password`.

## Password recovery

Run the new migrations with `php artisan migrate` before using password recovery. The login page's **Forgot password?** link emails eligible users a one-time link. LDMED Employee, LDMED Chief, LGU, and System Admin users submit a reason and a government ID image (JPG, PNG, or WebP) or PDF up to 5 MB. Files are stored on Laravel's private `local` disk, available only to authorized admins while the request is pending, and deleted after approval or rejection.

Super Admins recover access with a one-time email code instead. Pending requests from LDMED Employee, LDMED Chief, and LGU accounts appear in both admin inboxes; System Admin requests appear only in the Super Admin inbox. Approval emails a one-time password reset link.

Configure working SMTP settings and the public `APP_URL` in the environment so recovery emails can be delivered and their links point to the running app. Keep the private storage persistent and protected in deployed environments.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
