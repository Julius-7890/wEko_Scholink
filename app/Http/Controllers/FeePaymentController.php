<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeePaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $feePayments = FeePayment::with('student')->latest('payment_date')->get();

        return view('fee-payments.index', compact('feePayments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('fee-payments.create', $this->formData());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['school_id'] = auth()->user()->school_id;
        FeePayment::create($data);

        return redirect()->route('fee-payments.index')->with('success', 'Payment recorded successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(FeePayment $feePayment)
    {
        $feePayment->load('student');

        return view('fee-payments.show', compact('feePayment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FeePayment $feePayment)
    {
        return view('fee-payments.edit', array_merge($this->formData(), compact('feePayment')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FeePayment $feePayment)
    {
        $feePayment->update($this->validated($request));

        return redirect()->route('fee-payments.index')->with('success', 'Payment updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FeePayment $feePayment)
    {
        $feePayment->delete();

        return redirect()->route('fee-payments.index')->with('success', 'Payment deleted successfully');
    }

    private function formData(): array
    {
        $schoolId = auth()->user()->school_id;
        return [
            'students' => Student::where('school_id', $schoolId)->orderBy('first_name')->orderBy('last_name')->get(),
            'statuses' => ['Paid', 'Pending', 'Partial', 'Waived'],
            'paymentMethods' => ['Orange Money', 'MTN Mobile Money', 'Bank Transfer', 'Cash', 'Cheque'],
        ];
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'amount' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'payment_date' => ['required', 'date'],
            'category' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(['Paid', 'Pending', 'Partial', 'Waived'])],
            'payment_method' => ['nullable', Rule::in(['Orange Money', 'MTN Mobile Money', 'Bank Transfer', 'Cash', 'Cheque'])],
            'payer_name' => ['nullable', 'string', 'max:255'],
            'payer_phone' => ['nullable', 'string', 'max:40'],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['payment_method'] ??= 'Cash';

        return $validated;
    }
}
