<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExaminationRequest;
use App\Http\Requests\UpdateExaminationRequest;
use App\Models\Examination;
use App\Models\Medicine;
use App\Models\PrescriptionDetail;
use App\Services\MedicalApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DoctorExaminationController extends Controller
{
    protected MedicalApiService $apiService;

    public function __construct(MedicalApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function create(): View
    {
        $medicines = $this->apiService->getMedicines();

        return view('doctor.examinations.create', compact('medicines'));
    }

    public function store(StoreExaminationRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $data = $request->except(['document', 'medicines']);
            $data['doctor_id'] = auth()->id();

            if ($request->hasFile('document')) {
                $data['document_path'] = $request->file('document')->store('documents', 'public');
            }

            $examination = Examination::create($data);

            foreach ($request->medicines as $medInput) {
                $medicine = $this->getOrSyncMedicine($medInput['id']);

                PrescriptionDetail::create([
                    'examination_id' => $examination->id,
                    'medicine_id'    => $medicine->id,
                    'quantity'       => $medInput['qty'],
                    'price_at_time'  => $medicine->price
                ]);
            }
        });

        return redirect()->route('dashboard')->with('success', 'Pemeriksaan berhasil disimpan.');
    }

    public function edit(Examination $examination): View|RedirectResponse
    {
        if ($examination->status !== 'pending') {
            return back()->with('error', 'Resep sudah diproses, tidak dapat diubah.');
        }

        $medicines = $this->apiService->getMedicines();
        $examination->load('prescriptionDetails');

        return view('doctor.examinations.edit', compact('examination', 'medicines'));
    }

    public function update(UpdateExaminationRequest $request, Examination $examination): RedirectResponse
    {
        if ($examination->status !== 'pending') {
            return back()->with('error', 'Resep sudah diproses apoteker, tidak dapat diubah.');
        }

        DB::transaction(function () use ($request, $examination) {
            $data = $request->except(['document', 'medicines']);

            if ($request->hasFile('document')) {
                $data['document_path'] = $request->file('document')->store('documents', 'public');
            }

            $examination->update($data);

            $examination->prescriptionDetails()->delete();

            foreach ($request->medicines as $medInput) {
                $medicine = $this->getOrSyncMedicine($medInput['id']);

                PrescriptionDetail::create([
                    'examination_id' => $examination->id,
                    'medicine_id'    => $medicine->id,
                    'quantity'       => $medInput['qty'],
                    'price_at_time'  => $medicine->price
                ]);
            }
        });

        return redirect()->route('dashboard')->with('success', 'Resep berhasil diperbarui.');
    }

    private function getOrSyncMedicine(string $apiId): Medicine
    {
        $localMedicine = Medicine::find($apiId);
        if ($localMedicine) {
            return $localMedicine;
        }

        $prices = $this->apiService->getMedicinePrices($apiId);

        $activePrice = collect($prices)->firstWhere('end_date.value', null);
        $unitPrice = $activePrice ? $activePrice['unit_price'] : 0;

        $allMedicines = $this->apiService->getMedicines();
        $medInfo = collect($allMedicines)->firstWhere('id', $apiId);
        $medName = $medInfo ? $medInfo['name'] : 'Unknown Medicine';

        return Medicine::create([
            'id'    => $apiId,
            'name'  => $medName,
            'price' => $unitPrice,
            'stock' => 100
        ]);
    }

    public function history()
    {
        $examinations = Examination::where('doctor_id', auth()->id())
            ->orderBy('examination_time', 'desc')
            ->get();

        return view('doctor.examinations.history', compact('examinations'));
    }
}
