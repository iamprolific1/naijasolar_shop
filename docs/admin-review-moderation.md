# Admin review moderation

## Configure sign-in

Admin sign-in requires a private `APP_KEY` of at least 32 random characters. Add it to the server `.env` file. Generate a key with:

```powershell
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

Copy the generated value to `APP_KEY=...` in `.env`. Do not commit `.env` or share the key.
For production, also set `SESSION_SECURE=true` when serving the site over HTTPS.

Create the first admin locally from PowerShell. The password prompt is masked and the account password is stored only as a password hash:

```powershell
.\bin\create-admin.ps1 -Email admin@example.com -DisplayName "Shop Administrator"
```

Then sign in at `/admin`. There is no public registration route.

## Moderate reviews

Pending submissions appear at `/admin/reviews`. Verify authenticity first by selecting the evidence source and recording a private note of at least 10 characters. Only a verified review with recorded publication consent can be approved. Rejection, reopening, and revoking verification are also supported. Each change is recorded with the acting admin and status transition in `review_moderation_events`.

Admin sessions expire after eight hours and are checked against the active admin account on each request. Failed logins are limited by email and IP over a rolling 15-minute window. All state-changing admin requests require CSRF tokens.
