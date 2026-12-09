<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SubService;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    /**
     * Get all active services with their sub-services.
     * 
     * GET /api/services
     */
    public function index(): JsonResponse
    {
        $services = Service::active()
            ->ordered()
            ->with('subServices')
            ->get()
            ->map(fn($service) => $this->formatService($service));

        return response()->json([
            'success' => true,
            'data' => $services,
            'count' => $services->count(),
        ]);
    }

    /**
     * Get a single service by slug with its sub-services and FAQs.
     * 
     * GET /api/services/{slug}
     */
    public function show(string $slug): JsonResponse
    {
        $service = Service::where('slug', $slug)
            ->active()
            ->with('subServices')
            ->first();

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->formatService($service, includeDetails: true),
        ]);
    }

    /**
     * Get a sub-service by service slug and sub-service slug.
     * 
     * GET /api/services/{serviceSlug}/{subSlug}
     */
    public function showSubService(string $serviceSlug, string $subSlug): JsonResponse
    {
        $service = Service::where('slug', $serviceSlug)
            ->active()
            ->first();

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found',
            ], 404);
        }

        $subService = SubService::where('slug', $subSlug)
            ->where('service_id', $service->id)
            ->active()
            ->first();

        if (!$subService) {
            return response()->json([
                'success' => false,
                'message' => 'Sub-service not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->formatSubService($subService, includeDetails: true),
        ]);
    }

    /**
     * Format service data for API response.
     */
    private function formatService(Service $service, bool $includeDetails = false): array
    {
        $data = [
            'id' => $service->id,
            'title' => $service->title,
            'slug' => $service->slug,
            'description' => $includeDetails ? $service->description : null,
            'thumbnail' => $service->thumbnail ? asset('storage/' . $service->thumbnail) : null,
            'icon' => $service->icon,
            'show_on_landing' => $service->show_on_landing,
            'order' => $service->order,
            'meta_title' => $service->meta_title,
            'meta_description' => $service->meta_description,
            'status' => $service->status,
            'sub_services_count' => $service->subServices()->active()->count(),
        ];

        if ($service->subServices->count() > 0) {
            $data['sub_services'] = $service->getActiveSubServices()
                ->map(fn($sub) => $this->formatSubService($sub))
                ->toArray();
        }

        if ($includeDetails && $service->hasFaqs()) {
            $data['faqs'] = $service->getFaqs();
        }

        return $data;
    }

    /**
     * Format sub-service data for API response.
     */
    private function formatSubService(SubService $subService, bool $includeDetails = false): array
    {
        $data = [
            'id' => $subService->id,
            'title' => $subService->title,
            'slug' => $subService->slug,
            'description' => $includeDetails ? $subService->description : null,
            'icon' => $subService->icon,
            'show_on_landing' => $subService->show_on_landing,
            'order' => $subService->order,
            'status' => $subService->status,
            'service_id' => $subService->service_id,
            'service_title' => $subService->service->title,
            'service_slug' => $subService->service->slug,
        ];

        if ($includeDetails) {
            $data['full_slug'] = $subService->getFullSlug();
        }

        return $data;
    }
}
