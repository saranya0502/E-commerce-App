@extends('layouts.app')
@section('content')
<section class="content-main">
<div class="container mt-4">

    <h2 class="mb-4">Product Details</h2>

    <div class="card p-4">
        <div class="row">
            <!-- Left: Product Details -->
            <div class="col-md-8">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Product Name</label>
                        <input type="text" class="form-control" value="{{ $product->productname }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">SKU</label>
                        <input type="text" class="form-control" value="{{ $product->sku }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Main Category</label>
                        <input type="text" class="form-control" value="{{ $product->maincategory->name ?? 'No Main Category' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Sub Category</label>
                        <input type="text" class="form-control" value="{{ $product->subcategory->name ?? 'None' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Child Category</label>
                        <input type="text" class="form-control" value="{{ $product->childcategory->name ?? 'None' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Price</label>
                        <input type="text" class="form-control" value="₹{{ $product->price }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Discount Price</label>
                        <input type="text" class="form-control" value="{{ $product->discount_price ? '₹'.$product->discount_price : 'No Discount' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Taxable</label>
                        <input type="text" class="form-control" value="{{ $product->taxable ? 'Yes' : 'No' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Taxrate</label>
                        <input type="text" class="form-control" value="{{ $product->taxrate ? '₹'.$product->taxrate : 'No Taxrate' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Weight</label>
                        <input type="text" class="form-control" value="{{ $product->weight ? $product->weight : 'No Weight' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Dimension</label>
                        <input type="text" class="form-control" value="{{ $product->dimension ? $product->dimension : 'No Dimension' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Stock</label>
                        <input type="number" class="form-control" value="{{ $product->stock }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Stock Status</label>
                        <input type="text" class="form-control" value="{{ $product->stock_status ? $product->stock_status : 'No Stock Status' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Status</label>
                        <input type="text" class="form-control" value="{{ $product->status ? $product->status : 'No Status' }}" disabled>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Featured</label>
                        <input type="text" class="form-control" value="{{ $product->featured ? 'Yes' : 'No' }}" disabled>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Short Description</label>
                        <textarea class="form-control" rows="2" disabled>{{ $product->short_description }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Description</label>
                        <textarea class="form-control" rows="4" disabled>{{ $product->description }}</textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('product.edit', $product->id) }}" class="btn btn-primary">Edit</a>
                    <a href="{{ route('product.table') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>

            <!-- Right: Product Image -->
            <div class="col-md-4 text-center">
                @if ($product->productimage)
                    <img src="{{ asset('uploads/products/' . $product->productimage) }}" 
                         class="img-fluid img-thumbnail">
                @else
                    <p>No Image</p>
                @endif
            </div>
        </div>
    </div>

</div>
</section>
@endsection
