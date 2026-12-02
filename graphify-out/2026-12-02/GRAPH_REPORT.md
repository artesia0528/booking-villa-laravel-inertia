# Graph Report - booking-villa-laravel-inertia  (2026-12-01)

## Corpus Check
- 513 files · ~77,901 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 18, .xml 2, .css 2)

## Summary
- 2104 nodes · 4451 edges · 158 communities (101 shown, 14 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 34 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `43e39b52`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProfileController.php
- ProfileValidationRules
- button/index.ts
- User
- DialogContent.vue
- What You Must Do When Invoked
- app.ts
- Filament\Tables\Table
- select/index.ts
- @vueuse/core
- SidebarMenuButton.vue
- SidebarProvider.vue
- AdminPanelProvider.php
- design.md — Coastal Tropical Luxury
- package.json
- compilerOptions
- Illuminate\Database\Eloquent\Factories\Factory
- lib/utils.ts
- UnitRoomsRelationManager.php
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
- bootstrap/app.php
- composer.json
- require-dev
- Booking engine
- Laravel\Fortify\Features
- PageSection
- devDependencies
- Setting
- graphify reference: extra exports and benchmark
- Visual first design
- FaqResource
- NavUser.vue
- Xendit payments
- GalleryItemResource
- Addon
- config
- Illuminate\Database\Eloquent\Relations\BelongsTo
- StayQueryRequest
- global.d.ts
- Illuminate\Foundation\Http\FormRequest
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
- Unit
- RateRule
- types/index.ts
- graphify reference: add a URL and watch a folder
- graphify reference: commit hook and native CLAUDE.md integration
- graphify reference: incremental update and cluster-only
- Illuminate\Database\Seeder
- RecentPayments.php
- SettingResource
- FortifyServiceProvider.php
- Welcome.vue
- opencode.json
- graphify.js
- graphify reference: GitHub clone and cross-repo merge
- graphify reference: transcribe video and audio
- Filament\Resources\Pages\ListRecords
- DashboardPeriod
- PublicImageData
- extraction-spec.md
- create-booking.md
- SheetContent.vue
- Dashboard
- BackedEnum
- PageSectionResource
- PublicSeoTest.php
- UpcomingBookings.php
- Illuminate\Database\Schema\Blueprint
- ExpireBookings
- Filament\Resources\Pages\CreateRecord
- Illuminate\Support\Str
- ManageContent.php
- Booking
- RateRuleResource
- optionalDependencies
- PasswordValidationRules
- Illuminate\Http\Request
- PageSectionType
- Alert.vue
- AmenityResource
- RevenueBySource
- CreateBookingConcurrencyTest.php
- ContentCacheObserver
- UnitsTable.php
- UserRole
- vue
- TestimonialResource
- BlockedDateResource
- scripts
- Illuminate\Support\Facades\Schema
- console.php
- User.php
- Input.vue
- overrides

## God Nodes (most connected - your core abstractions)
1. `vue` - 110 edges
2. `Unit` - 98 edges
3. `cn()` - 90 edges
4. `reka-ui` - 73 edges
5. `User` - 70 edges
6. `Booking` - 67 edges
7. `DashboardPeriod` - 42 edges
8. `@vueuse/core` - 41 edges
9. `@inertiajs/vue3` - 35 edges
10. `PageSection` - 30 edges

## Surprising Connections (you probably didn't know these)
- `makeScopeTestUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/CoveringNightScopeTest.php → app/Models/Unit.php
- `makePriceCalculatorUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/PriceCalculatorTest.php → app/Models/Unit.php
- `DemoBookingSeeder` --references--> `CreateBooking`  [EXTRACTED]
  database/seeders/DemoBookingSeeder.php → app/Actions/CreateBooking.php
- `inertiaAssetVersion()` --calls--> `HandleInertiaRequests`  [EXTRACTED]
  tests/Feature/AdminAccessTest.php → app/Http/Middleware/HandleInertiaRequests.php
- `attemptBooking()` --calls--> `Unit`  [EXTRACTED]
  tests/Concurrency/CreateBookingConcurrencyTest.php → app/Models/Unit.php

## Import Cycles
- None detected.

## Communities (158 total, 14 thin omitted)

### Community 0 - "ProfileController.php"
Cohesion: 0.12
Nodes (14): Controller, DashboardController, HomeController, ProfileController, SecurityController, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Http\RedirectResponse (+6 more)

### Community 2 - "button/index.ts"
Cohesion: 0.16
Nodes (11): passwordInput, Props, inputRef, props, showPassword, Props, inputEmail, props (+3 more)

### Community 3 - "User"
Cohesion: 0.10
Nodes (4): User, BlockedDatePolicy, BookingPolicy, UnitPolicy

### Community 4 - "DialogContent.vue"
Cohesion: 0.06
Nodes (23): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+15 more)

### Community 5 - "What You Must Do When Invoked"
Cohesion: 0.08
Nodes (24): For /graphify add and --watch, For /graphify query, For the commit hook and native CLAUDE.md integration, For --update and --cluster-only, /graphify, Honesty Rules, Interpreter guard for subcommands, Part A - Structural extraction for code files (+16 more)

### Community 6 - "app.ts"
Cohesion: 0.11
Nodes (21): vue-sonner, i18n, initialLocale, { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange() (+13 more)

### Community 7 - "Filament\Tables\Table"
Cohesion: 0.11
Nodes (13): AddonsTable, AmenitiesTable, BlockedDatesTable, FaqsTable, GalleryItemsTable, PropertiesTable, SettingsTable, TestimonialsTable (+5 more)

### Community 8 - "select/index.ts"
Cohesion: 0.07
Nodes (19): emits, forwarded, props, delegatedProps, emits, forwarded, props, props (+11 more)

### Community 9 - "@vueuse/core"
Cohesion: 0.05
Nodes (34): class-variance-authority, @vueuse/core, delegatedProps, props, BadgeVariants, delegatedProps, props, navigationMenuTriggerStyle (+26 more)

### Community 10 - "SidebarMenuButton.vue"
Cohesion: 0.10
Nodes (15): SidebarMenuButtonVariants, delegatedProps, { isMobile, state }, props, props, SidebarMenuButtonProps, emits, forwarded (+7 more)

### Community 11 - "SidebarProvider.vue"
Cohesion: 0.13
Nodes (18): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+10 more)

### Community 12 - "AdminPanelProvider.php"
Cohesion: 0.10
Nodes (18): AdminPanelProvider, Filament\Auth\Http\Responses\Contracts\LogoutResponse, Filament\Http\Middleware\Authenticate, Filament\Http\Middleware\AuthenticateSession, Filament\Http\Middleware\DisableBladeIconComponents, Filament\Http\Middleware\DispatchServingFilamentEvent, Filament\Navigation\NavigationGroup, Filament\Navigation\NavigationItem (+10 more)

### Community 13 - "design.md — Coastal Tropical Luxury"
Cohesion: 0.10
Nodes (20): 10. Implementasi Tailwind v4, 11. Panel admin (Filament), 12. Jangan, 1. Karakter, 2. Warna, 3. Tipografi, 4. Bentuk dan ruang, 5. Komponen (+12 more)

### Community 14 - "package.json"
Cohesion: 0.09
Nodes (25): private, $schema, type, clsx, concurrently, @inertiajs/vite, @laravel/multiplex, laravel-vite-plugin (+17 more)

### Community 15 - "compilerOptions"
Cohesion: 0.10
Nodes (20): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+12 more)

### Community 16 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.08
Nodes (11): AmenityFactory, BlockedDateFactory, BookingNightFactory, FaqFactory, GalleryItemFactory, PageSectionFactory, PropertyFactory, TestimonialFactory (+3 more)

### Community 17 - "lib/utils.ts"
Cohesion: 0.06
Nodes (33): Props, props, delegatedProps, props, props, SidebarProps, { isMobile, state, openMobile, setOpenMobile }, props (+25 more)

### Community 18 - "UnitRoomsRelationManager.php"
Cohesion: 0.19
Nodes (6): RateRuleForm, RateRulesTable, RateRulesRelationManager, UnitRoomsRelationManager, Filament\Actions\BulkActionGroup, Filament\Resources\RelationManagers\RelationManager

### Community 19 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 20 - "dependencies"
Cohesion: 0.12
Nodes (16): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, laravel-vite-plugin, @lucide/vue, motion-v (+8 more)

### Community 21 - "BookingsTable.php"
Cohesion: 0.09
Nodes (15): AvailabilityQuery, CreateBooking, PriceCalculator, BookingSource, BookingStatus, self, UnitNotAvailableException, PriceQuote (+7 more)

### Community 22 - "@inertiajs/vue3"
Cohesion: 0.13
Nodes (12): @inertiajs/vue3, vue-i18n, auth, mainNavItems, page, Props, { whenCurrentUrl }, Props (+4 more)

### Community 24 - "Layout.vue"
Cohesion: 0.26
Nodes (10): currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl(), isCurrentUrl(), whenCurrentUrl(), UseCurrentUrlReturn, { isCurrentOrParentUrl } (+2 more)

### Community 25 - "reka-ui"
Cohesion: 0.05
Nodes (36): reka-ui, props, delegatedProps, props, props, emits, forwarded, props (+28 more)

### Community 26 - "require"
Cohesion: 0.13
Nodes (15): require, filament/filament, filament/spatie-laravel-media-library-plugin, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker (+7 more)

### Community 27 - "scripts"
Cohesion: 0.15
Nodes (13): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+5 more)

### Community 28 - "Collapsible.vue"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 29 - "bootstrap/app.php"
Cohesion: 0.13
Nodes (11): HandleAppearance, SetLocale, Closure, Illuminate\Auth\Events\Verified, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets (+3 more)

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
Cohesion: 0.12
Nodes (7): Illuminate\Auth\Notifications\ResetPassword, Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Foundation\Testing\TestCase, Illuminate\Support\Facades\Notification, Inertia\Testing\AssertableInertia, Laravel\Fortify\Features, TestCase

### Community 34 - "PageSection"
Cohesion: 0.16
Nodes (5): PublicHomeData, PublicPageSectionResource, PageSection, MarkdownContent, PageSectionCache

### Community 35 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 36 - "Setting"
Cohesion: 0.16
Nodes (4): SettingKey, Setting, SettingFactory, ContentSeeder

### Community 37 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 38 - "Visual first design"
Cohesion: 0.22
Nodes (8): Animasi (motion-v), Arah desain, Checklist sebelum selesai, Gambar, Hero, Mobile first, Mode gelap, Visual first design

### Community 39 - "FaqResource"
Cohesion: 0.25
Nodes (3): FaqResource, UnitEnum, CreateFaq

### Community 40 - "NavUser.vue"
Cohesion: 0.16
Nodes (11): { isMobile, state }, page, user, { getInitials }, Props, showAvatar, Props, getInitial() (+3 more)

### Community 41 - "Xendit payments"
Cohesion: 0.25
Nodes (7): Alur, Konfigurasi, Pemasukan (laporan), Pembayaran masuk setelah booking `expired`, Test, Webhook, Xendit payments

### Community 42 - "GalleryItemResource"
Cohesion: 0.25
Nodes (3): GalleryItemResource, UnitEnum, CreateGalleryItem

### Community 43 - "Addon"
Cohesion: 0.19
Nodes (5): AddonPricingBasis, Addon, AddonFactory, BookingAddonFactory, makePriceCalculatorUnit()

### Community 44 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 45 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.10
Nodes (5): BookingAddon, BookingNight, Illuminate\Database\Eloquent\Relations\BelongsTo, Illuminate\Database\QueryException, Illuminate\Database\UniqueConstraintViolationException

### Community 46 - "StayQueryRequest"
Cohesion: 0.27
Nodes (3): VillaBookingController, StayQueryRequest, Illuminate\Http\JsonResponse

### Community 47 - "global.d.ts"
Cohesion: 0.19
Nodes (11): Auth, User, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core (+3 more)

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

### Community 55 - "Filament\Schemas\Schema"
Cohesion: 0.08
Nodes (21): AddonForm, BookingForm, FaqForm, GalleryItemForm, PropertyForm, TestimonialForm, UnitForm, MediaAltFields (+13 more)

### Community 56 - "@lucide/vue"
Cohesion: 0.07
Nodes (20): @lucide/vue, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+12 more)

### Community 57 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.09
Nodes (14): EditAddon, EditAmenity, EditBlockedDate, EditBooking, EditFaq, EditGalleryItem, EditProperty, EditRateRule (+6 more)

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

### Community 62 - "Unit"
Cohesion: 0.08
Nodes (23): UnitType, Amenity, Faq, GalleryItem, Property, Testimonial, Unit, UnitCalendar (+15 more)

### Community 63 - "RateRule"
Cohesion: 0.16
Nodes (5): RateDayType, RateRule, RateRuleFactory, VillaSeeder, makeScopeTestUnit()

### Community 64 - "types/index.ts"
Cohesion: 0.15
Nodes (12): className, Props, Props, mainNavItems, Props, { isCurrentUrl }, Props, Props (+4 more)

### Community 65 - "graphify reference: add a URL and watch a folder"
Cohesion: 0.50
Nodes (3): For /graphify add, For --watch, graphify reference: add a URL and watch a folder

### Community 66 - "graphify reference: commit hook and native CLAUDE.md integration"
Cohesion: 0.50
Nodes (3): For git commit hook, For native CLAUDE.md integration, graphify reference: commit hook and native CLAUDE.md integration

### Community 67 - "graphify reference: incremental update and cluster-only"
Cohesion: 0.50
Nodes (3): For --cluster-only, For --update (incremental re-extraction), graphify reference: incremental update and cluster-only

### Community 68 - "Illuminate\Database\Seeder"
Cohesion: 0.21
Nodes (5): ContentCache, DatabaseSeeder, PageSectionSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder

### Community 69 - "RecentPayments.php"
Cohesion: 0.14
Nodes (9): BookingOperations, RevenueByUnit, RevenueOverview, Filament\Facades\Filament, Filament\Widgets\ChartWidget, Filament\Widgets\Concerns\InteractsWithPageFilters, Filament\Widgets\StatsOverviewWidget, Filament\Widgets\StatsOverviewWidget\Stat (+1 more)

### Community 70 - "SettingResource"
Cohesion: 0.14
Nodes (6): CreateSetting, EditSetting, ListSettings, SettingForm, UnitEnum, SettingResource

### Community 71 - "FortifyServiceProvider.php"
Cohesion: 0.15
Nodes (7): AppServiceProvider, FortifyServiceProvider, Illuminate\Cache\RateLimiting\Limit, Illuminate\Support\Facades\RateLimiter, Illuminate\Support\ServiceProvider, Laravel\Fortify\Contracts\LoginResponse, Laravel\Fortify\Fortify

### Community 72 - "Welcome.vue"
Cohesion: 0.06
Nodes (39): motion-v, description, image, locale, page, props, site, title (+31 more)

### Community 77 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.10
Nodes (12): ListAddons, ListAmenities, ListBlockedDates, ListFaqs, ListGalleryItems, ListPageSections, ListProperties, ListRateRules (+4 more)

### Community 78 - "DashboardPeriod"
Cohesion: 0.09
Nodes (6): RevenueChart, BookingOperationsReport, DashboardPeriod, self, RevenueReport, CarbonImmutable

### Community 79 - "PublicImageData"
Cohesion: 0.18
Nodes (8): PublicSettingsResource, PublicSiteResource, PublicTestimonialResource, PublicUnitResource, PublicImageData, PublicTranslation, Illuminate\Database\Eloquent\Collection, Illuminate\Http\Resources\Json\JsonResource

### Community 82 - "SheetContent.vue"
Cohesion: 0.08
Nodes (17): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+9 more)

### Community 83 - "Dashboard"
Cohesion: 0.25
Nodes (4): Dashboard, UnitEnum, Filament\Pages\Dashboard, Filament\Pages\Dashboard\Concerns\HasFiltersForm

### Community 107 - "BackedEnum"
Cohesion: 0.11
Nodes (10): BookingResource, UnitEnum, ListBookings, BookingsTable, UnitEnum, UnitResource, BackedEnum, Filament\Resources\Resource (+2 more)

### Community 108 - "PageSectionResource"
Cohesion: 0.11
Nodes (7): CreatePageSection, EditPageSection, PageSectionResource, UnitEnum, PageSectionForm, Filament\Actions\Action, Filament\Notifications\Notification

### Community 109 - "PublicSeoTest.php"
Cohesion: 0.16
Nodes (10): Illuminate\Support\Facades\Http, Illuminate\Support\Facades\Storage, Illuminate\Support\Facades\Vite, Inertia\Ssr\BundleDetector, Inertia\Ssr\SsrErrorType, Inertia\Ssr\SsrRenderFailed, Mockery\MockInterface, Spatie\MediaLibrary\MediaCollections\Models\Media (+2 more)

### Community 110 - "UpcomingBookings.php"
Cohesion: 0.29
Nodes (3): RecentPayments, UpcomingBookings, Filament\Widgets\TableWidget

### Community 122 - "ExpireBookings"
Cohesion: 0.22
Nodes (6): ExpireBookings, ClearDemoBookingData, ExpireBookingsCommand, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command

### Community 124 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.10
Nodes (10): AddonResource, UnitEnum, CreateAddon, CreateAmenity, CreateBooking, CreateProperty, UnitEnum, PropertyResource (+2 more)

### Community 125 - "Illuminate\Support\Str"
Cohesion: 0.25
Nodes (3): Illuminate\Support\Facades\Cache, Illuminate\Support\Str, Pdo\Mysql

### Community 128 - "ManageContent.php"
Cohesion: 0.16
Nodes (6): ManageContent, Filament\Pages\Page, Filament\Panel, Filament\Support\Components\Attributes\Unexposed, Filament\Tables\Concerns\InteractsWithTable, Filament\Tables\Contracts\HasTable

### Community 129 - "Booking"
Cohesion: 0.06
Nodes (20): CancelBooking, PaymentProvider, PaymentStatus, PaymentType, BlockedDate, Booking, Attribute, Payment (+12 more)

### Community 130 - "RateRuleResource"
Cohesion: 0.20
Nodes (3): CreateRateRule, UnitEnum, RateRuleResource

### Community 131 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 132 - "PasswordValidationRules"
Cohesion: 0.24
Nodes (6): CreateNewUser, ResetUserPassword, PasswordValidationRules, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 133 - "Illuminate\Http\Request"
Cohesion: 0.19
Nodes (5): HandleInertiaRequests, PublicCanonical, Illuminate\Http\Request, Inertia\Middleware, inertiaAssetVersion()

### Community 134 - "PageSectionType"
Cohesion: 0.17
Nodes (3): PageSectionType, PageSectionsTable, SectionRegistry

### Community 135 - "Alert.vue"
Cohesion: 0.20
Nodes (6): Props, uniqueErrors, props, props, props, AlertVariants

### Community 136 - "AmenityResource"
Cohesion: 0.17
Nodes (6): AmenityResource, UnitEnum, AmenityForm, AmenitiesRelationManager, Filament\Actions\AttachAction, Filament\Actions\DetachBulkAction

### Community 138 - "CreateBookingConcurrencyTest.php"
Cohesion: 0.22
Nodes (11): Illuminate\Foundation\Testing\RefreshDatabase, PHPUnit\Framework\Assert, RuntimeException, attemptBooking(), concurrencyPayload(), runConcurrently(), bookingData(), concurrencyDatabaseAvailable() (+3 more)

### Community 141 - "UserRole"
Cohesion: 0.27
Nodes (3): UserRole, AdminSeeder, Illuminate\Support\Facades\Hash

### Community 144 - "vue"
Cohesion: 0.07
Nodes (18): vue, props, props, props, props, props, props, props (+10 more)

### Community 146 - "TestimonialResource"
Cohesion: 0.25
Nodes (3): CreateTestimonial, UnitEnum, TestimonialResource

### Community 147 - "BlockedDateResource"
Cohesion: 0.18
Nodes (4): BlockedDateResource, UnitEnum, CreateBlockedDate, BlockedDateForm

### Community 148 - "scripts"
Cohesion: 0.25
Nodes (8): scripts, build, build:ssr, check, check:fix, dev, test:js, types:check

### Community 153 - "console.php"
Cohesion: 0.50
Nodes (3): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 155 - "User.php"
Cohesion: 0.24
Nodes (6): UserFactory, Filament\Models\Contracts\FilamentUser, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, static

### Community 156 - "Input.vue"
Cohesion: 0.50
Nodes (3): emits, modelValue, props

## Knowledge Gaps
- **560 isolated node(s):** `$schema`, `plugin`, `$schema`, `style`, `config` (+555 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 902 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **14 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Unit` connect `Unit` to `Booking`, `User`, `Illuminate\Http\Request`, `CreateBookingConcurrencyTest.php`, `UserRole`, `Illuminate\Database\Eloquent\Factories\Factory`, `BookingsTable.php`, `PageSection`, `Addon`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `StayQueryRequest`, `Illuminate\Foundation\Http\FormRequest`, `RateRule`, `RecentPayments.php`, `DashboardPeriod`, `PublicImageData`, `BackedEnum`, `PageSectionResource`, `PublicSeoTest.php`, `ExpireBookings`?**
  _High betweenness centrality (0.074) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `ProfileController.php`, `ManageContent.php`, `Booking`, `Laravel\Fortify\Features`, `PasswordValidationRules`, `RecentPayments.php`, `Illuminate\Http\Request`, `FortifyServiceProvider.php`, `AdminPanelProvider.php`, `UserRole`, `UpcomingBookings.php`, `PublicSeoTest.php`, `Illuminate\Foundation\Http\FormRequest`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `BookingsTable.php`, `User.php`, `bootstrap/app.php`, `Unit`?**
  _High betweenness centrality (0.053) - this node is a cross-community bridge._
- **Why does `Booking` connect `Booking` to `User`, `Illuminate\Http\Request`, `CreateBookingConcurrencyTest.php`, `BackedEnum`, `Addon`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `UserRole`, `DashboardPeriod`, `Illuminate\Database\Eloquent\Factories\Factory`, `BookingsTable.php`, `ExpireBookings`, `Unit`?**
  _High betweenness centrality (0.042) - this node is a cross-community bridge._
- **What connects `$schema`, `plugin`, `$schema` to the rest of the system?**
  _560 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProfileController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.12315270935960591 - nodes in this community are weakly interconnected._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.10227272727272728 - nodes in this community are weakly interconnected._
- **Should `DialogContent.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.06060606060606061 - nodes in this community are weakly interconnected._