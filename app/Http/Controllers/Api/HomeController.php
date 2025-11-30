<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Eloquent\ApiBannerRepository;
use App\Repositories\Eloquent\ApiServiceRepository;
use App\Repositories\Eloquent\ApiDoctorRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    protected ApiBannerRepository $bannerRepository;
    protected ApiServiceRepository $serviceRepository;
    protected ApiDoctorRepository $doctorRepository;

    public function __construct(
        ApiBannerRepository $bannerRepository,
        ApiServiceRepository $serviceRepository,
        ApiDoctorRepository $doctorRepository
    ) {
        $this->bannerRepository = $bannerRepository;
        $this->serviceRepository = $serviceRepository;
        $this->doctorRepository = $doctorRepository;
    }

    /**
     * Home API
     */
    public function index(Request $request): JsonResponse
    {
        $lang = $request->input('lang', 'en');

        // Set language for repositories
        $this->bannerRepository->setData($lang);
        $this->serviceRepository->setData($lang);
        $this->doctorRepository->setData($lang);

        // Get banners
        $banners = $this->bannerRepository->getActiveBanners();
        $formattedBanners = $banners->map(function ($banner) {
            return $this->bannerRepository->formatBanner($banner);
        });

        // Get services for home
        $services = $this->serviceRepository->getHomeServices();
        $formattedServices = $services->map(function ($service) {
            return $this->serviceRepository->formatService($service);
        });

        // Get doctors for home
        $doctors = $this->doctorRepository->getHomeDoctors();
        $formattedDoctors = $doctors->map(function ($doctor) {
            return $this->doctorRepository->formatDoctor($doctor);
        });

        return response()->json([
            'success' => true,
            'message' => 'Home data retrieved successfully',
            'data' => [
                'lang' => $lang,
                'banners' => $formattedBanners,
                'services' => $formattedServices,
                'doctors' => $formattedDoctors,
            ],
        ]);
    }
}
