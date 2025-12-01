@extends('layouts.app')
@section('content')
<section class="content-main">
<div class="container mt-4">

    <h2 class="mb-4">Edit Product</h2>

    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">

            {{-- Admin Id --}}
            <div class="col-md-6">
                <label class="form-label">Admin Id</label>
                <input type="text" name="admin_id" class="form-control" value="{{ $product->admin_id }}" required>
            </div>

            {{-- Category --}}
            <div class="col-md-6">
                <label class="form-label">Main Category *</label>
                <select name="maincategory_id" class="form-control" required>
                    <option value="">Select Main Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" 
                            {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Subcategory (Optional) --}}
            <div class="col-md-6">
                <label class="form-label">Subcategory (Optional)</label>
                <select name="subcategory_id" class="form-control">
                    <option value="">No Subcategory</option>
                    @foreach($subcategories as $subcat)
                        <option value="{{ $subcat->id }}"
                            {{ $product->subcategory_id == $subcat->id ? 'selected' : '' }}>
                            {{ $subcat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Child Category (Optional) --}}
            <div class="col-md-6">
                <label class="form-label">Child Category (Optional)</label>
                <select name="childcategory_id" class="form-control">
                    <option value="">No Child Category</option>
                    @foreach($childcategories as $child)
                        <option value="{{ $child->id }}"
                            {{ $product->childcategory_id == $child->id ? 'selected' : '' }}>
                            {{ $child->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Product Name --}}
            <div class="col-md-6">
                <label class="form-label">Product Name *</label>
                <input type="text" name="productname" class="form-control" value="{{ $product->productname }}" required>
            </div>

            {{-- Slug --}}
            <div class="col-md-6">
                <label class="form-label">Slug *</label>
                <input type="text" name="slug" class="form-control" value="{{ $product->slug }}" required>
            </div>

            {{-- SKU --}}
            <div class="col-md-6">
                <label class="form-label">SKU *</label>
                <input type="text" name="sku" class="form-control" value="{{ $product->sku }}" required>
            </div>

            {{-- Product Image --}}
            <div class="col-md-6">
                <label class="form-label">Product Image</label>
                <input type="file" name="productimage" class="form-control">

                @if($product->productimage)
                    <img src="{{ asset('uploads/products/'.$product->productimage) }}" 
                         class="img-thumbnail mt-2" width="120">
                @endif
            </div>

            {{-- Price --}}
            <div class="col-md-6">
                <label class="form-label">Price *</label>
                <input type="number" step="0.01" name="price" class="form-control" 
                       value="{{ $product->price }}" required>
            </div>

            {{-- Discount Price --}}
            <div class="col-md-6">
                <label class="form-label">Discount Price</label>
                <input type="number" step="0.01" name="discount_price" class="form-control" 
                       value="{{ $product->discount_price }}">
            </div>
            {{-- Taxable --}}
            <div class="col-md-6">
                <label class="form-label">Taxable</label>
                <select name="taxable" class="form-control">
                    <option value="1" {{ $product->taxable == 1 ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ $product->taxable == 0 ? 'selected' : '' }}>No</option>
                </select>
            </div>

            {{-- Tax Rate --}}
            <div class="col-md-6">
                <label class="form-label">Tax Rate (%)</label>
                <input type="number" step="0.01" name="tax_rate" class="form-control" 
                       value="{{ $product->tax_rate }}">
            </div>
            {{-- Weight --}}
            <div class="col-md-6">
                <label class="form-label">Weight (kg)</label>
                <input type="number" step="0.01" name="weight" class="form-control" 
                       value="{{ $product->weight }}">
            </div>
            {{-- Dimensions --}}
            <div class="col-md-6">
                <label class="form-label">Dimensions (L x W x H)</label>
                <input type="text" name="dimensions" class="form-control" 
                       value="{{ $product->dimensions }}">
            </div>
            {{-- Stock --}}
            <div class="col-md-6">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" 
                       value="{{ $product->stock }}">
            </div>

                   {{-- Stock Status --}}
            <div class="col-md-6">
                <label class="form-label">Stock Status</label>
                <select name="stock_status" class="form-control">
                    <option value="in_stock" {{ $product->stock_status == 'in_stock' ? 'selected' : '' }}>
                        In Stock
                    </option>
                    <option value="out_of_stock" {{ $product->stock_status == 'out_of_stock' ? 'selected' : '' }}>
                        Out of Stock
                    </option>
                </select>
            </div>

            {{-- Status --}}
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ $product->status == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            {{-- Featured --}}
            <div class="col-md-6">
                <label class="form-label">Featured</label>
                <select name="featured" class="form-control">
                    <option value="0" {{ $product->featured == 0 ? 'selected' : '' }}>No</option>
                    <option value="1" {{ $product->featured == 1 ? 'selected' : '' }}>Yes</option>
                </select>
            </div>  
 

            {{-- Short Description --}}
            <div class="col-md-12">
                <label class="form-label">Short Description</label>
                <textarea name="short_description" class="form-control" rows="2">{{ $product->short_description }}</textarea>
            </div>

            {{-- Description --}}
            <div class="col-md-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4">{{ $product->description }}</textarea>
            </div>

            <div class="col-md-12 mt-3">
                <button type="submit" class="btn btn-primary w-20">Update Product</button>
                <a href="{{ route('product.table') }}" class="btn btn-secondary">Cancel</a>
            </div>

        </div>
    </form>

</div>
</section>
@endsection
