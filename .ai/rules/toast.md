---
paths:
  - 'app/Toast/**'
  - 'app/Enums/Toast*'
  - 'resources/components/toast/**'
  - 'tests/Feature/Toast/**'
---

# Toasts

- Backend in `app/Toast`, enums `ToastType`/`ToastActionType` in `app/Enums`, frontend in `resources/components/toast`.
- `App\Toast\Toast` is the only transport: it queues under the `toasts` flash key. No `toasts` shared prop. Keep duplicate prevention and queue capping.
- DTOs `ToastPayload` (type, message, description?, actions?, duration?, dismissible?) and `ToastActionPayload` (type, payload, label?) stay strict, with no logic. Contract changes update TS types and tests together.
- Actions: `toastActionCopy`, `toastActionVisit` (same tab), `toastActionRedirect` (new tab).
- Frontend: validate in `useToast.ts`; read from the Inertia `flash` event; mount one Toaster via `registerToaster()` outside the page tree (idempotent, HMR-safe). `duration: 0` = stays open.
- Assert with `assertInertiaFlash('toasts', [...])`. Run `tests/Feature/Toast/ToastTest.php` and `HelperTest.php`.
