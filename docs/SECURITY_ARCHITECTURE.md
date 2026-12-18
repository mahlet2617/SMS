# Phase 1 Security Architecture

## Authentication

- `app/Core/Auth.php` verifies active users with `password_verify()` and
  establishes the session.
- `app/Core/Session.php` provides secure cookie parameters, session
  regeneration, logout invalidation, and inactivity expiration.
- Login attempts are limited by `app/Core/LoginSecurity.php` using
  `login_attempts`.
- Successful and failed attempts are recorded in `login_history` without
  passwords or reset tokens.

## Authorization

- `app/Core/Authorization.php` is the central role/permission service.
- `admin` remains a legacy role alias for `super_admin`.
- `instructor` and `student` legacy names are canonical approved role names;
  `registrar` and `department_head` are approved roles.
- `app/Core/Controller.php` exposes centralized `requirePermission()` checks.
  Controllers may not bypass these checks.

## HTTP and data security

- State-changing POST routes continue to use the existing CSRF helper.
- Prepared statements are used for authorization and login-security queries.
- Public entry adds `X-Content-Type-Options`, `X-Frame-Options`,
  `Referrer-Policy`, and a CSP compatible with the existing self-hosted UI.
- Database and application stack traces are not exposed by the public DB error
  page.

## Known limitations

- The live seed administrator hash did not verify against the README/seed
  `Admin@123` credential during local smoke testing. No password was changed;
  deployment operators should verify/reset credentials through an authorized
  password process.
- Login rate limiting is email identifier-based and 15 minutes; distributed
  proxy/IP controls require deployment configuration.
- Route-level permissions are not yet applied uniformly to every controller;
  remaining controllers should be migrated incrementally.
