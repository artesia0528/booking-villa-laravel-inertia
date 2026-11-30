# Graph Report - booking-villa-laravel-inertia  (2026-11-30)

## Corpus Check
- 486 files · ~74,194 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 18, .xml 2, .css 2)

## Summary
- 1977 nodes · 4140 edges · 160 communities (99 shown, 19 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 33 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `83e57276`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProfileController.php
- ProfileValidationRules
- PasswordInput.vue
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
- Carbon\CarbonInterface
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
- Property
- devDependencies
- Testimonial
- graphify reference: extra exports and benchmark
- Visual first design
- UnitResource.php
- SheetContent.vue
- Xendit payments
- ManageContent.php
- Unit
- config
- BookingNight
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
- Illuminate\Database\Eloquent\Model
- Addon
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
- Filament\Forms\Components\TextInput
- Illuminate\Support\Facades\Schema
- BackedEnum
- PageSectionResource
- MediaAltFields
- AdminAccessTest.php
- Illuminate\Database\Schema\Blueprint
- ExpireBookings
- Filament\Resources\Pages\CreateRecord
- FaqResource
- BookingStatus
- RateRuleResource
- optionalDependencies
- AppServiceProvider.php
- scripts
- Amenity
- SectionRegistry
- Dashboard.vue
- Badge.vue
- Pest.php
- PasswordValidationRules
- TranslatableFields
- Illuminate\Support\Str
- button/index.ts
- Dashboard.php
- vite.config.ts
- BlockedDateResource
- overrides
- PropertyResource
- CarbonImmutable
- .index
- RevenueByUnit
- RevenueChart
- UnitForm.php
- BookingOperations

## God Nodes (most connected - your core abstractions)
1. `vue` - 107 edges
2. `Unit` - 90 edges
3. `cn()` - 90 edges
4. `reka-ui` - 73 edges
5. `Booking` - 61 edges
6. `User` - 42 edges
7. `DashboardPeriod` - 42 edges
8. `@vueuse/core` - 41 edges
9. `@inertiajs/vue3` - 32 edges
10. `PageSection` - 30 edges

## Surprising Connections (you probably didn't know these)
- `DemoBookingSeeder` --references--> `CreateBooking`  [EXTRACTED]
  database/seeders/DemoBookingSeeder.php → app/Actions/CreateBooking.php
- `attemptBooking()` --calls--> `Unit`  [EXTRACTED]
  tests/Concurrency/CreateBookingConcurrencyTest.php → app/Models/Unit.php
- `makeScopeTestUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/CoveringNightScopeTest.php → app/Models/Unit.php
- `makePriceCalculatorUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/PriceCalculatorTest.php → app/Models/Unit.php
- `concurrencyPayload()` --references--> `Unit`  [EXTRACTED]
  tests/Concurrency/CreateBookingConcurrencyTest.php → app/Models/Unit.php

## Import Cycles
- None detected.

## Communities (160 total, 19 thin omitted)

### Community 0 - "ProfileController.php"
Cohesion: 0.21
Nodes (8): Controller, ProfileController, SecurityController, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Auth, Inertia\Inertia, Inertia\Response

### Community 1 - "ProfileValidationRules"
Cohesion: 0.38
Nodes (3): ProfileValidationRules, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique

### Community 2 - "PasswordInput.vue"
Cohesion: 0.14
Nodes (10): Props, inputRef, props, showPassword, Props, inputEmail, props, page (+2 more)

### Community 3 - "User"
Cohesion: 0.15
Nodes (9): User, AdminSeeder, Filament\Models\Contracts\FilamentUser, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Illuminate\Support\Facades\Hash (+1 more)

### Community 4 - "DialogContent.vue"
Cohesion: 0.06
Nodes (22): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+14 more)

### Community 5 - "What You Must Do When Invoked"
Cohesion: 0.08
Nodes (24): For /graphify add and --watch, For /graphify query, For the commit hook and native CLAUDE.md integration, For --update and --cluster-only, /graphify, Honesty Rules, Interpreter guard for subcommands, Part A - Structural extraction for code files (+16 more)

### Community 6 - "useAppearance.ts"
Cohesion: 0.12
Nodes (21): vue-i18n, vue-sonner, i18n, { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange() (+13 more)

### Community 7 - "Filament\Tables\Table"
Cohesion: 0.08
Nodes (22): AddonsTable, AmenitiesTable, BlockedDatesTable, FaqsTable, GalleryItemsTable, PageSectionsTable, PropertiesTable, RateRulesTable (+14 more)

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
Cohesion: 0.17
Nodes (15): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+7 more)

### Community 12 - "AdminPanelProvider.php"
Cohesion: 0.10
Nodes (17): AdminPanelProvider, Filament\Http\Middleware\Authenticate, Filament\Http\Middleware\AuthenticateSession, Filament\Http\Middleware\DisableBladeIconComponents, Filament\Http\Middleware\DispatchServingFilamentEvent, Filament\Navigation\NavigationGroup, Filament\Navigation\NavigationItem, Filament\PanelProvider (+9 more)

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
Cohesion: 0.10
Nodes (8): CancelBooking, PaymentProvider, Booking, BookingNightFactory, PaymentFactory, Filament\Forms\Components\CheckboxList, Filament\Tables\Filters\Filter, Illuminate\Database\Eloquent\SoftDeletes

### Community 17 - "vue"
Cohesion: 0.04
Nodes (51): vue, Props, props, props, props, props, props, props (+43 more)

### Community 18 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.08
Nodes (13): UnitRoom, AddonFactory, BookingFactory, FaqFactory, GalleryItemFactory, PageSectionFactory, PropertyFactory, RateRuleFactory (+5 more)

### Community 19 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 20 - "dependencies"
Cohesion: 0.12
Nodes (16): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, laravel-vite-plugin, @lucide/vue, motion-v (+8 more)

### Community 21 - "Carbon\CarbonInterface"
Cohesion: 0.16
Nodes (6): AvailabilityQuery, CreateBooking, PriceQuote, Carbon\CarbonInterface, Illuminate\Database\Query\Builder, InvalidArgumentException

### Community 22 - "@inertiajs/vue3"
Cohesion: 0.13
Nodes (13): @inertiajs/vue3, auth, mainNavItems, page, Props, { whenCurrentUrl }, Props, mainNavItems (+5 more)

### Community 24 - "Layout.vue"
Cohesion: 0.26
Nodes (10): currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl(), isCurrentUrl(), whenCurrentUrl(), UseCurrentUrlReturn, { isCurrentOrParentUrl } (+2 more)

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
Cohesion: 0.13
Nodes (12): HandleAppearance, HandleInertiaRequests, SetLocale, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets, Illuminate\Http\Request (+4 more)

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

### Community 35 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 36 - "Testimonial"
Cohesion: 0.13
Nodes (5): SettingKey, Faq, Setting, Testimonial, ContentSeeder

### Community 37 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 38 - "Visual first design"
Cohesion: 0.22
Nodes (8): Animasi (motion-v), Arah desain, Checklist sebelum selesai, Gambar, Hero, Mobile first, Mode gelap, Visual first design

### Community 39 - "UnitResource.php"
Cohesion: 0.14
Nodes (7): CreateUnit, EditUnit, ListUnits, UnitsTable, UnitEnum, UnitResource, Illuminate\Database\Eloquent\SoftDeletingScope

### Community 40 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

### Community 41 - "Xendit payments"
Cohesion: 0.25
Nodes (7): Alur, Konfigurasi, Pemasukan (laporan), Pembayaran masuk setelah booking `expired`, Test, Webhook, Xendit payments

### Community 42 - "ManageContent.php"
Cohesion: 0.15
Nodes (6): ManageContent, Filament\Pages\Page, Filament\Panel, Filament\Support\Components\Attributes\Unexposed, Filament\Tables\Concerns\InteractsWithTable, Filament\Tables\Contracts\HasTable

### Community 43 - "Unit"
Cohesion: 0.08
Nodes (7): Unit, BlockedDateFactory, Illuminate\Database\Eloquent\Relations\HasMany, concurrencyPayload(), makeScopeTestUnit(), makePriceCalculatorUnit(), bookingData()

### Community 44 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 45 - "BookingNight"
Cohesion: 0.13
Nodes (10): self, UnitNotAvailableException, BookingNight, Closure, Illuminate\Database\QueryException, Illuminate\Database\UniqueConstraintViolationException, Illuminate\Validation\ValidationException, RuntimeException (+2 more)

### Community 46 - "StayQueryRequest"
Cohesion: 0.19
Nodes (5): PriceCalculator, VillaBookingController, StayQueryRequest, Illuminate\Contracts\Validation\Validator, Illuminate\Http\JsonResponse

### Community 47 - "global.d.ts"
Cohesion: 0.20
Nodes (10): Auth, User, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core (+2 more)

### Community 48 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.19
Nodes (7): PasswordUpdateRequest, ProfileDeleteRequest, ProfileUpdateRequest, TwoFactorAuthenticationRequest, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Foundation\Http\FormRequest, Laravel\Fortify\InteractsWithTwoFactorState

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
Cohesion: 0.13
Nodes (7): AddonForm, AmenityForm, BlockedDateForm, BookingForm, FaqForm, RateRuleForm, Filament\Schemas\Schema

### Community 56 - "@lucide/vue"
Cohesion: 0.07
Nodes (21): @lucide/vue, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+13 more)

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

### Community 62 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.18
Nodes (14): BookingAddon, GalleryItem, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Scope, Illuminate\Database\Eloquent\Casts\Attribute, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsTo (+6 more)

### Community 63 - "Addon"
Cohesion: 0.12
Nodes (8): AddonPricingBasis, RateDayType, UnitType, Addon, RateRule, UnitCalendar, BookingAddonFactory, VillaSeeder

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
Cohesion: 0.09
Nodes (10): PageSection, ContentCacheObserver, PageSectionCache, DatabaseSeeder, PageSectionSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Eloquent\Builder, Illuminate\Database\Seeder (+2 more)

### Community 69 - "UserRole"
Cohesion: 0.24
Nodes (8): UserRole, RevenueOverview, Filament\Facades\Filament, Filament\Widgets\ChartWidget, Filament\Widgets\Concerns\InteractsWithPageFilters, Filament\Widgets\StatsOverviewWidget, Filament\Widgets\StatsOverviewWidget\Stat, Illuminate\Support\Number

### Community 70 - "SettingResource"
Cohesion: 0.14
Nodes (6): CreateSetting, EditSetting, ListSettings, SettingForm, UnitEnum, SettingResource

### Community 72 - "NavUser.vue"
Cohesion: 0.16
Nodes (11): { isMobile, state }, page, user, { getInitials }, Props, showAvatar, Props, getInitial() (+3 more)

### Community 77 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.10
Nodes (12): ListAddons, ListAmenities, ListBlockedDates, ListBookings, ListFaqs, ListGalleryItems, ListPageSections, ListProperties (+4 more)

### Community 78 - "DashboardPeriod"
Cohesion: 0.15
Nodes (3): BookingOperationsReport, DashboardPeriod, RevenueReport

### Community 79 - "AddonResource"
Cohesion: 0.25
Nodes (3): AddonResource, UnitEnum, CreateAddon

### Community 82 - "Sidebar.vue"
Cohesion: 0.09
Nodes (15): emits, forwarded, props, props, delegatedProps, props, props, props (+7 more)

### Community 83 - "Filament\Forms\Components\TextInput"
Cohesion: 0.28
Nodes (6): Filament\Forms\Components\DatePicker, Filament\Forms\Components\Select, Filament\Forms\Components\Textarea, Filament\Forms\Components\TextInput, Filament\Forms\Components\Toggle, Filament\Schemas\Components\Utilities\Get

### Community 107 - "BackedEnum"
Cohesion: 0.12
Nodes (8): AmenityResource, UnitEnum, BookingResource, UnitEnum, BookingsTable, BackedEnum, Filament\Resources\Resource, Filament\Support\Icons\Heroicon

### Community 108 - "PageSectionResource"
Cohesion: 0.12
Nodes (7): CreatePageSection, EditPageSection, PageSectionResource, UnitEnum, PageSectionForm, Filament\Actions\Action, Filament\Notifications\Notification

### Community 109 - "MediaAltFields"
Cohesion: 0.15
Nodes (5): GalleryItemForm, MediaAltFields, Filament\Forms\Components\SpatieMediaLibraryFileUpload, Spatie\MediaLibrary\MediaCollections\Models\Media, SpatieMediaLibraryFileUpload

### Community 110 - "AdminAccessTest.php"
Cohesion: 0.15
Nodes (4): RecentPayments, RevenueBySource, UpcomingBookings, Filament\Widgets\TableWidget

### Community 122 - "ExpireBookings"
Cohesion: 0.24
Nodes (6): ExpireBookings, ClearDemoBookingData, ExpireBookingsCommand, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command

### Community 124 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.09
Nodes (10): CreateAmenity, CreateBooking, GalleryItemResource, UnitEnum, CreateGalleryItem, CreateTestimonial, TestimonialsTable, UnitEnum (+2 more)

### Community 128 - "FaqResource"
Cohesion: 0.25
Nodes (3): FaqResource, UnitEnum, CreateFaq

### Community 129 - "BookingStatus"
Cohesion: 0.11
Nodes (9): BookingSource, BookingStatus, PaymentStatus, PaymentType, BlockedDate, Payment, Carbon\CarbonImmutable, DemoBookingSeeder (+1 more)

### Community 130 - "RateRuleResource"
Cohesion: 0.22
Nodes (3): CreateRateRule, UnitEnum, RateRuleResource

### Community 131 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 132 - "AppServiceProvider.php"
Cohesion: 0.15
Nodes (10): AppServiceProvider, Filament\Support\Facades\FilamentTimezone, Illuminate\Cache\RateLimiting\Limit, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\Gate, Illuminate\Support\Facades\RateLimiter, Illuminate\Support\ServiceProvider, Illuminate\Validation\Rules\Password (+2 more)

### Community 133 - "scripts"
Cohesion: 0.29
Nodes (7): scripts, build, build:ssr, check, check:fix, dev, types:check

### Community 136 - "Dashboard.vue"
Cohesion: 0.13
Nodes (18): altFor(), featured, hero, heroAlt, heroCta, heroEyebrow, heroImage, heroSubtitle (+10 more)

### Community 137 - "Badge.vue"
Cohesion: 0.15
Nodes (9): class-variance-authority, Props, uniqueErrors, props, props, AlertVariants, delegatedProps, props (+1 more)

### Community 138 - "Pest.php"
Cohesion: 0.20
Nodes (9): Illuminate\Database\Eloquent\Casts\Json, Illuminate\Foundation\Inspiring, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule, PHPUnit\Framework\Assert, concurrencyDatabaseAvailable(), refreshConcurrencyDatabase() (+1 more)

### Community 139 - "PasswordValidationRules"
Cohesion: 0.24
Nodes (6): CreateNewUser, ResetUserPassword, PasswordValidationRules, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 140 - "TranslatableFields"
Cohesion: 0.21
Nodes (3): PropertyForm, TestimonialForm, TranslatableFields

### Community 141 - "Illuminate\Support\Str"
Cohesion: 0.21
Nodes (4): UserFactory, Illuminate\Support\Str, Pdo\Mysql, static

### Community 144 - "button/index.ts"
Cohesion: 0.22
Nodes (6): passwordInput, Props, ButtonVariants, props, { isMobile, state, toggleSidebar }, props

### Community 145 - "Dashboard.php"
Cohesion: 0.24
Nodes (5): Dashboard, UnitEnum, Filament\Pages\Dashboard, Filament\Pages\Dashboard\Concerns\HasFiltersForm, Filament\Schemas\Components\Section

### Community 146 - "vite.config.ts"
Cohesion: 0.29
Nodes (6): @inertiajs/vite, laravel-vite-plugin, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

### Community 147 - "BlockedDateResource"
Cohesion: 0.25
Nodes (3): BlockedDateResource, UnitEnum, CreateBlockedDate

### Community 153 - "PropertyResource"
Cohesion: 0.25
Nodes (3): CreateProperty, UnitEnum, PropertyResource

### Community 154 - "CarbonImmutable"
Cohesion: 0.25
Nodes (4): Attribute, Attribute, self, CarbonImmutable

## Knowledge Gaps
- **540 isolated node(s):** `$schema`, `plugin`, `$schema`, `style`, `config` (+535 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 869 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **19 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Unit` connect `Unit` to `BookingStatus`, `AppServiceProvider.php`, `Pest.php`, `Booking`, `Illuminate\Database\Eloquent\Factories\Factory`, `Carbon\CarbonInterface`, `CarbonImmutable`, `.index`, `RevenueByUnit`, `Illuminate\Http\Request`, `Property`, `Testimonial`, `UnitResource.php`, `BookingNight`, `StayQueryRequest`, `Illuminate\Database\Eloquent\Model`, `Addon`, `PageSection`, `UserRole`, `BackedEnum`, `ExpireBookings`?**
  _High betweenness centrality (0.044) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `ProfileValidationRules`, `Laravel\Fortify\Features`, `PageSection`, `UserRole`, `AppServiceProvider.php`, `Testimonial`, `ManageContent.php`, `PasswordValidationRules`, `AdminPanelProvider.php`, `Illuminate\Support\Str`, `AdminAccessTest.php`, `BookingNight`, `Booking`, `Illuminate\Database\Eloquent\Model`?**
  _High betweenness centrality (0.042) - this node is a cross-community bridge._
- **Why does `vue` connect `vue` to `PasswordInput.vue`, `DialogContent.vue`, `useAppearance.ts`, `select/index.ts`, `Badge.vue`, `@vueuse/core`, `SidebarProvider.vue`, `TooltipContent.vue`, `Dashboard.vue`, `package.json`, `button/index.ts`, `@inertiajs/vue3`, `Layout.vue`, `reka-ui`, `SheetContent.vue`, `global.d.ts`, `@lucide/vue`, `types/index.ts`, `NavUser.vue`, `Sidebar.vue`?**
  _High betweenness centrality (0.040) - this node is a cross-community bridge._
- **What connects `$schema`, `plugin`, `$schema` to the rest of the system?**
  _540 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `PasswordInput.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.1396011396011396 - nodes in this community are weakly interconnected._
- **Should `DialogContent.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.06451612903225806 - nodes in this community are weakly interconnected._
- **Should `What You Must Do When Invoked` be split into smaller, more focused modules?**
  _Cohesion score 0.08 - nodes in this community are weakly interconnected._