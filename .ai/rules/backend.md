---
paths:
  - 'app/**'
  - 'database/**'
  - 'routes/**'
---

# Backend

- Render pages with `vue($name, $props, new PageMeta(...))`, never `Inertia::render()` or `inertia()`. Wrap props with `optionalProp()`, `deferProp()`, `alwaysProp()`.
- Use `authUser()` instead of `$request->user()` or `auth()->user()` where a user is required.
- Models are unguarded: no `$fillable`/`$guarded`; use `fill()`, not `forceFill()`. Never pass `$request->all()`/`input()` to `create()`, `fill()` or `update()`.
- Send toasts with `toastSuccess()`, `toastError()`, `toastWarning()`, `toastInfo()`; chain `->description()`, `->persistent()`. Never write the `toasts` flash key directly.
- Show user agents with `App\Support\UserAgent`; no parsing packages.
- Dates: `toApiDate/Time/Datetime()` for transport, `toStringDate/Time/Datetime()` for display (UTC). Send `toApiDatetime()` when the viewer's timezone matters.
