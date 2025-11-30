<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Eloquent\ApiDoctorRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DoctorController extends Controller
{
    protected ApiDoctorRepository $doctorRepository;

    public function __construct(ApiDoctorRepository $doctorRepository)
    {
        $this->doctorRepository = $doctorRepository;
    }

    /**
     * Doctors API with search and pagination
     */
    public function index(Request $request): JsonResponse
    {
        $lang = $request->input('lang', 'en');
        $search = $request->input('search');
        $perPage = $request->input('per_page', 15);

        // Set language for repository
        $this->doctorRepository->setData($lang);

        // Get doctors with pagination
        $doctors = $this->doctorRepository->getDoctorsWithPagination($perPage, $search);

        // Format doctors
        $formattedDoctors = collect($doctors->items())->map(function ($doctor) {
            return $this->doctorRepository->formatDoctor($doctor);
        });

        return response()->json([
            'success' => true,
            'message' => 'Doctors retrieved successfully',
            'data' => [
                'lang' => $lang,
                'doctors' => $formattedDoctors,
                'pagination' => [
                    'current_page' => $doctors->currentPage(),
                    'last_page' => $doctors->lastPage(),
                    'per_page' => $doctors->perPage(),
                    'total' => $doctors->total(),
                ],
            ],
        ]);
    }

    /**
     * Doctor Details API
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $lang = $request->input('lang', 'en');

        // Set language for repository
        $this->doctorRepository->setData($lang);

        // Get doctor by ID
        $doctor = $this->doctorRepository->getDoctorById($id);

        if (!$doctor) {
            return response()->json([
                'success' => false,
                'message' => 'Doctor not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Doctor details retrieved successfully',
            'data' => [
                'lang' => $lang,
                'doctor' => $this->doctorRepository->formatDoctorDetails($doctor),
            ],
        ]);
    }
}
