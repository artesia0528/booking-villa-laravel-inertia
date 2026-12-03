# Graph Report - booking-villa-laravel-inertia  (2026-12-03)

## Corpus Check
- 552 files · ~90,784 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 18, .xml 2, .css 2)

## Summary
- 2313 nodes · 4955 edges · 166 communities (107 shown, 14 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 35 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `0cb936bc`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- VillasController.php
- UnitResource.php
- button/index.ts
- User
- DialogContent.vue
- What You Must Do When Invoked
- useAppearance.ts
- Filament\Tables\Table
- select/index.ts
- @vueuse/core
- TooltipContent.vue
- Show.vue
- AdminPanelProvider.php
- design.md — Coastal Tropical Luxury
- package.json
- compilerOptions
- Illuminate\Database\Eloquent\Builder
- vue
- MediaConversions
- aliases
- dependencies
- BookingsTable.php
- SidebarProvider.vue
- Illuminate\Database\Migrations\Migration
- Layout.vue
- reka-ui
- require
- scripts
- PasswordValidationRules
- bootstrap/app.php
- composer.json
- require-dev
- Booking engine
- Inertia\Testing\AssertableInertia
- ContentCache
- AdminAccessTest.php
- UserRole
- graphify reference: extra exports and benchmark
- Visual first design
- BookingMethodPicker.vue
- NavUser.vue
- Xendit payments
- DashboardPeriod
- PageSection
- config
- Booking
- @inertiajs/vue3
- global.d.ts
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Dua bahasa (id / en)
- Filament admin
- graphify reference: query, path, explain
- Sinkronisasi iCal
- Inertia + Vue frontend (sisi publik)
- CMS section halaman
- TranslatableFields
- vue-i18n
- Filament\Resources\Pages\EditRecord
- psr-4
- laravel
- logging.php
- Domain model villa
- Illuminate\Database\Eloquent\Factories\HasFactory
- Filament\Resources\Pages\CreateRecord
- types/index.ts
- graphify reference: add a URL and watch a folder
- graphify reference: commit hook and native CLAUDE.md integration
- graphify reference: incremental update and cluster-only
- Illuminate\Database\Eloquent\Model
- FaqResource
- SettingResource
- Illuminate\Support\Str
- AppImage.vue
- opencode.json
- graphify.js
- graphify reference: GitHub clone and cross-repo merge
- graphify reference: transcribe video and audio
- Carbon\CarbonInterface
- ExpireBookings
- Illuminate\Http\Request
- extraction-spec.md
- create-booking.md
- Sidebar.vue
- public.ts
- SheetContent.vue
- PageSectionResource
- PublicSeoTest.php
- SettingKey
- Illuminate\Database\Schema\Blueprint
- Filament\Schemas\Schema
- BlockedDate
- CarbonImmutable
- RevenueOverview.php
- AppHeader.vue
- Index.vue
- Unit
- app.ts
- PageSectionType
- Badge.vue
- @lucide/vue
- AvailabilityCalendar.vue
- Pest.php
- PublicLayout.vue
- RateRuleResource
- UserFactory
- devDependencies
- GalleryItemResource
- Filament\Resources\Pages\ListRecords
- BookingOperationsReport
- Illuminate\Support\Facades\Schema
- Property
- VillaSeeder
- optionalDependencies
- PropertyResource
- scripts
- AvatarFallback.vue
- vite.config.ts
- GalleryItem
- Testimonial
- Separator.vue
- overrides

## God Nodes (most connected - your core abstractions)
1. `vue` - 128 edges
2. `Unit` - 115 edges
3. `cn()` - 90 edges
4. `reka-ui` - 74 edges
5. `User` - 72 edges
6. `Booking` - 68 edges
7. `@inertiajs/vue3` - 43 edges
8. `DashboardPeriod` - 42 edges
9. `@vueuse/core` - 41 edges
10. `PageSection` - 38 edges

## Surprising Connections (you probably didn't know these)
- `makeScopeTestUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/CoveringNightScopeTest.php → app/Models/Unit.php
- `makePriceCalculatorUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/PriceCalculatorTest.php → app/Models/Unit.php
- `attachUnitMedia()` --references--> `Unit`  [EXTRACTED]
  tests/Feature/VillaPagesTest.php → app/Models/Unit.php
- `DemoBookingSeeder` --references--> `CreateBooking`  [EXTRACTED]
  database/seeders/DemoBookingSeeder.php → app/Actions/CreateBooking.php
- `inertiaAssetVersion()` --calls--> `HandleInertiaRequests`  [EXTRACTED]
  tests/Feature/AdminAccessTest.php → app/Http/Middleware/HandleInertiaRequests.php

## Import Cycles
- None detected.

## Communities (166 total, 14 thin omitted)

### Community 0 - "VillasController.php"
Cohesion: 0.09
Nodes (18): Controller, DashboardController, HomeController, ProfileController, SecurityController, VillasController, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Cache\RateLimiting\Limit (+10 more)

### Community 1 - "UnitResource.php"
Cohesion: 0.12
Nodes (8): CreateUnit, EditUnit, ListUnits, UnitForm, UnitsTable, UnitEnum, UnitResource, Illuminate\Database\Eloquent\SoftDeletingScope

### Community 2 - "button/index.ts"
Cohesion: 0.16
Nodes (11): passwordInput, Props, inputRef, props, showPassword, Props, inputEmail, props (+3 more)

### Community 3 - "User"
Cohesion: 0.09
Nodes (9): User, BlockedDatePolicy, BookingPolicy, UnitPolicy, Filament\Models\Contracts\FilamentUser, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Foundation\Auth\User (+1 more)

### Community 4 - "DialogContent.vue"
Cohesion: 0.06
Nodes (23): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+15 more)

### Community 5 - "What You Must Do When Invoked"
Cohesion: 0.08
Nodes (24): For /graphify add and --watch, For /graphify query, For the commit hook and native CLAUDE.md integration, For --update and --cluster-only, /graphify, Honesty Rules, Interpreter guard for subcommands, Part A - Structural extraction for code files (+16 more)

### Community 6 - "useAppearance.ts"
Cohesion: 0.13
Nodes (18): vue-sonner, { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery() (+10 more)

### Community 7 - "Filament\Tables\Table"
Cohesion: 0.07
Nodes (23): AddonsTable, AmenitiesTable, BlockedDatesTable, FaqsTable, GalleryItemsTable, PageSectionsTable, PropertiesTable, RateRulesTable (+15 more)

### Community 8 - "select/index.ts"
Cohesion: 0.07
Nodes (19): emits, forwarded, props, delegatedProps, emits, forwarded, props, props (+11 more)

### Community 9 - "@vueuse/core"
Cohesion: 0.06
Nodes (30): @vueuse/core, delegatedProps, props, navigationMenuTriggerStyle, delegatedProps, emits, forwarded, props (+22 more)

### Community 10 - "TooltipContent.vue"
Cohesion: 0.14
Nodes (9): emits, forwarded, props, delegatedProps, emits, forwarded, props, props (+1 more)

### Community 11 - "Show.vue"
Cohesion: 0.06
Nodes (29): badgeSavings, money, page, props, { t, locale }, activeImage, calendarData, calendarReady (+21 more)

### Community 12 - "AdminPanelProvider.php"
Cohesion: 0.05
Nodes (27): ManageContent, AppServiceProvider, AdminPanelProvider, FortifyServiceProvider, Filament\Auth\Http\Responses\Contracts\LogoutResponse, Filament\Http\Middleware\Authenticate, Filament\Http\Middleware\AuthenticateSession, Filament\Http\Middleware\DisableBladeIconComponents (+19 more)

### Community 13 - "design.md — Coastal Tropical Luxury"
Cohesion: 0.10
Nodes (20): 10. Implementasi Tailwind v4, 11. Panel admin (Filament), 12. Jangan, 1. Karakter, 2. Warna, 3. Tipografi, 4. Bentuk dan ruang, 5. Komponen (+12 more)

### Community 14 - "package.json"
Cohesion: 0.09
Nodes (21): private, $schema, type, clsx, concurrently, fontaine, @laravel/multiplex, lightningcss-linux-x64-gnu (+13 more)

### Community 15 - "compilerOptions"
Cohesion: 0.10
Nodes (20): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+12 more)

### Community 16 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.12
Nodes (8): RateDayType, RateRule, RateRuleFactory, Illuminate\Database\Eloquent\Builder, Illuminate\Support\Carbon, makeScopeTestUnit(), makePriceCalculatorUnit(), Throwable

### Community 17 - "vue"
Cohesion: 0.04
Nodes (51): vue, props, props, props, props, props, props, props (+43 more)

### Community 18 - "MediaConversions"
Cohesion: 0.14
Nodes (5): UnitType, UnitRoom, MediaConversions, Spatie\Image\Enums\Fit, Spatie\MediaLibrary\HasMedia

### Community 19 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 20 - "dependencies"
Cohesion: 0.12
Nodes (17): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, @internationalized/date, laravel-vite-plugin, @lucide/vue (+9 more)

### Community 21 - "BookingsTable.php"
Cohesion: 0.10
Nodes (12): CreateBooking, AddonPricingBasis, BookingSource, self, UnitNotAvailableException, Addon, PriceQuote, BookingAddonFactory (+4 more)

### Community 22 - "SidebarProvider.vue"
Cohesion: 0.11
Nodes (19): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+11 more)

### Community 24 - "Layout.vue"
Cohesion: 0.21
Nodes (11): Props, currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl(), isCurrentUrl(), whenCurrentUrl(), UseCurrentUrlReturn (+3 more)

### Community 25 - "reka-ui"
Cohesion: 0.05
Nodes (37): reka-ui, emits, forwarded, props, props, props, emits, forwarded (+29 more)

### Community 26 - "require"
Cohesion: 0.13
Nodes (15): require, filament/filament, filament/spatie-laravel-media-library-plugin, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker (+7 more)

### Community 27 - "scripts"
Cohesion: 0.15
Nodes (13): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+5 more)

### Community 28 - "PasswordValidationRules"
Cohesion: 0.09
Nodes (15): CreateNewUser, ResetUserPassword, PasswordValidationRules, ProfileValidationRules, PasswordUpdateRequest, ProfileDeleteRequest, ProfileUpdateRequest, TwoFactorAuthenticationRequest (+7 more)

### Community 29 - "bootstrap/app.php"
Cohesion: 0.19
Nodes (9): HandleAppearance, SetLocale, Closure, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets, Illuminate\Support\Facades\View (+1 more)

### Community 30 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 31 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/boost, laravel/pail, laravel/pao, laravel/pint, laravel/sail (+4 more)

### Community 32 - "Booking engine"
Cohesion: 0.18
Nodes (10): Aturan ketersediaan, Booking engine, Error handling, Expiry, Jangan, Masa tahan slot, Prinsip, Status (+2 more)

### Community 33 - "Inertia\Testing\AssertableInertia"
Cohesion: 0.10
Nodes (10): Illuminate\Auth\Events\Verified, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Foundation\Testing\TestCase, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\Notification, Illuminate\Support\Facades\URL, Inertia\Testing\AssertableInertia (+2 more)

### Community 34 - "ContentCache"
Cohesion: 0.13
Nodes (7): UnitStartingPrice, HandleInertiaRequests, ContentCache, PageSectionCache, Illuminate\Support\Facades\Cache, Inertia\Middleware, inertiaAssetVersion()

### Community 35 - "AdminAccessTest.php"
Cohesion: 0.13
Nodes (7): RecentPayments, RevenueBySource, RevenueByUnit, RevenueChart, Filament\Facades\Filament, Filament\Widgets\ChartWidget, Filament\Widgets\Concerns\InteractsWithPageFilters

### Community 36 - "UserRole"
Cohesion: 0.19
Nodes (6): UserRole, AdminSeeder, DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, Illuminate\Support\Facades\Hash

### Community 37 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 38 - "Visual first design"
Cohesion: 0.22
Nodes (8): Animasi (motion-v), Arah desain, Checklist sebelum selesai, Gambar, Hero, Mobile first, Mode gelap, Visual first design

### Community 39 - "BookingMethodPicker.vue"
Cohesion: 0.14
Nodes (20): page, props, savings, settings, showWeb, { t }, webCheckoutEnabled, whatsappHref (+12 more)

### Community 40 - "NavUser.vue"
Cohesion: 0.16
Nodes (9): { isMobile, state }, page, user, { getInitials }, Props, showAvatar, Props, Auth (+1 more)

### Community 41 - "Xendit payments"
Cohesion: 0.25
Nodes (7): Alur, Konfigurasi, Pemasukan (laporan), Pembayaran masuk setelah booking `expired`, Test, Webhook, Xendit payments

### Community 42 - "DashboardPeriod"
Cohesion: 0.14
Nodes (3): DashboardPeriod, self, RevenueReport

### Community 43 - "PageSection"
Cohesion: 0.19
Nodes (6): PageSection, PageSectionSeeder, createFeaturedSection(), createTestimonialsSection(), localeKeys(), homeHero()

### Community 44 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 45 - "Booking"
Cohesion: 0.10
Nodes (9): CancelBooking, BookingStatus, Booking, BookingNight, Illuminate\Database\Eloquent\SoftDeletes, Illuminate\Database\QueryException, Illuminate\Database\UniqueConstraintViolationException, Illuminate\Support\Facades\DB (+1 more)

### Community 46 - "@inertiajs/vue3"
Cohesion: 0.16
Nodes (8): @inertiajs/vue3, Props, mainNavItems, { isCurrentUrl }, page, { title = '', description = '' }, { t }, NavItem

### Community 47 - "global.d.ts"
Cohesion: 0.13
Nodes (15): page, props, site, subtitle, title, ComponentCustomProperties, GlobalDirectives, ImportMeta (+7 more)

### Community 48 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.13
Nodes (3): BookingAddon, UnitCalendar, Illuminate\Database\Eloquent\Relations\BelongsTo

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

### Community 55 - "TranslatableFields"
Cohesion: 0.08
Nodes (21): Dashboard, UnitEnum, AddonForm, GalleryItemForm, PropertyForm, TestimonialForm, MediaAltFields, TranslatableFields (+13 more)

### Community 56 - "vue-i18n"
Cohesion: 0.18
Nodes (9): vue-i18n, { locale, t }, options, page, switchTo(), props, rating, { t } (+1 more)

### Community 57 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.10
Nodes (13): EditAddon, EditAmenity, EditBlockedDate, EditBooking, EditFaq, EditGalleryItem, EditProperty, EditRateRule (+5 more)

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
Cohesion: 0.20
Nodes (10): Amenity, AmenityFactory, PageSectionFactory, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Scope, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Relations\BelongsToMany, Spatie\MediaLibrary\InteractsWithMedia (+2 more)

### Community 63 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.08
Nodes (12): AddonResource, UnitEnum, CreateAddon, CreateAmenity, BlockedDateResource, UnitEnum, CreateBlockedDate, CreateBooking (+4 more)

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

### Community 68 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.14
Nodes (7): Setting, ContentCacheObserver, SettingFactory, Filament\Support\Facades\FilamentTimezone, Illuminate\Database\Eloquent\Model, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\Gate

### Community 69 - "FaqResource"
Cohesion: 0.25
Nodes (3): FaqResource, UnitEnum, CreateFaq

### Community 70 - "SettingResource"
Cohesion: 0.14
Nodes (6): CreateSetting, EditSetting, ListSettings, SettingForm, UnitEnum, SettingResource

### Community 72 - "AppImage.vue"
Cohesion: 0.10
Nodes (20): description, image, locale, page, props, site, title, alt (+12 more)

### Community 77 - "Carbon\CarbonInterface"
Cohesion: 0.33
Nodes (3): AvailabilityQuery, Carbon\CarbonInterface, Illuminate\Database\Query\Builder

### Community 78 - "ExpireBookings"
Cohesion: 0.27
Nodes (6): ExpireBookings, ClearDemoBookingData, ExpireBookingsCommand, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command

### Community 79 - "Illuminate\Http\Request"
Cohesion: 0.12
Nodes (16): PublicGalleryItemResource, PublicPageSectionResource, PublicSettingsResource, PublicSiteResource, PublicTestimonialResource, PublicUnitCardResource, PublicUnitDetailResource, PublicUnitResource (+8 more)

### Community 82 - "Sidebar.vue"
Cohesion: 0.09
Nodes (15): emits, forwarded, props, props, delegatedProps, props, props, props (+7 more)

### Community 83 - "public.ts"
Cohesion: 0.10
Nodes (27): component, componentProps, props, registry, skip, cards, props, { t } (+19 more)

### Community 107 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

### Community 108 - "PageSectionResource"
Cohesion: 0.11
Nodes (7): CreatePageSection, EditPageSection, PageSectionResource, UnitEnum, PageSectionForm, Filament\Actions\Action, Filament\Notifications\Notification

### Community 109 - "PublicSeoTest.php"
Cohesion: 0.15
Nodes (10): Illuminate\Support\Facades\Http, Illuminate\Support\Facades\Storage, Illuminate\Support\Facades\Vite, Inertia\Ssr\BundleDetector, Inertia\Ssr\SsrErrorType, Inertia\Ssr\SsrRenderFailed, Mockery\MockInterface, Spatie\MediaLibrary\MediaCollections\Models\Media (+2 more)

### Community 110 - "SettingKey"
Cohesion: 0.14
Nodes (4): SettingKey, Faq, FaqFactory, ContentSeeder

### Community 124 - "Filament\Schemas\Schema"
Cohesion: 0.09
Nodes (14): AmenityResource, UnitEnum, AmenityForm, BlockedDateForm, BookingResource, UnitEnum, BookingForm, BookingsTable (+6 more)

### Community 125 - "BlockedDate"
Cohesion: 0.10
Nodes (12): PaymentProvider, PaymentStatus, PaymentType, BlockedDate, Attribute, Payment, Attribute, Carbon\CarbonImmutable (+4 more)

### Community 128 - "CarbonImmutable"
Cohesion: 0.15
Nodes (6): PriceCalculator, VillaBookingController, StayQueryRequest, CarbonImmutable, Illuminate\Contracts\Validation\Validator, Illuminate\Http\JsonResponse

### Community 129 - "RevenueOverview.php"
Cohesion: 0.21
Nodes (5): BookingOperations, RevenueOverview, Filament\Widgets\StatsOverviewWidget, Filament\Widgets\StatsOverviewWidget\Stat, Illuminate\Support\Number

### Community 130 - "AppHeader.vue"
Cohesion: 0.24
Nodes (9): auth, mainNavItems, page, Props, { whenCurrentUrl }, getInitial(), getInitials(), useInitials() (+1 more)

### Community 131 - "Index.vue"
Cohesion: 0.13
Nodes (16): detailUrl, money, props, { t, locale }, description, hasFilters, page, site (+8 more)

### Community 132 - "Unit"
Cohesion: 0.10
Nodes (9): Unit, AddonFactory, BlockedDateFactory, BookingFactory, BookingNightFactory, UnitCalendarFactory, UnitRoomFactory, Illuminate\Database\Eloquent\Factories\Factory (+1 more)

### Community 133 - "app.ts"
Cohesion: 0.16
Nodes (7): i18n, initialLocale, reveal, ClassList, directive, DirectiveHooks, FakeWindow

### Community 134 - "PageSectionType"
Cohesion: 0.16
Nodes (3): PublicHomeData, PageSectionType, SectionRegistry

### Community 135 - "Badge.vue"
Cohesion: 0.15
Nodes (9): class-variance-authority, Props, uniqueErrors, props, props, AlertVariants, delegatedProps, props (+1 more)

### Community 136 - "@lucide/vue"
Cohesion: 0.07
Nodes (20): @lucide/vue, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+12 more)

### Community 137 - "AvailabilityCalendar.vue"
Cohesion: 0.17
Nodes (10): @internationalized/date, emit, maxDate, minDate, model, props, { t, locale }, unavailableSet (+2 more)

### Community 138 - "Pest.php"
Cohesion: 0.16
Nodes (17): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule, PHPUnit\Framework\Assert, RuntimeException, attemptBooking(), concurrencyPayload(), runConcurrently() (+9 more)

### Community 139 - "PublicLayout.vue"
Cohesion: 0.10
Nodes (16): closeSheetAnchor(), ctaHref, followAnchor(), homeUrl, isTop, locale, menuOpen, navigation (+8 more)

### Community 140 - "RateRuleResource"
Cohesion: 0.22
Nodes (3): CreateRateRule, UnitEnum, RateRuleResource

### Community 144 - "devDependencies"
Cohesion: 0.18
Nodes (11): devDependencies, concurrently, fontaine, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite (+3 more)

### Community 146 - "GalleryItemResource"
Cohesion: 0.25
Nodes (3): GalleryItemResource, UnitEnum, CreateGalleryItem

### Community 147 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.09
Nodes (13): ListAddons, ListAmenities, ListBlockedDates, ListBookings, ListFaqs, ListGalleryItems, ListPageSections, ListProperties (+5 more)

### Community 148 - "BookingOperationsReport"
Cohesion: 0.28
Nodes (3): UpcomingBookings, BookingOperationsReport, Filament\Widgets\TableWidget

### Community 149 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.29
Nodes (3): Illuminate\Database\Eloquent\Casts\Json, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Support\Facades\Schema

### Community 153 - "Property"
Cohesion: 0.25
Nodes (3): Property, PropertyFactory, UnitFactory

### Community 155 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 156 - "PropertyResource"
Cohesion: 0.18
Nodes (3): CreateProperty, UnitEnum, PropertyResource

### Community 157 - "scripts"
Cohesion: 0.25
Nodes (8): scripts, build, build:ssr, check, check:fix, dev, test:js, types:check

### Community 158 - "AvatarFallback.vue"
Cohesion: 0.25
Nodes (4): props, delegatedProps, props, props

### Community 160 - "vite.config.ts"
Cohesion: 0.29
Nodes (6): @inertiajs/vite, laravel-vite-plugin, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

### Community 163 - "Separator.vue"
Cohesion: 0.33
Nodes (3): delegatedProps, props, props

## Knowledge Gaps
- **644 isolated node(s):** `$schema`, `plugin`, `$schema`, `style`, `config` (+639 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 999 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **14 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Unit` connect `Unit` to `CarbonImmutable`, `UnitResource.php`, `VillasController.php`, `User`, `PageSectionType`, `Pest.php`, `Illuminate\Database\Eloquent\Builder`, `MediaConversions`, `BookingsTable.php`, `Property`, `VillaSeeder`, `ContentCache`, `AdminAccessTest.php`, `DashboardPeriod`, `PageSection`, `Booking`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Illuminate\Database\Eloquent\Factories\HasFactory`, `Illuminate\Database\Eloquent\Model`, `Carbon\CarbonInterface`, `ExpireBookings`, `Illuminate\Http\Request`, `PublicSeoTest.php`, `BlockedDate`?**
  _High betweenness centrality (0.061) - this node is a cross-community bridge._
- **Why does `vue` connect `vue` to `AppHeader.vue`, `button/index.ts`, `DialogContent.vue`, `Index.vue`, `useAppearance.ts`, `Badge.vue`, `@lucide/vue`, `@vueuse/core`, `select/index.ts`, `TooltipContent.vue`, `AvailabilityCalendar.vue`, `Show.vue`, `package.json`, `PublicLayout.vue`, `SidebarProvider.vue`, `Layout.vue`, `reka-ui`, `AvatarFallback.vue`, `app.ts`, `Separator.vue`, `BookingMethodPicker.vue`, `NavUser.vue`, `@inertiajs/vue3`, `global.d.ts`, `vue-i18n`, `types/index.ts`, `AppImage.vue`, `Sidebar.vue`, `public.ts`, `SheetContent.vue`?**
  _High betweenness centrality (0.058) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `VillasController.php`, `RevenueOverview.php`, `Inertia\Testing\AssertableInertia`, `AdminAccessTest.php`, `UserRole`, `Illuminate\Database\Eloquent\Model`, `AdminPanelProvider.php`, `PasswordValidationRules`, `PublicSeoTest.php`, `Booking`, `PropertyResource`, `BookingOperationsReport`, `BookingsTable.php`, `Filament\Schemas\Schema`, `Illuminate\Database\Eloquent\Factories\HasFactory`?**
  _High betweenness centrality (0.037) - this node is a cross-community bridge._
- **What connects `$schema`, `plugin`, `$schema` to the rest of the system?**
  _644 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `VillasController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.09309309309309309 - nodes in this community are weakly interconnected._
- **Should `UnitResource.php` be split into smaller, more focused modules?**
  _Cohesion score 0.12121212121212122 - nodes in this community are weakly interconnected._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.08636977058029689 - nodes in this community are weakly interconnected._