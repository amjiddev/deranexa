<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SubService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Display all services.
     */
    public function index(): View|RedirectResponse
    {
        $service = Service::active()
            ->where('show_on_landing', true)
            ->ordered()
            ->first()
            ?? Service::active()->ordered()->first();

        if ($service) {
            return redirect()->route('service.detail', $service->slug);
        }

        return view('frontend.services', ['services' => collect()]);
    }

    /**
     * Display a single service with sub-services and FAQs.
     */
    public function show(string $slug): View
    {
        $service = Service::where('slug', $slug)
            ->active()
            ->with('subServices')
            ->firstOrFail();

        return view('frontend.service-detail', compact('service'));
    }

    /**
     * Display a sub-service detail page.
     */
    public function showSubService(string $serviceSlug, string $subSlug): View
    {
        $service = Service::where('slug', $serviceSlug)
            ->active()
            ->firstOrFail();

        $subService = SubService::where('slug', $subSlug)
            ->where('service_id', $service->id)
            ->active()
            ->firstOrFail();

        return view('frontend.sub-service-detail', compact('subService', 'service'));
    }
}
