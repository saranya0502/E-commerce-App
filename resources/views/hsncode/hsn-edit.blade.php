@extends('layouts.app')

@section('content')
<section class="content-main">
<div class="container mt-4">
     <h2 class="mb-4">Edit HSN Code</h2>

    <form id="hsnForm" method="POST" action="{{ route('hsncode.update', $hsn->id) }}">
        @csrf

        <div class="mb-3">
            <label>HSN Code</label>
            <input type="text" name="code" value="{{ $hsn->code }}" class="form-control">
            <div class="error-text"></div>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="3" class="form-control">{{ $hsn->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>GST Rate (%)</label>
            <input type="number" name="gst_rate" value="{{ $hsn->gst_rate }}" step="0.01" class="form-control">
            <div class="error-text"></div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <label>CGST (%)</label>
                <input type="number" name="cgst_rate" value="{{ $hsn->cgst_rate }}" step="0.01" class="form-control">
            </div>
            <div class="col-md-4">
                <label>SGST (%)</label>
                <input type="number" name="sgst_rate" value="{{ $hsn->sgst_rate }}" step="0.01" class="form-control">
            </div>
            <div class="col-md-4">
                <label>IGST (%)</label>
                <input type="number" name="igst_rate" value="{{ $hsn->igst_rate }}" step="0.01" class="form-control">
            </div>
        </div>

        <div class="mt-3 row">
            <div class="col-md-6">
                <label>Effective From</label>
                <input type="date" name="effective_from" value="{{ $hsn->effective_from }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label>Effective To</label>
                <input type="date" name="effective_to" value="{{ $hsn->effective_to }}" class="form-control">
            </div>
        </div>

        <div class="mt-3 mb-3">
            <label>Category</label>
            <input type="text" name="category" value="{{ $hsn->category }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1" {{ $hsn->status ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$hsn->status ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('hsncode.table') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

{{-- FRONTEND VALIDATION --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("hsnForm");

    const requiredFields = {
        code: "HSN code is required",
        gst_rate: "GST rate is required"
    };

    form.addEventListener("submit", function(e) {
        let hasError = false;

        // Clear previous errors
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

        // GST rate validation 0-100
        const gst = form.querySelector('[name="gst_rate"]');
        if (gst.value !== "" && (gst.value < 0 || gst.value > 100)) {
            e.preventDefault();
            hasError = true;
            gst.classList.add("input-error");
            let err = gst.parentElement.querySelector(".error-text");
            err.textContent = "Enter valid GST rate (0-100)";
            err.style.display = "block";
        }

        if (!hasError) form.submit();
    });

});
</script>

<style>
.input-error { border: 1px solid red !important; }
.error-text { color: red; font-size: 13px; margin-top: 5px; display:none; }
</style>
</section>
@endsection
