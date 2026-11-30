# Graph Report - booking-villa-laravel-inertia  (2026-11-30)

## Corpus Check
- 489 files · ~75,199 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 18, .xml 2, .css 2)

## Summary
- 2011 nodes · 4226 edges · 149 communities (94 shown, 13 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 35 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `83e57276`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProfileController.php
- ProfileValidationRules
- button/index.ts
- User
- DialogContent.vue
- What You Must Do When Invoked
- useAppearance.ts
- Filament\Tables\Table
- select/index.ts
- @vueuse/core
- TooltipContent.vue
- SidebarProvider.vue
- AdminPanelProvider.php
- design.md — Coastal Tropical Luxury
- package.json
- compilerOptions
- Booking
- vue
- Illuminate\Database\Eloquent\Factories\Factory
- aliases
- dependencies
- BookingsTable.php
- @inertiajs/vue3
- Illuminate\Database\Migrations\Migration
- Layout.vue
- reka-ui
- require
- scripts
- Collapsible.vue
- Illuminate\Http\Request
- composer.json
- require-dev
- Booking engine
- Laravel\Fortify\Features
- Illuminate\Database\Eloquent\Builder
- devDependencies
- Setting
- graphify reference: extra exports and benchmark
- Visual first design
- Carbon\CarbonInterface
- SheetContent.vue
- Xendit payments
- BlockedDate
- Unit
- config
- Illuminate\Database\Eloquent\Relations\BelongsTo
- StayQueryRequest
- global.d.ts
- PasswordValidationRules
- Dua bahasa (id / en)
- Filament admin
- graphify reference: query, path, explain
- Sinkronisasi iCal
- Inertia + Vue frontend (sisi publik)
- CMS section halaman
- Filament\Schemas\Schema
- @lucide/vue
- Filament\Resources\Pages\EditRecord
- psr-4
- laravel
- logging.php
- Domain model villa
- Illuminate\Database\Eloquent\Factories\HasFactory
- RateDayType
- types/index.ts
- graphify reference: add a URL and watch a folder
- graphify reference: commit hook and native CLAUDE.md integration
- graphify reference: incremental update and cluster-only
- PageSection
- UserRole
- SettingResource
- FortifyServiceProvider
- NavUser.vue
- opencode.json
- graphify.js
- graphify reference: GitHub clone and cross-repo merge
- graphify reference: transcribe video and audio
- Filament\Resources\Pages\ListRecords
- DashboardPeriod
- AddonResource
- extraction-spec.md
- create-booking.md
- Sidebar.vue
- BookingResource
- Illuminate\Support\Facades\Schema
- BackedEnum
- ManageContent.php
- VillaDataSeederTest.php
- AdminAccessTest.php
- Illuminate\Database\Schema\Blueprint
- Payment
- Filament\Resources\Pages\CreateRecord
- SidebarMenuSkeleton.vue
- Carbon\CarbonImmutable
- RateRuleResource
- optionalDependencies
- FortifyServiceProvider.php
- scripts
- Dashboard.vue
- Badge.vue
- Illuminate\Support\Facades\DB
- UserFactory
- vite.config.ts
- BlockedDateResource
- overrides
- CarbonImmutable
- Illuminate\Database\Eloquent\Model

## God Nodes (most connected - your core abstractions)
1. `vue` - 107 edges
2. `Unit` - 96 edges
3. `cn()` - 90 edges
4. `reka-ui` - 73 edges
5. `User` - 69 edges
6. `Booking` - 67 edges
7. `DashboardPeriod` - 42 edges
8. `@vueuse/core` - 41 edges
9. `@inertiajs/vue3` - 32 edges
10. `PageSection` - 30 edges

## Surprising Connections (you probably didn't know these)
- `DemoBookingSeeder` --references--> `CreateBooking`  [EXTRACTED]
  database/seeders/DemoBookingSeeder.php → app/Actions/CreateBooking.php
- `inertiaAssetVersion()` --calls--> `HandleInertiaRequests`  [EXTRACTED]
  tests/Feature/AdminAccessTest.php → app/Http/Middleware/HandleInertiaRequests.php
- `attemptBooking()` --calls--> `Unit`  [EXTRACTED]
  tests/Concurrency/CreateBookingConcurrencyTest.php → app/Models/Unit.php
- `concurrencyPayload()` --references--> `Unit`  [EXTRACTED]
  tests/Concurrency/CreateBookingConcurrencyTest.php → app/Models/Unit.php
- `makeScopeTestUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/CoveringNightScopeTest.php → app/Models/Unit.php

## Import Cycles
- None detected.

## Communities (149 total, 13 thin omitted)

### Community 0 - "ProfileController.php"
Cohesion: 0.18
Nodes (10): Controller, ProfileController, SecurityController, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Auth, Illuminate\Validation\Rules\Password (+2 more)

### Community 1 - "ProfileValidationRules"
Cohesion: 0.25
Nodes (5): CreateNewUser, ProfileValidationRules, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique, Laravel\Fortify\Contracts\CreatesNewUsers

### Community 2 - "button/index.ts"
Cohesion: 0.16
Nodes (11): passwordInput, Props, inputRef, props, showPassword, Props, inputEmail, props (+3 more)

### Community 3 - "User"
Cohesion: 0.10
Nodes (8): User, BookingPolicy, UnitPolicy, Filament\Models\Contracts\FilamentUser, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Inertia\Testing\AssertableInertia

### Community 4 - "DialogContent.vue"
Cohesion: 0.06
Nodes (23): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+15 more)

### Community 5 - "What You Must Do When Invoked"
Cohesion: 0.08
Nodes (24): For /graphify add and --watch, For /graphify query, For the commit hook and native CLAUDE.md integration, For --update and --cluster-only, /graphify, Honesty Rules, Interpreter guard for subcommands, Part A - Structural extraction for code files (+16 more)

### Community 6 - "useAppearance.ts"
Cohesion: 0.12
Nodes (20): vue-sonner, i18n, { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme() (+12 more)

### Community 7 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (24): AddonsTable, AmenitiesTable, BlockedDatesTable, FaqsTable, GalleryItemsTable, PageSectionsTable, PropertiesTable, RateRulesTable (+16 more)

### Community 8 - "select/index.ts"
Cohesion: 0.07
Nodes (19): emits, forwarded, props, delegatedProps, emits, forwarded, props, props (+11 more)

### Community 9 - "@vueuse/core"
Cohesion: 0.05
Nodes (33): @vueuse/core, emits, modelValue, props, delegatedProps, props, navigationMenuTriggerStyle, delegatedProps (+25 more)

### Community 10 - "TooltipContent.vue"
Cohesion: 0.14
Nodes (9): emits, forwarded, props, delegatedProps, emits, forwarded, props, props (+1 more)

### Community 11 - "SidebarProvider.vue"
Cohesion: 0.11
Nodes (19): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+11 more)

### Community 12 - "AdminPanelProvider.php"
Cohesion: 0.10
Nodes (18): AdminPanelProvider, Filament\Auth\Http\Responses\Contracts\LogoutResponse, Filament\Http\Middleware\Authenticate, Filament\Http\Middleware\AuthenticateSession, Filament\Http\Middleware\DisableBladeIconComponents, Filament\Http\Middleware\DispatchServingFilamentEvent, Filament\Navigation\NavigationGroup, Filament\Navigation\NavigationItem (+10 more)

### Community 13 - "design.md — Coastal Tropical Luxury"
Cohesion: 0.10
Nodes (20): 10. Implementasi Tailwind v4, 11. Panel admin (Filament), 12. Jangan, 1. Karakter, 2. Warna, 3. Tipografi, 4. Bentuk dan ruang, 5. Komponen (+12 more)

### Community 14 - "package.json"
Cohesion: 0.10
Nodes (20): private, $schema, type, clsx, concurrently, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc (+12 more)

### Community 15 - "compilerOptions"
Cohesion: 0.10
Nodes (20): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+12 more)

### Community 16 - "Booking"
Cohesion: 0.11
Nodes (7): CancelBooking, BookingStatus, Booking, BookingNight, BookingFactory, BookingNightFactory, Illuminate\Database\Eloquent\SoftDeletes

### Community 17 - "vue"
Cohesion: 0.05
Nodes (47): vue, props, props, props, props, props, props, props (+39 more)

### Community 18 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.10
Nodes (10): AddonFactory, AmenityFactory, BlockedDateFactory, FaqFactory, GalleryItemFactory, PageSectionFactory, PropertyFactory, TestimonialFactory (+2 more)

### Community 19 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 20 - "dependencies"
Cohesion: 0.12
Nodes (16): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, laravel-vite-plugin, @lucide/vue, motion-v (+8 more)

### Community 21 - "BookingsTable.php"
Cohesion: 0.13
Nodes (9): CreateBooking, BookingSource, self, UnitNotAvailableException, PriceQuote, Filament\Forms\Components\CheckboxList, Filament\Tables\Filters\Filter, Illuminate\Validation\ValidationException (+1 more)

### Community 22 - "@inertiajs/vue3"
Cohesion: 0.12
Nodes (14): @inertiajs/vue3, vue-i18n, auth, mainNavItems, page, Props, { whenCurrentUrl }, Props (+6 more)

### Community 24 - "Layout.vue"
Cohesion: 0.21
Nodes (11): Props, currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl(), isCurrentUrl(), whenCurrentUrl(), UseCurrentUrlReturn (+3 more)

### Community 25 - "reka-ui"
Cohesion: 0.05
Nodes (36): reka-ui, props, delegatedProps, props, props, emits, forwarded, props (+28 more)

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
Cohesion: 0.14
Nodes (11): HandleAppearance, SetLocale, Closure, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets, Illuminate\Http\Request (+3 more)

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
Cohesion: 0.15
Nodes (8): Illuminate\Auth\Events\Verified, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Foundation\Testing\TestCase, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\Notification, Laravel\Fortify\Features, TestCase

### Community 34 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.12
Nodes (5): RateRule, RateRuleFactory, Illuminate\Database\Eloquent\Builder, Illuminate\Support\Carbon, Throwable

### Community 35 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 36 - "Setting"
Cohesion: 0.14
Nodes (5): SettingKey, Faq, Setting, SettingFactory, ContentSeeder

### Community 37 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 38 - "Visual first design"
Cohesion: 0.22
Nodes (8): Animasi (motion-v), Arah desain, Checklist sebelum selesai, Gambar, Hero, Mobile first, Mode gelap, Visual first design

### Community 39 - "Carbon\CarbonInterface"
Cohesion: 0.27
Nodes (3): AvailabilityQuery, Carbon\CarbonInterface, Illuminate\Database\Query\Builder

### Community 40 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

### Community 41 - "Xendit payments"
Cohesion: 0.25
Nodes (7): Alur, Konfigurasi, Pemasukan (laporan), Pembayaran masuk setelah booking `expired`, Test, Webhook, Xendit payments

### Community 43 - "Unit"
Cohesion: 0.17
Nodes (4): Unit, Illuminate\Database\Eloquent\Relations\HasMany, makeScopeTestUnit(), makePriceCalculatorUnit()

### Community 44 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 45 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.14
Nodes (4): AddonPricingBasis, BookingAddon, BookingAddonFactory, Illuminate\Database\Eloquent\Relations\BelongsTo

### Community 46 - "StayQueryRequest"
Cohesion: 0.19
Nodes (5): PriceCalculator, VillaBookingController, StayQueryRequest, Illuminate\Contracts\Validation\Validator, Illuminate\Http\JsonResponse

### Community 47 - "global.d.ts"
Cohesion: 0.20
Nodes (10): Auth, User, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core (+2 more)

### Community 48 - "PasswordValidationRules"
Cohesion: 0.16
Nodes (8): PasswordValidationRules, PasswordUpdateRequest, ProfileDeleteRequest, ProfileUpdateRequest, TwoFactorAuthenticationRequest, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Foundation\Http\FormRequest, Laravel\Fortify\InteractsWithTwoFactorState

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

### Community 55 - "Filament\Schemas\Schema"
Cohesion: 0.06
Nodes (27): Dashboard, UnitEnum, AddonForm, AmenityForm, BlockedDateForm, BookingForm, FaqForm, GalleryItemForm (+19 more)

### Community 56 - "@lucide/vue"
Cohesion: 0.07
Nodes (20): @lucide/vue, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+12 more)

### Community 57 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.08
Nodes (16): EditAddon, EditAmenity, EditBlockedDate, EditBooking, EditFaq, EditGalleryItem, EditProperty, EditRateRule (+8 more)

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

### Community 62 - "Illuminate\Database\Eloquent\Factories\HasFactory"
Cohesion: 0.13
Nodes (15): UnitType, Addon, Amenity, GalleryItem, Property, UnitRoom, UnitFactory, Illuminate\Database\Eloquent\Attributes\Fillable (+7 more)

### Community 64 - "types/index.ts"
Cohesion: 0.19
Nodes (9): className, Props, Props, Props, Props, Props, { breadcrumbs = [] }, BreadcrumbItem (+1 more)

### Community 65 - "graphify reference: add a URL and watch a folder"
Cohesion: 0.50
Nodes (3): For /graphify add, For --watch, graphify reference: add a URL and watch a folder

### Community 66 - "graphify reference: commit hook and native CLAUDE.md integration"
Cohesion: 0.50
Nodes (3): For git commit hook, For native CLAUDE.md integration, graphify reference: commit hook and native CLAUDE.md integration

### Community 67 - "graphify reference: incremental update and cluster-only"
Cohesion: 0.50
Nodes (3): For --cluster-only, For --update (incremental re-extraction), graphify reference: incremental update and cluster-only

### Community 68 - "PageSection"
Cohesion: 0.11
Nodes (9): DashboardController, PageSection, Testimonial, PageSectionCache, DatabaseSeeder, PageSectionSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder (+1 more)

### Community 69 - "UserRole"
Cohesion: 0.17
Nodes (11): UserRole, RecentPayments, RevenueOverview, UpcomingBookings, Filament\Facades\Filament, Filament\Widgets\ChartWidget, Filament\Widgets\Concerns\InteractsWithPageFilters, Filament\Widgets\StatsOverviewWidget (+3 more)

### Community 70 - "SettingResource"
Cohesion: 0.14
Nodes (6): CreateSetting, EditSetting, ListSettings, SettingForm, UnitEnum, SettingResource

### Community 71 - "FortifyServiceProvider"
Cohesion: 0.23
Nodes (3): AppServiceProvider, FortifyServiceProvider, Illuminate\Support\ServiceProvider

### Community 72 - "NavUser.vue"
Cohesion: 0.16
Nodes (11): { isMobile, state }, page, user, { getInitials }, Props, showAvatar, Props, getInitial() (+3 more)

### Community 77 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.08
Nodes (13): ListAddons, ListAmenities, ListBlockedDates, ListBookings, ListFaqs, ListGalleryItems, ListPageSections, ListProperties (+5 more)

### Community 78 - "DashboardPeriod"
Cohesion: 0.10
Nodes (5): BookingOperations, BookingOperationsReport, DashboardPeriod, self, RevenueReport

### Community 79 - "AddonResource"
Cohesion: 0.25
Nodes (3): AddonResource, UnitEnum, CreateAddon

### Community 82 - "Sidebar.vue"
Cohesion: 0.09
Nodes (15): emits, forwarded, props, props, delegatedProps, props, props, props (+7 more)

### Community 83 - "BookingResource"
Cohesion: 0.20
Nodes (3): BookingResource, UnitEnum, BookingsTable

### Community 107 - "BackedEnum"
Cohesion: 0.11
Nodes (10): FaqResource, UnitEnum, GalleryItemResource, UnitEnum, UnitEnum, TestimonialResource, BackedEnum, Filament\Resources\Resource (+2 more)

### Community 108 - "ManageContent.php"
Cohesion: 0.06
Nodes (15): PageSectionType, ManageContent, CreatePageSection, EditPageSection, PageSectionResource, UnitEnum, PageSectionForm, SectionRegistry (+7 more)

### Community 110 - "AdminAccessTest.php"
Cohesion: 0.11
Nodes (6): RevenueBySource, RevenueByUnit, RevenueChart, HandleInertiaRequests, Inertia\Middleware, inertiaAssetVersion()

### Community 122 - "Payment"
Cohesion: 0.16
Nodes (9): ExpireBookings, ClearDemoBookingData, ExpireBookingsCommand, Payment, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command, Illuminate\Database\QueryException (+1 more)

### Community 124 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.09
Nodes (12): AmenityResource, UnitEnum, CreateAmenity, CreateBooking, CreateFaq, CreateGalleryItem, CreateProperty, UnitEnum (+4 more)

### Community 128 - "SidebarMenuSkeleton.vue"
Cohesion: 0.29
Nodes (4): props, width, props, SkeletonProps

### Community 129 - "Carbon\CarbonImmutable"
Cohesion: 0.18
Nodes (6): PaymentProvider, PaymentStatus, PaymentType, Carbon\CarbonImmutable, PaymentFactory, DemoBookingSeeder

### Community 130 - "RateRuleResource"
Cohesion: 0.17
Nodes (4): CreateRateRule, UnitEnum, RateRuleResource, RateRuleForm

### Community 131 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 132 - "FortifyServiceProvider.php"
Cohesion: 0.13
Nodes (9): ResetUserPassword, Illuminate\Cache\RateLimiting\Limit, Illuminate\Support\Facades\RateLimiter, Illuminate\Support\Facades\Validator, Illuminate\Support\Str, Laravel\Fortify\Contracts\LoginResponse, Laravel\Fortify\Contracts\ResetsUserPasswords, Laravel\Fortify\Fortify (+1 more)

### Community 133 - "scripts"
Cohesion: 0.29
Nodes (7): scripts, build, build:ssr, check, check:fix, dev, types:check

### Community 136 - "Dashboard.vue"
Cohesion: 0.13
Nodes (18): altFor(), featured, hero, heroAlt, heroCta, heroEyebrow, heroImage, heroSubtitle (+10 more)

### Community 137 - "Badge.vue"
Cohesion: 0.15
Nodes (9): class-variance-authority, Props, uniqueErrors, props, props, AlertVariants, delegatedProps, props (+1 more)

### Community 138 - "Illuminate\Support\Facades\DB"
Cohesion: 0.13
Nodes (16): Illuminate\Database\Eloquent\Casts\Json, Illuminate\Foundation\Inspiring, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\DB, Illuminate\Support\Facades\Schedule, PHPUnit\Framework\Assert, RuntimeException (+8 more)

### Community 141 - "UserFactory"
Cohesion: 0.23
Nodes (4): UserFactory, AdminSeeder, Illuminate\Support\Facades\Hash, static

### Community 146 - "vite.config.ts"
Cohesion: 0.29
Nodes (6): @inertiajs/vite, laravel-vite-plugin, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

### Community 147 - "BlockedDateResource"
Cohesion: 0.25
Nodes (3): BlockedDateResource, UnitEnum, CreateBlockedDate

### Community 154 - "CarbonImmutable"
Cohesion: 0.25
Nodes (4): Attribute, Attribute, CarbonImmutable, Illuminate\Database\Eloquent\Casts\Attribute

### Community 155 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.26
Nodes (6): ContentCacheObserver, Filament\Support\Facades\FilamentTimezone, Illuminate\Database\Eloquent\Model, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\Gate, Illuminate\Support\Facades\Route

## Knowledge Gaps
- **540 isolated node(s):** `$schema`, `plugin`, `$schema`, `style`, `config` (+535 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 870 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **13 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Unit` connect `Unit` to `Carbon\CarbonImmutable`, `User`, `Illuminate\Support\Facades\DB`, `Booking`, `Illuminate\Database\Eloquent\Factories\Factory`, `BookingsTable.php`, `CarbonImmutable`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Http\Request`, `Illuminate\Database\Eloquent\Builder`, `Carbon\CarbonInterface`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `StayQueryRequest`, `Illuminate\Database\Eloquent\Factories\HasFactory`, `RateDayType`, `PageSection`, `UserRole`, `DashboardPeriod`, `BookingResource`, `BackedEnum`, `VillaDataSeederTest.php`, `Payment`?**
  _High betweenness centrality (0.055) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `ProfileController.php`, `ProfileValidationRules`, `Laravel\Fortify\Features`, `FortifyServiceProvider.php`, `UserRole`, `PageSection`, `BlockedDate`, `ManageContent.php`, `AdminPanelProvider.php`, `UserFactory`, `AdminAccessTest.php`, `BookingsTable.php`, `Payment`, `Illuminate\Database\Eloquent\Model`, `Illuminate\Database\Eloquent\Factories\HasFactory`?**
  _High betweenness centrality (0.042) - this node is a cross-community bridge._
- **Why does `vue` connect `vue` to `SidebarMenuSkeleton.vue`, `button/index.ts`, `DialogContent.vue`, `useAppearance.ts`, `select/index.ts`, `Badge.vue`, `@vueuse/core`, `SidebarProvider.vue`, `TooltipContent.vue`, `Dashboard.vue`, `package.json`, `@inertiajs/vue3`, `Layout.vue`, `reka-ui`, `SheetContent.vue`, `global.d.ts`, `@lucide/vue`, `types/index.ts`, `NavUser.vue`, `Sidebar.vue`?**
  _High betweenness centrality (0.036) - this node is a cross-community bridge._
- **What connects `$schema`, `plugin`, `$schema` to the rest of the system?**
  _540 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.0962566844919786 - nodes in this community are weakly interconnected._
- **Should `DialogContent.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.06060606060606061 - nodes in this community are weakly interconnected._
- **Should `What You Must Do When Invoked` be split into smaller, more focused modules?**
  _Cohesion score 0.08 - nodes in this community are weakly interconnected._