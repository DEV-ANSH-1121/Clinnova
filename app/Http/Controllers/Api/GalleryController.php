<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Eloquent\ApiGalleryRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GalleryController extends Controller
{
    protected ApiGalleryRepository $galleryRepository;

    public function __construct(ApiGalleryRepository $galleryRepository)
    {
        $this->galleryRepository = $galleryRepository;
    }

    /**
     * Gallery API - All categories with images
     */
    public function index(Request $request): JsonResponse
    {
        $lang = $request->input('lang', 'en');

        // Set language for repository
        $this->galleryRepository->setData($lang);

        // Get all categories with images
        $categories = $this->galleryRepository->getCategoriesWithImages();

        // Format categories
        $formattedCategories = $categories->map(function ($category) {
            return $this->galleryRepository->formatCategory($category);
        });

        return response()->json([
            'success' => true,
            'message' => 'Gallery retrieved successfully',
            'data' => [
                'lang' => $lang,
                'categories' => $formattedCategories,
            ],
        ]);
    }

    /**
     * Gallery by Category API
     */
    public function show(Request $request, int $categoryId): JsonResponse
    {
        $lang = $request->input('lang', 'en');

        // Set language for repository
        $this->galleryRepository->setData($lang);

        // Get category with images
        $category = $this->galleryRepository->getGalleryByCategory($categoryId);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Gallery category not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Gallery category retrieved successfully',
            'data' => [
                'lang' => $lang,
                'category' => $this->galleryRepository->formatCategory($category),
            ],
        ]);
    }
}
