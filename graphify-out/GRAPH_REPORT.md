# Graph Report - booking-villa-laravel-inertia  (2026-12-02)

## Corpus Check
- 514 files · ~78,042 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 18, .xml 2, .css 2)

## Summary
- 2106 nodes · 4458 edges · 153 communities (96 shown, 13 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 35 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `d7f677d2`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Filament\Tables\Columns\IconColumn
- SheetContent.vue
- button/index.ts
- User
- DialogContent.vue
- What You Must Do When Invoked
- app.ts
- Filament\Tables\Table
- select/index.ts
- @vueuse/core
- TooltipContent.vue
- SidebarProvider.vue
- AdminPanelProvider.php
- design.md — Coastal Tropical Luxury
- package.json
- compilerOptions
- Illuminate\Database\Eloquent\Factories\Factory
- vue
- Filament\Actions\CreateAction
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
- SettingKey
- graphify reference: extra exports and benchmark
- Visual first design
- FaqResource
- NavUser.vue
- Xendit payments
- GalleryItemResource
- SidebarMenuSkeleton.vue
- config
- Booking
- AppServiceProvider
- global.d.ts
- StayQueryRequest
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
- RateRule
- types/index.ts
- graphify reference: add a URL and watch a folder
- graphify reference: commit hook and native CLAUDE.md integration
- graphify reference: incremental update and cluster-only
- ContentCache
- BookingOperationsReport
- SettingResource
- FortifyServiceProvider.php
- Welcome.vue
- opencode.json
- graphify.js
- graphify reference: GitHub clone and cross-repo merge
- graphify reference: transcribe video and audio
- Filament\Resources\Pages\CreateRecord
- DashboardPeriod
- Illuminate\Http\Request
- extraction-spec.md
- create-booking.md
- Sidebar.vue
- Dashboard
- Filament\Resources\Resource
- PageSectionResource
- PublicSeoTest.php
- AdminAccessTest.php
- Illuminate\Database\Schema\Blueprint
- AddonResource
- Illuminate\Support\Str
- ManageContent.php
- BlockedDate
- RateRuleResource
- optionalDependencies
- PageSectionType
- Alert.vue
- Filament\Resources\Pages\ListRecords
- Unit
- UnitsTable.php
- UserRole
- lib/utils.ts
- BackedEnum
- BlockedDateResource
- scripts
- Illuminate\Support\Facades\Schema
- console.php
- User.php
- overrides

## God Nodes (most connected - your core abstractions)
1. `vue` - 110 edges
2. `Unit` - 99 edges
3. `cn()` - 90 edges
4. `reka-ui` - 73 edges
5. `User` - 70 edges
6. `Booking` - 67 edges
7. `DashboardPeriod` - 42 edges
8. `@vueuse/core` - 41 edges
9. `@inertiajs/vue3` - 35 edges
10. `PageSection` - 30 edges

## Surprising Connections (you probably didn't know these)
- `inertiaAssetVersion()` --calls--> `HandleInertiaRequests`  [EXTRACTED]
  tests/Feature/AdminAccessTest.php → app/Http/Middleware/HandleInertiaRequests.php
- `makeScopeTestUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/CoveringNightScopeTest.php → app/Models/Unit.php
- `makePriceCalculatorUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/PriceCalculatorTest.php → app/Models/Unit.php
- `DemoBookingSeeder` --references--> `CreateBooking`  [EXTRACTED]
  database/seeders/DemoBookingSeeder.php → app/Actions/CreateBooking.php
- `attemptBooking()` --calls--> `Unit`  [EXTRACTED]
  tests/Concurrency/CreateBookingConcurrencyTest.php → app/Models/Unit.php

## Import Cycles
- None detected.

## Communities (153 total, 13 thin omitted)

### Community 0 - "Filament\Tables\Columns\IconColumn"
Cohesion: 0.22
Nodes (3): AddonsTable, TestimonialsTable, Filament\Tables\Columns\IconColumn

### Community 1 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

### Community 2 - "button/index.ts"
Cohesion: 0.16
Nodes (11): passwordInput, Props, inputRef, props, showPassword, Props, inputEmail, props (+3 more)

### Community 3 - "User"
Cohesion: 0.09
Nodes (5): User, BlockedDatePolicy, BookingPolicy, UnitPolicy, Inertia\Testing\AssertableInertia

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
Cohesion: 0.13
Nodes (9): BlockedDatesTable, FaqsTable, GalleryItemsTable, PropertiesTable, RateRulesTable, SettingsTable, Filament\Actions\EditAction, Filament\Tables\Columns\TextColumn (+1 more)

### Community 8 - "select/index.ts"
Cohesion: 0.07
Nodes (19): emits, forwarded, props, delegatedProps, emits, forwarded, props, props (+11 more)

### Community 9 - "@vueuse/core"
Cohesion: 0.05
Nodes (34): class-variance-authority, @vueuse/core, delegatedProps, props, BadgeVariants, delegatedProps, props, navigationMenuTriggerStyle (+26 more)

### Community 10 - "TooltipContent.vue"
Cohesion: 0.14
Nodes (9): emits, forwarded, props, delegatedProps, emits, forwarded, props, props (+1 more)

### Community 11 - "SidebarProvider.vue"
Cohesion: 0.11
Nodes (19): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+11 more)

### Community 12 - "AdminPanelProvider.php"
Cohesion: 0.09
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
Cohesion: 0.06
Nodes (16): AddonPricingBasis, UnitType, AddonFactory, AmenityFactory, BlockedDateFactory, BookingAddonFactory, FaqFactory, GalleryItemFactory (+8 more)

### Community 17 - "vue"
Cohesion: 0.06
Nodes (26): vue, className, Props, SidebarMenuButtonVariants, props, props, props, props (+18 more)

### Community 18 - "Filament\Actions\CreateAction"
Cohesion: 0.18
Nodes (10): AmenitiesTable, AmenitiesRelationManager, RateRulesRelationManager, UnitRoomsRelationManager, Filament\Actions\AttachAction, Filament\Actions\BulkActionGroup, Filament\Actions\CreateAction, Filament\Actions\DeleteBulkAction (+2 more)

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
Cohesion: 0.12
Nodes (15): @inertiajs/vue3, vue-i18n, auth, mainNavItems, page, Props, { whenCurrentUrl }, Props (+7 more)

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
Cohesion: 0.11
Nodes (14): DashboardController, HomeController, HandleAppearance, SetLocale, Closure, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware (+6 more)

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
Cohesion: 0.14
Nodes (9): Illuminate\Auth\Events\Verified, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Foundation\Testing\TestCase, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\Notification, Illuminate\Support\Facades\URL, Laravel\Fortify\Features (+1 more)

### Community 34 - "PageSection"
Cohesion: 0.14
Nodes (6): PublicHomeData, PublicPageSectionResource, PageSection, MarkdownContent, PageSectionCache, Illuminate\Support\Facades\Cache

### Community 35 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 37 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 38 - "Visual first design"
Cohesion: 0.22
Nodes (8): Animasi (motion-v), Arah desain, Checklist sebelum selesai, Gambar, Hero, Mobile first, Mode gelap, Visual first design

### Community 39 - "FaqResource"
Cohesion: 0.17
Nodes (5): FaqResource, UnitEnum, CreateFaq, EditFaq, ListFaqs

### Community 40 - "NavUser.vue"
Cohesion: 0.16
Nodes (11): { isMobile, state }, page, user, { getInitials }, Props, showAvatar, Props, getInitial() (+3 more)

### Community 41 - "Xendit payments"
Cohesion: 0.25
Nodes (7): Alur, Konfigurasi, Pemasukan (laporan), Pembayaran masuk setelah booking `expired`, Test, Webhook, Xendit payments

### Community 42 - "GalleryItemResource"
Cohesion: 0.17
Nodes (5): GalleryItemResource, UnitEnum, CreateGalleryItem, EditGalleryItem, ListGalleryItems

### Community 43 - "SidebarMenuSkeleton.vue"
Cohesion: 0.29
Nodes (4): props, width, props, SkeletonProps

### Community 44 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 45 - "Booking"
Cohesion: 0.07
Nodes (11): CancelBooking, ExpireBookings, Booking, Attribute, BookingNight, Attribute, CarbonImmutable, BookingNightFactory (+3 more)

### Community 47 - "global.d.ts"
Cohesion: 0.19
Nodes (12): Auth, User, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core (+4 more)

### Community 48 - "StayQueryRequest"
Cohesion: 0.05
Nodes (28): CreateNewUser, ResetUserPassword, PasswordValidationRules, ProfileValidationRules, Controller, ProfileController, SecurityController, VillaBookingController (+20 more)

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
Nodes (21): AddonForm, AmenityForm, FaqForm, GalleryItemForm, PropertyForm, TestimonialForm, UnitForm, MediaAltFields (+13 more)

### Community 56 - "@lucide/vue"
Cohesion: 0.07
Nodes (21): @lucide/vue, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+13 more)

### Community 57 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.11
Nodes (11): EditAddon, EditBooking, CreateProperty, EditProperty, ListProperties, UnitEnum, PropertyResource, Filament\Actions\DeleteAction (+3 more)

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
Cohesion: 0.08
Nodes (25): Addon, Amenity, BookingAddon, Faq, GalleryItem, Property, Setting, Testimonial (+17 more)

### Community 63 - "RateRule"
Cohesion: 0.16
Nodes (5): RateDayType, RateRule, RateRuleFactory, VillaSeeder, Illuminate\Support\Carbon

### Community 64 - "types/index.ts"
Cohesion: 0.22
Nodes (7): Props, Props, Props, Props, { breadcrumbs = [] }, BreadcrumbItem, AppVariant

### Community 65 - "graphify reference: add a URL and watch a folder"
Cohesion: 0.50
Nodes (3): For /graphify add, For --watch, graphify reference: add a URL and watch a folder

### Community 66 - "graphify reference: commit hook and native CLAUDE.md integration"
Cohesion: 0.50
Nodes (3): For git commit hook, For native CLAUDE.md integration, graphify reference: commit hook and native CLAUDE.md integration

### Community 67 - "graphify reference: incremental update and cluster-only"
Cohesion: 0.50
Nodes (3): For --cluster-only, For --update (incremental re-extraction), graphify reference: incremental update and cluster-only

### Community 68 - "ContentCache"
Cohesion: 0.22
Nodes (4): ContentCache, ContentCacheObserver, DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents

### Community 69 - "BookingOperationsReport"
Cohesion: 0.16
Nodes (6): BookingOperations, RevenueOverview, BookingOperationsReport, Filament\Widgets\StatsOverviewWidget, Filament\Widgets\StatsOverviewWidget\Stat, Illuminate\Support\Number

### Community 70 - "SettingResource"
Cohesion: 0.14
Nodes (6): CreateSetting, EditSetting, ListSettings, SettingForm, UnitEnum, SettingResource

### Community 71 - "FortifyServiceProvider.php"
Cohesion: 0.21
Nodes (6): FortifyServiceProvider, Illuminate\Cache\RateLimiting\Limit, Illuminate\Support\Facades\RateLimiter, Illuminate\Support\ServiceProvider, Laravel\Fortify\Contracts\LoginResponse, Laravel\Fortify\Fortify

### Community 72 - "Welcome.vue"
Cohesion: 0.06
Nodes (38): motion-v, description, image, locale, page, props, site, title (+30 more)

### Community 77 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.15
Nodes (8): CreateBooking, CreateUnit, EditUnit, ListUnits, UnitEnum, UnitResource, Filament\Resources\Pages\CreateRecord, Illuminate\Database\Eloquent\SoftDeletingScope

### Community 78 - "DashboardPeriod"
Cohesion: 0.08
Nodes (10): RecentPayments, RevenueBySource, RevenueByUnit, RevenueChart, DashboardPeriod, self, RevenueReport, Filament\Facades\Filament (+2 more)

### Community 79 - "Illuminate\Http\Request"
Cohesion: 0.15
Nodes (10): PublicSettingsResource, PublicSiteResource, PublicTestimonialResource, PublicUnitResource, PublicCanonical, PublicImageData, PublicTranslation, Illuminate\Database\Eloquent\Collection (+2 more)

### Community 82 - "Sidebar.vue"
Cohesion: 0.09
Nodes (15): emits, forwarded, props, props, delegatedProps, props, props, props (+7 more)

### Community 83 - "Dashboard"
Cohesion: 0.25
Nodes (4): Dashboard, UnitEnum, Filament\Pages\Dashboard, Filament\Pages\Dashboard\Concerns\HasFiltersForm

### Community 107 - "Filament\Resources\Resource"
Cohesion: 0.14
Nodes (6): BookingResource, UnitEnum, ListBookings, BookingForm, BookingsTable, Filament\Resources\Resource

### Community 108 - "PageSectionResource"
Cohesion: 0.11
Nodes (8): CreatePageSection, EditPageSection, ListPageSections, PageSectionResource, UnitEnum, PageSectionForm, Filament\Actions\Action, Filament\Notifications\Notification

### Community 109 - "PublicSeoTest.php"
Cohesion: 0.16
Nodes (10): Illuminate\Support\Facades\Http, Illuminate\Support\Facades\Storage, Illuminate\Support\Facades\Vite, Inertia\Ssr\BundleDetector, Inertia\Ssr\SsrErrorType, Inertia\Ssr\SsrRenderFailed, Mockery\MockInterface, Spatie\MediaLibrary\MediaCollections\Models\Media (+2 more)

### Community 110 - "AdminAccessTest.php"
Cohesion: 0.27
Nodes (5): UpcomingBookings, HandleInertiaRequests, Filament\Widgets\TableWidget, Inertia\Middleware, inertiaAssetVersion()

### Community 124 - "AddonResource"
Cohesion: 0.19
Nodes (5): AddonResource, UnitEnum, CreateAddon, ListAddons, Filament\Support\Icons\Heroicon

### Community 128 - "ManageContent.php"
Cohesion: 0.16
Nodes (6): ManageContent, Filament\Pages\Page, Filament\Panel, Filament\Support\Components\Attributes\Unexposed, Filament\Tables\Concerns\InteractsWithTable, Filament\Tables\Contracts\HasTable

### Community 129 - "BlockedDate"
Cohesion: 0.08
Nodes (15): ClearDemoBookingData, ExpireBookingsCommand, PaymentProvider, PaymentStatus, PaymentType, BlockedDate, Payment, Carbon\CarbonImmutable (+7 more)

### Community 130 - "RateRuleResource"
Cohesion: 0.13
Nodes (6): CreateRateRule, EditRateRule, ListRateRules, UnitEnum, RateRuleResource, RateRuleForm

### Community 131 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 134 - "PageSectionType"
Cohesion: 0.17
Nodes (3): PageSectionType, PageSectionsTable, SectionRegistry

### Community 135 - "Alert.vue"
Cohesion: 0.25
Nodes (5): Props, uniqueErrors, props, props, AlertVariants

### Community 136 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.17
Nodes (6): AmenityResource, UnitEnum, CreateAmenity, EditAmenity, ListAmenities, Filament\Resources\Pages\ListRecords

### Community 138 - "Unit"
Cohesion: 0.09
Nodes (16): Unit, BookingFactory, Illuminate\Database\Eloquent\Relations\HasMany, Illuminate\Database\Eloquent\SoftDeletes, PHPUnit\Framework\Assert, RuntimeException, attemptBooking(), concurrencyPayload() (+8 more)

### Community 141 - "UserRole"
Cohesion: 0.18
Nodes (5): UserRole, AdminSeeder, PageSectionSeeder, Illuminate\Database\Seeder, Illuminate\Support\Facades\Hash

### Community 144 - "lib/utils.ts"
Cohesion: 0.06
Nodes (26): Props, props, props, props, props, props, props, props (+18 more)

### Community 146 - "BackedEnum"
Cohesion: 0.17
Nodes (6): CreateTestimonial, EditTestimonial, ListTestimonials, UnitEnum, TestimonialResource, BackedEnum

### Community 147 - "BlockedDateResource"
Cohesion: 0.15
Nodes (6): BlockedDateResource, UnitEnum, CreateBlockedDate, EditBlockedDate, ListBlockedDates, BlockedDateForm

### Community 148 - "scripts"
Cohesion: 0.25
Nodes (8): scripts, build, build:ssr, check, check:fix, dev, test:js, types:check

### Community 149 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.29
Nodes (3): Illuminate\Database\Eloquent\Casts\Json, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Support\Facades\Schema

### Community 153 - "console.php"
Cohesion: 0.50
Nodes (3): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 155 - "User.php"
Cohesion: 0.24
Nodes (6): UserFactory, Filament\Models\Contracts\FilamentUser, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, static

## Knowledge Gaps
- **560 isolated node(s):** `$schema`, `plugin`, `$schema`, `style`, `config` (+555 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 902 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **13 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Unit` connect `Unit` to `BlockedDate`, `PageSection`, `User`, `PageSectionResource`, `Booking`, `Filament\Resources\Pages\CreateRecord`, `DashboardPeriod`, `StayQueryRequest`, `Illuminate\Http\Request`, `UserRole`, `Illuminate\Database\Eloquent\Factories\Factory`, `PublicSeoTest.php`, `BookingsTable.php`, `Illuminate\Database\Eloquent\Model`, `RateRule`?**
  _High betweenness centrality (0.078) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `ManageContent.php`, `Laravel\Fortify\Features`, `BookingOperationsReport`, `FortifyServiceProvider.php`, `AdminPanelProvider.php`, `UserRole`, `AdminAccessTest.php`, `DashboardPeriod`, `StayQueryRequest`, `PublicSeoTest.php`, `Booking`, `BookingsTable.php`, `User.php`, `bootstrap/app.php`, `Illuminate\Database\Eloquent\Model`?**
  _High betweenness centrality (0.046) - this node is a cross-community bridge._
- **Why does `Booking` connect `Booking` to `BlockedDate`, `User`, `BookingOperationsReport`, `Unit`, `Filament\Resources\Resource`, `AdminAccessTest.php`, `Illuminate\Database\Eloquent\Factories\Factory`, `BookingsTable.php`, `Illuminate\Database\Eloquent\Model`?**
  _High betweenness centrality (0.042) - this node is a cross-community bridge._
- **What connects `$schema`, `plugin`, `$schema` to the rest of the system?**
  _560 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.08677098150782361 - nodes in this community are weakly interconnected._
- **Should `DialogContent.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.06060606060606061 - nodes in this community are weakly interconnected._
- **Should `What You Must Do When Invoked` be split into smaller, more focused modules?**
  _Cohesion score 0.08 - nodes in this community are weakly interconnected._