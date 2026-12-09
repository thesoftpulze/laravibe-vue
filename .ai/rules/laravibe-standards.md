---
paths:
  - 'app/Actions/**'
  - 'app/DTOs/**'
  - 'app/Enums/**'
  - 'app/Http/Resources/**'
---

# Actions, DTOs, Enums, Resources

Activate the matching skill first: `laravibe-action-development`, `laravibe-dto-development`, `laravibe-enum-development`, `laravibe-resource-development`.

- Actions: `final readonly`, `*Action` suffix, one public `handle()`. `php artisan make:action {Domain}/{Name}Action`.
- DTOs: `final readonly`, `use AsDTO`. Hydrate from validated data: `XDTO::from($request)`. `php artisan make:dto {Domain}/{Name}DTO`.
- Enums: `use HasEnumMetadata`. `php artisan make:enum {Name} --int|--string`.
- Resources: `final`, extend `AppResource`/`AppResourceCollection`; build with `id()`, `attribute()`, `optionalAttribute()`, `relation()`, `timestamps()`; pass to Inertia with `->toInertia()`.
