---
paths:
  - 'app/Providers/FortifyServiceProvider.php'
  - 'app/Actions/Fortify/**'
  - 'app/Concerns/**'
  - 'config/fortify.php'
  - 'app/Http/Middleware/HandleInertiaRequests.php'
  - 'app/Http/Resources/UserResource.php'
  - 'resources/composables/useAuth.ts'
  - 'resources/types/**'
---

# Auth

- Render auth pages in `Fortify::*View()` callbacks with `vue()` and a `PageMeta`. Enable only Fortify features the UI supports.
- Share validation through `PasswordValidationRules` and `ProfileValidationRules`.
- `auth.user` is always present (`null` for guests): `id`, `name`, `email`, optional `email_verified_at`. Never `password`, `remember_token` or internal timestamps.
- `auth.can` is a flat `Record<string, boolean>` resolved in `HandleInertiaRequests::resolveAbilities()` via gates/policies. Add each key to both guest and authenticated branches.
- TS: `Auth.user: User | null`; `User` mirrors `UserResource` exactly, optional fields use `Nullable<T>`.
