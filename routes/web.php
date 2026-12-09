<?php

use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BlogPageController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CacheController;
use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\Admin\CaseStudyDownloadController;
use App\Http\Controllers\Admin\CaseStudyPageController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactInquiryController;
use App\Http\Controllers\Admin\ContactPageController;
use App\Http\Controllers\Admin\CookiePolicyController;
use App\Http\Controllers\Admin\DisclaimerController;
use App\Http\Controllers\Admin\GeneralSettingController;
use App\Http\Controllers\Admin\KpiController;
use App\Http\Controllers\Admin\LandingPageController;
use App\Http\Controllers\Admin\LlmsSettingController;
use App\Http\Controllers\Admin\NewsletterSubscriptionController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\PortfolioPageController;
use App\Http\Controllers\Admin\PrivacyPolicyController;
use App\Http\Controllers\Admin\ProjectRequestController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\RobotsSettingController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SearchEngineVerificationController;
use App\Http\Controllers\Admin\SchemaMarkupController;
use App\Http\Controllers\Admin\SeoAnalyticsController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServicesPageController;
use App\Http\Controllers\Admin\SubServiceController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\TeamPageController as AdminTeamPageController;
use App\Http\Controllers\Admin\TermsAndConditionsController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\API\AttendanceApprovalsController;
use App\Http\Controllers\API\AttendanceCalendarController;
use App\Http\Controllers\API\AttendanceController;
use App\Http\Controllers\API\AttendanceExportController;
use App\Http\Controllers\API\AttendanceReportsController;
use App\Http\Controllers\API\AttendanceSettingsController;
use App\Http\Controllers\API\AuditLogController;
use App\Http\Controllers\API\FaqController;
use App\Http\Controllers\API\LeaveManagementController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CKEditorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\Frontend\BlogController as FrontendBlogController;
use App\Http\Controllers\Frontend\CaseStudyController as FrontendCaseStudyController;
use App\Http\Controllers\Frontend\ContactController as FrontendContactController;
use App\Http\Controllers\Frontend\LegalController;
use App\Http\Controllers\Frontend\PortfolioController as FrontendPortfolioController;
use App\Http\Controllers\Frontend\ServiceController as FrontendServiceController;
use App\Http\Controllers\Frontend\TeamController as FrontendTeamController;
use App\Http\Controllers\Frontend\TestimonialController as FrontendTestimonialController;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\ImageUploadTestController;
use App\Http\Controllers\MigrationUtilController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TestEmailController;
use App\Models\Attendance;
use App\Models\AttendanceBreak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ── Public ────────────────────────────────────────────────────
// Route::get('/locale/{locale}', [LocaleController::class, 'change'])->name('locale.change');
Route::get('/', [App\Http\Controllers\LandingPageController::class, 'index'])->name('home');
Route::get('/about', [LegalController::class, 'about'])->name('about');
Route::get('/services', [FrontendServiceController::class, 'index'])->name('services');
Route::get('/service/{slug}', [FrontendServiceController::class, 'show'])->name('service.detail');
Route::get('/service/{serviceSlug}/{subSlug}', [FrontendServiceController::class, 'showSubService'])->name('sub-service.detail');
Route::get('/portfolio', [FrontendPortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{slug}', [FrontendPortfolioController::class, 'show'])->name('portfolio.detail');
Route::get('/portfolio/category/{category:slug}', [FrontendPortfolioController::class, 'byCategory'])->name('portfolio.category');
Route::get('/blog', [FrontendBlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [FrontendBlogController::class, 'show'])->name('blog.detail');
Route::get('/blog/category/{category:slug}', [FrontendBlogController::class, 'byCategory'])->name('blog.category');
Route::get('/testimonials', [FrontendTestimonialController::class, 'index'])->name('testimonials');
Route::get('/team', [FrontendTeamController::class, 'index'])->name('team');
Route::get('/case-studies', [FrontendCaseStudyController::class, 'index'])->name('case-studies.index');
Route::get('/case-study/{slug}', [FrontendCaseStudyController::class, 'show'])->name('case-studies.show');
Route::get('/contact', [FrontendContactController::class, 'index'])->name('contact.index');
Route::post('/contact/submit-contact', [FrontendContactController::class, 'submitContact'])->name('contact.submit-contact');
Route::post('/contact/submit-project', [FrontendContactController::class, 'submitProjectRequest'])->name('contact.submit-project');
Route::post('/contact/submit-question', [FrontendContactController::class, 'submitQuestion'])->name('contact.submit-question');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// ── Legal Pages ──────────────────────────────────────────
Route::prefix('legal')->name('legal.')->group(function () {
    Route::get('/privacy-policy', [LegalController::class, 'privacyPolicy'])->name('privacy-policy');
    Route::get('/terms-and-conditions', [LegalController::class, 'termsAndConditions'])->name('terms-and-conditions');
    Route::get('/disclaimer', [LegalController::class, 'disclaimer'])->name('disclaimer');
    Route::get('/cookie-policy', [LegalController::class, 'cookiePolicy'])->name('cookie-policy');
});

// ── Download Routes ──────────────────────────────────────────
Route::get('/download/case-study/{caseStudy}', [DownloadController::class, 'downloadCaseStudy'])->middleware('auth')->name('download.case-study');
Route::get('/api/case-study/{caseStudy}/stats', [DownloadController::class, 'getDownloadStats'])->name('api.case-study.stats');

// ── Debug/Test Routes (Development Only) ───────────────────
if (config('app.debug')) {
    // Delete Attendance Route
    Route::get('/delete-attendance', function () {
        $attendanceCount = Attendance::count();
        $breaksCount = AttendanceBreak::count();

        echo "<h1 style='color: #c9a96e;'>🗑️ DELETE ALL ATTENDANCE DATA</h1>";
        echo '<hr>';

        echo '<p><strong>Records Found:</strong></p>';
        echo '<ul>';
        echo "<li>$attendanceCount attendance records</li>";
        echo "<li>$breaksCount break records</li>";
        echo '</ul>';

        if ($attendanceCount === 0 && $breaksCount === 0) {
            echo "<p style='color: green; font-size: 16px;'><strong>✅ No records to delete!</strong></p>";

            return;
        }

        // Delete
        echo '<p><strong>Deleting...</strong></p>';

        AttendanceBreak::query()->delete();
        echo "<p style='color: green;'>✅ Deleted $breaksCount break records</p>";

        Attendance::query()->delete();
        echo "<p style='color: green;'>✅ Deleted $attendanceCount attendance records</p>";

        // Verify
        $remaining = Attendance::count() + AttendanceBreak::count();

        if ($remaining === 0) {
            echo '<hr>';
            echo "<p style='color: green; font-size: 18px;'><strong>✅ SUCCESS! ALL ATTENDANCE DATA DELETED!</strong></p>";
            echo "<ul style='color: green;'>";
            echo '<li>✅ My Attendance: CLEARED</li>';
            echo '<li>✅ Team Attendance: CLEARED</li>';
            echo '<li>✅ Attendance Reports: CLEARED</li>';
            echo '<li>✅ Attendance Breaks: CLEARED</li>';
            echo '</ul>';
        } else {
            echo "<p style='color: red;'><strong>⚠️ Warning: $remaining records still exist!</strong></p>";
        }
    });

    Route::prefix('test')->name('test.')->group(function () {
        Route::get('/email', [TestEmailController::class, 'testEmail'])->name('email');
        Route::get('/mail-config', [TestEmailController::class, 'checkMailConfig'])->name('mail-config');
    });

    // ── Setup Routes ─────────────────────────────────────────
    Route::get('/setup/team-page', function () {
        return view('setup.team-page');
    })->name('setup.team-page');

    Route::get('/setup/about-page', function () {
        return view('setup.about-page');
    })->name('setup.about-page');

    Route::get('/setup/contact-inquiries', function () {
        return view('setup.contact-inquiries');
    })->name('setup.contact-inquiries');
}

// ── CKEditor Upload ───────────────────────────────────────────
Route::post('/upload-ckeditor', [CKEditorController::class, 'upload'])->middleware('auth')->name('upload-ckeditor');

// ── Image Upload/Delete Routes ────────────────────────────────
Route::middleware('auth')->prefix('api/images')->name('api.images.')->group(function () {
    Route::post('/upload', [ImageUploadController::class, 'upload'])->name('upload');
    Route::delete('/{path}', [ImageUploadController::class, 'delete'])->name('delete');
});

// ── Image Upload Test Routes (Development Only) ────────────────
if (config('app.debug')) {
    Route::prefix('dev/images')->name('dev.images.')->group(function () {
        Route::get('/', [ImageUploadTestController::class, 'index'])->name('test');
        Route::post('/single', [ImageUploadTestController::class, 'testSingleUpload'])->name('test-single');
        Route::post('/multiple', [ImageUploadTestController::class, 'testMultipleUpload'])->name('test-multiple');
        Route::post('/delete', [ImageUploadTestController::class, 'testDelete'])->name('test-delete');
        Route::post('/resize', [ImageUploadTestController::class, 'testResize'])->name('test-resize');
        Route::post('/validate', [ImageUploadTestController::class, 'testValidate'])->name('test-validate');
        Route::get('/sizes', [ImageUploadTestController::class, 'getSizes'])->name('sizes');
        Route::get('/list', [ImageUploadTestController::class, 'getImages'])->name('list');
    });

    // ── Database Migration Utility (Development Only) ──────────
    Route::prefix('dev/migrations')->name('dev.migrations.')->group(function () {
        Route::get('/add-hero-columns', [MigrationUtilController::class, 'addHeroColumns'])->name('add-hero-columns');
        Route::get('/create-team-page-settings', [MigrationUtilController::class, 'createTeamPageSettingsTable'])->name('create-team-page-settings');
    });
}

Route::get('/sitemap.txt', [SitemapController::class, 'index'])->name('sitemap.text');

// ── API Routes ─────────────────────────────────────────────────
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/services', [App\Http\Controllers\API\ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{slug}', [App\Http\Controllers\API\ServiceController::class, 'show'])->name('services.show');
    Route::get('/services/{serviceSlug}/{subSlug}', [App\Http\Controllers\API\ServiceController::class, 'showSubService'])->name('sub-services.show');

    // Portfolio API
    Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
    Route::get('/portfolio/search', [PortfolioController::class, 'search'])->name('portfolio.search');
    Route::get('/portfolio/category/{category}', [PortfolioController::class, 'getByCategory'])->name('portfolio.by-category');
    Route::get('/categories/{type}', [CategoryController::class, 'getByType'])->name('categories.by-type');

    // Public FAQ API
    Route::get('/public/faqs', [FaqController::class, 'index'])->name('public.faqs');

    // Case Studies API
    Route::get('/case-study/{caseStudy}/download', [DownloadController::class, 'downloadCaseStudy'])->name('case-study.download');

    // Attendance API (Auth Required)
    Route::middleware('auth')->group(function () {
        Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clock-in');
        Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clock-out');
        Route::post('/attendance/break-start', [AttendanceController::class, 'breakStart'])->name('attendance.break-start');
        Route::post('/attendance/break-end', [AttendanceController::class, 'breakEnd'])->name('attendance.break-end');
        Route::get('/attendance/my-attendance', [AttendanceController::class, 'myAttendance'])->name('attendance.my-attendance');
        Route::get('/attendance/today-status', [AttendanceController::class, 'todayStatus'])->name('attendance.today-status');

        // Calendar and Team View APIs - Cached for 1 hour
        Route::get('/attendance/calendar/{userId}/{month}/{year}', [AttendanceCalendarController::class, 'getCalendar'])->name('attendance.calendar')->middleware('cache.headers:private;max_age=3600;etag');
        Route::get('/attendance/day/{userId}/{date}', [AttendanceCalendarController::class, 'getDayDetails'])->name('attendance.day-details')->middleware('cache.headers:private;max_age=3600;etag');
        Route::get('/attendance/summary/{userId}/{month}/{year}', [AttendanceCalendarController::class, 'getMonthlySummary'])->name('attendance.summary')->middleware('cache.headers:private;max_age=3600;etag');
        Route::get('/attendance/team', [AttendanceCalendarController::class, 'getTeam'])->name('attendance.team')->middleware('cache.headers:private;max_age=1800;etag');
        Route::get('/attendance/user/{userId}', [AttendanceCalendarController::class, 'getUserAttendance'])->name('attendance.user')->middleware('cache.headers:private;max_age=1800;etag');
        Route::get('/attendance/export/{userId}', [AttendanceCalendarController::class, 'exportAttendance'])->name('attendance.export');

        // Reports APIs - Cached appropriately
        Route::get('/attendance/reports/daily', [AttendanceReportsController::class, 'daily'])->name('attendance.reports.daily')->middleware('cache.headers:private;max_age=900;etag');
        Route::get('/attendance/reports/weekly', [AttendanceReportsController::class, 'weekly'])->name('attendance.reports.weekly')->middleware('cache.headers:private;max_age=1800;etag');
        Route::get('/attendance/reports/monthly', [AttendanceReportsController::class, 'monthly'])->name('attendance.reports.monthly')->middleware('cache.headers:private;max_age=3600;etag');
        Route::get('/attendance/reports/user/{userId}', [AttendanceReportsController::class, 'userReport'])->name('attendance.reports.user')->middleware('cache.headers:private;max_age=3600;etag');
        Route::get('/attendance/reports/dashboard', [AttendanceReportsController::class, 'dashboardMetrics'])->name('attendance.reports.dashboard')->middleware('cache.headers:private;max_age=900;etag');

        // Approvals APIs
        Route::post('/attendance/request-correction', [AttendanceApprovalsController::class, 'submitRequest'])->name('attendance.request-correction');
        Route::get('/attendance/pending-requests', [AttendanceApprovalsController::class, 'getPending'])->name('attendance.pending-requests');
        Route::get('/attendance/my-requests', [AttendanceApprovalsController::class, 'getUserRequests'])->name('attendance.my-requests');
        Route::put('/attendance/approve/{id}', [AttendanceApprovalsController::class, 'approve'])->name('attendance.approve');
        Route::put('/attendance/reject/{id}', [AttendanceApprovalsController::class, 'reject'])->name('attendance.reject');

        // Notifications APIs
        Route::get('/attendance/notifications', [AttendanceApprovalsController::class, 'getNotifications'])->name('attendance.notifications');
        Route::put('/attendance/notification/read/{id}', [AttendanceApprovalsController::class, 'markNotificationAsRead'])->name('attendance.notification.read');

        // Phase 5: Leave Management APIs
        Route::get('/leave/balance/{userId?}', [LeaveManagementController::class, 'getLeaveBalance'])->name('leave.balance');
        Route::post('/leave/request', [LeaveManagementController::class, 'submitLeaveRequest'])->name('leave.request');
        Route::get('/leave/my-requests', [LeaveManagementController::class, 'getUserLeaveRequests'])->name('leave.my-requests');
        Route::get('/leave/pending', [LeaveManagementController::class, 'getPendingLeaveRequests'])->name('leave.pending');
        Route::put('/leave/approve/{id}', [LeaveManagementController::class, 'approveLeaveRequest'])->name('leave.approve');
        Route::put('/leave/reject/{id}', [LeaveManagementController::class, 'rejectLeaveRequest'])->name('leave.reject');

        // Phase 5: Export APIs
        Route::get('/attendance/export/csv', [AttendanceExportController::class, 'exportToCsv'])->name('attendance.export.csv');
        Route::get('/attendance/export/excel', [AttendanceExportController::class, 'exportToExcel'])->name('attendance.export.excel');
        Route::get('/attendance/export/pdf', [AttendanceExportController::class, 'exportToPdf'])->name('attendance.export.pdf');
        Route::get('/attendance/export/analytics', [AttendanceExportController::class, 'getExportAnalytics'])->name('attendance.export.analytics');

        // Phase 5: Audit Log APIs
        Route::get('/attendance/audit-logs', [AuditLogController::class, 'getAuditLogs'])->name('attendance.audit-logs');
        Route::get('/attendance/audit-logs/suspicious', [AuditLogController::class, 'getSuspiciousActivity'])->name('attendance.audit-logs.suspicious');
    });
});

// ── Guest only ────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// ── Authenticated ─────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // ── Email verification ────────────────────────────────────
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
        ->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')
        ->name('verification.verify');

    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // ── Verified users ────────────────────────────────────────
    Route::middleware('verified')->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware(['permission:view_dashboard', 'role:super_admin|admin|manager|editor'])
            ->name('dashboard');

        // Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // ── Admin area ────────────────────────────────────────
        Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

            // Admin Dashboard
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

            // Theme preference
            Route::post('theme', function (Request $req) {
                $req->user()->update(['admin_theme' => $req->input('theme', 'dark') === 'light' ? 'light' : 'dark']);

                return response()->json(['ok' => true]);
            })->name('theme');

            // ── User Management ───────────────────────────────
            Route::middleware('permission:manage_users')->group(function () {
                Route::get('users', [UserController::class, 'index'])->name('users.index');
                Route::get('users/create', [UserController::class, 'create'])->name('users.create');
                Route::post('users', [UserController::class, 'store'])->name('users.store');
                Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
                Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
                Route::patch('users/{user}', [UserController::class, 'update'])->name('users.update');
                Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
                Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
                Route::delete('users/{id}/force', [UserController::class, 'forceDelete'])->name('users.force-delete');
                Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
                Route::put('users/{user}/password', [UserController::class, 'updatePassword'])->name('users.password');
            });

            // ── Roles & Permissions ───────────────────────────
            Route::middleware('permission:manage_roles')->group(function () {
                Route::resource('roles', RoleController::class);
                Route::post('roles/{role}/permissions', [RoleController::class, 'syncPermissions'])->name('roles.permissions.sync');
            });

            // ── Services ──────────────────────────────────────
            Route::middleware('permission:manage_services')->group(function () {
                Route::resource('services', ServiceController::class);
                Route::resource('sub-services', SubServiceController::class);
            });

            // ── Portfolio ─────────────────────────────────────
            Route::middleware('permission:manage_portfolio')->group(function () {
                Route::resource('portfolio', PortfolioController::class);
                Route::resource('categories', CategoryController::class);
            });

            // ── Blog ──────────────────────────────────────────
            Route::middleware('permission:manage_blog')->group(function () {
                Route::resource('blog', BlogController::class);
            });

            // ── Testimonials ──────────────────────────────────
            Route::middleware('permission:manage_testimonials')->group(function () {
                Route::resource('testimonials', TestimonialController::class);
            });

            // ── Team ──────────────────────────────────────────
            Route::middleware('permission:manage_team')->group(function () {
                Route::resource('team', TeamController::class);
            });

            // ── Brands ────────────────────────────────────────
            Route::middleware('permission:manage_brands')->group(function () {
                Route::resource('brands', BrandController::class);
            });

            // ── KPI ───────────────────────────────────────────
            Route::middleware('permission:manage_kpi')->group(function () {
                Route::resource('kpi', KpiController::class);
            });

            // ── Case Studies ──────────────────────────────────
            Route::middleware('permission:manage_case_studies')->group(function () {
                Route::resource('case-studies', CaseStudyController::class);
            });

            // ── Landing Page CMS ──────────────────────────────
            Route::middleware('permission:manage_pages')->group(function () {
                Route::get('landing-page', [LandingPageController::class, 'edit'])->name('landing-page.edit');
                Route::post('landing-page', [LandingPageController::class, 'update'])->name('landing-page.update');
                Route::post('landing-page/toggle', [LandingPageController::class, 'toggleSection'])->name('landing-page.toggle');
                Route::post('landing-page/publish', [LandingPageController::class, 'publish'])->name('landing-page.publish');
            });

            // ── About Page CMS ────────────────────────────────
            Route::middleware('permission:manage_pages')->group(function () {
                Route::get('about-page', [AboutPageController::class, 'edit'])->name('about-page.edit');
                Route::post('about-page', [AboutPageController::class, 'update'])->name('about-page.update');
            });

            // ── Services Page CMS ─────────────────────────────
            Route::middleware('permission:manage_pages')->group(function () {
                Route::get('services-page', [ServicesPageController::class, 'edit'])->name('services-page.edit');
                Route::post('services-page', [ServicesPageController::class, 'update'])->name('services-page.update');
            });

            // ── Blog Page CMS ──────────────────────────────────
            Route::middleware('permission:manage_pages')->group(function () {
                Route::get('blog-page', [BlogPageController::class, 'edit'])->name('blog-page.edit');
                Route::post('blog-page', [BlogPageController::class, 'update'])->name('blog-page.update');
            });

            // ── Portfolio Page CMS ─────────────────────────────
            Route::middleware('permission:manage_pages')->group(function () {
                Route::get('portfolio-page', [PortfolioPageController::class, 'edit'])->name('portfolio-page.edit');
                Route::post('portfolio-page', [PortfolioPageController::class, 'update'])->name('portfolio-page.update');
            });

            // ── Team Page CMS ──────────────────────────────────
            Route::middleware('permission:manage_pages')->group(function () {
                Route::get('team-page', [AdminTeamPageController::class, 'edit'])->name('team-page.edit');
                Route::post('team-page', [AdminTeamPageController::class, 'update'])->name('team-page.update');
            });

            // ── Case Study Page CMS ──────────────────────────────────
            Route::middleware('permission:manage_pages')->group(function () {
                Route::get('case-study-page', [CaseStudyPageController::class, 'edit'])->name('case-study-page.edit');
                Route::post('case-study-page', [CaseStudyPageController::class, 'update'])->name('case-study-page.update');
            });

            // ── FAQ Module ────────────────────────────────────────
            Route::prefix('modules/faqs')->name('modules.faqs.')->middleware('permission:manage_pages')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\FaqController::class, 'index'])->name('index');
                Route::get('/list', [App\Http\Controllers\Admin\FaqController::class, 'list'])->name('list');
                Route::post('/', [App\Http\Controllers\Admin\FaqController::class, 'store'])->name('store');
                Route::get('/{faq}', [App\Http\Controllers\Admin\FaqController::class, 'show'])->name('show');
                Route::put('/{faq}', [App\Http\Controllers\Admin\FaqController::class, 'update'])->name('update');
                Route::delete('/{faq}', [App\Http\Controllers\Admin\FaqController::class, 'destroy'])->name('destroy');
                Route::post('/{faq}/toggle', [App\Http\Controllers\Admin\FaqController::class, 'toggleActive'])->name('toggle');
                Route::post('/reorder', [App\Http\Controllers\Admin\FaqController::class, 'reorder'])->name('reorder');
            });

            // ── Inquiries ─────────────────────────────────────
            Route::middleware('permission:view_inquiries')->prefix('inquiries')->name('inquiries.')->group(function () {
                Route::get('/', [ContactInquiryController::class, 'index'])->name('index');

                Route::get('contact', [ContactInquiryController::class, 'index'])->name('contact.index');
                Route::get('contact/{inquiry}', [ContactInquiryController::class, 'show'])->name('contact.show');
                Route::patch('contact/{inquiry}/status', [ContactInquiryController::class, 'updateStatus'])->name('contact.update-status');
                Route::delete('contact/{inquiry}', [ContactInquiryController::class, 'destroy'])->name('contact.destroy');
                Route::post('contact/bulk-status', [ContactInquiryController::class, 'bulkUpdateStatus'])->name('contact.bulk-status');

                Route::get('project', [ProjectRequestController::class, 'index'])->name('project.index');
                Route::get('project/{project}', [ProjectRequestController::class, 'show'])->name('project.show');
                Route::patch('project/{project}/status', [ProjectRequestController::class, 'updateStatus'])->name('project.update-status');
                Route::delete('project/{project}', [ProjectRequestController::class, 'destroy'])->name('project.destroy');
                Route::post('project/bulk-status', [ProjectRequestController::class, 'bulkUpdateStatus'])->name('project.bulk-status');

                Route::get('questions', [QuestionController::class, 'index'])->name('questions.index');
                Route::get('questions/{question}', [QuestionController::class, 'show'])->name('questions.show');
                Route::patch('questions/{question}/status', [QuestionController::class, 'updateStatus'])->name('questions.update-status');
                Route::delete('questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
                Route::post('questions/bulk-status', [QuestionController::class, 'bulkUpdateStatus'])->name('questions.bulk-status');

                Route::get('case-study-downloads', [CaseStudyDownloadController::class, 'index'])->name('case-study-downloads.index');

                Route::get('newsletter', [NewsletterSubscriptionController::class, 'index'])->name('newsletter.index');
                Route::get('newsletter/{newsletter}', [NewsletterSubscriptionController::class, 'show'])->where('newsletter', '[0-9]+')->name('newsletter.show');
                Route::delete('newsletter/{newsletter}', [NewsletterSubscriptionController::class, 'destroy'])->where('newsletter', '[0-9]+')->name('newsletter.destroy');
                Route::post('newsletter/{newsletter}/toggle-status', [NewsletterSubscriptionController::class, 'toggleStatus'])->where('newsletter', '[0-9]+')->name('newsletter.toggle-status');
                Route::post('newsletter/bulk-delete', [NewsletterSubscriptionController::class, 'bulkDelete'])->name('newsletter.bulk-delete');
                Route::get('newsletter-export/csv', [NewsletterSubscriptionController::class, 'exportCsv'])->name('newsletter.export-csv');
            });

            // ── Contact Page Settings ──────────────────────
            Route::middleware('permission:manage_pages')->group(function () {
                Route::get('contact-page', [ContactPageController::class, 'edit'])->name('contact-page.edit');
                Route::patch('contact-page', [ContactPageController::class, 'update'])->name('contact-page.update');
            });

            // ── General Settings ────────────────────────────
            Route::middleware('permission:manage_settings')->group(function () {
                Route::get('seo-analytics', [SeoAnalyticsController::class, 'index'])->name('seo-analytics.index');
                Route::get('settings/general', [GeneralSettingController::class, 'index'])->name('settings.general.index');
                Route::patch('settings/general', [GeneralSettingController::class, 'update'])->name('settings.general.update');
                Route::get('settings/search-engine-verification', [SearchEngineVerificationController::class, 'edit'])->name('settings.search-engine-verification.edit');
                Route::patch('settings/search-engine-verification', [SearchEngineVerificationController::class, 'update'])->name('settings.search-engine-verification.update');
                Route::get('settings/robots.txt', [RobotsSettingController::class, 'edit'])->name('settings.robots.edit');
                Route::patch('settings/robots.txt', [RobotsSettingController::class, 'update'])->name('settings.robots.update');
                Route::get('settings/llms.txt', [LlmsSettingController::class, 'edit'])->name('settings.llms.edit');
                Route::patch('settings/llms.txt', [LlmsSettingController::class, 'update'])->name('settings.llms.update');
                Route::get('settings/schema-markup', [SchemaMarkupController::class, 'edit'])->name('settings.schema-markup.edit');
                Route::patch('settings/schema-markup', [SchemaMarkupController::class, 'update'])->name('settings.schema-markup.update');
                Route::get('sitemap', [App\Http\Controllers\Admin\SitemapController::class, 'index'])->name('sitemap.index');
                Route::post('sitemap', [App\Http\Controllers\Admin\SitemapController::class, 'store'])->name('sitemap.store');
                Route::patch('sitemap/{sitemapEntry}', [App\Http\Controllers\Admin\SitemapController::class, 'update'])->name('sitemap.update');
                Route::delete('sitemap/{sitemapEntry}', [App\Http\Controllers\Admin\SitemapController::class, 'destroy'])->name('sitemap.destroy');
            });

            // ── Legal Pages Settings ────────────────────────
            Route::middleware('permission:manage_settings')->prefix('settings/legal')->name('settings.legal.')->group(function () {
                Route::get('privacy-policy', [PrivacyPolicyController::class, 'edit'])->name('privacy.edit');
                Route::patch('privacy-policy', [PrivacyPolicyController::class, 'update'])->name('privacy.update');

                Route::get('terms-conditions', [TermsAndConditionsController::class, 'edit'])->name('terms.edit');
                Route::patch('terms-conditions', [TermsAndConditionsController::class, 'update'])->name('terms.update');

                Route::get('disclaimer', [DisclaimerController::class, 'edit'])->name('disclaimer.edit');
                Route::patch('disclaimer', [DisclaimerController::class, 'update'])->name('disclaimer.update');

                Route::get('cookie-policy', [CookiePolicyController::class, 'edit'])->name('cookie.edit');
                Route::patch('cookie-policy', [CookiePolicyController::class, 'update'])->name('cookie.update');
            });

            // ── Cache Management ──────────────────────────────
            Route::middleware('permission:manage_settings')->prefix('cache')->name('cache.')->group(function () {
                Route::get('/', [CacheController::class, 'index'])->name('index');
                Route::post('/clear-all', [CacheController::class, 'clearAll'])->name('clear-all');
                Route::post('/clear-settings', [CacheController::class, 'clearSettings'])->name('clear-settings');
                Route::post('/clear-content', [CacheController::class, 'clearContent'])->name('clear-content');
                Route::post('/clear-key', [CacheController::class, 'clearKey'])->name('clear-key');
                Route::post('/refresh-key', [CacheController::class, 'refreshKey'])->name('refresh-key');
            });

            // ── Attendance Management ──────────────────────────
            Route::prefix('attendance')->name('attendance.')->group(function () {
                Route::get('my-attendance', [App\Http\Controllers\Admin\AttendanceController::class, 'myAttendance'])
                    ->middleware('permission:view_own_attendance')
                    ->name('my-attendance');

                Route::get('team-attendance', [App\Http\Controllers\Admin\AttendanceController::class, 'teamAttendance'])
                    ->middleware('permission:view_team_attendance')
                    ->name('team-attendance');

                Route::get('pending-approvals', [App\Http\Controllers\Admin\AttendanceController::class, 'pendingApprovals'])
                    ->middleware('permission:manage_attendance')
                    ->name('pending-approvals');

                Route::get('reports', [App\Http\Controllers\Admin\AttendanceController::class, 'reports'])
                    ->middleware('permission:manage_attendance')
                    ->name('reports');

                Route::get('settings', [App\Http\Controllers\Admin\AttendanceController::class, 'settings'])
                    ->middleware('permission:manage_attendance')
                    ->name('settings');
            });

            // ── Attendance Settings API ────────────────────────
            Route::middleware('permission:manage_attendance')->prefix('api/attendance')->name('api.attendance.')->group(function () {
                Route::get('settings', [AttendanceSettingsController::class, 'getSettings'])->name('settings');
                Route::put('settings', [AttendanceSettingsController::class, 'updateSettings'])->name('settings.update');
                Route::get('holidays', [AttendanceSettingsController::class, 'getHolidays'])->name('holidays');
                Route::post('holidays', [AttendanceSettingsController::class, 'addHoliday'])->name('holidays.add');
                Route::delete('holidays/{id}', [AttendanceSettingsController::class, 'deleteHoliday'])->name('holidays.delete');
            });

        });
    });
});
