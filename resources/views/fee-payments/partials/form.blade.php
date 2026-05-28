<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Student *</label>
            <select name="student_id" class="form-control">
                <option value="">Select Student</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" @selected(old('student_id', optional($feePayment)->student_id) == $student->id)>{{ $student->first_name }} {{ $student->last_name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6"><div class="form-group"><label>Amount *</label><input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount', optional($feePayment)->amount) }}"></div></div>
</div>
<div class="row">
    <div class="col-md-6"><div class="form-group"><label>Payment Date *</label><input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', optional($feePayment)->payment_date) }}"></div></div>
    <div class="col-md-6"><div class="form-group"><label>Category *</label><input type="text" name="category" class="form-control" value="{{ old('category', optional($feePayment)->category ?? 'Tuition') }}"></div></div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Status *</label>
            <select name="status" class="form-control">
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', optional($feePayment)->status ?? 'Paid') == $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6"><div class="form-group"><label>Reference</label><input type="text" name="reference" class="form-control" value="{{ old('reference', optional($feePayment)->reference) }}"></div></div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <label>Payment Method *</label>
            <select name="payment_method" class="form-control">
                @foreach($paymentMethods as $method)
                    <option value="{{ $method }}" @selected(old('payment_method', optional($feePayment)->payment_method ?? 'Cash') == $method)>{{ $method }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-4"><div class="form-group"><label>Payer Name</label><input type="text" name="payer_name" class="form-control" value="{{ old('payer_name', optional($feePayment)->payer_name) }}"></div></div>
    <div class="col-md-4"><div class="form-group"><label>Payer Phone</label><input type="text" name="payer_phone" class="form-control" value="{{ old('payer_phone', optional($feePayment)->payer_phone) }}" placeholder="Orange/MTN number"></div></div>
</div>
<div class="form-group"><label>Notes</label><textarea name="notes" class="form-control">{{ old('notes', optional($feePayment)->notes) }}</textarea></div>
