# KiChai Web Application

This project is now prepared for deployment on Vercel with PHP runtime.

## What was changed

- Replaced hardcoded `http://localhost:3000/` links with root-relative links (`/`...).
- Replaced hardcoded database credentials with environment-variable based values.
- Added a root entry file `index.php` that redirects to the login page.
- Added `vercel.json` for PHP routing/runtime.

## Required Vercel Environment Variables

Set these variables in Vercel Project Settings -> Environment Variables:

- `DB_HOST`
- `DB_PORT`
- `DB_USER`
- `DB_PASS`
- `DB_NAME`
- `DB_SSL_MODE` (use `REQUIRED` for Aiven)

Optional SSL variables:

- `DB_SSL_CA_PATH`
- `DB_SSL_CA_BASE64`
- `DB_SSL_VERIFY` (`1` by default)

The app uses a shared connector in `db.php` with defaults set for your Aiven MySQL host:

- `DB_HOST=mysql-3e3e68fc-bscse-5a1b.c.aivencloud.com`
- `DB_PORT=26270`
- `DB_USER=avnadmin`
- `DB_NAME=defaultdb`
- `DB_SSL_MODE=REQUIRED`

You only need to provide:

- `DB_PASS`

## Deploy Steps

1. Push this project to GitHub.
2. Go to Vercel and click **Add New -> Project**.
3. Import your GitHub repository.
4. In Project Settings, add at least `DB_PASS` (recommended: set all variables explicitly).
5. Deploy.

## Important Notes

- `kichay.sql` must be imported into a remote MySQL database (not localhost) before deployment.
- Vercel cannot connect to your local XAMPP/MySQL server.
- Use a hosted MySQL provider and put those credentials in Vercel environment variables.
