@extends('layouts.app')
@section('content')
<section class="content-main">
<div class="container">
    <h2>Edit Inventory</h2>

    <form action="{{ route('inventory.update', $inventory->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Product Id</label>
            <input type="text" name="product_id" value="{{ $inventory->product_id }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>SKU</label>
            <input type="text" name="sku" class="form-control" value="{{ $inventory->sku }}">
        </div>

        <div class="mb-3">
            <label>Warehouse Location</label>
            <input type="text" name="warehouse_location" class="form-control" value="{{ $inventory->warehouse_location }}">
        </div>

        <div class="mb-3">
            <label>Stock Level</label>
            <input type="number" name="stock_level" class="form-control" value="{{ $inventory->stock_level }}">
        </div>

        <div class="mb-3">
            <label>Reserved</label>
            <input type="number" name="reserved" class="form-control" value="{{ $inventory->reserved }}">
        </div>

        <div class="mb-3">
            <label>Reorder Level</label>
            <input type="number" name="reorder_level" class="form-control" value="{{ $inventory->reorder_level }}">
        </div>
        <div class="mb-3">
            <label>Last Stock In</label>
           <input type="date" name="last_stock_in" class="form-control" value="{{ $inventory->last_stock_in ? $inventory->last_stock_in->format('Y-m-d') : '' }}">

        </div>
        <div class="mb-3">
            <label>Last Stock Out</label>
            <input type="date" name="last_stock_out" class="form-control"  value="{{ $inventory->last_stock_out ? $inventory->last_stock_out->format('Y-m-d') : '' }}">

        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
</section>
@endsection
