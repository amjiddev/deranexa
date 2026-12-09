<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SubService;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Display all services.
     *
     * Previously this redirected to the first "show on landing" service
     * (Web Development), so /services never rendered the services index.
     * It now returns the index with every active service, ordered as
     * configured in admin.
     */
    public function index(): View
    {
        $services = Service::active()->ordered()->get();

        return view('frontend.services', ['services' => $services]);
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
