# Graph Report - booking-villa-laravel-inertia  (2026-12-01)

## Corpus Check
- 513 files · ~77,823 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 18, .xml 2, .css 2)

## Summary
- 2103 nodes · 4450 edges · 159 communities (101 shown, 14 thin omitted)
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
- Booking
- lib/utils.ts
- Amenity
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
- Faq
- graphify reference: extra exports and benchmark
- Visual first design
- Carbon\CarbonInterface
- NavUser.vue
- Xendit payments
- BlockedDate
- Unit
- config
- Illuminate\Database\Eloquent\Model
- StayQueryRequest
- global.d.ts
- PasswordValidationRules
- Dua bahasa (id / en)
- Filament admin
- graphify reference: query, path, explain
- Sinkronisasi iCal
- Inertia + Vue frontend (sisi publik)
- CMS section halaman
- TranslatableFields
- @lucide/vue
- Filament\Resources\Pages\EditRecord
- psr-4
- laravel
- logging.php
- Domain model villa
- Illuminate\Database\Eloquent\Factories\HasFactory
- VillaSeeder.php
- types/index.ts
- graphify reference: add a URL and watch a folder
- graphify reference: commit hook and native CLAUDE.md integration
- graphify reference: incremental update and cluster-only
- Testimonial
- RevenueReport
- SettingResource
- .payload
- Welcome.vue
- opencode.json
- graphify.js
- graphify reference: GitHub clone and cross-repo merge
- graphify reference: transcribe video and audio
- Filament\Resources\Pages\ListRecords
- DashboardPeriod
- Illuminate\Http\Request
- extraction-spec.md
- create-booking.md
- SheetContent.vue
- PageSectionResource
- Filament\Schemas\Schema
- PageSectionForm
- VillaDataSeederTest.php
- AdminAccessTest.php
- Illuminate\Database\Schema\Blueprint
- ExpireBookings
- Filament\Resources\Pages\CreateRecord
- ManageContent.php
- Carbon\CarbonImmutable
- RateRuleResource
- optionalDependencies
- FortifyServiceProvider.php
- Setting
- PageSectionType
- Alert.vue
- AmenityResource
- PropertyResource
- CreateBookingConcurrencyTest.php
- BookingResource
- AdminPanelProvider
- UserRole
- vue
- TestimonialResource
- BlockedDateResource
- scripts
- Illuminate\Support\Facades\Schema
- GalleryItem
- CarbonImmutable
- UserFactory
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

## Communities (159 total, 14 thin omitted)

### Community 0 - "ProfileController.php"
Cohesion: 0.13
Nodes (13): Controller, DashboardController, HomeController, ProfileController, SecurityController, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Http\RedirectResponse (+5 more)

### Community 1 - "ProfileValidationRules"
Cohesion: 0.24
Nodes (4): ProfileValidationRules, ProfileUpdateRequest, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique

### Community 2 - "button/index.ts"
Cohesion: 0.16
Nodes (11): passwordInput, Props, inputRef, props, showPassword, Props, inputEmail, props (+3 more)

### Community 3 - "User"
Cohesion: 0.09
Nodes (8): User, BookingPolicy, UnitPolicy, Filament\Models\Contracts\FilamentUser, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Inertia\Testing\AssertableInertia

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
Nodes (16): AddonsTable, AmenitiesTable, FaqsTable, GalleryItemsTable, PageSectionsTable, PropertiesTable, RateRulesTable, TestimonialsTable (+8 more)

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
Cohesion: 0.12
Nodes (16): Filament\Auth\Http\Responses\Contracts\LogoutResponse, Filament\Http\Middleware\Authenticate, Filament\Http\Middleware\AuthenticateSession, Filament\Http\Middleware\DisableBladeIconComponents, Filament\Http\Middleware\DispatchServingFilamentEvent, Filament\Navigation\NavigationGroup, Filament\Navigation\NavigationItem, Filament\Support\Colors\Color (+8 more)

### Community 13 - "design.md — Coastal Tropical Luxury"
Cohesion: 0.10
Nodes (20): 10. Implementasi Tailwind v4, 11. Panel admin (Filament), 12. Jangan, 1. Karakter, 2. Warna, 3. Tipografi, 4. Bentuk dan ruang, 5. Komponen (+12 more)

### Community 14 - "package.json"
Cohesion: 0.09
Nodes (25): private, $schema, type, clsx, concurrently, @inertiajs/vite, @laravel/multiplex, laravel-vite-plugin (+17 more)

### Community 15 - "compilerOptions"
Cohesion: 0.10
Nodes (20): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+12 more)

### Community 16 - "Booking"
Cohesion: 0.10
Nodes (6): CancelBooking, Booking, BookingNight, BookingNightFactory, Illuminate\Database\QueryException, Illuminate\Database\UniqueConstraintViolationException

### Community 17 - "lib/utils.ts"
Cohesion: 0.06
Nodes (33): Props, props, delegatedProps, props, props, SidebarProps, { isMobile, state, openMobile, setOpenMobile }, props (+25 more)

### Community 18 - "Amenity"
Cohesion: 0.29
Nodes (3): Amenity, AmenityFactory, Illuminate\Database\Eloquent\Relations\BelongsToMany

### Community 19 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 20 - "dependencies"
Cohesion: 0.12
Nodes (16): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, laravel-vite-plugin, @lucide/vue, motion-v (+8 more)

### Community 21 - "BookingsTable.php"
Cohesion: 0.13
Nodes (10): CreateBooking, BookingSource, BookingStatus, self, UnitNotAvailableException, PriceQuote, Filament\Forms\Components\CheckboxList, Filament\Tables\Filters\Filter (+2 more)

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
Nodes (11): HandleAppearance, SetLocale, Illuminate\Auth\Events\Verified, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets, Illuminate\Support\Facades\Event (+3 more)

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
Cohesion: 0.20
Nodes (6): Illuminate\Auth\Notifications\ResetPassword, Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Foundation\Testing\TestCase, Illuminate\Support\Facades\Notification, Laravel\Fortify\Features, TestCase

### Community 34 - "PageSection"
Cohesion: 0.22
Nodes (3): PageSection, PageSectionFactory, Illuminate\Database\Eloquent\Builder

### Community 35 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 36 - "Faq"
Cohesion: 0.23
Nodes (3): Faq, FaqFactory, ContentSeeder

### Community 37 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 38 - "Visual first design"
Cohesion: 0.22
Nodes (8): Animasi (motion-v), Arah desain, Checklist sebelum selesai, Gambar, Hero, Mobile first, Mode gelap, Visual first design

### Community 39 - "Carbon\CarbonInterface"
Cohesion: 0.30
Nodes (3): AvailabilityQuery, Carbon\CarbonInterface, Illuminate\Database\Query\Builder

### Community 40 - "NavUser.vue"
Cohesion: 0.16
Nodes (11): { isMobile, state }, page, user, { getInitials }, Props, showAvatar, Props, getInitial() (+3 more)

### Community 41 - "Xendit payments"
Cohesion: 0.25
Nodes (7): Alur, Konfigurasi, Pemasukan (laporan), Pembayaran masuk setelah booking `expired`, Test, Webhook, Xendit payments

### Community 43 - "Unit"
Cohesion: 0.07
Nodes (15): AddonPricingBasis, Addon, Unit, AddonFactory, BlockedDateFactory, BookingAddonFactory, BookingFactory, RateRuleFactory (+7 more)

### Community 44 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 45 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.10
Nodes (9): BookingAddon, UnitCalendar, ContentCacheObserver, Filament\Support\Facades\FilamentTimezone, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsTo, Illuminate\Support\Carbon, Illuminate\Support\Facades\Date (+1 more)

### Community 46 - "StayQueryRequest"
Cohesion: 0.21
Nodes (5): PriceCalculator, VillaBookingController, StayQueryRequest, Illuminate\Contracts\Validation\Validator, Illuminate\Http\JsonResponse

### Community 47 - "global.d.ts"
Cohesion: 0.19
Nodes (11): Auth, User, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core (+3 more)

### Community 48 - "PasswordValidationRules"
Cohesion: 0.21
Nodes (7): PasswordValidationRules, PasswordUpdateRequest, ProfileDeleteRequest, TwoFactorAuthenticationRequest, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Foundation\Http\FormRequest, Laravel\Fortify\InteractsWithTwoFactorState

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
Cohesion: 0.06
Nodes (22): Dashboard, UnitEnum, AddonForm, GalleryItemForm, PropertyForm, TestimonialForm, UnitForm, MediaAltFields (+14 more)

### Community 56 - "@lucide/vue"
Cohesion: 0.07
Nodes (20): @lucide/vue, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+12 more)

### Community 57 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.08
Nodes (15): EditAddon, EditAmenity, EditBooking, EditFaq, EditGalleryItem, EditProperty, EditRateRule, EditTestimonial (+7 more)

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
Cohesion: 0.14
Nodes (13): Property, UnitRoom, MediaConversions, PropertyFactory, UnitFactory, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Scope, Illuminate\Database\Eloquent\Factories\HasFactory (+5 more)

### Community 63 - "VillaSeeder.php"
Cohesion: 0.18
Nodes (4): RateDayType, UnitType, RateRule, VillaSeeder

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

### Community 68 - "Testimonial"
Cohesion: 0.10
Nodes (9): Testimonial, ContentCache, PageSectionCache, TestimonialFactory, DatabaseSeeder, PageSectionSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder (+1 more)

### Community 69 - "RevenueReport"
Cohesion: 0.11
Nodes (7): RevenueBySource, RevenueByUnit, RevenueChart, RevenueReport, Filament\Facades\Filament, Filament\Widgets\ChartWidget, Filament\Widgets\Concerns\InteractsWithPageFilters

### Community 70 - "SettingResource"
Cohesion: 0.09
Nodes (8): SettingKey, CreateSetting, EditSetting, ListSettings, SettingForm, UnitEnum, SettingResource, SettingsTable

### Community 71 - ".payload"
Cohesion: 0.18
Nodes (4): PublicHomeData, AppServiceProvider, FortifyServiceProvider, Illuminate\Support\ServiceProvider

### Community 72 - "Welcome.vue"
Cohesion: 0.06
Nodes (39): motion-v, description, image, locale, page, props, site, title (+31 more)

### Community 77 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.10
Nodes (12): ListAddons, ListAmenities, ListBlockedDates, ListBookings, ListFaqs, ListGalleryItems, ListProperties, ListRateRules (+4 more)

### Community 78 - "DashboardPeriod"
Cohesion: 0.10
Nodes (9): BookingOperations, RevenueOverview, BookingOperationsReport, DashboardPeriod, self, Filament\Widgets\StatsOverviewWidget, Filament\Widgets\StatsOverviewWidget\Stat, Illuminate\Support\Number (+1 more)

### Community 79 - "Illuminate\Http\Request"
Cohesion: 0.13
Nodes (10): PublicPageSectionResource, PublicSiteResource, PublicTestimonialResource, PublicUnitResource, MarkdownContent, PublicCanonical, PublicImageData, PublicTranslation (+2 more)

### Community 82 - "SheetContent.vue"
Cohesion: 0.08
Nodes (17): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+9 more)

### Community 83 - "PageSectionResource"
Cohesion: 0.18
Nodes (3): ListPageSections, PageSectionResource, UnitEnum

### Community 107 - "Filament\Schemas\Schema"
Cohesion: 0.11
Nodes (15): AmenityForm, BookingForm, FaqForm, RateRuleForm, AmenitiesRelationManager, RateRulesRelationManager, UnitRoomsRelationManager, BackedEnum (+7 more)

### Community 108 - "PageSectionForm"
Cohesion: 0.18
Nodes (5): CreatePageSection, EditPageSection, PageSectionForm, Filament\Actions\Action, Filament\Notifications\Notification

### Community 109 - "VillaDataSeederTest.php"
Cohesion: 0.16
Nodes (9): Illuminate\Support\Facades\Http, Illuminate\Support\Facades\Storage, Illuminate\Support\Facades\Vite, Inertia\Ssr\BundleDetector, Inertia\Ssr\SsrRenderFailed, Mockery\MockInterface, Spatie\MediaLibrary\MediaCollections\Models\Media, attachOgConversionForTest() (+1 more)

### Community 110 - "AdminAccessTest.php"
Cohesion: 0.24
Nodes (6): RecentPayments, UpcomingBookings, HandleInertiaRequests, Filament\Widgets\TableWidget, Inertia\Middleware, inertiaAssetVersion()

### Community 122 - "ExpireBookings"
Cohesion: 0.22
Nodes (6): ExpireBookings, ClearDemoBookingData, ExpireBookingsCommand, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command

### Community 124 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.08
Nodes (12): AddonResource, UnitEnum, CreateAddon, CreateBooking, FaqResource, UnitEnum, CreateFaq, GalleryItemResource (+4 more)

### Community 128 - "ManageContent.php"
Cohesion: 0.16
Nodes (6): ManageContent, Filament\Pages\Page, Filament\Panel, Filament\Support\Components\Attributes\Unexposed, Filament\Tables\Concerns\InteractsWithTable, Filament\Tables\Contracts\HasTable

### Community 129 - "Carbon\CarbonImmutable"
Cohesion: 0.16
Nodes (8): PaymentProvider, PaymentStatus, PaymentType, Payment, Carbon\CarbonImmutable, PaymentFactory, DemoBookingSeeder, Illuminate\Support\Facades\DB

### Community 130 - "RateRuleResource"
Cohesion: 0.22
Nodes (3): CreateRateRule, UnitEnum, RateRuleResource

### Community 131 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 132 - "FortifyServiceProvider.php"
Cohesion: 0.16
Nodes (9): CreateNewUser, ResetUserPassword, Illuminate\Cache\RateLimiting\Limit, Illuminate\Support\Facades\RateLimiter, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\LoginResponse, Laravel\Fortify\Contracts\ResetsUserPasswords (+1 more)

### Community 133 - "Setting"
Cohesion: 0.16
Nodes (4): PublicSettingsResource, Setting, SettingFactory, Illuminate\Database\Eloquent\Collection

### Community 135 - "Alert.vue"
Cohesion: 0.20
Nodes (6): Props, uniqueErrors, props, props, props, AlertVariants

### Community 136 - "AmenityResource"
Cohesion: 0.25
Nodes (3): AmenityResource, UnitEnum, CreateAmenity

### Community 137 - "PropertyResource"
Cohesion: 0.25
Nodes (3): CreateProperty, UnitEnum, PropertyResource

### Community 138 - "CreateBookingConcurrencyTest.php"
Cohesion: 0.16
Nodes (14): Closure, Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule, PHPUnit\Framework\Assert, RuntimeException, attemptBooking(), concurrencyPayload() (+6 more)

### Community 139 - "BookingResource"
Cohesion: 0.22
Nodes (3): BookingResource, UnitEnum, BookingsTable

### Community 141 - "UserRole"
Cohesion: 0.15
Nodes (5): UserRole, AdminSeeder, Illuminate\Support\Facades\Hash, Illuminate\Support\Str, Pdo\Mysql

### Community 144 - "vue"
Cohesion: 0.07
Nodes (18): vue, props, props, props, props, props, props, props (+10 more)

### Community 146 - "TestimonialResource"
Cohesion: 0.25
Nodes (3): CreateTestimonial, UnitEnum, TestimonialResource

### Community 147 - "BlockedDateResource"
Cohesion: 0.13
Nodes (6): BlockedDateResource, UnitEnum, CreateBlockedDate, EditBlockedDate, BlockedDateForm, BlockedDatesTable

### Community 148 - "scripts"
Cohesion: 0.25
Nodes (8): scripts, build, build:ssr, check, check:fix, dev, test:js, types:check

### Community 149 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.29
Nodes (3): Illuminate\Database\Eloquent\Casts\Json, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Support\Facades\Schema

### Community 154 - "CarbonImmutable"
Cohesion: 0.25
Nodes (4): Attribute, Attribute, CarbonImmutable, Illuminate\Database\Eloquent\Casts\Attribute

### Community 156 - "Input.vue"
Cohesion: 0.50
Nodes (3): emits, modelValue, props

## Knowledge Gaps
- **560 isolated node(s):** `$schema`, `plugin`, `$schema`, `style`, `config` (+555 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 901 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **14 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Unit` connect `Unit` to `Carbon\CarbonImmutable`, `User`, `Setting`, `CreateBookingConcurrencyTest.php`, `UserRole`, `Booking`, `Amenity`, `BookingsTable.php`, `CarbonImmutable`, `Carbon\CarbonInterface`, `Illuminate\Database\Eloquent\Model`, `StayQueryRequest`, `Illuminate\Database\Eloquent\Factories\HasFactory`, `VillaSeeder.php`, `Testimonial`, `RevenueReport`, `.payload`, `Illuminate\Http\Request`, `Filament\Schemas\Schema`, `VillaDataSeederTest.php`, `ExpireBookings`?**
  _High betweenness centrality (0.074) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `ProfileController.php`, `ProfileValidationRules`, `ManageContent.php`, `Laravel\Fortify\Features`, `FortifyServiceProvider.php`, `RevenueReport`, `BlockedDate`, `AdminPanelProvider.php`, `UserRole`, `DashboardPeriod`, `AdminAccessTest.php`, `Illuminate\Database\Eloquent\Model`, `VillaDataSeederTest.php`, `Booking`, `BookingsTable.php`, `bootstrap/app.php`, `Illuminate\Database\Eloquent\Factories\HasFactory`?**
  _High betweenness centrality (0.052) - this node is a cross-community bridge._
- **Why does `Booking` connect `Booking` to `Carbon\CarbonImmutable`, `User`, `CarbonImmutable`, `CreateBookingConcurrencyTest.php`, `Filament\Schemas\Schema`, `Unit`, `Illuminate\Database\Eloquent\Model`, `DashboardPeriod`, `AdminAccessTest.php`, `BookingsTable.php`, `ExpireBookings`, `Illuminate\Database\Eloquent\Factories\HasFactory`?**
  _High betweenness centrality (0.042) - this node is a cross-community bridge._
- **What connects `$schema`, `plugin`, `$schema` to the rest of the system?**
  _560 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProfileController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.1339031339031339 - nodes in this community are weakly interconnected._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.0944741532976827 - nodes in this community are weakly interconnected._
- **Should `DialogContent.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.06060606060606061 - nodes in this community are weakly interconnected._