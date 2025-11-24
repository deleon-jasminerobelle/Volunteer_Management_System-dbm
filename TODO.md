# TODO - Fix Route Access Issue for Login, Signup, Dashboard

## Information Gathered:
- Login and registration routes are under "guest" middleware in routes/web.php.
- Dashboard and volunteer routes under "auth" middleware.
- AuthController.php login and register methods redirect to /dashboard route which does not exist.
- Correct dashboard route is /volunteer/dashboard, handled by VolunteerController@dashboard.
- No /dashboard route found in routes/web.php.

## Plan:
- Edit laravel_project/app/Http/Controllers/AuthController.php:
  - Update redirect in login() method from '/dashboard' to '/volunteer/dashboard'.
  - Update redirect in register() method from '/dashboard' to '/volunteer/dashboard'.

## Dependent Files to Edit:
- laravel_project/app/Http/Controllers/AuthController.php

## Follow-up Steps:
- Test login and registration redirects to /volunteer/dashboard.
- Verify access to login, sign up, and dashboard routes is functional.
