@extends('layouts.app')

@section('content')
<section class="content-main">
<div class="container mt-4">

    <h2 class="mb-4">Inventory Details</h2>

    <div class="card p-4">

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">ID</label>
                <input type="text" class="form-control" value="{{ $inventory->id }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Product Name</label>
                <input type="text" class="form-control" value="{{ $inventory->product->productname ?? 'N/A' }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">SKU</label>
                <input type="text" class="form-control" value="{{ $inventory->sku }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Warehouse</label>
                <input type="text" class="form-control" value="{{ $inventory->warehouse_location }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Stock Level</label>
                <input type="number" class="form-control" value="{{ $inventory->stock_level }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Reserved</label>
                <input type="number" class="form-control" value="{{ $inventory->reserved }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Reorder Level</label>
                <input type="number" class="form-control" value="{{ $inventory->reorder_level }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Last Stock In</label>
                <input type="date" class="form-control" value="{{ $inventory->last_stock_in ? date('Y-m-d', strtotime($inventory->last_stock_in)) : '' }}" disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Last Stock Out</label>
                <input type="date" class="form-control" value="{{ $inventory->last_stock_out ? date('Y-m-d', strtotime($inventory->last_stock_out)) : '' }}" disabled>
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('inventory.edit', $inventory->id) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('inventory.table') }}" class="btn btn-secondary">Back</a>
        </div>

    </div>

</div>
</section>
@endsection

