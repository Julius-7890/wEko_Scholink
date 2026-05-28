<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use Illuminate\View\View;

class FeeReceiptController extends Controller
{
    public function show(FeePayment $feePayment): View
    {
        $feePayment->load('student.school');

        return view('fee-payments.receipt', compact('feePayment'));
    }
}
