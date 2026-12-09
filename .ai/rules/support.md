---
paths:
  - 'app/Support/**'
  - 'app/Providers/AppServiceProvider.php'
  - 'tests/Feature/Support/**'
  - 'tests/Unit/Support/**'
---

# Support layer

- Cross-cutting framework support only: small `final` classes, no domain logic, no DB access.
- Add a global helper only for a repeated framework call; strict types, PHPDoc, documented in `app/Support/README.md`. Throw framework exceptions instead of returning ambiguous nulls.
- Keep `CarbonImmutable` as the `Date::use()` class.
- Register tweaks in `LaraTweaks`, called from `AppServiceProvider::boot()`. Keep unguarded models, strict mode outside production and resource no-wrapping. Test-only safeguards go in `Tests\TestCase`/`phpunit.xml`.
- Update `tests/Feature/Support` and `tests/Unit/Support` with any behavior change.
