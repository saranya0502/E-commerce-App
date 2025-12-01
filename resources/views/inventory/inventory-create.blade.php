@extends('layouts.app')
@section('content')
<section class="content-main">
<div class="container">
    <h2>Add Inventory</h2>
     {{-- Laravel Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

    <form id="inventoryForm" action="{{ route('inventory.store') }}" method="POST" novalidate>
        @csrf

      <div class="mb-3">
    <label>Product</label>
    <select name="product_id" class="form-control" required>
        <option value="">Select a product</option>
        @foreach($products as $product)
            <option value="{{ $product->id }}">
                {{ $product->productname }}
            </option>
        @endforeach
    </select>
    <small id="productIdError" class="text-danger d-none">Please select a product.</small>
</div>


        <div class="mb-3">
            <label>SKU *</label>
            <input type="text" name="sku" class="form-control" required>
           <small id="skuError" class="text-danger d-none">Please enter a SKU.</small>
        </div>

        <div class="mb-3">
            <label>Warehouse Location *</label>
            <input type="text" name="warehouse_location" class="form-control" required>
           <small id="warehouseLocationError" class="text-danger d-none">Please enter a warehouse location.</small>
        </div>

        <div class="mb-3">
            <label>Stock Level *</label>
            <input type="number" name="stock_level" class="form-control" required>
           <small id="stockLevelError" class="text-danger d-none">Please enter a stock level.</small>
        </div>

        <div class="mb-3">
            <label>Reserved *</label>
            <input type="number" name="reserved" class="form-control" required>
           <small id="reservedError" class="text-danger d-none">Please enter a reserved quantity.</small>
        </div>

        <div class="mb-3">
            <label>Reorder Level *</label>
            <input type="number" name="reorder_level" class="form-control" required>
           <small id="reorderLevelError" class="text-danger d-none">Please enter a reorder level.</small>
        </div>

        <div class="mb-3">
            <label>Last Stock In *</label>
            <input type="date" name="last_stock_in" class="form-control" required>
           <small id="lastStockInError" class="text-danger d-none">Please enter a last stock in date.</small>
        </div>

        <div class="mb-3">
            <label>Last Stock Out *</label>
            <input type="date" name="last_stock_out" class="form-control" required>
           <small id="lastStockOutError" class="text-danger d-none">Please enter a last stock out date.</small>
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('inventory.table') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
</section>
<script>
document.getElementById('inventoryForm').addEventListener('submit', function(e) {

    let isValid = true;

    // Product ID (optional but must be number if filled)
    const productId = document.querySelector('input[name="product_id"]');
    if (productId.value.trim() !== "" && isNaN(productId.value.trim())) {
        document.getElementById('productIdError').classList.remove('d-none');
        isValid = false;
    } else {
        document.getElementById('productIdError').classList.add('d-none');
    }

    // SKU *
    const sku = document.querySelector('input[name="sku"]');
    if (sku.value.trim() === "") {
        document.getElementById('skuError').classList.remove('d-none');
        isValid = false;
    } else {
        document.getElementById('skuError').classList.add('d-none');
    }

    // Warehouse Location *
    const warehouse = document.querySelector('input[name="warehouse_location"]');
    if (warehouse.value.trim() === "") {
        document.getElementById('warehouseLocationError').classList.remove('d-none');
        isValid = false;
    } else {
        document.getElementById('warehouseLocationError').classList.add('d-none');
    }

    // Stock Level *
    const stockLevel = document.querySelector('input[name="stock_level"]');
    if (stockLevel.value.trim() === "" || isNaN(stockLevel.value.trim())) {
        document.getElementById('stockLevelError').classList.remove('d-none');
        isValid = false;
    } else {
        document.getElementById('stockLevelError').classList.add('d-none');
    }

    // Reserved *
    const reserved = document.querySelector('input[name="reserved"]');
    if (reserved.value.trim() === "" || isNaN(reserved.value.trim())) {
        document.getElementById('reservedError').classList.remove('d-none');
        isValid = false;
    } else {
        document.getElementById('reservedError').classList.add('d-none');
    }

    // Reorder Level *
    const reorder = document.querySelector('input[name="reorder_level"]');
    if (reorder.value.trim() === "" || isNaN(reorder.value.trim())) {
        document.getElementById('reorderLevelError').classList.remove('d-none');
        isValid = false;
    } else {
        document.getElementById('reorderLevelError').classList.add('d-none');
    }

    // Last Stock In *
    const stockIn = document.querySelector('input[name="last_stock_in"]');
    if (stockIn.value.trim() === "") {
        document.getElementById('lastStockInError').classList.remove('d-none');
        isValid = false;
    } else {
        document.getElementById('lastStockInError').classList.add('d-none');
    }

    // Last Stock Out *
    const stockOut = document.querySelector('input[name="last_stock_out"]');
    if (stockOut.value.trim() === "") {
        document.getElementById('lastStockOutError').classList.remove('d-none');
        isValid = false;
    } else {
        document.getElementById('lastStockOutError').classList.add('d-none');
    }

    if (!isValid) {
        e.preventDefault();
    }

});
</script>
@endsection
