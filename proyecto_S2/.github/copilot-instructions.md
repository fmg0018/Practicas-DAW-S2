# Copilot Instructions for proyecto_S2

## Overview
This is a Laravel 12.x application using PHP 8.2, Vite, TailwindCSS, and Pest for testing. The project structure follows standard Laravel conventions, with some customizations and third-party integrations.

## Architecture & Key Components
- **app/**: Contains core business logic (Controllers, Models, Providers).
- **routes/**: Defines HTTP (`web.php`) and console (`console.php`) routes.
- **resources/views/**: Blade templates for UI. Entry point: `welcome.blade.php`.
- **config/**: Application and service configuration. Third-party credentials in `services.php`.
- **database/**: SQLite database, migrations, factories, and seeders.
- **public/**: Web root, assets built by Vite, and static files.
- **tests/**: Pest-based unit and feature tests.

## Developer Workflows
- **Build assets**: `npm run build` (uses Vite)
- **Dev server**: `npm run dev` (hot reload via Vite)
- **Run tests**: `vendor\bin\pest` or `vendor\bin\phpunit`
- **Database**: Uses SQLite by default (`database/database.sqlite`). Migrations in `database/migrations/`.
- **Environment**: Copy `.env.example` to `.env` and adjust as needed. Sensitive credentials are loaded via `config/services.php`.

## Conventions & Patterns
- **Blade views**: Use TailwindCSS for styling. Main entry is `welcome.blade.php`.
- **Controllers/Models**: Standard Laravel structure. User model in `app/Models/User.php`.
- **Testing**: Pest is preferred for new tests. See `tests/Feature/ExampleTest.php`.
- **Permissions**: Uses `spatie/laravel-permission` (see `config/permission.php`).
- **Asset pipeline**: Vite config in `vite.config.js` with TailwindCSS plugin.
- **Third-party services**: Credentials managed via `.env` and referenced in `config/services.php`.

## Integration Points
- **Mail**: Configured via `.env` and `config/mail.php`.
- **AWS/Resend/Postmark/Slack**: Set up via `.env` and `config/services.php`.
- **Frontend**: Vite builds assets from `resources/css/app.css` and `resources/js/app.js`.

## Project-Specific Notes
- **Windows paths**: Use double backslashes for vendor binaries (e.g., `vendor\bin\pest`).
- **Custom console commands**: See `routes/console.php` for examples.
- **Static assets**: Built files are in `public/build/`.
- **Sensitive files**: `.env`, `.env.production`, and keys in `storage/` are gitignored.

## Example Commands
```sh
npm run dev
vendor\bin\pest
php artisan migrate
```

## References
- [README.md](../README.md) for general project info
- [config/services.php](../config/services.php) for third-party integrations
- [vite.config.js](../vite.config.js) for asset pipeline
- [tests/Feature/ExampleTest.php](../tests/Feature/ExampleTest.php) for Pest usage

---
_If any section is unclear or missing, please provide feedback to improve these instructions._
