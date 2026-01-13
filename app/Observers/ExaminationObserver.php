<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Examination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ExaminationObserver
{
    public function created(Examination $examination): void
    {
        $this->log($examination, 'created', [], $examination->toArray());
    }

    public function updated(Examination $examination): void
    {
        if ($examination->isDirty('status') && $examination->status === 'served') {

            $prescriptionDetails = $examination->prescriptionDetails->map(function ($detail) {
                return [
                    'medicine' => $detail->medicine->name ?? 'Deleted Item',
                    'qty' => $detail->quantity,
                    'price' => $detail->price_at_time,
                    'subtotal' => $detail->quantity * $detail->price_at_time
                ];
            })->toArray();

            $calculatedTotal = array_sum(array_column($prescriptionDetails, 'subtotal'));
            $old = ['status' => $examination->getOriginal('status')];
            $new = [
                'status' => 'served',
                'total_bill' => $calculatedTotal,
                'items_sold' => $prescriptionDetails
            ];

            $this->log($examination, 'served', $old, $new);
        }
    }

    private function log(Examination $examination, string $event, array $old, array $new): void
    {
        AuditLog::create([
            'user_id'        => Auth::id(),
            'event'          => $event,
            'auditable_type' => Examination::class,
            'auditable_id'   => $examination->id,
            'old_values'     => $old,
            'new_values'     => $new,
            'ip_address'     => Request::ip(),
            'user_agent'     => Request::userAgent(),
        ]);
    }
}
