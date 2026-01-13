<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\PrescriptionDetail;
use App\Models\Medicine;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class PrescriptionDetailObserver
{
    public function created(PrescriptionDetail $detail): void
    {
        $medicineName = Medicine::find($detail->medicine_id)->name ?? 'Unknown Medicine';

        $data = $detail->toArray();
        $data['medicine_name'] = $medicineName;

        $this->log($detail, 'medicine_added', [], $data);
    }

    public function deleted(PrescriptionDetail $detail): void
    {
        $medicineName = Medicine::find($detail->medicine_id)->name ?? 'Unknown Medicine';

        $data = $detail->toArray();
        $data['medicine_name'] = $medicineName;

        $this->log($detail, 'medicine_removed', $data, []);
    }

    private function log(PrescriptionDetail $detail, string $event, array $old, array $new): void
    {
        AuditLog::create([
            'user_id'        => Auth::id(),
            'event'          => $event,
            'auditable_type' => PrescriptionDetail::class,
            'auditable_id'   => $detail->examination_id,
            'old_values'     => $old,
            'new_values'     => $new,
            'ip_address'     => Request::ip(),
            'user_agent'     => Request::userAgent(),
        ]);
    }
}
