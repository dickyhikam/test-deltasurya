<?php

namespace App\Http\Controllers;

use App\Models\Examination;
use App\Models\Medicine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class PharmacistController extends Controller
{
    public function index(): View
    {

        $examinations = Examination::with(['user', 'prescriptionDetails.medicine'])
            ->whereIn('status', ['pending', 'served'])
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($examinations as $exam) {
            $exam->total_bill = $exam->prescriptionDetails->sum(function ($detail) {
                return $detail->quantity * $detail->price_at_time;
            });
        }

        return view('pharmacist.index', compact('examinations'));
    }

    public function markAsServed(Examination $examination): RedirectResponse
    {
        if ($examination->status === 'served') {
            return back()->with('error', 'Resep sudah diproses.');
        }

        DB::transaction(function () use ($examination) {
            foreach ($examination->prescriptionDetails as $detail) {
                $medicine = Medicine::find($detail->medicine_id);
                if ($medicine) {
                    if ($medicine->stock < $detail->quantity) {
                        throw new \Exception("Stok obat {$medicine->name} tidak cukup.");
                    }
                    $medicine->decrement('stock', $detail->quantity);
                }
            }

            $examination->update(['status' => 'served']);
        });

        return back()->with('success', 'Pembayaran diterima & Stok diperbarui.');
    }

    public function printInvoice(Examination $examination)
    {
        if ($examination->status !== 'served') {
            return back()->with('error', 'Harap proses pembayaran terlebih dahulu.');
        }

        $total = $examination->prescriptionDetails->sum(function ($detail) {
            return $detail->quantity * $detail->price_at_time;
        });

        $pdf = Pdf::loadView('pharmacist.invoice', [
            'examination' => $examination,
            'total' => $total
        ]);

        return $pdf->download('Resi-Pembayaran-' . $examination->patient_name . '.pdf');
    }
}
