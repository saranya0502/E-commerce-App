@extends('layouts.app')
@section('content')

<section class="content-main">
<div class="container mt-4">

    {{-- Backend validation errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h2 class="mb-4">Edit GST Setting</h2>

    <form id="gstForm" action="{{ route('gsthsn.update', $gst->id) }}" method="POST">
        @csrf

        <style>
            .input-error { border: 1px solid red !important; }
            .error-text { color: red; font-size: 13px; margin-top: 5px; display:none; }
        </style>

        <div class="row g-3">

            {{-- Default Tax Rate --}}
            <div class="col-md-12">
                <label class="form-label fw-bold">Default Tax Rate (%) *</label>
                <input type="number" step="0.01" name="default_tax_rate" class="form-control"
                       value="{{ old('default_tax_rate', $gst->default_tax_rate) }}">
                <div class="error-text"></div>
            </div>

            {{-- Auto GST --}}
            <div class="col-md-12">
                <label class="form-label fw-bold">Enable Auto GST *</label>
                <select name="enable_auto_gst" class="form-control">
                    <option value="1" {{ old('enable_auto_gst',$gst->enable_auto_gst)==1?'selected':'' }}>Yes</option>
                    <option value="0" {{ old('enable_auto_gst',$gst->enable_auto_gst)==0?'selected':'' }}>No</option>
                </select>
                <div class="error-text"></div>
            </div>

            {{-- Rounding --}}
            <div class="col-md-12">
                <label class="form-label fw-bold">Rounding Method *</label>
                <select name="rounding_method" class="form-control">
                    <option value="nearest" {{ old('rounding_method',$gst->rounding_method)=='nearest'?'selected':'' }}>Nearest</option>
                    <option value="up" {{ old('rounding_method',$gst->rounding_method)=='up'?'selected':'' }}>Up</option>
                    <option value="down" {{ old('rounding_method',$gst->rounding_method)=='down'?'selected':'' }}>Down</option>
                </select>
                <div class="error-text"></div>
            </div>

            {{-- Notes --}}
            <div class="col-md-12">
                <label class="form-label fw-bold">Notes</label>
                <textarea name="notes" rows="3" class="form-control">{{ old('notes', $gst->notes) }}</textarea>
            </div>

            {{-- Submit + Cancel --}}
            <div class="col-md-12 mt-3">
                <button type="submit" class="btn btn-primary">Update GST</button>
                <a href="{{ route('gsthsn.table') }}" class="btn btn-secondary">Cancel</a>
            </div>

        </div>

    </form>
</div>

{{-- FRONTEND VALIDATION --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("gstForm");

    const requiredFields = {
        default_tax_rate: "Default tax rate is required",
        enable_auto_gst: "Auto GST selection is required",
        rounding_method: "Rounding method is required"
    };

    form.addEventListener("submit", function(e) {

        let hasError = false;

        // Reset all errors first
        document.querySelectorAll(".error-text").forEach(el => el.style.display = "none");
        document.querySelectorAll(".form-control, select").forEach(el => el.classList.remove("input-error"));

        // Validate required fields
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
