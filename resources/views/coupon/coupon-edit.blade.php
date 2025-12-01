@extends('layouts.app')
@section('content')
<section class="content-main">
<div class="container mt-4">

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h2 class="mb-4">Edit Coupon</h2>

    <form id="couponForm" action="{{ route('coupon.update', $coupon->id) }}" method="POST">
        @csrf
        @method('PUT')

        <style>
            .input-error { border: 1px solid red !important; }
            .error-text { color: red; font-size: 13px; margin-top: 5px; display:none; }
        </style>

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-bold">Coupon Code *</label>
                <input type="text" name="code" class="form-control"
                       value="{{ old('code', $coupon->code) }}">
                <div class="error-text"></div>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Description</label>
                <input type="text" name="description" class="form-control"
                       value="{{ old('description', $coupon->description) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Discount Type *</label>
                <select name="type" class="form-control">
                    <option value="">Select Type</option>
                    <option value="percentage" {{ old('type',$coupon->type)=='percentage'?'selected':'' }}>Percentage</                    option>
                    <option value="fixed" {{ old('type',$coupon->type)=='fixed'?'selected':'' }}>Fixed</option>
                </select>
                <div class="error-text"></div>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Discount Value *</label>
                <input type="number" step="0.01" name="value" class="form-control"
                       value="{{ old('value', $coupon->value) }}">
                <div class="error-text"></div>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Minimum Cart Amount</label>
                <input type="number" step="0.01" name="min_amount" class="form-control"
                       value="{{ old('min_amount', $coupon->min_amount) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Maximum Discount (For % type)</label>
                <input type="number" step="0.01" name="max_discount" class="form-control"
                       value="{{ old('max_discount', $coupon->max_discount) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Usage Limit (Total)</label>
                <input type="number" name="usage_limit" class="form-control"
                       value="{{ old('usage_limit', $coupon->usage_limit) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Per User Limit</label>
                <input type="number" name="per_user_limit" class="form-control"
                       value="{{ old('per_user_limit', $coupon->per_user_limit) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Start Date</label>
                <input type="date" name="start_date" class="form-control"
                        value="{{ old('start_date', $coupon->start_date ? date('Y-m-d', strtotime($coupon->start_date)) : '') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">End Date</label>
                <input type="date" name="end_date" class="form-control"
                       value="{{ old('end_date', $coupon->end_date ? date('Y-m-d', strtotime($coupon->end_date)) : '') }}">
            </div>

            <div class="col-md-12 mt-3">
                <button type="submit" class="btn btn-primary">Update Coupon</button>
                <a href="{{ route('coupon.table') }}" class="btn btn-secondary">Cancel</a>
            </div>

        </div>
    </form>
</div>

{{-- FRONTEND VALIDATION ONLY --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("couponForm");

    const requiredFields = {
        code: "Coupon code is required",
        type: "Discount type is required",
        value: "Discount value is required"
    };

    form.addEventListener("submit", function(e) {
        let hasError = false;

        document.querySelectorAll(".error-text").forEach(el => el.style.display = "none");
        document.querySelectorAll(".form-control, select").forEach(el => el.classList.remove("input-error"));

        for (let field in requiredFields) {
            let input = form.querySelector(`[name="${field}"]`);
            if (!input.value.trim()) {
                e.preventDefault();
                hasError = true;
                input.classList.add("input-error");
                let err = input.parentElement.querySelector(".error-text");
                err.textContent = requiredFields[field];
                err.style.display = "block";
            }
        }

        if (!hasError) form.submit();
    });

});
</script>

</section>
@endsection
