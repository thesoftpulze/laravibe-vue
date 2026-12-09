---
paths:
  - 'resources/**'
---

# Frontend

- `resources/` is the frontend root and `@/` alias. Never create `resources/js`.
- Pages: `resources/views/{auth,account,administration}/…`; page name for `vue()` is the path without `.vue`. Partials go in a sibling `partial/` folder. Layouts `resources/layouts`, components `resources/components`, composables `resources/composables`, helpers `resources/lib`, Blade in `resources/blades`.
- Default layouts come from `resources/lib/helpers.ts`; wrap section layouts (`AccountLayout`, `AdministrationSettingsLayout`) inside the page.
- `defineProps<Props>()` typed from `resources/types` (`models.d.ts`, `data.d.ts`, `enums.d.ts`); keep them in sync with the backend in the same change.
- Read meta with `usePageMeta()`, auth with `useAuth()` (`user`, `requireUser()`, `can()`), never `usePage().props` directly. `can()` is UI-only.
- Link/submit via Wayfinder imports from `@/routes` or `@/actions`; never hardcode URLs. Wayfinder output is generated; never pass `--path`.
- Format dates with `formatDate()`/`formatRelativeDate()` from `@/lib/helpers`.
- Inertia v3: check `search-docs` before using its APIs (no Axios, `Inertia::optional()` not `lazy()`, `router.cancelAll()`). Deferred props need a pulsing skeleton.
- Client toasts: `useToast()`. Don't edit `resources/components/ui` unless the change is for every use.
