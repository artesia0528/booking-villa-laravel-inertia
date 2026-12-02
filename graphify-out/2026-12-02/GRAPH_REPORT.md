# Graph Report - booking-villa-laravel-inertia  (2026-12-02)

## Corpus Check
- 527 files · ~81,705 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 18, .xml 2, .css 2)

## Summary
- 2173 nodes · 4605 edges · 161 communities (102 shown, 15 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 35 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `407be03b`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProfileController.php
- DashboardPeriod
- button/index.ts
- User
- DialogContent.vue
- What You Must Do When Invoked
- useAppearance.ts
- Filament\Tables\Table
- reka-ui
- NavigationMenu.vue
- SidebarMenuButton.vue
- SidebarProvider.vue
- AdminPanelProvider.php
- design.md — Coastal Tropical Luxury
- package.json
- compilerOptions
- Unit
- vue
- AppServiceProvider.php
- aliases
- dependencies
- BookingsTable.php
- @inertiajs/vue3
- Illuminate\Database\Migrations\Migration
- Layout.vue
- @vueuse/core
- require
- scripts
- PasswordValidationRules
- bootstrap/app.php
- composer.json
- require-dev
- Booking engine
- Laravel\Fortify\Features
- Illuminate\Support\Str
- devDependencies
- Faq
- graphify reference: extra exports and benchmark
- Visual first design
- Filament\Resources\Resource
- @lucide/vue
- Xendit payments
- BlockedDateResource
- PageSection
- config
- Booking
- AppServiceProvider
- global.d.ts
- ProfileValidationRules
- Dua bahasa (id / en)
- Filament admin
- graphify reference: query, path, explain
- Sinkronisasi iCal
- Inertia + Vue frontend (sisi publik)
- CMS section halaman
- Filament\Schemas\Schema
- Checkbox.vue
- Filament\Resources\Pages\EditRecord
- psr-4
- laravel
- logging.php
- Domain model villa
- Illuminate\Database\Eloquent\Model
- Addon
- sidebar/index.ts
- graphify reference: add a URL and watch a folder
- graphify reference: commit hook and native CLAUDE.md integration
- graphify reference: incremental update and cluster-only
- ContentCache
- GalleryItemResource
- SettingResource
- FortifyServiceProvider.php
- localeFrom
- opencode.json
- graphify.js
- graphify reference: GitHub clone and cross-repo merge
- graphify reference: transcribe video and audio
- dropdown-menu/index.ts
- RevenueReport
- Illuminate\Http\Request
- extraction-spec.md
- create-booking.md
- SheetContent.vue
- public.ts
- Illuminate\Support\Facades\Schema
- UnitResource.php
- PageSectionResource
- PublicSeoTest.php
- ManageContent.php
- Illuminate\Database\Schema\Blueprint
- Filament\Resources\Pages\CreateRecord
- Carbon\CarbonImmutable
- StayQueryRequest
- ExpireBookings
- RateRuleResource
- optionalDependencies
- Illuminate\Database\Eloquent\Factories\Factory
- app.ts
- PageSectionType
- Badge.vue
- AmenityResource
- Illuminate\Database\Eloquent\Builder
- Pest.php
- PublicLayout.vue
- Carbon\CarbonInterface
- UserRole
- AdminAccessTest.php
- BackedEnum
- Filament\Resources\Pages\ListRecords
- CarbonImmutable
- BlockedDate
- Welcome.vue
- .payload
- PropertyResource
- AdminPanelProvider
- FortifyServiceProvider
- AppHead.vue

## God Nodes (most connected - your core abstractions)
1. `vue` - 117 edges
2. `Unit` - 102 edges
3. `cn()` - 90 edges
4. `reka-ui` - 73 edges
5. `User` - 70 edges
6. `Booking` - 67 edges
7. `DashboardPeriod` - 42 edges
8. `@vueuse/core` - 41 edges
9. `PageSection` - 37 edges
10. `@inertiajs/vue3` - 37 edges

## Surprising Connections (you probably didn't know these)
- `makePriceCalculatorUnit()` --calls--> `Unit`  [EXTRACTED]
  tests/Feature/PriceCalculatorTest.php → app/Models/Unit.php
- `DemoBookingSeeder` --references--> `CreateBooking`  [EXTRACTED]
  database/seeders/DemoBookingSeeder.php → app/Actions/CreateBooking.php
- `inertiaAssetVersion()` --calls--> `HandleInertiaRequests`  [EXTRACTED]
  tests/Feature/AdminAccessTest.php → app/Http/Middleware/HandleInertiaRequests.php
- `createFeaturedSection()` --calls--> `PageSection`  [EXTRACTED]
  tests/Feature/HomeSectionsTest.php → app/Models/PageSection.php
- `createTestimonialsSection()` --calls--> `PageSection`  [EXTRACTED]
  tests/Feature/HomeSectionsTest.php → app/Models/PageSection.php

## Import Cycles
- None detected.

## Communities (161 total, 15 thin omitted)

### Community 0 - "ProfileController.php"
Cohesion: 0.17
Nodes (7): ProfileController, ProfileUpdateRequest, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\Route

### Community 1 - "DashboardPeriod"
Cohesion: 0.13
Nodes (7): BookingOperations, RevenueOverview, BookingOperationsReport, DashboardPeriod, Filament\Widgets\StatsOverviewWidget, Filament\Widgets\StatsOverviewWidget\Stat, Illuminate\Support\Number

### Community 2 - "button/index.ts"
Cohesion: 0.16
Nodes (11): passwordInput, Props, inputRef, props, showPassword, Props, inputEmail, props (+3 more)

### Community 3 - "User"
Cohesion: 0.09
Nodes (8): User, BookingPolicy, UnitPolicy, Filament\Models\Contracts\FilamentUser, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Inertia\Testing\AssertableInertia

### Community 4 - "DialogContent.vue"
Cohesion: 0.06
Nodes (22): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+14 more)

### Community 5 - "What You Must Do When Invoked"
Cohesion: 0.08
Nodes (24): For /graphify add and --watch, For /graphify query, For the commit hook and native CLAUDE.md integration, For --update and --cluster-only, /graphify, Honesty Rules, Interpreter guard for subcommands, Part A - Structural extraction for code files (+16 more)

### Community 6 - "useAppearance.ts"
Cohesion: 0.23
Nodes (13): { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery(), prefersDark() (+5 more)

### Community 7 - "Filament\Tables\Table"
Cohesion: 0.13
Nodes (17): AmenitiesTable, PageSectionsTable, RateRulesTable, AmenitiesRelationManager, RateRulesRelationManager, UnitRoomsRelationManager, UnitsTable, Filament\Actions\AttachAction (+9 more)

### Community 8 - "reka-ui"
Cohesion: 0.05
Nodes (35): reka-ui, props, delegatedProps, props, props, emits, forwarded, props (+27 more)

### Community 9 - "NavigationMenu.vue"
Cohesion: 0.06
Nodes (27): navigationMenuTriggerStyle, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+19 more)

### Community 10 - "SidebarMenuButton.vue"
Cohesion: 0.10
Nodes (15): SidebarMenuButtonVariants, delegatedProps, { isMobile, state }, props, props, SidebarMenuButtonProps, emits, forwarded (+7 more)

### Community 11 - "SidebarProvider.vue"
Cohesion: 0.14
Nodes (17): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+9 more)

### Community 12 - "AdminPanelProvider.php"
Cohesion: 0.12
Nodes (16): Filament\Auth\Http\Responses\Contracts\LogoutResponse, Filament\Http\Middleware\Authenticate, Filament\Http\Middleware\AuthenticateSession, Filament\Http\Middleware\DisableBladeIconComponents, Filament\Http\Middleware\DispatchServingFilamentEvent, Filament\Navigation\NavigationGroup, Filament\Navigation\NavigationItem, Filament\Support\Colors\Color (+8 more)

### Community 13 - "design.md — Coastal Tropical Luxury"
Cohesion: 0.10
Nodes (20): 10. Implementasi Tailwind v4, 11. Panel admin (Filament), 12. Jangan, 1. Karakter, 2. Warna, 3. Tipografi, 4. Bentuk dan ruang, 5. Komponen (+12 more)

### Community 14 - "package.json"
Cohesion: 0.08
Nodes (29): overrides, vite, private, $schema, type, clsx, concurrently, fontaine (+21 more)

### Community 15 - "compilerOptions"
Cohesion: 0.10
Nodes (20): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+12 more)

### Community 16 - "Unit"
Cohesion: 0.11
Nodes (7): Unit, BlockedDateFactory, RateRuleFactory, UnitCalendarFactory, UnitRoomFactory, Illuminate\Database\Eloquent\Relations\HasMany, makeScopeTestUnit()

### Community 17 - "vue"
Cohesion: 0.04
Nodes (49): vue, props, props, props, props, props, props, props (+41 more)

### Community 18 - "AppServiceProvider.php"
Cohesion: 0.12
Nodes (10): UnitType, PublicSettingsResource, Property, Setting, UnitFactory, Filament\Support\Facades\FilamentTimezone, Illuminate\Database\Eloquent\Collection, Illuminate\Support\Facades\Date (+2 more)

### Community 19 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 20 - "dependencies"
Cohesion: 0.12
Nodes (16): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, laravel-vite-plugin, @lucide/vue, motion-v (+8 more)

### Community 21 - "BookingsTable.php"
Cohesion: 0.12
Nodes (11): CreateBooking, PriceCalculator, AddonPricingBasis, BookingSource, self, UnitNotAvailableException, PriceQuote, Filament\Forms\Components\CheckboxList (+3 more)

### Community 22 - "@inertiajs/vue3"
Cohesion: 0.13
Nodes (13): @inertiajs/vue3, vue-i18n, Props, mainNavItems, { locale, t }, options, page, switchTo() (+5 more)

### Community 24 - "Layout.vue"
Cohesion: 0.26
Nodes (10): currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl(), isCurrentUrl(), whenCurrentUrl(), UseCurrentUrlReturn, { isCurrentOrParentUrl } (+2 more)

### Community 25 - "@vueuse/core"
Cohesion: 0.05
Nodes (31): @vueuse/core, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+23 more)

### Community 26 - "require"
Cohesion: 0.13
Nodes (15): require, filament/filament, filament/spatie-laravel-media-library-plugin, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker (+7 more)

### Community 27 - "scripts"
Cohesion: 0.15
Nodes (13): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+5 more)

### Community 28 - "PasswordValidationRules"
Cohesion: 0.17
Nodes (9): PasswordValidationRules, SecurityController, PasswordUpdateRequest, ProfileDeleteRequest, TwoFactorAuthenticationRequest, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Foundation\Http\FormRequest, Illuminate\Validation\Rules\Password (+1 more)

### Community 29 - "bootstrap/app.php"
Cohesion: 0.12
Nodes (12): HandleAppearance, SetLocale, Closure, Illuminate\Auth\Events\Verified, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets (+4 more)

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
Nodes (6): Illuminate\Auth\Notifications\ResetPassword, Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Foundation\Testing\TestCase, Illuminate\Support\Facades\Notification, Laravel\Fortify\Features, TestCase

### Community 34 - "Illuminate\Support\Str"
Cohesion: 0.20
Nodes (3): MarkdownContent, Illuminate\Support\Str, Pdo\Mysql

### Community 35 - "devDependencies"
Cohesion: 0.18
Nodes (11): devDependencies, concurrently, fontaine, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite (+3 more)

### Community 36 - "Faq"
Cohesion: 0.23
Nodes (4): Faq, AdminSeeder, ContentSeeder, Illuminate\Database\Seeder

### Community 37 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 38 - "Visual first design"
Cohesion: 0.22
Nodes (8): Animasi (motion-v), Arah desain, Checklist sebelum selesai, Gambar, Hero, Mobile first, Mode gelap, Visual first design

### Community 39 - "Filament\Resources\Resource"
Cohesion: 0.16
Nodes (6): FaqResource, UnitEnum, CreateFaq, EditFaq, FaqsTable, Filament\Resources\Resource

### Community 40 - "@lucide/vue"
Cohesion: 0.10
Nodes (19): @lucide/vue, auth, mainNavItems, page, Props, { whenCurrentUrl }, { isMobile, state }, page (+11 more)

### Community 41 - "Xendit payments"
Cohesion: 0.25
Nodes (7): Alur, Konfigurasi, Pemasukan (laporan), Pembayaran masuk setelah booking `expired`, Test, Webhook, Xendit payments

### Community 42 - "BlockedDateResource"
Cohesion: 0.13
Nodes (7): BlockedDateResource, UnitEnum, CreateBlockedDate, EditBlockedDate, ListBlockedDates, BlockedDateForm, BlockedDatesTable

### Community 43 - "PageSection"
Cohesion: 0.12
Nodes (11): PageSection, Testimonial, MediaConversions, PageSectionCache, PageSectionSeeder, Illuminate\Support\Facades\Cache, Spatie\Image\Enums\Fit, createFeaturedSection() (+3 more)

### Community 44 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 45 - "Booking"
Cohesion: 0.09
Nodes (10): CancelBooking, BookingStatus, Booking, BookingNight, BookingFactory, BookingNightFactory, Illuminate\Database\Eloquent\SoftDeletes, Illuminate\Database\QueryException (+2 more)

### Community 47 - "global.d.ts"
Cohesion: 0.19
Nodes (12): Auth, User, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core (+4 more)

### Community 48 - "ProfileValidationRules"
Cohesion: 0.17
Nodes (8): CreateNewUser, ResetUserPassword, ProfileValidationRules, Illuminate\Support\Facades\Validator, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\ResetsUserPasswords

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
Cohesion: 0.07
Nodes (21): Dashboard, UnitEnum, AddonForm, AmenityForm, FaqForm, GalleryItemForm, PropertyForm, UnitForm (+13 more)

### Community 56 - "Checkbox.vue"
Cohesion: 0.33
Nodes (4): delegatedProps, emits, forwarded, props

### Community 57 - "Filament\Resources\Pages\EditRecord"
Cohesion: 0.14
Nodes (9): EditAddon, EditBooking, EditUnit, UnitEnum, UnitResource, Filament\Actions\DeleteAction, Filament\Actions\ForceDeleteAction, Filament\Actions\RestoreAction (+1 more)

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
Cohesion: 0.12
Nodes (14): Amenity, BookingAddon, GalleryItem, UnitRoom, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Scope, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Model (+6 more)

### Community 63 - "Addon"
Cohesion: 0.14
Nodes (6): RateDayType, Addon, RateRule, UnitCalendar, VillaSeeder, makePriceCalculatorUnit()

### Community 64 - "sidebar/index.ts"
Cohesion: 0.17
Nodes (10): className, Props, Props, Props, Props, Props, Props, { breadcrumbs = [] } (+2 more)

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
Cohesion: 0.18
Nodes (4): ContentCache, ContentCacheObserver, DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents

### Community 69 - "GalleryItemResource"
Cohesion: 0.15
Nodes (6): GalleryItemResource, UnitEnum, CreateGalleryItem, EditGalleryItem, ListGalleryItems, GalleryItemsTable

### Community 70 - "SettingResource"
Cohesion: 0.09
Nodes (8): SettingKey, CreateSetting, EditSetting, ListSettings, SettingForm, UnitEnum, SettingResource, SettingsTable

### Community 71 - "FortifyServiceProvider.php"
Cohesion: 0.16
Nodes (10): Controller, DashboardController, HomeController, Illuminate\Cache\RateLimiting\Limit, Illuminate\Support\Facades\RateLimiter, Inertia\Inertia, Inertia\Response, Laravel\Fortify\Contracts\LoginResponse (+2 more)

### Community 72 - "localeFrom"
Cohesion: 0.25
Nodes (7): locale, locale, locale, locale, localeFrom(), locales, locale

### Community 77 - "dropdown-menu/index.ts"
Cohesion: 0.11
Nodes (12): emits, forwarded, props, props, emits, forwarded, props, emits (+4 more)

### Community 78 - "RevenueReport"
Cohesion: 0.11
Nodes (7): RevenueBySource, RevenueByUnit, RevenueChart, RevenueReport, Filament\Facades\Filament, Filament\Widgets\ChartWidget, Filament\Widgets\Concerns\InteractsWithPageFilters

### Community 79 - "Illuminate\Http\Request"
Cohesion: 0.14
Nodes (10): PublicPageSectionResource, PublicSiteResource, PublicTestimonialResource, PublicUnitResource, PublicCanonical, PublicImageData, PublicTranslation, Illuminate\Http\Request (+2 more)

### Community 82 - "SheetContent.vue"
Cohesion: 0.07
Nodes (22): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+14 more)

### Community 83 - "public.ts"
Cohesion: 0.09
Nodes (26): alt, page, props, srcset, component, props, registry, skip (+18 more)

### Community 107 - "UnitResource.php"
Cohesion: 0.13
Nodes (7): BookingResource, UnitEnum, ListBookings, BookingForm, BookingsTable, Filament\Support\Icons\Heroicon, Illuminate\Database\Eloquent\SoftDeletingScope

### Community 108 - "PageSectionResource"
Cohesion: 0.11
Nodes (7): CreatePageSection, EditPageSection, PageSectionResource, UnitEnum, PageSectionForm, Filament\Actions\Action, Filament\Notifications\Notification

### Community 109 - "PublicSeoTest.php"
Cohesion: 0.14
Nodes (12): Filament\Forms\Components\SpatieMediaLibraryFileUpload, Illuminate\Support\Facades\Http, Illuminate\Support\Facades\Storage, Illuminate\Support\Facades\Vite, Inertia\Ssr\BundleDetector, Inertia\Ssr\SsrErrorType, Inertia\Ssr\SsrRenderFailed, Mockery\MockInterface (+4 more)

### Community 110 - "ManageContent.php"
Cohesion: 0.16
Nodes (6): ManageContent, Filament\Pages\Page, Filament\Panel, Filament\Support\Components\Attributes\Unexposed, Filament\Tables\Concerns\InteractsWithTable, Filament\Tables\Contracts\HasTable

### Community 124 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.13
Nodes (8): AddonResource, UnitEnum, CreateAddon, ListAddons, AddonsTable, CreateBooking, CreateUnit, Filament\Resources\Pages\CreateRecord

### Community 125 - "Carbon\CarbonImmutable"
Cohesion: 0.17
Nodes (8): PaymentProvider, PaymentStatus, PaymentType, Payment, Carbon\CarbonImmutable, PaymentFactory, DemoBookingSeeder, Illuminate\Support\Facades\DB

### Community 128 - "StayQueryRequest"
Cohesion: 0.21
Nodes (4): VillaBookingController, StayQueryRequest, Illuminate\Contracts\Validation\Validator, Illuminate\Http\JsonResponse

### Community 129 - "ExpireBookings"
Cohesion: 0.22
Nodes (6): ExpireBookings, ClearDemoBookingData, ExpireBookingsCommand, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command

### Community 130 - "RateRuleResource"
Cohesion: 0.12
Nodes (6): CreateRateRule, EditRateRule, ListRateRules, UnitEnum, RateRuleResource, RateRuleForm

### Community 131 - "optionalDependencies"
Cohesion: 0.12
Nodes (16): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc (+8 more)

### Community 132 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.10
Nodes (10): AddonFactory, AmenityFactory, BookingAddonFactory, FaqFactory, GalleryItemFactory, PageSectionFactory, PropertyFactory, SettingFactory (+2 more)

### Community 133 - "app.ts"
Cohesion: 0.09
Nodes (14): vue-sonner, i18n, initialLocale, props, reveal, ClassList, directive, DirectiveHooks (+6 more)

### Community 134 - "PageSectionType"
Cohesion: 0.23
Nodes (3): PageSectionType, SectionRegistry, Filament\Forms\Components\MarkdownEditor

### Community 135 - "Badge.vue"
Cohesion: 0.18
Nodes (8): class-variance-authority, Props, uniqueErrors, props, AlertVariants, delegatedProps, props, BadgeVariants

### Community 136 - "AmenityResource"
Cohesion: 0.17
Nodes (5): AmenityResource, UnitEnum, CreateAmenity, EditAmenity, ListAmenities

### Community 138 - "Pest.php"
Cohesion: 0.14
Nodes (18): Illuminate\Database\Eloquent\Casts\Json, Illuminate\Foundation\Inspiring, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule, PHPUnit\Framework\Assert, RuntimeException, attemptBooking() (+10 more)

### Community 139 - "PublicLayout.vue"
Cohesion: 0.13
Nodes (15): anchorClick(), followAnchor(), homeUrl, isTop, menuOpen, navigation, overlapsHero, page (+7 more)

### Community 140 - "Carbon\CarbonInterface"
Cohesion: 0.30
Nodes (3): AvailabilityQuery, Carbon\CarbonInterface, Illuminate\Database\Query\Builder

### Community 141 - "UserRole"
Cohesion: 0.21
Nodes (4): UserRole, UserFactory, Illuminate\Support\Facades\Hash, static

### Community 144 - "AdminAccessTest.php"
Cohesion: 0.21
Nodes (6): RecentPayments, UpcomingBookings, HandleInertiaRequests, Filament\Widgets\TableWidget, Inertia\Middleware, inertiaAssetVersion()

### Community 146 - "BackedEnum"
Cohesion: 0.15
Nodes (7): CreateTestimonial, EditTestimonial, TestimonialForm, TestimonialsTable, UnitEnum, TestimonialResource, BackedEnum

### Community 147 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.21
Nodes (6): ListFaqs, ListPageSections, ListTestimonials, ListUnits, Filament\Actions\CreateAction, Filament\Resources\Pages\ListRecords

### Community 148 - "CarbonImmutable"
Cohesion: 0.22
Nodes (5): Attribute, Attribute, self, CarbonImmutable, Illuminate\Database\Eloquent\Casts\Attribute

### Community 154 - "Welcome.vue"
Cohesion: 0.18
Nodes (10): hero, heroPreload, heroSubtitle, heroTitle, page, props, rendered, site (+2 more)

### Community 156 - "PropertyResource"
Cohesion: 0.15
Nodes (6): CreateProperty, EditProperty, ListProperties, UnitEnum, PropertyResource, PropertiesTable

### Community 160 - "AppHead.vue"
Cohesion: 0.29
Nodes (6): description, image, page, props, site, title

## Knowledge Gaps
- **591 isolated node(s):** `$schema`, `plugin`, `$schema`, `style`, `config` (+586 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 936 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **15 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Unit` connect `Unit` to `StayQueryRequest`, `ExpireBookings`, `DashboardPeriod`, `User`, `Illuminate\Database\Eloquent\Builder`, `Pest.php`, `Carbon\CarbonInterface`, `AppServiceProvider.php`, `BookingsTable.php`, `.payload`, `PageSection`, `Booking`, `Illuminate\Database\Eloquent\Model`, `Addon`, `RevenueReport`, `Illuminate\Http\Request`, `UnitResource.php`, `PublicSeoTest.php`, `Carbon\CarbonImmutable`?**
  _High betweenness centrality (0.060) - this node is a cross-community bridge._
- **Why does `vue` connect `vue` to `button/index.ts`, `DialogContent.vue`, `app.ts`, `useAppearance.ts`, `Badge.vue`, `reka-ui`, `NavigationMenu.vue`, `SidebarMenuButton.vue`, `SidebarProvider.vue`, `PublicLayout.vue`, `package.json`, `@inertiajs/vue3`, `Layout.vue`, `@vueuse/core`, `Welcome.vue`, `AppHead.vue`, `@lucide/vue`, `global.d.ts`, `Checkbox.vue`, `sidebar/index.ts`, `SheetContent.vue`, `public.ts`?**
  _High betweenness centrality (0.052) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `ProfileController.php`, `DashboardPeriod`, `Laravel\Fortify\Features`, `Faq`, `FortifyServiceProvider.php`, `AdminPanelProvider.php`, `UserRole`, `RevenueReport`, `ManageContent.php`, `ProfileValidationRules`, `AdminAccessTest.php`, `AppServiceProvider.php`, `PublicSeoTest.php`, `Booking`, `BookingsTable.php`, `BlockedDate`, `bootstrap/app.php`, `Illuminate\Database\Eloquent\Model`?**
  _High betweenness centrality (0.042) - this node is a cross-community bridge._
- **What connects `$schema`, `plugin`, `$schema` to the rest of the system?**
  _591 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `DashboardPeriod` be split into smaller, more focused modules?**
  _Cohesion score 0.12535612535612536 - nodes in this community are weakly interconnected._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.0944741532976827 - nodes in this community are weakly interconnected._
- **Should `DialogContent.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.06451612903225806 - nodes in this community are weakly interconnected._