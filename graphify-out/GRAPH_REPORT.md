# Graph Report - booking-villa-laravel-inertia  (2026-11-29)

## Corpus Check
- 365 files · ~55,511 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 24 file(s) not represented in the graph (top: (none) 18, .css 2, .example 1)

## Summary
- 1337 nodes · 2404 edges · 129 communities (75 shown, 15 thin omitted)
- Extraction: 100% EXTRACTED · 0% INFERRED · 0% AMBIGUOUS · INFERRED: 11 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `beb61f82`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProfileController.php
- types/index.ts
- button/index.ts
- User
- DialogScrollContent.vue
- What You Must Do When Invoked
- useAppearance.ts
- reka-ui
- select/index.ts
- NavigationMenu.vue
- TooltipContent.vue
- SidebarProvider.vue
- AdminPanelProvider.php
- design.md — Coastal Tropical Luxury
- package.json
- compilerOptions
- Unit
- vue
- Illuminate\Database\Eloquent\Factories\Factory
- aliases
- dependencies
- PageSection
- @inertiajs/vue3
- Illuminate\Database\Migrations\Migration
- Illuminate\Database\Eloquent\Relations\BelongsTo
- @vueuse/core
- require
- scripts
- Collapsible.vue
- Illuminate\Http\Request
- composer.json
- require-dev
- Booking engine
- Laravel\Fortify\Features
- Illuminate\Database\Eloquent\Factories\HasFactory
- devDependencies
- global.d.ts
- graphify reference: extra exports and benchmark
- Visual first design
- sheet/index.ts
- SheetContent.vue
- Xendit payments
- optionalDependencies
- Badge.vue
- config
- scripts
- vite.config.ts
- AppHeader.vue
- Illuminate\Foundation\Http\FormRequest
- Dua bahasa (id / en)
- Filament admin
- graphify reference: query, path, explain
- Sinkronisasi iCal
- Inertia + Vue frontend (sisi publik)
- CMS section halaman
- PasswordValidationRules
- @lucide/vue
- Separator.vue
- psr-4
- laravel
- logging.php
- Domain model villa
- Payment.php
- VillaSeeder
- Layout.vue
- graphify reference: add a URL and watch a folder
- graphify reference: commit hook and native CLAUDE.md integration
- graphify reference: incremental update and cluster-only
- ProfileValidationRules
- Illuminate\Database\Seeder
- ContentSeeder
- FortifyServiceProvider.php
- console.php
- opencode.json
- graphify.js
- graphify reference: GitHub clone and cross-repo merge
- graphify reference: transcribe video and audio
- Property
- SidebarMenuButton.vue
- TestCase
- extraction-spec.md
- create-booking.md
- overrides
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- SidebarMenuSkeleton.vue
- UserFactory
- DropdownMenuCheckboxItem.vue
- VillaSeeder.php
- Button.vue

## God Nodes (most connected - your core abstractions)
1. `vue` - 106 edges
2. `cn()` - 90 edges
3. `reka-ui` - 73 edges
4. `Unit` - 45 edges
5. `@vueuse/core` - 41 edges
6. `@inertiajs/vue3` - 32 edges
7. `User` - 29 edges
8. `@lucide/vue` - 26 edges
9. `compilerOptions` - 19 edges
10. `Booking` - 18 edges

## Surprising Connections (you probably didn't know these)
- `makeScopeTestUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/CoveringNightScopeTest.php → app/Models/Unit.php
- `makePriceCalculatorUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/PriceCalculatorTest.php → app/Models/Unit.php
- `CreateNewUser` --mixes_in--> `ProfileValidationRules`  [EXTRACTED]
  app/Actions/Fortify/CreateNewUser.php → app/Concerns/ProfileValidationRules.php
- `PasswordUpdateRequest` --mixes_in--> `PasswordValidationRules`  [EXTRACTED]
  app/Http/Requests/Settings/PasswordUpdateRequest.php → app/Concerns/PasswordValidationRules.php
- `ProfileDeleteRequest` --mixes_in--> `PasswordValidationRules`  [EXTRACTED]
  app/Http/Requests/Settings/ProfileDeleteRequest.php → app/Concerns/PasswordValidationRules.php

## Import Cycles
- None detected.

## Communities (129 total, 15 thin omitted)

### Community 0 - "ProfileController.php"
Cohesion: 0.15
Nodes (11): Controller, ProfileController, SecurityController, PasswordUpdateRequest, ProfileUpdateRequest, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Http\RedirectResponse (+3 more)

### Community 1 - "types/index.ts"
Cohesion: 0.19
Nodes (9): className, Props, Props, Props, Props, Props, { breadcrumbs = [] }, BreadcrumbItem (+1 more)

### Community 2 - "button/index.ts"
Cohesion: 0.15
Nodes (11): passwordInput, Props, inputRef, props, showPassword, Props, inputEmail, props (+3 more)

### Community 3 - "User"
Cohesion: 0.17
Nodes (7): User, Filament\Models\Contracts\FilamentUser, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Illuminate\Support\Carbon, Inertia\Testing\AssertableInertia

### Community 4 - "DialogScrollContent.vue"
Cohesion: 0.08
Nodes (17): emits, forwarded, props, props, delegatedProps, forwardedProps, props, props (+9 more)

### Community 5 - "What You Must Do When Invoked"
Cohesion: 0.08
Nodes (24): For /graphify add and --watch, For /graphify query, For the commit hook and native CLAUDE.md integration, For --update and --cluster-only, /graphify, Honesty Rules, Interpreter guard for subcommands, Part A - Structural extraction for code files (+16 more)

### Community 6 - "useAppearance.ts"
Cohesion: 0.12
Nodes (20): vue-i18n, i18n, { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme() (+12 more)

### Community 7 - "reka-ui"
Cohesion: 0.05
Nodes (36): reka-ui, emits, forwarded, props, delegatedProps, emits, forwarded, props (+28 more)

### Community 8 - "select/index.ts"
Cohesion: 0.06
Nodes (22): emits, forwarded, props, delegatedProps, emits, forwarded, props, props (+14 more)

### Community 9 - "NavigationMenu.vue"
Cohesion: 0.06
Nodes (27): navigationMenuTriggerStyle, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+19 more)

### Community 10 - "TooltipContent.vue"
Cohesion: 0.14
Nodes (9): emits, forwarded, props, delegatedProps, emits, forwarded, props, props (+1 more)

### Community 11 - "SidebarProvider.vue"
Cohesion: 0.17
Nodes (15): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+7 more)

### Community 12 - "AdminPanelProvider.php"
Cohesion: 0.10
Nodes (17): AdminPanelProvider, Filament\Http\Middleware\Authenticate, Filament\Http\Middleware\AuthenticateSession, Filament\Http\Middleware\DisableBladeIconComponents, Filament\Http\Middleware\DispatchServingFilamentEvent, Filament\Pages\Dashboard, Filament\Panel, Filament\PanelProvider (+9 more)

### Community 13 - "design.md — Coastal Tropical Luxury"
Cohesion: 0.10
Nodes (20): 10. Implementasi Tailwind v4, 11. Panel admin (Filament), 12. Jangan, 1. Karakter, 2. Warna, 3. Tipografi, 4. Bentuk dan ruang, 5. Komponen (+12 more)

### Community 14 - "package.json"
Cohesion: 0.10
Nodes (20): private, $schema, type, clsx, concurrently, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc (+12 more)

### Community 15 - "compilerOptions"
Cohesion: 0.10
Nodes (20): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+12 more)

### Community 16 - "Unit"
Cohesion: 0.10
Nodes (10): BookingSource, BookingStatus, Booking, Unit, BookingFactory, BookingNightFactory, Illuminate\Database\Eloquent\Relations\HasMany, Illuminate\Database\Eloquent\SoftDeletes (+2 more)

### Community 17 - "vue"
Cohesion: 0.05
Nodes (45): vue, props, props, props, props, props, props, props (+37 more)

### Community 18 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.08
Nodes (12): PageSectionType, AmenityFactory, FaqFactory, GalleryItemFactory, PageSectionFactory, PropertyFactory, RateRuleFactory, SettingFactory (+4 more)

### Community 19 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 20 - "dependencies"
Cohesion: 0.12
Nodes (16): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, laravel-vite-plugin, @lucide/vue, motion-v (+8 more)

### Community 21 - "PageSection"
Cohesion: 0.11
Nodes (9): BlockedDate, PageSection, RateRule, Carbon\CarbonImmutable, Carbon\CarbonInterface, BlockedDateFactory, Illuminate\Database\Eloquent\Builder, Spatie\MediaLibrary\MediaCollections\Models\Media (+1 more)

### Community 22 - "@inertiajs/vue3"
Cohesion: 0.15
Nodes (8): @inertiajs/vue3, Props, mainNavItems, { locale, t }, options, { isCurrentUrl }, page, NavItem

### Community 24 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.18
Nodes (4): BookingAddon, BookingNight, UnitCalendar, Illuminate\Database\Eloquent\Relations\BelongsTo

### Community 25 - "@vueuse/core"
Cohesion: 0.09
Nodes (17): @vueuse/core, delegatedProps, props, delegatedProps, emits, forwarded, props, delegatedProps (+9 more)

### Community 26 - "require"
Cohesion: 0.14
Nodes (14): require, filament/filament, filament/spatie-laravel-media-library-plugin, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker (+6 more)

### Community 27 - "scripts"
Cohesion: 0.15
Nodes (13): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+5 more)

### Community 28 - "Collapsible.vue"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 29 - "Illuminate\Http\Request"
Cohesion: 0.16
Nodes (12): HandleAppearance, HandleInertiaRequests, SetLocale, Closure, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets (+4 more)

### Community 30 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 31 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/boost, laravel/pail, laravel/pao, laravel/pint, laravel/sail (+4 more)

### Community 32 - "Booking engine"
Cohesion: 0.18
Nodes (10): Aturan ketersediaan, Booking engine, Error handling, Expiry, Jangan, Masa tahan slot, Prinsip, Status (+2 more)

### Community 33 - "Laravel\Fortify\Features"
Cohesion: 0.18
Nodes (7): Illuminate\Auth\Events\Verified, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\Notification, Illuminate\Support\Facades\URL, Laravel\Fortify\Features

### Community 34 - "Illuminate\Database\Eloquent\Factories\HasFactory"
Cohesion: 0.15
Nodes (15): Amenity, Faq, GalleryItem, Setting, Testimonial, UnitRoom, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Scope (+7 more)

### Community 35 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 36 - "global.d.ts"
Cohesion: 0.20
Nodes (10): Auth, User, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core (+2 more)

### Community 37 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 38 - "Visual first design"
Cohesion: 0.22
Nodes (8): Animasi (motion-v), Arah desain, Checklist sebelum selesai, Gambar, Hero, Mobile first, Mode gelap, Visual first design

### Community 39 - "sheet/index.ts"
Cohesion: 0.12
Nodes (10): emits, forwarded, props, props, delegatedProps, props, props, delegatedProps (+2 more)

### Community 40 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

### Community 41 - "Xendit payments"
Cohesion: 0.25
Nodes (7): Alur, Konfigurasi, Pemasukan (laporan), Pembayaran masuk setelah booking `expired`, Test, Webhook, Xendit payments

### Community 42 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 43 - "Badge.vue"
Cohesion: 0.13
Nodes (10): class-variance-authority, Props, uniqueErrors, props, props, props, AlertVariants, delegatedProps (+2 more)

### Community 44 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 45 - "scripts"
Cohesion: 0.29
Nodes (7): scripts, build, build:ssr, check, check:fix, dev, types:check

### Community 46 - "vite.config.ts"
Cohesion: 0.29
Nodes (6): @inertiajs/vite, laravel-vite-plugin, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

### Community 47 - "AppHeader.vue"
Cohesion: 0.10
Nodes (17): auth, mainNavItems, page, Props, { whenCurrentUrl }, { isMobile, state }, page, user (+9 more)

### Community 48 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.17
Nodes (7): ProfileDeleteRequest, TwoFactorAuthenticationRequest, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Foundation\Http\FormRequest, Illuminate\Support\Str, Laravel\Fortify\InteractsWithTwoFactorState, Pdo\Mysql

### Community 49 - "Dua bahasa (id / en)"
Cohesion: 0.33
Nodes (5): Aturan, Dua bahasa (id / en), Dua jenis teks, Routing, SEO

### Community 50 - "Filament admin"
Cohesion: 0.33
Nodes (5): Aturan, Dashboard, Filament admin, Resource yang dibutuhkan, Setup

### Community 51 - "graphify reference: query, path, explain"
Cohesion: 0.33
Nodes (5): For /graphify explain, For /graphify path, graphify reference: query, path, explain, Step 0 — Constrained query expansion (REQUIRED before traversal), Step 1 — Traversal

### Community 52 - "Sinkronisasi iCal"
Cohesion: 0.33
Nodes (5): Admin, Ekspor, Impor, Sinkronisasi iCal, Test

### Community 53 - "Inertia + Vue frontend (sisi publik)"
Cohesion: 0.33
Nodes (5): Alur booking di UI, Aturan, Halaman, Inertia + Vue frontend (sisi publik), Struktur

### Community 54 - "CMS section halaman"
Cohesion: 0.33
Nodes (5): Admin (Filament), CMS section halaman, Frontend, Model data, Seeder

### Community 55 - "PasswordValidationRules"
Cohesion: 0.24
Nodes (6): CreateNewUser, ResetUserPassword, PasswordValidationRules, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 56 - "@lucide/vue"
Cohesion: 0.22
Nodes (7): @lucide/vue, vue-sonner, delegatedProps, emits, forwarded, props, props

### Community 57 - "Separator.vue"
Cohesion: 0.33
Nodes (3): delegatedProps, props, props

### Community 58 - "psr-4"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 59 - "laravel"
Cohesion: 0.40
Nodes (5): extra, laravel, post-create-project, dont-discover, installer

### Community 60 - "logging.php"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 61 - "Domain model villa"
Cohesion: 0.40
Nodes (4): Aturan, Domain model villa, Harga, Tabel

### Community 62 - "Payment.php"
Cohesion: 0.21
Nodes (5): PaymentProvider, PaymentStatus, PaymentType, Payment, PaymentFactory

### Community 64 - "Layout.vue"
Cohesion: 0.21
Nodes (11): Props, currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl(), isCurrentUrl(), whenCurrentUrl(), UseCurrentUrlReturn (+3 more)

### Community 65 - "graphify reference: add a URL and watch a folder"
Cohesion: 0.50
Nodes (3): For /graphify add, For --watch, graphify reference: add a URL and watch a folder

### Community 66 - "graphify reference: commit hook and native CLAUDE.md integration"
Cohesion: 0.50
Nodes (3): For git commit hook, For native CLAUDE.md integration, graphify reference: commit hook and native CLAUDE.md integration

### Community 67 - "graphify reference: incremental update and cluster-only"
Cohesion: 0.50
Nodes (3): For --cluster-only, For --update (incremental re-extraction), graphify reference: incremental update and cluster-only

### Community 68 - "ProfileValidationRules"
Cohesion: 0.38
Nodes (3): ProfileValidationRules, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique

### Community 69 - "Illuminate\Database\Seeder"
Cohesion: 0.23
Nodes (6): UserRole, AdminSeeder, DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, Illuminate\Support\Facades\Hash

### Community 71 - "FortifyServiceProvider.php"
Cohesion: 0.11
Nodes (10): AppServiceProvider, FortifyServiceProvider, Illuminate\Cache\RateLimiting\Limit, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\DB, Illuminate\Support\Facades\RateLimiter, Illuminate\Support\Facades\Route, Illuminate\Support\ServiceProvider (+2 more)

### Community 77 - "Property"
Cohesion: 0.25
Nodes (3): UnitType, Property, UnitFactory

### Community 78 - "SidebarMenuButton.vue"
Cohesion: 0.32
Nodes (6): SidebarMenuButtonVariants, delegatedProps, { isMobile, state }, props, props, SidebarMenuButtonProps

### Community 79 - "TestCase"
Cohesion: 0.33
Nodes (3): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, TestCase

### Community 107 - "SidebarMenuSkeleton.vue"
Cohesion: 0.29
Nodes (4): props, width, props, SkeletonProps

### Community 109 - "DropdownMenuCheckboxItem.vue"
Cohesion: 0.40
Nodes (4): delegatedProps, emits, forwarded, props

### Community 110 - "VillaSeeder.php"
Cohesion: 0.15
Nodes (8): PriceCalculator, AddonPricingBasis, Addon, PriceQuote, AddonFactory, BookingAddonFactory, InvalidArgumentException, makePriceCalculatorUnit()

## Knowledge Gaps
- **529 isolated node(s):** `$schema`, `plugin`, `$schema`, `style`, `config` (+524 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 730 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **15 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `vue` connect `vue` to `Button.vue`, `types/index.ts`, `button/index.ts`, `DialogScrollContent.vue`, `useAppearance.ts`, `reka-ui`, `select/index.ts`, `NavigationMenu.vue`, `TooltipContent.vue`, `SidebarProvider.vue`, `package.json`, `@inertiajs/vue3`, `@vueuse/core`, `global.d.ts`, `sheet/index.ts`, `SheetContent.vue`, `Badge.vue`, `AppHeader.vue`, `@lucide/vue`, `Separator.vue`, `Layout.vue`, `SidebarMenuButton.vue`, `SidebarMenuSkeleton.vue`, `DropdownMenuCheckboxItem.vue`?**
  _High betweenness centrality (0.062) - this node is a cross-community bridge._
- **Why does `reka-ui` connect `reka-ui` to `Button.vue`, `DialogScrollContent.vue`, `sheet/index.ts`, `select/index.ts`, `NavigationMenu.vue`, `SheetContent.vue`, `Badge.vue`, `SidebarProvider.vue`, `DropdownMenuCheckboxItem.vue`, `package.json`, `AppHeader.vue`, `SidebarMenuButton.vue`, `vue`, `TooltipContent.vue`, `@lucide/vue`, `@vueuse/core`, `Collapsible.vue`, `Separator.vue`?**
  _High betweenness centrality (0.039) - this node is a cross-community bridge._
- **Why does `Unit` connect `Unit` to `Illuminate\Database\Eloquent\Factories\HasFactory`, `Property`, `VillaSeeder.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `PageSection`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Illuminate\Http\Request`, `VillaSeeder`?**
  _High betweenness centrality (0.027) - this node is a cross-community bridge._
- **What connects `$schema`, `plugin`, `$schema` to the rest of the system?**
  _529 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProfileController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.14624505928853754 - nodes in this community are weakly interconnected._
- **Should `button/index.ts` be split into smaller, more focused modules?**
  _Cohesion score 0.1471264367816092 - nodes in this community are weakly interconnected._
- **Should `DialogScrollContent.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.07692307692307693 - nodes in this community are weakly interconnected._