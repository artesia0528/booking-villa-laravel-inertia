# Graph Report - booking-villa-laravel-inertia  (2026-12-03)

## Corpus Check
- 551 files · ~90,093 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 18, .xml 2, .css 2)

## Summary
- 2309 nodes · 4943 edges · 164 communities (100 shown, 20 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 35 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `e4740029`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Inertia\Response
- Illuminate\Database\Eloquent\Builder
- @inertiajs/vue3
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
- Unit
- vue
- VillasController.php
- aliases
- dependencies
- BookingsTable.php
- SidebarProvider.vue
- Illuminate\Database\Migrations\Migration
- Layout.vue
- reka-ui
- require
- scripts
- Illuminate\Foundation\Http\FormRequest
- bootstrap/app.php
- composer.json
- require-dev
- Booking engine
- Inertia\Testing\AssertableInertia
- Setting
- DashboardPeriod
- Illuminate\Database\Seeder
- graphify reference: extra exports and benchmark
- Visual first design
- BookingMethodPicker.vue
- NavUser.vue
- Xendit payments
- BookingPolicy
- PageSection
- config
- Booking
- AppHeader.vue
- global.d.ts
- PasswordValidationRules
- Dua bahasa (id / en)
- Filament admin
- graphify reference: query, path, explain
- Sinkronisasi iCal
- Inertia + Vue frontend (sisi publik)
- CMS section halaman
- Filament\Schemas\Schema
- AmenityResource
- Filament\Resources\Pages\EditRecord
- psr-4
- laravel
- logging.php
- Domain model villa
- Illuminate\Database\Eloquent\Model
- AddonResource
- types/index.ts
- graphify reference: add a URL and watch a folder
- graphify reference: commit hook and native CLAUDE.md integration
- graphify reference: incremental update and cluster-only
- ContentCacheObserver
- FaqResource
- SettingResource
- FortifyServiceProvider.php
- AppImage.vue
- opencode.json
- graphify.js
- graphify reference: GitHub clone and cross-repo merge
- graphify reference: transcribe video and audio
- TestimonialResource
- Booking.php
- Illuminate\Http\Request
- extraction-spec.md
- create-booking.md
- Sidebar.vue
- public.ts
- Illuminate\Support\Facades\Schema
- SheetContent.vue
- PageSectionResource
- PublicSeoTest.php
- SettingKey
- Illuminate\Database\Schema\Blueprint
- BackedEnum
- AppServiceProvider.php
- StayQueryRequest
- PublicPageSectionResource.php
- FortifyServiceProvider
- Index.vue
- Illuminate\Database\Eloquent\Factories\Factory
- app.ts
- PageSectionType
- Badge.vue
- @lucide/vue
- AvailabilityCalendar.vue
- Pest.php
- PublicLayout.vue
- EmailVerificationTest.php
- UserFactory
- devDependencies
- TestCase
- Filament\Resources\Pages\ListRecords
- StayQueryRequest.php
- Collapsible.vue
- optionalDependencies
- Filament\Resources\Pages\CreateRecord
- scripts
- ProfileValidationRules
- vite.config.ts
- SidebarMenuSkeleton.vue
- PriceSummary.vue
- AppServiceProvider
- overrides

## God Nodes (most connected - your core abstractions)
1. `vue` - 127 edges
2. `Unit` - 115 edges
3. `cn()` - 90 edges
4. `reka-ui` - 74 edges
5. `User` - 72 edges
6. `Booking` - 67 edges
7. `@inertiajs/vue3` - 43 edges
8. `DashboardPeriod` - 42 edges
9. `@vueuse/core` - 41 edges
10. `PageSection` - 38 edges

## Surprising Connections (you probably didn't know these)
- `attachUnitMedia()` --references--> `Unit`  [EXTRACTED]
  tests/Feature/VillaPagesTest.php → app/Models/Unit.php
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

## Communities (164 total, 20 thin omitted)

### Community 0 - "Inertia\Response"
Cohesion: 0.15
Nodes (11): Controller, DashboardController, HomeController, ProfileController, SecurityController, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Auth (+3 more)

### Community 2 - "@inertiajs/vue3"
Cohesion: 0.17
Nodes (12): @inertiajs/vue3, passwordInput, Props, inputRef, props, showPassword, Props, inputEmail (+4 more)

### Community 3 - "User"
Cohesion: 0.11
Nodes (8): User, BlockedDatePolicy, UnitPolicy, Filament\Models\Contracts\FilamentUser, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable

### Community 4 - "DialogContent.vue"
Cohesion: 0.06
Nodes (23): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+15 more)

### Community 5 - "What You Must Do When Invoked"
Cohesion: 0.08
Nodes (24): For /graphify add and --watch, For /graphify query, For the commit hook and native CLAUDE.md integration, For --update and --cluster-only, /graphify, Honesty Rules, Interpreter guard for subcommands, Part A - Structural extraction for code files (+16 more)

### Community 6 - "useAppearance.ts"
Cohesion: 0.23
Nodes (13): { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery(), prefersDark() (+5 more)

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

### Community 11 - "Show.vue"
Cohesion: 0.08
Nodes (26): activeImage, calendarData, calendarReady, dateFormatter, description, formatDate(), formatRange(), guests (+18 more)

### Community 12 - "AdminPanelProvider.php"
Cohesion: 0.07
Nodes (24): ManageContent, AdminPanelProvider, Filament\Auth\Http\Responses\Contracts\LogoutResponse, Filament\Http\Middleware\Authenticate, Filament\Http\Middleware\AuthenticateSession, Filament\Http\Middleware\DisableBladeIconComponents, Filament\Http\Middleware\DispatchServingFilamentEvent, Filament\Navigation\NavigationGroup (+16 more)

### Community 13 - "design.md — Coastal Tropical Luxury"
Cohesion: 0.10
Nodes (20): 10. Implementasi Tailwind v4, 11. Panel admin (Filament), 12. Jangan, 1. Karakter, 2. Warna, 3. Tipografi, 4. Bentuk dan ruang, 5. Komponen (+12 more)

### Community 14 - "package.json"
Cohesion: 0.09
Nodes (21): private, $schema, type, clsx, concurrently, fontaine, @laravel/multiplex, lightningcss-linux-x64-gnu (+13 more)

### Community 15 - "compilerOptions"
Cohesion: 0.10
Nodes (20): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+12 more)

### Community 16 - "Unit"
Cohesion: 0.08
Nodes (13): RateDayType, RateRule, Unit, RateRuleFactory, VillaSeeder, Illuminate\Database\Eloquent\Relations\HasMany, Illuminate\Support\Carbon, attemptBooking() (+5 more)

### Community 17 - "vue"
Cohesion: 0.05
Nodes (47): vue, props, props, props, props, props, props, props (+39 more)

### Community 18 - "VillasController.php"
Cohesion: 0.19
Nodes (4): UnitStartingPrice, UnitType, VillasController, attachUnitMedia()

### Community 19 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 20 - "dependencies"
Cohesion: 0.12
Nodes (17): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, @internationalized/date, laravel-vite-plugin, @lucide/vue (+9 more)

### Community 21 - "BookingsTable.php"
Cohesion: 0.09
Nodes (15): AvailabilityQuery, CreateBooking, PriceCalculator, BookingSource, BookingStatus, self, UnitNotAvailableException, PriceQuote (+7 more)

### Community 22 - "SidebarProvider.vue"
Cohesion: 0.11
Nodes (19): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+11 more)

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

### Community 28 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.25
Nodes (5): PasswordUpdateRequest, ProfileDeleteRequest, TwoFactorAuthenticationRequest, Illuminate\Foundation\Http\FormRequest, Laravel\Fortify\InteractsWithTwoFactorState

### Community 29 - "bootstrap/app.php"
Cohesion: 0.18
Nodes (8): HandleAppearance, SetLocale, Closure, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets, Illuminate\Support\Facades\View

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
Cohesion: 0.15
Nodes (5): Illuminate\Auth\Notifications\ResetPassword, Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Support\Facades\Notification, Inertia\Testing\AssertableInertia, Laravel\Fortify\Features

### Community 34 - "Setting"
Cohesion: 0.13
Nodes (7): PublicSettingsResource, Setting, ContentCache, PageSectionCache, Illuminate\Database\Eloquent\Collection, Illuminate\Support\Facades\Cache, Illuminate\Support\Facades\Route

### Community 35 - "DashboardPeriod"
Cohesion: 0.06
Nodes (22): UserRole, BookingOperations, RecentPayments, RevenueBySource, RevenueByUnit, RevenueChart, RevenueOverview, UpcomingBookings (+14 more)

### Community 36 - "Illuminate\Database\Seeder"
Cohesion: 0.25
Nodes (5): AdminSeeder, DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, Illuminate\Support\Facades\Hash

### Community 37 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 38 - "Visual first design"
Cohesion: 0.22
Nodes (8): Animasi (motion-v), Arah desain, Checklist sebelum selesai, Gambar, Hero, Mobile first, Mode gelap, Visual first design

### Community 39 - "BookingMethodPicker.vue"
Cohesion: 0.15
Nodes (19): page, props, savings, settings, showWeb, { t }, webCheckoutEnabled, whatsappHref (+11 more)

### Community 40 - "NavUser.vue"
Cohesion: 0.16
Nodes (11): { isMobile, state }, page, user, { getInitials }, Props, showAvatar, Props, getInitial() (+3 more)

### Community 41 - "Xendit payments"
Cohesion: 0.25
Nodes (7): Alur, Konfigurasi, Pemasukan (laporan), Pembayaran masuk setelah booking `expired`, Test, Webhook, Xendit payments

### Community 43 - "PageSection"
Cohesion: 0.16
Nodes (7): PageSection, PageSectionFactory, PageSectionSeeder, createFeaturedSection(), createTestimonialsSection(), localeKeys(), homeHero()

### Community 44 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 45 - "Booking"
Cohesion: 0.07
Nodes (12): CancelBooking, ExpireBookings, ClearDemoBookingData, ExpireBookingsCommand, Booking, BookingNight, BookingNightFactory, Illuminate\Console\Attributes\Description (+4 more)

### Community 46 - "AppHeader.vue"
Cohesion: 0.18
Nodes (7): auth, mainNavItems, page, Props, { whenCurrentUrl }, Props, page

### Community 47 - "global.d.ts"
Cohesion: 0.12
Nodes (17): page, props, site, subtitle, title, Auth, User, ComponentCustomProperties (+9 more)

### Community 48 - "PasswordValidationRules"
Cohesion: 0.24
Nodes (6): CreateNewUser, ResetUserPassword, PasswordValidationRules, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\ResetsUserPasswords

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
Cohesion: 0.05
Nodes (28): Dashboard, UnitEnum, AddonForm, AmenityForm, BlockedDateForm, BookingForm, FaqForm, GalleryItemForm (+20 more)

### Community 56 - "AmenityResource"
Cohesion: 0.25
Nodes (3): AmenityResource, UnitEnum, CreateAmenity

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

### Community 62 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.08
Nodes (24): AddonPricingBasis, Addon, Amenity, BookingAddon, Faq, GalleryItem, Property, Testimonial (+16 more)

### Community 63 - "AddonResource"
Cohesion: 0.25
Nodes (3): AddonResource, UnitEnum, CreateAddon

### Community 64 - "types/index.ts"
Cohesion: 0.14
Nodes (13): className, Props, Props, mainNavItems, Props, Props, { isCurrentUrl }, Props (+5 more)

### Community 65 - "graphify reference: add a URL and watch a folder"
Cohesion: 0.50
Nodes (3): For /graphify add, For --watch, graphify reference: add a URL and watch a folder

### Community 66 - "graphify reference: commit hook and native CLAUDE.md integration"
Cohesion: 0.50
Nodes (3): For git commit hook, For native CLAUDE.md integration, graphify reference: commit hook and native CLAUDE.md integration

### Community 67 - "graphify reference: incremental update and cluster-only"
Cohesion: 0.50
Nodes (3): For --cluster-only, For --update (incremental re-extraction), graphify reference: incremental update and cluster-only

### Community 69 - "FaqResource"
Cohesion: 0.25
Nodes (3): FaqResource, UnitEnum, CreateFaq

### Community 70 - "SettingResource"
Cohesion: 0.14
Nodes (6): CreateSetting, EditSetting, ListSettings, SettingForm, UnitEnum, SettingResource

### Community 71 - "FortifyServiceProvider.php"
Cohesion: 0.17
Nodes (6): Illuminate\Cache\RateLimiting\Limit, Illuminate\Support\Facades\RateLimiter, Illuminate\Support\Str, Laravel\Fortify\Contracts\LoginResponse, Laravel\Fortify\Fortify, Pdo\Mysql

### Community 72 - "AppImage.vue"
Cohesion: 0.10
Nodes (22): description, image, locale, page, props, site, title, alt (+14 more)

### Community 77 - "TestimonialResource"
Cohesion: 0.25
Nodes (3): CreateTestimonial, UnitEnum, TestimonialResource

### Community 78 - "Booking.php"
Cohesion: 0.22
Nodes (5): Attribute, Attribute, BookingFactory, Illuminate\Database\Eloquent\Casts\Attribute, Illuminate\Database\Eloquent\SoftDeletes

### Community 79 - "Illuminate\Http\Request"
Cohesion: 0.14
Nodes (12): PublicGalleryItemResource, PublicSiteResource, PublicTestimonialResource, PublicUnitCardResource, PublicUnitDetailResource, PublicUnitResource, PublicCanonical, PublicImageData (+4 more)

### Community 82 - "Sidebar.vue"
Cohesion: 0.09
Nodes (15): emits, forwarded, props, props, delegatedProps, props, props, props (+7 more)

### Community 83 - "public.ts"
Cohesion: 0.11
Nodes (26): component, componentProps, props, registry, skip, cards, props, { t } (+18 more)

### Community 107 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

### Community 108 - "PageSectionResource"
Cohesion: 0.11
Nodes (7): CreatePageSection, EditPageSection, PageSectionResource, UnitEnum, PageSectionForm, Filament\Actions\Action, Filament\Notifications\Notification

### Community 109 - "PublicSeoTest.php"
Cohesion: 0.16
Nodes (10): Illuminate\Support\Facades\Http, Illuminate\Support\Facades\Storage, Illuminate\Support\Facades\Vite, Inertia\Ssr\BundleDetector, Inertia\Ssr\SsrErrorType, Inertia\Ssr\SsrRenderFailed, Mockery\MockInterface, Spatie\MediaLibrary\MediaCollections\Models\Media (+2 more)

### Community 124 - "BackedEnum"
Cohesion: 0.12
Nodes (9): BlockedDateResource, UnitEnum, BookingResource, UnitEnum, BookingsTable, BackedEnum, Filament\Resources\Resource, Filament\Support\Icons\Heroicon (+1 more)

### Community 125 - "AppServiceProvider.php"
Cohesion: 0.11
Nodes (12): PaymentProvider, PaymentStatus, PaymentType, BlockedDate, Payment, Carbon\CarbonImmutable, PaymentFactory, DemoBookingSeeder (+4 more)

### Community 128 - "StayQueryRequest"
Cohesion: 0.27
Nodes (3): VillaBookingController, StayQueryRequest, Illuminate\Http\JsonResponse

### Community 131 - "Index.vue"
Cohesion: 0.15
Nodes (12): detailUrl, money, props, { t, locale }, description, hasFilters, page, site (+4 more)

### Community 132 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.09
Nodes (11): AmenityFactory, BlockedDateFactory, FaqFactory, GalleryItemFactory, PropertyFactory, SettingFactory, TestimonialFactory, UnitCalendarFactory (+3 more)

### Community 133 - "app.ts"
Cohesion: 0.10
Nodes (13): vue-sonner, i18n, initialLocale, reveal, ClassList, directive, DirectiveHooks, FakeWindow (+5 more)

### Community 134 - "PageSectionType"
Cohesion: 0.17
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
Cohesion: 0.15
Nodes (16): Illuminate\Database\Eloquent\Casts\Json, Illuminate\Foundation\Inspiring, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule, PHPUnit\Framework\Assert, RuntimeException, runConcurrently() (+8 more)

### Community 139 - "PublicLayout.vue"
Cohesion: 0.07
Nodes (25): vue-i18n, { locale, t }, options, page, switchTo(), props, rating, { t } (+17 more)

### Community 140 - "EmailVerificationTest.php"
Cohesion: 0.50
Nodes (3): Illuminate\Auth\Events\Verified, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\URL

### Community 144 - "devDependencies"
Cohesion: 0.18
Nodes (11): devDependencies, concurrently, fontaine, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite (+3 more)

### Community 147 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.08
Nodes (14): ListAddons, ListAmenities, ListBlockedDates, ListBookings, ListFaqs, ListGalleryItems, ListPageSections, ListProperties (+6 more)

### Community 148 - "StayQueryRequest.php"
Cohesion: 0.25
Nodes (5): Illuminate\Contracts\Validation\ValidationRule, Illuminate\Contracts\Validation\Validator, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Password, Illuminate\Validation\Rules\Unique

### Community 154 - "Collapsible.vue"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 155 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 156 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.07
Nodes (13): CreateBlockedDate, CreateBooking, GalleryItemResource, UnitEnum, CreateGalleryItem, CreateProperty, UnitEnum, PropertyResource (+5 more)

### Community 157 - "scripts"
Cohesion: 0.25
Nodes (8): scripts, build, build:ssr, check, check:fix, dev, test:js, types:check

### Community 160 - "vite.config.ts"
Cohesion: 0.29
Nodes (6): @inertiajs/vite, laravel-vite-plugin, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

### Community 161 - "SidebarMenuSkeleton.vue"
Cohesion: 0.29
Nodes (4): props, width, props, SkeletonProps

### Community 162 - "PriceSummary.vue"
Cohesion: 0.29
Nodes (6): badgeSavings, money, page, props, { t, locale }, PublicQuote

## Knowledge Gaps
- **642 isolated node(s):** `$schema`, `plugin`, `$schema`, `style`, `config` (+637 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 996 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **20 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Unit` connect `Unit` to `StayQueryRequest`, `Illuminate\Database\Eloquent\Builder`, `User`, `Illuminate\Database\Eloquent\Factories\Factory`, `PageSectionType`, `Pest.php`, `VillasController.php`, `StayQueryRequest.php`, `BookingsTable.php`, `Setting`, `DashboardPeriod`, `PageSection`, `Booking`, `Illuminate\Database\Eloquent\Model`, `Booking.php`, `Illuminate\Http\Request`, `PublicSeoTest.php`, `BackedEnum`, `AppServiceProvider.php`?**
  _High betweenness centrality (0.072) - this node is a cross-community bridge._
- **Why does `vue` connect `vue` to `@inertiajs/vue3`, `Index.vue`, `DialogContent.vue`, `app.ts`, `useAppearance.ts`, `Badge.vue`, `@lucide/vue`, `@vueuse/core`, `select/index.ts`, `PublicLayout.vue`, `TooltipContent.vue`, `AvailabilityCalendar.vue`, `package.json`, `Show.vue`, `SidebarProvider.vue`, `Layout.vue`, `reka-ui`, `SidebarMenuSkeleton.vue`, `PriceSummary.vue`, `BookingMethodPicker.vue`, `NavUser.vue`, `AppHeader.vue`, `global.d.ts`, `types/index.ts`, `AppImage.vue`, `Sidebar.vue`, `public.ts`, `SheetContent.vue`?**
  _High betweenness centrality (0.057) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `Inertia\Response`, `Inertia\Testing\AssertableInertia`, `DashboardPeriod`, `Illuminate\Database\Seeder`, `FortifyServiceProvider.php`, `BookingPolicy`, `AdminPanelProvider.php`, `EmailVerificationTest.php`, `PublicSeoTest.php`, `Booking`, `PasswordValidationRules`, `Filament\Resources\Pages\CreateRecord`, `StayQueryRequest.php`, `BookingsTable.php`, `BackedEnum`, `AppServiceProvider.php`, `Illuminate\Database\Eloquent\Model`?**
  _High betweenness centrality (0.032) - this node is a cross-community bridge._
- **What connects `$schema`, `plugin`, `$schema` to the rest of the system?**
  _642 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.10752688172043011 - nodes in this community are weakly interconnected._
- **Should `DialogContent.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.06060606060606061 - nodes in this community are weakly interconnected._
- **Should `What You Must Do When Invoked` be split into smaller, more focused modules?**
  _Cohesion score 0.08 - nodes in this community are weakly interconnected._