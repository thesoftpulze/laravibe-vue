---
paths:
  - 'app/Settings/**'
  - 'config/settings.php'
  - 'app/Http/Controllers/Administration/Settings/**'
  - 'app/Http/Requests/Administration/Settings/**'
  - 'app/Actions/Administration/*Settings*'
  - 'resources/views/administration/settings/**'
  - 'tests/Feature/Settings/**'
---

# Settings

Full details: `app/Settings/README.md`. Settings are runtime values; per-environment values stay in config/`.env`.

- A group extends `App\Settings\Settings` with static `group()`; each public property is a setting with a default. Register it in `config/settings.php`. Mark secrets `#[Encrypted]`. No migration needed; never rename `group()` or properties without moving stored rows.
- Implement `OverridesConfig` to drive config from settings (null keeps config).
- Read by injecting the group class. Save only via `SettingsRepository::save(app(X::class)->fill($dto->toArray()))` from an action; enums as cases. Never touch the `settings` table or cache key.
- Admin page per group: controller, form request, DTO, update action, route in the `can:manageSettings` group, page in `resources/views/administration/settings`, entry in `AdministrationSettingsLayout.vue`.
- Tests: `app(SettingsRepository::class)->save(new X()->fill([...]))`.
