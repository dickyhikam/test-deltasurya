<?php

namespace App\Http\Controllers;

use App\Services\MedicalApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class MedicineController extends Controller
{
    protected MedicalApiService $apiService;

    public function __construct(MedicalApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function index(): View
    {
        $medicines = $this->apiService->getMedicines();
        return view('admin.medicines.index', compact('medicines'));
    }

    public function getPrices(string $id): JsonResponse
    {
        $prices = $this->apiService->getMedicinePrices($id);
        return response()->json($prices);
    }
}
