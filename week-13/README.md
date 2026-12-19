# Week 13 — Cookies and Sessions (State & Authentication)

Nguyen Long Vu · 23070310 · INS3064

| Assignment | Source | Demo |
| --- | --- | --- |
| Exercise 13 | [Auth App (`auth_app/` — Login, Remember Me & RBAC)](exercise/) | *(Add YouTube URL after recording OBS demo)* |
| Homework 13 | [Product App with Authentication (`product_app/`)](homework/) | *(Add YouTube URL after recording OBS demo)* |

## Three takeaways

1. Passwords must always be hashed with `password_hash()` and verified with `password_verify()`, paired with `session_regenerate_id(true)` on login to prevent session fixation.
2. Secure "Remember Me" cookies send a random raw token (`bin2hex(random_bytes(32))`) with `httponly` and `samesite=Lax`, store only its SHA-256 hash in the database, rotate tokens on auto-login, and clear them on logout.
3. Centralizing route protection inside `Auth::check()` / `requireRole()` ensures unauthenticated or unauthorized users are always redirected safely.
