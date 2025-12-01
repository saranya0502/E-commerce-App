@extends('layouts.app')

@section('content')

@include('includes.alert')


<section class="content-main">
    <h2 class="content-title mb-4">{{ isset($offer) ? 'Edit Offer' : 'Add Offer' }}</h2>

       
    {{-- Laravel backend errors --}}
    @if ($errors->any())
        <div class="alert alert-danger d-none" id="formErrorsTop">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card p-4">
        <form class="offerForm"
            action="{{ isset($offer) ? route('offer.update', $offer->id) : route('offer.store') }}" 
            method="POST" 
            enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <!-- Title -->
<div class="col-md-6">
    <label class="form-label">Title <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control" 
           value="{{ old('title', $offer->title ?? '') }}">
    <small id="titleError" class="text-danger d-none">Title is required.</small>
</div>

<!-- Discount Type -->
<div class="col-md-6">
    <label class="form-label">Discount Type <span class="text-danger">*</span></label>
    <select name="discount_type" class="form-control">
        <option value="">Select Type</option>
        <option value="percentage" {{ isset($offer) && $offer->discount_type == 'percentage' ? 'selected' : (old('discount_type') == 'percentage' ? 'selected' : '') }}>Percentage</option>
        <option value="fixed" {{ isset($offer) && $offer->discount_type == 'fixed' ? 'selected' : (old('discount_type') == 'fixed' ? 'selected' : '') }}>Fixed</option>
    </select>
    <small id="discountTypeError" class="text-danger d-none">Discount type is required.</small>
</div>

<!-- Discount Value -->
<div class="col-md-6">
    <label class="form-label">Discount Value <span class="text-danger">*</span></label>
    <input type="number" step="0.01" name="discount_value" class="form-control" 
           value="{{ old('discount_value', $offer->discount_value ?? '') }}">
    <small id="discountValueError" class="text-danger d-none">Discount value is required.</small>
</div>

<!-- Priority -->
<div class="col-md-6">
    <label class="form-label">Priority</label>
    <input type="number" name="priority" class="form-control" 
           value="{{ old('priority', $offer->priority ?? 0) }}">
                </div>

<!-- Start Date -->
<div class="col-md-6">
    <label class="form-label">Start Date <span class="text-danger">*</span></label>
    <input type="date" name="start_date" class="form-control" 
           value="{{ old('start_date', $offer->start_date ?? '') }}">
    <small id="startDateError" class="text-danger d-none">Start date is required.</small>
</div>

<!-- End Date -->
<div class="col-md-6">
    <label class="form-label">End Date <span class="text-danger">*</span></label>
    <input type="date" name="end_date" class="form-control" 
           value="{{ old('end_date', $offer->end_date ?? '') }}">
    <small id="endDateError" class="text-danger d-none">End date is required.</small>
</div>

                <!-- Banner Image -->
                <div class="col-md-6">
                    <label class="form-label">Banner Image</label>
                    <input type="file" name="banner_image" class="form-control" accept="image/*">
                    @if(isset($offer) && $offer->banner_image)
                        <img src="{{ asset('uploads/offers/'.$offer->banner_image) }}" 
                             alt="Banner" width="150" class="mt-2 rounded">
                    @endif
                </div>

                <!-- Product Multi Select -->
                <div class="col-md-6">
                <label class="form-label">Product </label>
                <select name="product_id" class="form-control">
                    <option value="">No product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->productname }}</option>
                    @endforeach
                </select>
               
                </div>


                <!-- Category Multi Select -->
                   <div class="col-md-6">
                <label class="form-label">Category </label>
                <select name="category_id" class="form-control">
                    <option value="">No Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                
            </div>

                <!-- Description -->
                <div class="col-md-6">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $offer->description ?? '') }}</textarea>
                </div>

              

                <!-- Buttons -->
                <div class="col-md-12 mt-4">
                    <button type="submit" class="btn btn-primary">{{ isset($offer) ? 'Update Offer' : 'Save Offer' }}</button>
                    <a href="{{ route('offer.table') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    

    </div>
</section>
<script>
document.querySelector('.offerForm').addEventListener('submit', function(e) {

    let valid = true;

    function requireField(name, errorId) {
        const el = document.querySelector(`[name="${name}"]`);
        if (el && el.value.trim() === "") {
            document.getElementById(errorId).classList.remove("d-none");
            valid = false;
        } else if (el) {
            document.getElementById(errorId).classList.add("d-none");
        }
    }

    requireField("title", "titleError");
    requireField("discount_type", "discountTypeError");
    requireField("discount_value", "discountValueError");
    requireField("start_date", "startDateError");
    requireField("end_date", "endDateError");

    if (!valid) e.preventDefault();
});
</script>



@endsection
