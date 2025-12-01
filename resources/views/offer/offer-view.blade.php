@extends('layouts.app')

@section('content')

<section class="content-main">

    <h2 class="content-title mb-4">View Offer Details</h2>

    <div class="card p-4">

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-bold">Title</label>
                <input type="text" class="form-control" value="{{ $offer->title }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Discount Type</label>
                <input type="text" class="form-control" value="{{ ucfirst($offer->discount_type) }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Discount Value</label>
                <input type="text" class="form-control" value="{{ $offer->discount_value }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Priority</label>
                <input type="text" class="form-control" value="{{ $offer->priority }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Start Date</label>
                <input type="text" class="form-control" value="{{ $offer->start_date }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">End Date</label>
                <input type="text" class="form-control" value="{{ $offer->end_date }}" disabled>
            </div>

            <div class="col-md-12">
                <label class="form-label fw-bold">Description</label>
                <textarea class="form-control" rows="3" disabled>{{ $offer->description }}</textarea>
            </div>

            

            @if($offer->banner_image)
            <div class="col-md-6">
                <label class="form-label fw-bold">Banner Image</label><br>
                <img src="{{ asset('uploads/offers/'.$offer->banner_image) }}" 
                     width="200" class="rounded border">
            </div>
            @endif

           

        </div>

        <div class="mt-4">
            
             <a href="{{ route('offer.edit', $offer->id) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('offer.table') }}" class="btn btn-secondary">Cancel</a>
        </div>

    </div>

</section>

@endsection
