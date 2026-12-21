# Upgrade Guide: v1 to v2

## Upgrade to 2.8.0

### The date picker stays inside `@dejwcake/craftable`

`@dejwcake/craftable` 2.7.0 imports the `@vuepic/vue-datepicker` stylesheet in its own date pickers,
so the project no longer needs the picker. The `admin.js` stub drops its import, the stylesheet
import and the unused `Datetime` component, and `admin-ui:install` no longer adds
`@vuepic/vue-datepicker` to `package.json` (it raises `@dejwcake/craftable` to `^2.7.0`).

An existing project keeps working without a change. To clean up, raise `@dejwcake/craftable` to
`^2.7.0`, remove these lines from `resources/js/admin/admin.js` and `@vuepic/vue-datepicker` from
`package.json`, unless the project uses the picker in its own components:

```js
import { VueDatePicker } from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css';

app.component('Datetime', VueDatePicker);
```

## Upgrade to 2.7.0

### Account and two-factor components in the install stub

The `admin.js` install stub registers the components of admin-auth's profile, password and
two-factor pages, imported by path so a project copy at `resources/js/admin/account/` or
`resources/js/admin/auth/` overrides them. Existing projects add the same lines to
`resources/js/admin/admin.js`. They need `@dejwcake/craftable` ^2.6.0 and `dejwcake/admin-auth` ^2.2.0;
`admin-ui:install` raises the `@dejwcake/craftable` constraint in `package.json` to `^2.6.0`, an
existing project raises it by hand:

```js
import TwoFactorChallengeForm from '@craftable/auth/TwoFactorChallengeForm.vue';
import ProfileForm from '@craftable/account/ProfileForm.vue';
import PasswordChangeForm from '@craftable/account/PasswordChangeForm.vue';
import TwoFactorOverview from '@craftable/account/TwoFactorOverview.vue';
import TwoFactorSettings from '@craftable/account/TwoFactorSettings.vue';

app.component('TwoFactorChallengeForm', TwoFactorChallengeForm);

app.component('PasswordChangeForm', PasswordChangeForm);
app.component('ProfileForm', ProfileForm);
app.component('TwoFactorOverview', TwoFactorOverview);
app.component('TwoFactorSettings', TwoFactorSettings);
```

`ProfileForm` and `PasswordChangeForm` are only needed by projects on admin-auth's profile pages;
`TwoFactorChallengeForm`, `TwoFactorOverview` and `TwoFactorSettings` by every project on
admin-auth ^2.2.0 (`TwoFactorOverview` is the two-factor settings page, `TwoFactorSettings` its
authenticator-app section).

### Passkeys component in the install stub

The stub also registers `PasskeySettings`, the component of admin-auth's passkeys page. Existing
projects add, with the same versions (`@dejwcake/craftable` ^2.6.0, `dejwcake/admin-auth` ^2.2.0):

```js
import PasskeySettings from '@craftable/account/PasskeySettings.vue';

app.component('PasskeySettings', PasskeySettings);
```

## 2.6.0: Strict package managers (pnpm)

### Directly imported frontend packages in package.json

The install stubs (`admin.js`, `bootstrap.js`) import some `@dejwcake/craftable` dependencies
directly. `admin-ui:install` now declares them in the project's `package.json` too, because a
strict package manager such as pnpm only lets a project import what it declares. Existing
projects add them to `devDependencies`, or raise the version in `dependencies` where a package is
already declared there (npm projects keep working without them, but should add them before
switching to pnpm):

```json
"@kyvg/vue3-notification": "^3.4.2",
"@vee-validate/i18n": "^4.15.1",
"@vee-validate/rules": "^4.15.1",
"@vuepic/vue-datepicker": "^12.1.0",
"vee-validate": "^4.15.1",
"vue": "^3.5.0",
"vue-multiselect": "^3.5.0"
```

### craftableOverrides resolves the package's real path

pnpm symlinks `node_modules/@dejwcake/craftable`, and Vite resolves the imports of a file
returned by a plugin from that file's location. `craftableOverrides()` in `vite.config.js` /
`vite.config.ts` now returns the real path, so the package's own dependencies (`date-fns`, …)
resolve inside the package. Re-running `admin-ui:install` rewrites the function, except in a
config using the function form `defineConfig(() => ({ ... }))`, which the installer leaves
untouched. There, or instead of re-running it, change the line by hand:

```diff
-            if (fs.existsSync(packagePath)) return packagePath;
+            // The real path, so the package's imports resolve from its location (pnpm symlinks it).
+            if (fs.existsSync(packagePath)) return fs.realpathSync(packagePath);
```

## 2.4.0: Intervention Image 4

Since 2.4.0, `intervention/image-laravel` is `^4.1.1` (was `^1.5.7`), which pulls in `intervention/image` 4.
Act only if your project uses Intervention directly:

- `ImageManager::read()` was removed — use `decode()` / `decodePath()` / `decodeBinary()`.
- `ImageManager::gd()` / `::imagick()` were removed — use `new ImageManager(Driver::class)`.
- The container binding `image` is now `intervention.image`; prefer injecting `ImageManager` or
  `ImageManagerInterface`.
- A published `config/image.php` is no longer read — move it to `config/intervention-image.php`
  (option `blendingColor` is now `backgroundColor`).

## Requirements

- PHP ^8.5 (was ^8.2)
- Laravel 13 (was 12)
- Vite (replaces Webpack/Laravel Mix)
- Vue 3 Composition API (replaces Vue 2 Options API)
- Bootstrap 5 / CoreUI 5 (replaces Bootstrap 4 / CoreUI 2)

## Dependency Changes

### composer.json

```diff
 "require": {
-    "php": "^8.2",
+    "php": "^8.5",
 },
 "require-dev": {
-    "larastan/larastan": "^3.1",
-    "orchestra/testbench-browser-kit": "^10.0",
-    "phpunit/phpunit": "^11.5.9"
+    "larastan/larastan": "^3.9",
+    "orchestra/testbench": "^11.0",
+    "phpunit/phpunit": "^13.0"
 },
+"minimum-stability": "dev",
+"prefer-stable": true
```

`orchestra/testbench-browser-kit` has been replaced with `orchestra/testbench`.

## Build System: Webpack to Vite

### Removed files

Delete from your project:
- `webpack.mix.js`
- `install-stubs/webpack.mix.js`
- `install-stubs/partial-webpack.mix.js`

### New Vite configuration

The install command (`admin-ui:install`) now modifies `vite.config.js` programmatically instead of publishing a webpack config. It:
- Adds `@vitejs/plugin-vue` import and plugin
- Adds `craftableOverrides()` function for `@craftable/` import prefix resolution
- Adds admin entry points (`resources/css/admin/admin.scss`, `resources/js/admin/admin.js`)
- Adds Vue ESM bundler alias
- Adds SCSS deprecation silencing

If no `vite.config.js` exists, a complete stub is published from `install-stubs/vite.config.js`.

### package.json

The install command now adds Vite-compatible dependencies:
- `@dejwcake/craftable`
- `@vitejs/plugin-vue`
- `sass`

The `"type": "module"` field is now preserved (Vite requires it — opposite of Webpack).

## Frontend: Vue 2 to Vue 3

### admin.js

Replace Vue 2 `new Vue()` with Vue 3 `createApp()`:

```diff
-import Vue from 'vue'
-window.Vue = Vue
-new Vue({ el: '#app' })
+import { createApp } from 'vue'
+import { useAdmin } from '@craftable/composables/useAdmin.js'
+import { initUI } from '@craftable/ui/index.js'
+import { initDateFnsLocale } from '@craftable/utils/dateFnsLocale.js'
+const app = createApp({
+    setup() { return useAdmin() }
+})
+// register components...
+initDateFnsLocale().then(() => { app.mount('#app'); initUI() })
```

### Auto-generation markers in `admin.js`

The single anchor markers used by `admin-generator`'s `registerVueComponent` (`//-- Do not delete me :) I'm used for auto-generation js import --` and `//-- Do not delete me :) I'm used for auto-generation component registration --`) have been replaced with **begin/end pairs**. The install-stub now ships:

```js
//-- Do not delete me :) I'm used for auto-generation js import begin --
//-- Do not delete me :) I'm used for auto-generation js import end --
```

```js
//-- Do not delete me :) I'm used for auto-generation component registration begin --
//-- Do not delete me :) I'm used for auto-generation component registration end --
```

Auto-generated `import` and `app.component(...)` lines live between these markers and are re-sorted alphabetically by component name on each generation. See the corresponding section in `admin-generator/UPGRADE.md` for the manual migration steps.

### bootstrap.js

- Removed: jQuery, lodash, moment.js, `window.Vue` global
- Kept: axios with CSRF token setup
- Added: vee-validate 4 configuration (`defineRule`, `configure`, `localize`)

### Mixins replaced by Composables

The Vue 2 mixin pattern (`app-components/`) has been replaced with Vue 3 composables:

| v1 (Deleted) | v2 (New) |
|---|---|
| `app-components/Form/AppForm.js` | `composables/useAppForm.js` |
| `app-components/Form/AppUpload.js` | _(removed, handled by `@craftable/`)_ |
| `app-components/Listing/AppListing.js` | `composables/useAppListing.js` |
| `app-components/bootstrap.js` | _(removed)_ |
| `index.js` | _(removed)_ |

The composables wrap `@craftable/` base composables and serve as project-level extension points:

```js
// composables/useAppForm.js
import { useBaseForm } from '@craftable/composables/useBaseForm.js';
export function useAppForm(props, options = {}) {
    const baseForm = useBaseForm(props, options);
    return { ...baseForm };
}
```

## SCSS Path Change

SCSS files moved from `resources/sass/admin/` to `resources/css/admin/` (Vite convention):

```diff
-resources/sass/admin/_variables.scss
-resources/sass/admin/admin.scss
-resources/sass/admin/styles/_index.scss
-resources/sass/admin/vendor/_index.scss
+resources/css/admin/_variables.scss
+resources/css/admin/admin.scss
+resources/css/admin/styles/_index.scss
+resources/css/admin/vendor/_index.scss
```

File contents are unchanged.

## Blade Templates

### Bootstrap 4 to Bootstrap 5 class changes

In `sidebar.blade.php` and `profile-dropdown.blade.php`:

| BS4 Class | BS5 Class |
|---|---|
| `dropdown-menu-right` | `dropdown-menu-end` |
| `c-sidebar` | `sidebar` |
| `c-sidebar-brand` | `sidebar-brand` |
| `c-sidebar-nav` | `sidebar-nav` |
| `c-sidebar-nav-item` | `nav-item` |
| `c-sidebar-nav-link` | `nav-link` |
| `c-sidebar-nav-icon` | `nav-icon` |
| `c-sidebar-minimizer` | _(removed)_ |

### Views removed

- `resources/views/admin/includes/avatar-uploader.blade.php` — removed
- `resources/views/admin/includes/media-uploader.blade.php` — removed
- `resources/views/admin/partials/wysiwyg-svgs.blade.php` — removed

### Master layout changes

The master layout now uses View Composer variables instead of direct helper/facade calls:

```diff
-<html lang="{{ config('app.locale') }}">
+<html lang="{{ $appLocale }}">

-<meta name="csrf-token" content="{{ csrf_token() }}">
+<meta name="csrf-token" content="{{ $csrfToken }}">
```

### Header partial changes

The header partial now uses View Composer variables instead of `Auth` facade:

```diff
-@if(Auth::guard(config('admin-auth.defaults.guard'))->check())
-    {{ Auth::guard(config('admin-auth.defaults.guard'))->user()->full_name }}
+@if($adminUser)
+    {{ $adminUserFullName }}
```

## PHP Modernization

### Classes made `final`

- `AdminUIServiceProvider`
- `WysiwygMedia`
- `ViewComposerProvider`

### Classes made `final readonly`

- `BooleanValue`
- `StringToArray`
- `AdminLayoutComposer`
- `AdminHeaderComposer`
- `WysiwygUploadUrlComposer`

### Dependency Injection

Facades and helper functions replaced with constructor DI:

| v1 | v2 |
|---|---|
| `Image::read()` facade | `ImageManager $imageManager` injected |
| `url()` helper | `UrlGenerator $urlGenerator` injected |
| `config()` in views | View Composers with `Config` contract |
| `csrf_token()` in views | View Composer with optional `Session` |
| `Auth::` facade in views | View Composer with `AuthManager` |
| `base_path()` helper | `$this->app->basePath()` |
| `app()` helper | `$this->app->make()` |

**Exception**: `trans()` helper is still used (allowed project convention).

### New View Composers

Three new View Composers replace direct facade/helper calls in Blade templates:

- `AdminLayoutComposer` — registered for `admin.layout.master`, provides `$appLocale`, `$csrfToken`
- `AdminHeaderComposer` — registered for `admin.partials.header`, provides `$adminUser`, `$adminUserFullName`, `$adminUserInitials`, `$adminUserAvatarUrl`
- `WysiwygUploadUrlComposer` — registered for all views, provides `$wysiwygUploadUrl`

### Config and migrations moved

- `install-stubs/config/wysiwyg-media.php` moved to `config/wysiwyg-media.php` (package-level config, merged in service provider)
- `install-stubs/database/migrations/` moved to `database/migrations/` (published with full datetime timestamp)

## Test Suite

The test suite has been rewritten from scratch:

- **Framework**: PHPUnit 13 (was 11), Orchestra Testbench (was testbench-browser-kit)
- **Structure**: Split into Unit and Feature test suites
- **53 tests** covering sanitizers, traits, models, view composers, and upload controller
- Test model `TestWysiwygableModel` extracted to `tests/TestWysiwygableModel.php`
- Upload tests use temp directories and clean up after themselves

## CI Pipeline

GitHub Actions workflow updated:
- `dejwcake/phpqa8.4:2` → `dejwcake/phpqa8.5:1`
- `dejwcake/php8.2:1` → `dejwcake/php8.5:1`
- `dejwcake/postgres17:1` → `dejwcake/postgres18:1`
- `dejwcake/mariadb11.6:1` → `dejwcake/mariadb12.1:1`
