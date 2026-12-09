<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\ContactInquiry;
use App\Models\KpiSection;
use App\Models\ProjectRequest;
use App\Models\Question;
use App\Models\Service;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // ── Core counts ────────────────────────────────────────
        $metrics = [
            'services'       => Service::count(),
            'portfolios'     => CaseStudy::count(),
            'blogs'          => Blog::count(),
            'testimonials'   => Testimonial::count(),
            'team'           => Team::count(),
            'inquiries'      => ContactInquiry::count(),
            'inquiries_new'  => ContactInquiry::where('status', 'new')->count(),
            'projects'       => ProjectRequest::count(),
            'projects_new'   => ProjectRequest::where('status', 'new')->count(),
            'questions'      => Question::count(),
            'questions_new'  => Question::where('status', 'new')->count(),
            'users'          => User::count(),
            'case_studies'   => CaseStudy::count(),
            'kpis'           => KpiSection::count(),
        ];

        // ── Recent activity ────────────────────────────────────
        $recentInquiries = ContactInquiry::latest()
            ->limit(5)
            ->get(['id', 'first_name', 'last_name', 'email', 'company', 'status', 'created_at']);

        $recentProjects = ProjectRequest::latest()
            ->limit(5)
            ->get(['id', 'name', 'email', 'company', 'budget_range', 'status', 'created_at']);

        $recentUsers = User::with('roles')
            ->latest()
            ->limit(5)
            ->get(['id', 'name', 'email', 'status', 'created_at']);

        // ── Monthly inquiries (last 6 months) — for Chart.js ──
        $monthlyInquiries = ContactInquiry::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        // ── Monthly project requests (last 6 months) ──────────
        $monthlyProjects = ProjectRequest::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        // ── User registrations (last 6 months) ────────────────
        $monthlyUsers = User::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        // Build ordered 6-month label array
        $chartLabels        = [];
        $chartInquiries     = [];
        $chartProjects      = [];
        $chartUsers         = [];

        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i)->format('Y-m');
            $chartLabels[]    = now()->subMonths($i)->format('M Y');
            $chartInquiries[] = $monthlyInquiries[$m]->total ?? 0;
            $chartProjects[]  = $monthlyProjects[$m]->total  ?? 0;
            $chartUsers[]     = $monthlyUsers[$m]->total     ?? 0;
        }

        // ── Content breakdown (for doughnut) ──────────────────
        $contentBreakdown = [
            'Services'     => $metrics['services'],
            'Portfolio'    => $metrics['portfolios'],
            'Blog Posts'   => $metrics['blogs'],
            'Case Studies' => $metrics['case_studies'],
            'Testimonials' => $metrics['testimonials'],
            'Team'         => $metrics['team'],
        ];

        // ── Inquiry status breakdown ───────────────────────────
        $inquiryStatuses = ContactInquiry::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.dashboard', compact(
            'metrics',
            'recentInquiries',
            'recentProjects',
            'recentUsers',
            'chartLabels',
            'chartInquiries',
            'chartProjects',
            'chartUsers',
            'contentBreakdown',
            'inquiryStatuses'
        ));
    }
}
