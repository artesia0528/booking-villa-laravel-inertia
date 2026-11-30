# Graph Report - booking-villa-laravel-inertia  (2026-11-29)

## Corpus Check
- 379 files · ~59,834 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 18, .xml 2, .css 2)

## Summary
- 1421 nodes · 2675 edges · 139 communities (87 shown, 13 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 15 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `83e57276`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProfileController.php
- types/index.ts
- button/index.ts
- User
- DialogContent.vue
- What You Must Do When Invoked
- useAppearance.ts
- dropdown-menu/index.ts
- reka-ui
- NavigationMenu.vue
- tooltip/index.ts
- SidebarProvider.vue
- AdminPanelProvider.php
- design.md — Coastal Tropical Luxury
- package.json
- compilerOptions
- Unit
- lib/utils.ts
- Illuminate\Database\Eloquent\Factories\Factory
- aliases
- dependencies
- PageSection
- @inertiajs/vue3
- Illuminate\Database\Migrations\Migration
- BookingNight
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
- CreateBooking
- SheetContent.vue
- Xendit payments
- Carbon\CarbonInterface
- Badge.vue
- config
- Booking
- StayQueryRequest
- NavUser.vue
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
- RateRule
- Layout.vue
- graphify reference: add a URL and watch a folder
- graphify reference: commit hook and native CLAUDE.md integration
- graphify reference: incremental update and cluster-only
- ProfileValidationRules
- Illuminate\Database\Seeder
- Setting
- AppServiceProvider.php
- CreateBookingConcurrencyTest.php
- opencode.json
- graphify.js
- graphify reference: GitHub clone and cross-repo merge
- graphify reference: transcribe video and audio
- VillaDataSeederTest.php
- app.ts
- AppHeader.vue
- extraction-spec.md
- create-booking.md
- sheet/index.ts
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Schema\Blueprint
- SidebarMenuSkeleton.vue
- UserFactory
- vue
- Illuminate\Database\Eloquent\Relations\BelongsTo
- ExpireBookingsCommand.php
- CreateBooking.php
- FortifyServiceProvider
- optionalDependencies
- DropdownMenuSubContent.vue
- scripts
- vite.config.ts
- HandleInertiaRequests
- TestCase
- Dialog.vue
- overrides

## God Nodes (most connected - your core abstractions)
1. `vue` - 106 edges
2. `cn()` - 90 edges
3. `reka-ui` - 73 edges
4. `Unit` - 70 edges
5. `Booking` - 41 edges
6. `@vueuse/core` - 41 edges
7. `@inertiajs/vue3` - 32 edges
8. `User` - 29 edges
9. `@lucide/vue` - 26 edges
10. `CreateBooking` - 19 edges

## Surprising Connections (you probably didn't know these)
- `attemptBooking()` --calls--> `Unit`  [EXTRACTED]
  tests/Concurrency/CreateBookingConcurrencyTest.php → app/Models/Unit.php
- `concurrencyPayload()` --references--> `Unit`  [EXTRACTED]
  tests/Concurrency/CreateBookingConcurrencyTest.php → app/Models/Unit.php
- `makeScopeTestUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/CoveringNightScopeTest.php → app/Models/Unit.php
- `makePriceCalculatorUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/PriceCalculatorTest.php → app/Models/Unit.php
- `bookingData()` --references--> `Unit`  [EXTRACTED]
  tests/Pest.php → app/Models/Unit.php

## Import Cycles
- None detected.

## Communities (139 total, 13 thin omitted)

### Community 0 - "ProfileController.php"
Cohesion: 0.20
Nodes (9): Controller, ProfileController, SecurityController, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Auth, Inertia\Inertia (+1 more)

### Community 1 - "types/index.ts"
Cohesion: 0.20
Nodes (9): className, Props, Props, Props, Props, Props, { breadcrumbs = [] }, BreadcrumbItem (+1 more)

### Community 2 - "button/index.ts"
Cohesion: 0.11
Nodes (16): passwordInput, Props, inputRef, props, showPassword, Props, Props, ButtonVariants (+8 more)

### Community 3 - "User"
Cohesion: 0.17
Nodes (7): User, Filament\Models\Contracts\FilamentUser, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Illuminate\Support\Carbon, Inertia\Testing\AssertableInertia

### Community 4 - "DialogContent.vue"
Cohesion: 0.07
Nodes (19): delegatedProps, emits, forwarded, props, delegatedProps, forwardedProps, props, props (+11 more)

### Community 5 - "What You Must Do When Invoked"
Cohesion: 0.08
Nodes (24): For /graphify add and --watch, For /graphify query, For the commit hook and native CLAUDE.md integration, For --update and --cluster-only, /graphify, Honesty Rules, Interpreter guard for subcommands, Part A - Structural extraction for code files (+16 more)

### Community 6 - "useAppearance.ts"
Cohesion: 0.23
Nodes (13): { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery(), prefersDark() (+5 more)

### Community 7 - "dropdown-menu/index.ts"
Cohesion: 0.11
Nodes (12): emits, forwarded, props, props, emits, forwarded, props, emits (+4 more)

### Community 8 - "reka-ui"
Cohesion: 0.06
Nodes (27): reka-ui, props, emits, forwarded, props, delegatedProps, emits, forwarded (+19 more)

### Community 9 - "NavigationMenu.vue"
Cohesion: 0.06
Nodes (27): navigationMenuTriggerStyle, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+19 more)

### Community 10 - "tooltip/index.ts"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 11 - "SidebarProvider.vue"
Cohesion: 0.16
Nodes (16): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+8 more)

### Community 12 - "AdminPanelProvider.php"
Cohesion: 0.13
Nodes (14): Filament\Http\Middleware\Authenticate, Filament\Http\Middleware\AuthenticateSession, Filament\Http\Middleware\DisableBladeIconComponents, Filament\Http\Middleware\DispatchServingFilamentEvent, Filament\Pages\Dashboard, Filament\Support\Colors\Color, Filament\Widgets\AccountWidget, Filament\Widgets\FilamentInfoWidget (+6 more)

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
Nodes (5): Unit, Carbon\CarbonImmutable, Illuminate\Database\Eloquent\Relations\HasMany, makeScopeTestUnit(), makePriceCalculatorUnit()

### Community 17 - "lib/utils.ts"
Cohesion: 0.05
Nodes (38): props, props, props, props, props, props, props, props (+30 more)

### Community 18 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.10
Nodes (11): PageSectionType, AmenityFactory, FaqFactory, GalleryItemFactory, PageSectionFactory, PropertyFactory, SettingFactory, TestimonialFactory (+3 more)

### Community 19 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 20 - "dependencies"
Cohesion: 0.12
Nodes (16): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, laravel-vite-plugin, @lucide/vue, motion-v (+8 more)

### Community 21 - "PageSection"
Cohesion: 0.16
Nodes (4): BlockedDate, PageSection, BlockedDateFactory, Illuminate\Database\Eloquent\Builder

### Community 22 - "@inertiajs/vue3"
Cohesion: 0.14
Nodes (8): @inertiajs/vue3, Props, mainNavItems, { locale, t }, options, { isCurrentUrl }, page, NavItem

### Community 24 - "BookingNight"
Cohesion: 0.21
Nodes (4): UnitNotAvailableException, BookingNight, Illuminate\Validation\ValidationException, self

### Community 25 - "@vueuse/core"
Cohesion: 0.07
Nodes (21): @vueuse/core, delegatedProps, props, delegatedProps, emits, forwarded, props, delegatedProps (+13 more)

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
Cohesion: 0.22
Nodes (10): HandleAppearance, SetLocale, Closure, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets, Illuminate\Http\Request (+2 more)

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
Cohesion: 0.17
Nodes (15): Amenity, Faq, GalleryItem, Testimonial, BookingFactory, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Scope, Illuminate\Database\Eloquent\Factories\HasFactory (+7 more)

### Community 35 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 36 - "global.d.ts"
Cohesion: 0.22
Nodes (9): Auth, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core, vite/client (+1 more)

### Community 37 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 38 - "Visual first design"
Cohesion: 0.22
Nodes (8): Animasi (motion-v), Arah desain, Checklist sebelum selesai, Gambar, Hero, Mobile first, Mode gelap, Visual first design

### Community 39 - "CreateBooking"
Cohesion: 0.24
Nodes (3): CreateBooking, BookingSource, BookingStatus

### Community 40 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

### Community 41 - "Xendit payments"
Cohesion: 0.25
Nodes (7): Alur, Konfigurasi, Pemasukan (laporan), Pembayaran masuk setelah booking `expired`, Test, Webhook, Xendit payments

### Community 42 - "Carbon\CarbonInterface"
Cohesion: 0.38
Nodes (3): AvailabilityQuery, Carbon\CarbonInterface, Illuminate\Database\Query\Builder

### Community 43 - "Badge.vue"
Cohesion: 0.15
Nodes (9): class-variance-authority, Props, uniqueErrors, props, props, AlertVariants, delegatedProps, props (+1 more)

### Community 44 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 45 - "Booking"
Cohesion: 0.13
Nodes (5): CancelBooking, ExpireBookings, Booking, BookingNightFactory, Illuminate\Support\Facades\DB

### Community 46 - "StayQueryRequest"
Cohesion: 0.24
Nodes (4): PriceCalculator, VillaBookingController, StayQueryRequest, Illuminate\Http\JsonResponse

### Community 47 - "NavUser.vue"
Cohesion: 0.14
Nodes (9): { isMobile, state }, page, user, props, { getInitials }, Props, showAvatar, Props (+1 more)

### Community 48 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.16
Nodes (9): PasswordUpdateRequest, ProfileDeleteRequest, TwoFactorAuthenticationRequest, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Contracts\Validation\Validator, Illuminate\Foundation\Http\FormRequest, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique (+1 more)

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
Cohesion: 0.20
Nodes (7): CreateNewUser, ResetUserPassword, PasswordValidationRules, Illuminate\Support\Facades\Validator, Illuminate\Validation\Rules\Password, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 56 - "@lucide/vue"
Cohesion: 0.08
Nodes (19): @lucide/vue, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+11 more)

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
Cohesion: 0.23
Nodes (5): PaymentProvider, PaymentStatus, PaymentType, Payment, PaymentFactory

### Community 63 - "RateRule"
Cohesion: 0.19
Nodes (4): RateDayType, RateRule, RateRuleFactory, VillaSeeder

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
Cohesion: 0.19
Nodes (4): ProfileValidationRules, ProfileUpdateRequest, Illuminate\Support\Str, Pdo\Mysql

### Community 69 - "Illuminate\Database\Seeder"
Cohesion: 0.23
Nodes (6): UserRole, AdminSeeder, DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, Illuminate\Support\Facades\Hash

### Community 70 - "Setting"
Cohesion: 0.23
Nodes (3): SettingKey, Setting, ContentSeeder

### Community 71 - "AppServiceProvider.php"
Cohesion: 0.19
Nodes (7): AppServiceProvider, Illuminate\Cache\RateLimiting\Limit, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\RateLimiter, Illuminate\Support\Facades\Route, Illuminate\Support\ServiceProvider, Laravel\Fortify\Fortify

### Community 72 - "CreateBookingConcurrencyTest.php"
Cohesion: 0.15
Nodes (14): Illuminate\Foundation\Inspiring, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule, PHPUnit\Framework\Assert, RuntimeException, attemptBooking(), concurrencyPayload() (+6 more)

### Community 77 - "VillaDataSeederTest.php"
Cohesion: 0.14
Nodes (6): UnitType, Property, UnitCalendar, UnitRoom, UnitFactory, Spatie\MediaLibrary\MediaCollections\Models\Media

### Community 78 - "app.ts"
Cohesion: 0.16
Nodes (9): vue-i18n, vue-sonner, i18n, props, { title = '', description = '' }, initializeFlashToast(), Appearance, FlashToast (+1 more)

### Community 79 - "AppHeader.vue"
Cohesion: 0.24
Nodes (9): auth, mainNavItems, page, Props, { whenCurrentUrl }, getInitial(), getInitials(), useInitials() (+1 more)

### Community 82 - "sheet/index.ts"
Cohesion: 0.11
Nodes (11): emits, forwarded, props, props, delegatedProps, props, props, props (+3 more)

### Community 107 - "SidebarMenuSkeleton.vue"
Cohesion: 0.29
Nodes (4): props, width, props, SkeletonProps

### Community 109 - "vue"
Cohesion: 0.15
Nodes (9): vue, props, props, props, props, props, props, props (+1 more)

### Community 110 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.16
Nodes (6): AddonPricingBasis, Addon, BookingAddon, AddonFactory, BookingAddonFactory, Illuminate\Database\Eloquent\Relations\BelongsTo

### Community 128 - "ExpireBookingsCommand.php"
Cohesion: 0.38
Nodes (4): ExpireBookingsCommand, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command

### Community 129 - "CreateBooking.php"
Cohesion: 0.27
Nodes (4): PriceQuote, Illuminate\Database\QueryException, Illuminate\Database\UniqueConstraintViolationException, InvalidArgumentException

### Community 130 - "FortifyServiceProvider"
Cohesion: 0.21
Nodes (4): AdminPanelProvider, FortifyServiceProvider, Filament\Panel, Filament\PanelProvider

### Community 131 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 132 - "DropdownMenuSubContent.vue"
Cohesion: 0.40
Nodes (4): delegatedProps, emits, forwarded, props

### Community 133 - "scripts"
Cohesion: 0.29
Nodes (7): scripts, build, build:ssr, check, check:fix, dev, types:check

### Community 134 - "vite.config.ts"
Cohesion: 0.29
Nodes (6): @inertiajs/vite, laravel-vite-plugin, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

### Community 137 - "Dialog.vue"
Cohesion: 0.50
Nodes (3): emits, forwarded, props

## Knowledge Gaps
- **529 isolated node(s):** `$schema`, `plugin`, `$schema`, `style`, `config` (+524 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 739 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **13 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Unit` connect `Unit` to `CreateBooking.php`, `Illuminate\Database\Eloquent\Factories\HasFactory`, `CreateBooking`, `HandleInertiaRequests`, `CreateBookingConcurrencyTest.php`, `Carbon\CarbonInterface`, `Booking`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `StayQueryRequest`, `Illuminate\Foundation\Http\FormRequest`, `VillaDataSeederTest.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `PageSection`, `BookingNight`, `RateRule`?**
  _High betweenness centrality (0.057) - this node is a cross-community bridge._
- **Why does `vue` connect `vue` to `types/index.ts`, `button/index.ts`, `DialogContent.vue`, `DropdownMenuSubContent.vue`, `useAppearance.ts`, `reka-ui`, `NavigationMenu.vue`, `SidebarProvider.vue`, `package.json`, `lib/utils.ts`, `@inertiajs/vue3`, `@vueuse/core`, `global.d.ts`, `SheetContent.vue`, `Badge.vue`, `NavUser.vue`, `@lucide/vue`, `Separator.vue`, `Layout.vue`, `AppHeader.vue`, `sheet/index.ts`, `SidebarMenuSkeleton.vue`?**
  _High betweenness centrality (0.048) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `ProfileController.php`, `Laravel\Fortify\Features`, `FortifyServiceProvider`, `Illuminate\Database\Eloquent\Factories\HasFactory`, `CreateBooking.php`, `Illuminate\Database\Seeder`, `AppServiceProvider.php`, `Illuminate\Foundation\Http\FormRequest`, `PasswordValidationRules`?**
  _High betweenness centrality (0.031) - this node is a cross-community bridge._
- **What connects `$schema`, `plugin`, `$schema` to the rest of the system?**
  _529 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `button/index.ts` be split into smaller, more focused modules?**
  _Cohesion score 0.10960960960960961 - nodes in this community are weakly interconnected._
- **Should `DialogContent.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.07407407407407407 - nodes in this community are weakly interconnected._
- **Should `What You Must Do When Invoked` be split into smaller, more focused modules?**
  _Cohesion score 0.08 - nodes in this community are weakly interconnected._