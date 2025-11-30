<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Eloquent\ApiServiceRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    protected ApiServiceRepository $serviceRepository;

    public function __construct(ApiServiceRepository $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }

    /**
     * Services API with search and pagination
     */
    public function index(Request $request): JsonResponse
    {
        $lang = $request->input('lang', 'en');
        $search = $request->input('search');
        $perPage = $request->input('per_page', 15);

        // Set language for repository
        $this->serviceRepository->setData($lang);

        // Get services with pagination
        $services = $this->serviceRepository->getServicesWithPagination($perPage, $search);

        // Format services
        $formattedServices = collect($services->items())->map(function ($service) {
            return $this->serviceRepository->formatService($service);
        });

        return response()->json([
            'success' => true,
            'message' => 'Services retrieved successfully',
            'data' => [
                'lang' => $lang,
                'services' => $formattedServices,
                'pagination' => [
                    'current_page' => $services->currentPage(),
                    'last_page' => $services->lastPage(),
                    'per_page' => $services->perPage(),
                    'total' => $services->total(),
                ],
            ],
        ]);
    }

    /**
     * Service Details API
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $lang = $request->input('lang', 'en');

        // Set language for repository
        $this->serviceRepository->setData($lang);

        // Get service by ID
        $service = $this->serviceRepository->getServiceById($id);

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Service not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Service details retrieved successfully',
            'data' => [
                'lang' => $lang,
                'service' => $this->serviceRepository->formatServiceDetails($service),
            ],
        ]);
    }
}
