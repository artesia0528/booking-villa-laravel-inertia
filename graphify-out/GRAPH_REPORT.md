# Graph Report - booking-villa-laravel-inertia  (2026-12-02)

## Corpus Check
- 535 files · ~84,139 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 18, .xml 2, .css 2)

## Summary
- 2198 nodes · 4678 edges · 157 communities (99 shown, 13 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 35 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `407be03b`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- ProfileController.php
- DashboardPeriod
- @inertiajs/vue3
- User
- DialogContent.vue
- What You Must Do When Invoked
- useAppearance.ts
- Filament\Tables\Table
- reka-ui
- NavigationMenu.vue
- SidebarMenuButton.vue
- BookingNight
- AdminPanelProvider.php
- design.md — Coastal Tropical Luxury
- package.json
- compilerOptions
- Unit
- vue
- Property
- aliases
- dependencies
- CreateBooking
- LanguageSwitcher.vue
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
- RevenueOverview.php
- Setting
- graphify reference: extra exports and benchmark
- Visual first design
- FaqResource
- @lucide/vue
- Xendit payments
- BlockedDateResource
- PageSection
- config
- Booking
- AppHeader.vue
- global.d.ts
- FortifyServiceProvider.php
- Dua bahasa (id / en)
- Filament admin
- graphify reference: query, path, explain
- Sinkronisasi iCal
- Inertia + Vue frontend (sisi publik)
- CMS section halaman
- Filament\Schemas\Schema
- AmenitiesRelationManager.php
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
- AppServiceProvider.php
- Filament\Resources\Pages\CreateRecord
- SettingResource
- Sonner.vue
- AppImage.vue
- opencode.json
- graphify.js
- graphify reference: GitHub clone and cross-repo merge
- graphify reference: transcribe video and audio
- dropdown-menu/index.ts
- AdminAccessTest.php
- Illuminate\Http\Request
- extraction-spec.md
- create-booking.md
- SidebarProvider.vue
- public.ts
- Illuminate\Support\Facades\Schema
- SheetContent.vue
- PageSectionResource
- PublicSeoTest.php
- SettingKey
- Illuminate\Database\Schema\Blueprint
- BackedEnum
- BookingStatus
- StayQueryRequest
- Illuminate\Database\Eloquent\Builder
- RateRuleResource
- HeroSection.vue
- Illuminate\Database\Eloquent\Factories\Factory
- app.ts
- PageSectionType
- Badge.vue
- DropdownMenuRadioItem.vue
- Pest.php
- PublicLayout.vue
- Carbon\CarbonInterface
- UserFactory
- UpcomingBookings.php
- Filament\Resources\Pages\ListRecords
- CarbonImmutable
- BlockedDate
- Welcome.vue
- PropertyResource
- AppHead.vue

## God Nodes (most connected - your core abstractions)
1. `vue` - 121 edges
2. `Unit` - 102 edges
3. `cn()` - 90 edges
4. `reka-ui` - 73 edges
5. `User` - 70 edges
6. `Booking` - 67 edges
7. `DashboardPeriod` - 42 edges
8. `@vueuse/core` - 41 edges
9. `@inertiajs/vue3` - 38 edges
10. `PageSection` - 37 edges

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

## Communities (157 total, 13 thin omitted)

### Community 0 - "ProfileController.php"
Cohesion: 0.12
Nodes (13): Controller, DashboardController, HomeController, ProfileController, SecurityController, ProfileUpdateRequest, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail (+5 more)

### Community 1 - "DashboardPeriod"
Cohesion: 0.14
Nodes (4): BookingOperationsReport, DashboardPeriod, RevenueReport, Carbon\CarbonImmutable

### Community 2 - "@inertiajs/vue3"
Cohesion: 0.15
Nodes (13): @inertiajs/vue3, passwordInput, Props, inputRef, props, showPassword, Props, inputEmail (+5 more)

### Community 3 - "User"
Cohesion: 0.08
Nodes (11): UserRole, User, BookingPolicy, UnitPolicy, AdminSeeder, Filament\Models\Contracts\FilamentUser, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Foundation\Auth\User (+3 more)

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
Cohesion: 0.08
Nodes (21): AddonsTable, BlockedDatesTable, BookingsTable, FaqsTable, GalleryItemsTable, PageSectionsTable, PropertiesTable, RateRulesTable (+13 more)

### Community 8 - "reka-ui"
Cohesion: 0.05
Nodes (35): reka-ui, props, delegatedProps, props, props, emits, forwarded, props (+27 more)

### Community 9 - "NavigationMenu.vue"
Cohesion: 0.06
Nodes (27): navigationMenuTriggerStyle, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+19 more)

### Community 10 - "SidebarMenuButton.vue"
Cohesion: 0.10
Nodes (15): SidebarMenuButtonVariants, delegatedProps, { isMobile, state }, props, props, SidebarMenuButtonProps, emits, forwarded (+7 more)

### Community 11 - "BookingNight"
Cohesion: 0.16
Nodes (6): self, UnitNotAvailableException, BookingNight, Illuminate\Database\QueryException, Illuminate\Database\UniqueConstraintViolationException, Illuminate\Validation\ValidationException

### Community 12 - "AdminPanelProvider.php"
Cohesion: 0.05
Nodes (27): ManageContent, AppServiceProvider, AdminPanelProvider, FortifyServiceProvider, Filament\Auth\Http\Responses\Contracts\LogoutResponse, Filament\Http\Middleware\Authenticate, Filament\Http\Middleware\AuthenticateSession, Filament\Http\Middleware\DisableBladeIconComponents (+19 more)

### Community 13 - "design.md — Coastal Tropical Luxury"
Cohesion: 0.10
Nodes (20): 10. Implementasi Tailwind v4, 11. Panel admin (Filament), 12. Jangan, 1. Karakter, 2. Warna, 3. Tipografi, 4. Bentuk dan ruang, 5. Komponen (+12 more)

### Community 14 - "package.json"
Cohesion: 0.06
Nodes (37): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc (+29 more)

### Community 15 - "compilerOptions"
Cohesion: 0.10
Nodes (20): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+12 more)

### Community 16 - "Unit"
Cohesion: 0.12
Nodes (6): Unit, BlockedDateFactory, RateRuleFactory, UnitCalendarFactory, Illuminate\Database\Eloquent\Relations\HasMany, makeScopeTestUnit()

### Community 17 - "vue"
Cohesion: 0.04
Nodes (47): vue, props, props, props, props, props, props, props (+39 more)

### Community 18 - "Property"
Cohesion: 0.25
Nodes (3): UnitType, Property, UnitFactory

### Community 19 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 20 - "dependencies"
Cohesion: 0.05
Nodes (35): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, laravel-vite-plugin, @lucide/vue, motion-v (+27 more)

### Community 21 - "CreateBooking"
Cohesion: 0.21
Nodes (4): CreateBooking, BookingSource, PriceQuote, InvalidArgumentException

### Community 22 - "LanguageSwitcher.vue"
Cohesion: 0.19
Nodes (8): { locale, t }, options, page, switchTo(), { title = '', description = '' }, Locale, locales, urlWithLocale()

### Community 24 - "Layout.vue"
Cohesion: 0.26
Nodes (10): currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl(), isCurrentUrl(), whenCurrentUrl(), UseCurrentUrlReturn, { isCurrentOrParentUrl } (+2 more)

### Community 25 - "@vueuse/core"
Cohesion: 0.05
Nodes (30): @vueuse/core, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+22 more)

### Community 26 - "require"
Cohesion: 0.13
Nodes (15): require, filament/filament, filament/spatie-laravel-media-library-plugin, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker (+7 more)

### Community 27 - "scripts"
Cohesion: 0.15
Nodes (13): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+5 more)

### Community 28 - "PasswordValidationRules"
Cohesion: 0.15
Nodes (10): PasswordValidationRules, PasswordUpdateRequest, ProfileDeleteRequest, TwoFactorAuthenticationRequest, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Foundation\Http\FormRequest, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Password (+2 more)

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

### Community 34 - "Illuminate\Support\Str"
Cohesion: 0.20
Nodes (3): MarkdownContent, Illuminate\Support\Str, Pdo\Mysql

### Community 35 - "RevenueOverview.php"
Cohesion: 0.21
Nodes (5): BookingOperations, RevenueOverview, Filament\Widgets\StatsOverviewWidget, Filament\Widgets\StatsOverviewWidget\Stat, Illuminate\Support\Number

### Community 36 - "Setting"
Cohesion: 0.10
Nodes (11): PublicSettingsResource, Faq, Setting, ContentCache, SettingFactory, ContentSeeder, DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents (+3 more)

### Community 37 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 38 - "Visual first design"
Cohesion: 0.22
Nodes (8): Animasi (motion-v), Arah desain, Checklist sebelum selesai, Gambar, Hero, Mobile first, Mode gelap, Visual first design

### Community 39 - "FaqResource"
Cohesion: 0.25
Nodes (3): FaqResource, UnitEnum, CreateFaq

### Community 40 - "@lucide/vue"
Cohesion: 0.13
Nodes (14): @lucide/vue, { isMobile, state }, page, user, { isMobile, state, toggleSidebar }, props, { getInitials }, Props (+6 more)

### Community 41 - "Xendit payments"
Cohesion: 0.25
Nodes (7): Alur, Konfigurasi, Pemasukan (laporan), Pembayaran masuk setelah booking `expired`, Test, Webhook, Xendit payments

### Community 42 - "BlockedDateResource"
Cohesion: 0.25
Nodes (3): BlockedDateResource, UnitEnum, CreateBlockedDate

### Community 43 - "PageSection"
Cohesion: 0.13
Nodes (9): PageSection, Testimonial, MediaConversions, PageSectionSeeder, Spatie\Image\Enums\Fit, createFeaturedSection(), createTestimonialsSection(), localeKeys() (+1 more)

### Community 44 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 45 - "Booking"
Cohesion: 0.12
Nodes (3): CancelBooking, ExpireBookings, Booking

### Community 46 - "AppHeader.vue"
Cohesion: 0.18
Nodes (7): auth, mainNavItems, page, Props, { whenCurrentUrl }, Props, page

### Community 47 - "global.d.ts"
Cohesion: 0.19
Nodes (12): Auth, User, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core (+4 more)

### Community 48 - "FortifyServiceProvider.php"
Cohesion: 0.14
Nodes (10): CreateNewUser, ResetUserPassword, ProfileValidationRules, Illuminate\Cache\RateLimiting\Limit, Illuminate\Support\Facades\RateLimiter, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\LoginResponse (+2 more)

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
Nodes (28): Dashboard, UnitEnum, BlockedDateForm, BookingForm, FaqForm, GalleryItemForm, PropertyForm, RateRuleForm (+20 more)

### Community 56 - "AmenitiesRelationManager.php"
Cohesion: 0.22
Nodes (5): AmenityForm, AmenitiesTable, AmenitiesRelationManager, Filament\Actions\AttachAction, Filament\Actions\DetachBulkAction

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
Cohesion: 0.14
Nodes (17): Amenity, BookingAddon, GalleryItem, UnitRoom, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Scope, Illuminate\Database\Eloquent\Casts\Attribute, Illuminate\Database\Eloquent\Factories\HasFactory (+9 more)

### Community 63 - "Addon"
Cohesion: 0.12
Nodes (8): AddonPricingBasis, RateDayType, Addon, RateRule, UnitCalendar, BookingAddonFactory, VillaSeeder, makePriceCalculatorUnit()

### Community 64 - "sidebar/index.ts"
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

### Community 68 - "AppServiceProvider.php"
Cohesion: 0.27
Nodes (4): ContentCacheObserver, Filament\Support\Facades\FilamentTimezone, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\Gate

### Community 69 - "Filament\Resources\Pages\CreateRecord"
Cohesion: 0.09
Nodes (11): CreateAddon, CreateAmenity, CreateBooking, GalleryItemResource, UnitEnum, CreateGalleryItem, CreateTestimonial, UnitEnum (+3 more)

### Community 70 - "SettingResource"
Cohesion: 0.15
Nodes (6): CreateSetting, EditSetting, ListSettings, SettingForm, UnitEnum, SettingResource

### Community 71 - "Sonner.vue"
Cohesion: 0.25
Nodes (6): vue-sonner, props, initializeFlashToast(), Appearance, FlashToast, ResolvedAppearance

### Community 72 - "AppImage.vue"
Cohesion: 0.20
Nodes (10): alt, locale, page, props, srcset, locale, locale, localeFrom() (+2 more)

### Community 77 - "dropdown-menu/index.ts"
Cohesion: 0.11
Nodes (12): emits, forwarded, props, props, emits, forwarded, props, emits (+4 more)

### Community 78 - "AdminAccessTest.php"
Cohesion: 0.09
Nodes (10): RecentPayments, RevenueBySource, RevenueByUnit, RevenueChart, HandleInertiaRequests, Filament\Facades\Filament, Filament\Widgets\ChartWidget, Filament\Widgets\Concerns\InteractsWithPageFilters (+2 more)

### Community 79 - "Illuminate\Http\Request"
Cohesion: 0.15
Nodes (11): PublicGalleryItemResource, PublicPageSectionResource, PublicSiteResource, PublicTestimonialResource, PublicUnitResource, PublicCanonical, PublicImageData, PublicTranslation (+3 more)

### Community 82 - "SidebarProvider.vue"
Cohesion: 0.06
Nodes (32): emits, forwarded, props, props, delegatedProps, props, props, props (+24 more)

### Community 83 - "public.ts"
Cohesion: 0.09
Nodes (23): vue-i18n, component, componentProps, props, registry, skip, cards, props (+15 more)

### Community 107 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

### Community 108 - "PageSectionResource"
Cohesion: 0.12
Nodes (7): CreatePageSection, EditPageSection, PageSectionResource, UnitEnum, PageSectionForm, Filament\Actions\Action, Filament\Notifications\Notification

### Community 109 - "PublicSeoTest.php"
Cohesion: 0.15
Nodes (10): Illuminate\Support\Facades\Http, Illuminate\Support\Facades\Storage, Illuminate\Support\Facades\Vite, Inertia\Ssr\BundleDetector, Inertia\Ssr\SsrErrorType, Inertia\Ssr\SsrRenderFailed, Mockery\MockInterface, Spatie\MediaLibrary\MediaCollections\Models\Media (+2 more)

### Community 124 - "BackedEnum"
Cohesion: 0.13
Nodes (9): AddonResource, UnitEnum, AddonForm, AmenityResource, UnitEnum, BackedEnum, Filament\Resources\Resource, Filament\Support\Icons\Heroicon (+1 more)

### Community 125 - "BookingStatus"
Cohesion: 0.13
Nodes (7): BookingStatus, PaymentStatus, PaymentType, DemoBookingSeeder, Illuminate\Database\Eloquent\Casts\Json, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Support\Facades\DB

### Community 128 - "StayQueryRequest"
Cohesion: 0.24
Nodes (4): PriceCalculator, VillaBookingController, StayQueryRequest, Illuminate\Http\JsonResponse

### Community 129 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.12
Nodes (7): ClearDemoBookingData, ExpireBookingsCommand, Payment, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command, Illuminate\Database\Eloquent\Builder

### Community 130 - "RateRuleResource"
Cohesion: 0.22
Nodes (3): CreateRateRule, UnitEnum, RateRuleResource

### Community 131 - "HeroSection.vue"
Cohesion: 0.33
Nodes (5): page, props, site, subtitle, title

### Community 132 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.08
Nodes (13): PaymentProvider, AddonFactory, AmenityFactory, BookingFactory, BookingNightFactory, FaqFactory, GalleryItemFactory, PageSectionFactory (+5 more)

### Community 133 - "app.ts"
Cohesion: 0.16
Nodes (7): i18n, initialLocale, reveal, ClassList, directive, DirectiveHooks, FakeWindow

### Community 134 - "PageSectionType"
Cohesion: 0.13
Nodes (4): PublicHomeData, PageSectionType, PageSectionCache, SectionRegistry

### Community 135 - "Badge.vue"
Cohesion: 0.13
Nodes (10): class-variance-authority, Props, uniqueErrors, props, props, props, AlertVariants, delegatedProps (+2 more)

### Community 136 - "DropdownMenuRadioItem.vue"
Cohesion: 0.40
Nodes (4): delegatedProps, emits, forwarded, props

### Community 138 - "Pest.php"
Cohesion: 0.14
Nodes (20): Closure, Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule, PHPUnit\Framework\Assert, RuntimeException, attemptBooking(), concurrencyPayload() (+12 more)

### Community 139 - "PublicLayout.vue"
Cohesion: 0.13
Nodes (15): closeSheetAnchor(), ctaHref, followAnchor(), homeUrl, isTop, menuOpen, navigation, overlapsHero (+7 more)

### Community 140 - "Carbon\CarbonInterface"
Cohesion: 0.33
Nodes (3): AvailabilityQuery, Carbon\CarbonInterface, Illuminate\Database\Query\Builder

### Community 147 - "Filament\Resources\Pages\ListRecords"
Cohesion: 0.07
Nodes (15): ListAddons, ListAmenities, ListBlockedDates, BookingResource, UnitEnum, ListBookings, ListFaqs, ListGalleryItems (+7 more)

### Community 148 - "CarbonImmutable"
Cohesion: 0.18
Nodes (5): Attribute, Attribute, self, CarbonImmutable, Illuminate\Contracts\Validation\Validator

### Community 154 - "Welcome.vue"
Cohesion: 0.20
Nodes (10): visibleHomeSections(), ctaHref, hero, heroPreload, heroSubtitle, heroTitle, page, props (+2 more)

### Community 156 - "PropertyResource"
Cohesion: 0.25
Nodes (3): CreateProperty, UnitEnum, PropertyResource

### Community 160 - "AppHead.vue"
Cohesion: 0.25
Nodes (7): description, image, locale, page, props, site, title

## Knowledge Gaps
- **593 isolated node(s):** `$schema`, `plugin`, `$schema`, `style`, `config` (+588 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 945 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **13 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Unit` connect `Unit` to `StayQueryRequest`, `Illuminate\Database\Eloquent\Builder`, `DashboardPeriod`, `User`, `Illuminate\Database\Eloquent\Factories\Factory`, `PageSectionType`, `Filament\Tables\Table`, `Pest.php`, `BookingNight`, `Carbon\CarbonInterface`, `Property`, `CarbonImmutable`, `CreateBooking`, `BlockedDate`, `PasswordValidationRules`, `PageSection`, `Booking`, `Filament\Schemas\Schema`, `Illuminate\Database\Eloquent\Model`, `Addon`, `AppServiceProvider.php`, `AdminAccessTest.php`, `Illuminate\Http\Request`, `PublicSeoTest.php`, `BackedEnum`, `BookingStatus`?**
  _High betweenness centrality (0.058) - this node is a cross-community bridge._
- **Why does `vue` connect `vue` to `@inertiajs/vue3`, `HeroSection.vue`, `DialogContent.vue`, `app.ts`, `useAppearance.ts`, `Badge.vue`, `reka-ui`, `DropdownMenuRadioItem.vue`, `NavigationMenu.vue`, `SidebarMenuButton.vue`, `PublicLayout.vue`, `PublicLayout.test.ts`, `package.json`, `LanguageSwitcher.vue`, `Layout.vue`, `@vueuse/core`, `Welcome.vue`, `AppHead.vue`, `@lucide/vue`, `AppHeader.vue`, `global.d.ts`, `sidebar/index.ts`, `AppImage.vue`, `SidebarProvider.vue`, `public.ts`, `SheetContent.vue`?**
  _High betweenness centrality (0.052) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `ProfileController.php`, `Laravel\Fortify\Features`, `RevenueOverview.php`, `AppServiceProvider.php`, `BookingNight`, `AdminPanelProvider.php`, `PublicSeoTest.php`, `AdminAccessTest.php`, `FortifyServiceProvider.php`, `UpcomingBookings.php`, `Filament\Schemas\Schema`, `BlockedDate`, `PasswordValidationRules`, `bootstrap/app.php`, `Illuminate\Database\Eloquent\Model`?**
  _High betweenness centrality (0.041) - this node is a cross-community bridge._
- **What connects `$schema`, `plugin`, `$schema` to the rest of the system?**
  _593 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `ProfileController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.11904761904761904 - nodes in this community are weakly interconnected._
- **Should `DashboardPeriod` be split into smaller, more focused modules?**
  _Cohesion score 0.14333333333333334 - nodes in this community are weakly interconnected._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.07777777777777778 - nodes in this community are weakly interconnected._