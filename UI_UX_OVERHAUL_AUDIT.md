# UI/UX overhaul: discovery and release checklist

This is a working audit, not a claim that the overhaul or acceptance matrix is complete. Existing uncommitted changes were present before this phase and must be preserved.

## Architecture and route map

The application is Laravel 12 / PHP 8.4 with TwigBridge. The principal authenticated shell is `resources/views/layout/default.twig`; navigation is `resources/views/partials/menu-sidebar.twig`, and the dashboard is `resources/views/index.twig` plus `partials/boxes.twig` and `public/v1/js/ff/index.js`. Forms and lists use Twig partials and some Vue 2 components under `resources/assets/v1/src`. A separate v2 layout uses Blade, Bootstrap 5, AdminLTE 4, Alpine and Vite; its Sass entry is `resources/assets/v2/src/sass/app.scss`.

| Route family | Controllers / views (representative; create, edit, detail and delete are separate) | Coverage |
| --- | --- | --- |
| `/`, `/home` | `HomeController` / `index.twig`, `partials/boxes.twig` | Dashboard visually inspected; financial values not independently reconciled |
| `/transactions/*` | `Transaction/*Controller` / `transactions/*`, Vue transaction components | Source identified; workflows not yet tested |
| `/accounts/*`, `/accounts/reconcile/*` | `Account/*Controller` / `accounts/*`, `list/accounts.twig` | List observed; other workflows not yet tested |
| `/budgets/*` | `Budget/*Controller` / `budgets/*` | Source identified; calculations and workflows not yet tested |
| `/subscriptions/*`, `/bills/*` | `Bill/*Controller` / `bills/*` | Source identified; workflows not yet tested |
| `/piggy-banks/*` | `PiggyBank/*Controller` / `piggy-banks/*` | Source identified; workflows not yet tested |
| `/reports/*` | report controllers / `reports/*` | Not yet visually inspected |
| `/rules/*`, `/recurring/*`, `/webhooks/*` | respective controllers and views; webhooks also use Vue | Feature flags and workflows not yet verified |
| `/categories/*`, `/tags/*`, `/object-groups/*` | respective controllers and views | Not yet visually inspected |
| `/profile/*`, `/preferences/*`, `/currencies/*`, `/settings/*` | respective controllers and views; owner checks apply | Permission variants and persistence not yet verified |
| `/search`, `/export/*`, authentication and errors | respective controllers, Twig views, and v2 Blade layouts | Not yet fully inspected |

`routes/web.php` remains authoritative; this table is a family-level map, not proof of complete route coverage. The generated [route inventory](UI_UX_ROUTE_INVENTORY.md) lists 650 routes and statically identified candidate views. The initial route-list command failed because the disabled exchange-rate controller throws during inspection; enumeration succeeded with `ENABLE_EXCHANGE_RATES=true` for that command only. Dynamic and inherited views still require manual mapping.

## Styling, themes and builds

v1 serves `public/v1/css/instrument-panel-tokens.css`, `instrument-panel.css`, theme-specific `instrument-panel-dark.css` and `instrument-panel-glass*.css` directly. The main Twig layout selects light/dark stylesheets using media attributes, and `public/v1/js/ff/firefly.js` persists appearance settings. Glass is an independent body class. v1 workspace scripts are `npm run development --workspace=v1` and `npm run production --workspace=v1` (Laravel Mix). v2 uses `npm run build --workspace=v2` (Vite; its build script empties its configured output directory, so inspect the output and existing user assets before running it). PHP dependencies are specified in `composer.json`; frontend dependencies are in root and workspace package manifests. Do not install or upgrade dependencies as part of visual work without need.

## Verified baseline and risks

- Before this work, the v1 viewport disabled user scaling (`maximum-scale=1, user-scalable=no`), blocking zoom on browsers that honor it. Those restrictions have been removed; 200% zoom still needs verification.
- Before the change, `partials/boxes.twig` applied `hidden-xs` to the entire summary row, so the dashboard's KPI information was unavailable in that region on phones. The class has been removed; a populated dashboard still needs responsive visual verification.
- The chart uses canvas; previously observed dark-mode label contrast required theme-aware Chart.js colors. Verify dynamic theme changes and screen-reader alternatives before claiming chart accessibility.
- The dashboard's budget values can be blank. The API distinguishes at least `no_available_budgets` in `index.js`; blank data, errors and zero must not be conflated. No currency or accounting assumptions have been made from account names.
- `BasicController::getLeftToSpendInfo()` supplies the available amount itself as `sub_title` in its initial available-budget loop, but supplies a calculated per-day value in its spent loop. The dashboard labels `sub_title` as per-day. Whether the initial value is valid for the user's period needs a financial regression fixture and review; no financial calculation was changed.
- The sidebar has existing flyout behavior and user-requested collapse behavior. Changes must preserve all route and feature-flag checks, including disabled webhooks.
- Baseline unit command: `php vendor/phpunit/phpunit/phpunit --testsuite unit --no-coverage --do-not-cache-result`: **373 tests, 376 assertions passed** outside the sandbox. The first sandboxed attempt could not read Composer's bootstrap; running with coverage failed because no path-coverage driver was available.
- Full financial regression, permission variants, all theme/viewport screenshots, 200% zoom, accessibility and performance baselines are **not yet complete**. The user authorized labeled test records in the signed-in account; they are not an isolated database and must be accounted for in reports.

## Work completed so far

- Shared v1 viewport declarations no longer prohibit zoom, and the authenticated shell has a skip-to-content link and main landmark. Browser verification of 200% zoom remains outstanding.
- The v1 header now exposes a consolidated appearance menu at mobile and desktop sizes, retaining the existing persistence endpoints. Light, dark and system choices and glass-on/off were inspected on the budget page; Escape was checked to close the menu and return focus. This is not yet a full cross-route theme audit.
- When `availableBudgets` is empty, the budget summary now says the available budget is not configured rather than presenting the template's synthetic zero as an available amount. The existing data attribute remains for existing client code, and actual budgeted/spent values are retained. The empty state was verified in the running app, and the summary columns were stacked at narrow widths.
- With user authorization, the following labeled fixtures were created and remain in the signed-in account: budget **UI QA test budget** (no auto-budget or amount); asset accounts **UI QA test account** and **UI QA transfer account** (both excluded from net worth); expense **UI QA test expense** (€1, to **UI QA test merchant**); income **UI QA test income** (€2, from **UI QA test income source**); and **UI QA test transfer** (€0.50 between the two QA asset accounts). Rules and webhooks were unchecked on all three transactions. The create forms reported success; the transaction lists showed the expected type and amount, and the account views showed €0.50 in each QA asset account. This is a limited manual smoke test, not a full financial regression or proof that reports, splits, currencies, edits, deletes, reconciliation and permissions are correct.
- At a narrow viewport the header date previously pushed the profile control outside the viewport; its visual label is now compacted and the profile menu has an accessible label. Broader responsive testing remains outstanding.
- Dashboard summary values now show loading while awaiting the existing API and unavailable when the expected data is absent or the request fails. The cards expose the existing formatted income and expense totals and net cash flow without adding calculations. With the labeled fixtures, the dashboard showed €2 income, €1 expenses and €1 net cash flow, with the transfer excluded; the summary cards were also visible at a narrow viewport. Error-path and broader theme testing remain outstanding.
- Sidebar navigation now exposes translated names when collapsed, disclosure roles and expanded state, Space activation, and mobile Escape handling. Collapsed names and an expanded Transactions disclosure were checked in the browser; complete keyboard and viewport coverage remains outstanding.
- Transaction lists now use a contextual empty state when the paginator reports zero total results, preserving the create and alternate-period links. The period-filtered and all-time empty expense views and populated expense, income and transfer lists were observed. This change is not a complete transaction-module redesign.
- The shared transaction table now has a keyboard-focusable, labeled mobile scroll region. On the populated QA account page, browser measurement showed a 300 CSS-pixel viewport, 290-pixel document width, and a 238-pixel table region scrolling 365 pixels of table content. This verifies that particular screen only; other list layouts and action menus still need responsive checks.
- The authenticated skip link moved focus to the main region, and Escape closed the mobile drawer and returned focus to its toggle in a browser smoke test. This is not a full keyboard or assistive-technology audit.
- A shared settings navigation now links existing profile, preference, currency, export and owner-only system routes, preserving feature and role checks. Preferences, profile and currency pages were observed on desktop; the currency navigation was also inspected at a narrow viewport. Other settings routes, permission variants and theme combinations remain unverified.

## Phases and gates

0. Complete route, rendered-state and baseline evidence; document untestable states. This audit is partial.
1. Improve shared tokens and accessibility primitives, validating both rendering stacks and theme fallbacks.
2. Improve navigation, appearance and settings shell without losing routes or permissions.
3. Dashboard, transactions and accounts, with financial regressions checked against isolated fixtures.
4. Planning modules; 5. secondary modules; 6. responsive, accessibility, theme and performance validation.

Do not mark any phase complete until its stated gate is met. Avoid a sweeping rewrite, unsupported data, schema changes, or financial logic changes.
