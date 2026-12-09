# Project Rules Index

Before planning or editing, check every row for a glob matching the file's path and read every matching rule file. A file may match multiple rows.

| Applies to | Rule file |
| --- | --- |
| app/Providers/FortifyServiceProvider.php, app/Actions/Fortify/**, app/Concerns/**, config/fortify.php, app/Http/Middleware/HandleInertiaRequests.php, app/Http/Resources/UserResource.php, resources/composables/useAuth.ts, resources/types/** | .ai/rules/auth.md |
| app/**, database/**, routes/** | .ai/rules/backend.md |
| app/Http/**, routes/** | .ai/rules/boost/http-routes.md |
| app/Models/** | .ai/rules/boost/models.md |
| tests/** | .ai/rules/boost/tests.md |
| resources/** | .ai/rules/frontend.md |
| app/Actions/**, app/DTOs/**, app/Enums/**, app/Http/Resources/** | .ai/rules/laravibe-standards.md |
| app/Settings/**, config/settings.php, app/Http/Controllers/Administration/Settings/**, app/Http/Requests/Administration/Settings/**, app/Actions/Administration/*Settings*, resources/views/administration/settings/**, tests/Feature/Settings/** | .ai/rules/settings.md |
| app/Support/**, app/Providers/AppServiceProvider.php, tests/Feature/Support/**, tests/Unit/Support/** | .ai/rules/support.md |
| app/Toast/**, app/Enums/Toast*, resources/components/toast/**, tests/Feature/Toast/** | .ai/rules/toast.md |
