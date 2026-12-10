<?php

namespace App\Services;

use App\Models\Enrollment\Payment;
use App\Models\Enrollment\Enrollment;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    // 1a) GET — fetch all
    public function getAll()
    {
        return Payment::with('enrollment', 'enrollment.user', 'enrollment.course')->get();
    }
    // 1b) Get payment based on 'usr_id'
    public function with_usrId(string $usrId)
    {
    log::info($usrId);
        return Enrollment::with (
                                    'course',
                                    'payments',
                                    'payments.assessment'
                                )
            ->where('erl_usr_id', $usrId)
            ->whereHas('payment')
            ->get();
    }

    // 2) POST — create
    public function create(array $data)
    {
        return Payment::create($data);
    }


    // 3) PUT — update
    public function update(string $id, array $data)
    {
        $payment = Payment::findOrFail($id);
        $payment->update($data);

        return $payment;
    }

}