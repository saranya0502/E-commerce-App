@extends('layouts.app')
@section('content')
<section class="content-main">
<div class="container mt-4">

<h2 class="mb-4">Add New Product</h2>

<form id="productForm" action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="row g-4">

    {{-- Main Category --}}
    <div class="col-md-6">
        <label class="form-label">Main Category *</label>
        <select id="category_id" name="category_id" class="form-control">
            <option value="">Select Main Category</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
        <small id="categoryError" class="text-danger d-none">Main category is required.</small>
    </div>
    {{-- Main Category --}}
    <div class="col-md-6">
        <label class="form-label">Sub Category *</label>
        <select id="subcategory_id" name="subcategory_id" class="form-control">
            <option value="">Select Sub Category</option>
            @foreach($subcategories as $subcat)
                <option value="{{ $subcat->id }}">{{ $subcat->name }}</option>
            @endforeach
        </select>
        <small id="subcategoryError" class="text-danger d-none">Sub category is required.</small>
    </div>

    {{-- Main Category --}}
    <div class="col-md-6">
        <label class="form-label">Child Category *</label>
        <select id="childcategory_id" name="childcategory_id" class="form-control">
            <option value="">Select Child Category</option>
            @foreach($childcategories as $childcat)
                <option value="{{ $childcat->id }}">{{ $childcat->name }}</option>
            @endforeach
        </select>
        <small id="childcategoryError" class="text-danger d-none">Child category is required.</small>
    </div>
    {{-- Product Name --}}
    <div class="col-md-6">
        <label class="form-label">Product Name *</label>
        <input type="text" id="productname" name="productname" class="form-control">
        <small id="productnameError" class="text-danger d-none">Product name is required.</small>
    </div>

    {{-- Slug --}}
    <div class="col-md-6">
        <label class="form-label">Slug *</label>
        <input type="text" id="slug" name="slug" class="form-control">
        <small id="slugError" class="text-danger d-none">Slug is required.</small>
    </div>

    {{-- SKU --}}
    <div class="col-md-6">
        <label class="form-label">SKU *</label>
        <input type="text" id="sku" name="sku" class="form-control">
        <small id="skuError" class="text-danger d-none">SKU is required.</small>
    </div>

    {{-- Product Image --}}
    <div class="col-md-6">
        <label class="form-label">Product Image *</label>
        <input type="file" id="productimage" name="productimage" class="form-control">
        <small id="productimageError" class="text-danger d-none">Image is required.</small>
    </div>

    {{-- Price --}}
    <div class="col-md-6">
        <label class="form-label">Price *</label>
        <input type="number" id="price" name="price" class="form-control">
        <small id="priceError" class="text-danger d-none">Price must be greater than 0.</small>
    </div>
     {{-- Discount Price --}}
    <div class="col-md-6">
        <label class="form-label">Discount Price *</label>
        <input type="number" id="discount_price" name="discount_price" class="form-control">
        <small id="discountPriceError" class="text-danger d-none">Discount price must be greater than 0.</small>
    </div>

 {{-- Taxable --}}
    <div class="col-md-6">
        <label class="form-label">Taxable *</label>
        <input type="number" id="taxable" name="taxable" class="form-control">
        <small id="taxableError" class="text-danger d-none">Taxable amount must be greater than 0.</small>
    </div>

 {{-- Taxrate --}}
    <div class="col-md-6">
        <label class="form-label">Taxrate *</label>
        <input type="number" id="taxrate" name="taxrate" class="form-control">
        <small id="taxrateError" class="text-danger d-none">Taxrate must be greater than 0.</small>
    </div>

 {{-- Weight --}}
    <div class="col-md-6">
        <label class="form-label">Weight *</label>
        <input type="number" id="weight" name="weight" class="form-control">
        <small id="weightError" class="text-danger d-none">Weight must be greater than 0.</small>
    </div>

     {{-- dimension --}}
    <div class="col-md-6">
        <label class="form-label">Dimension *</label>
        <input type="number" id="dimension" name="dimension" class="form-control">
        <small id="dimensionError" class="text-danger d-none">Dimension must be greater than 0.</small>
    </div>


    {{-- Stock --}}
    <div class="col-md-6">
        <label class="form-label">Stock *</label>
        <input type="number" id="stock" name="stock" class="form-control">
        <small id="stockError" class="text-danger d-none">Stock is required.</small>
    </div>


    {{-- Stock Status --}}
      <div class="col-md-6">
        <label class="form-label">Stock Status *</label>
<select id="stock_status" name="stock_status" class="form-control">
    <option value="">Select Stock Status</option>
    <option value="in_stock">In Stock</option>
    <option value="out_of_stock">Out of Stock</option>
</select>
<small id="stockStatusError" class="text-danger d-none">Stock status is required.</small>
</div>


{{-- -status --}}
  <div class="col-md-6">
        <label class="form-label">Status *</label>
<select id="status" name="status" class="form-control">
    <option value="">Select Status</option>
    <option value="1">Active</option>
    <option value="0">Inactive</option>
</select>
<small id="statusError" class="text-danger d-none">Status selection is required.</small>
</div>


{{-- -featured --}}
  <div class="col-md-6">
        <label class="form-label">Featured *</label>
<select id="featured" name="featured" class="form-control">
    <option value="">Select Featured</option>
    <option value="0">No</option>
    <option value="1">Yes</option>
</select>
<small id="featuredError" class="text-danger d-none">Featured selection is required.</small>
</div>


    {{-- Short Description --}}
    <div class="col-md-12">
        <label class="form-label">Short Description *</label>
        <textarea id="short_description" name="short_description" class="form-control" rows="2"></textarea>
        <small id="shortDescriptionError" class="text-danger d-none">Short description required.</small>
    </div>

    {{-- Description --}}
    <div class="col-md-12">
        <label class="form-label">Description *</label>
        <textarea id="description" name="description" class="form-control" rows="4"></textarea>
        <small id="descriptionError" class="text-danger d-none">Description required.</small>
    </div>

    <div class="col-md-12">
        <button type="submit" class="btn btn-primary">Add Product</button>
        <a href="{{ route('product.table') }}" class="btn btn-secondary">Cancel</a>
    </div>

</div>
</form>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const nameInput = document.getElementById('productname');
    const slugInput = document.getElementById('slug');

    if (!nameInput || !slugInput) {
        console.error("Input IDs not found.");
        return;
    }

    nameInput.addEventListener('keyup', function () {

        let text = this.value;

        let slug = text
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');

        slugInput.value = slug;
    });
});
document.getElementById('productForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let valid = true;

    const validate = (id, errorId, condition) => {
        const el = document.getElementById(id);
        const err = document.getElementById(errorId);

        if (condition) {
            el.classList.add('input-error');
            err.classList.remove('d-none');
            valid = false;
        } else {
            el.classList.remove('input-error');
            err.classList.add('d-none');
        }
    };

    validate('category_id', 'categoryError', document.getElementById('category_id').value === '');
    validate('subcategory_id', 'subcategoryError', document.getElementById('subcategory_id').value === '');
    validate('childcategory_id', 'childcategoryError', document.getElementById('childcategory_id').value === '');
    validate('productname', 'productnameError', document.getElementById('productname').value.trim() === '');
    validate('slug', 'slugError', document.getElementById('slug').value.trim() === '');
    validate('sku', 'skuError', document.getElementById('sku').value.trim() === '');
    validate('productimage', 'productimageError', document.getElementById('productimage').files.length === 0);
    validate('price', 'priceError', Number(document.getElementById('price').value) <= 0);
    validate('discount_price', 'discountPriceError', Number(document.getElementById('discount_price').value) <= 0);
    validate('taxable', 'taxableError', Number(document.getElementById('taxable').value) <= 0);
    validate('taxrate', 'taxrateError', Number(document.getElementById('taxrate').value) <= 0);
    validate('weight', 'weightError', Number(document.getElementById('weight').value) <= 0);
    validate('dimension', 'dimensionError', Number(document.getElementById('dimension').value) <= 0);
    validate('stock', 'stockError', document.getElementById('stock').value.trim() === '');
    validate('stock_status', 'stockStatusError', document.getElementById('stock_status').value === '');
    validate('status', 'statusError', document.getElementById('status').value === '');
    validate('featured', 'featuredError', document.getElementById('featured').value === '');
    validate('short_description', 'shortDescriptionError', document.getElementById('short_description').value.trim() === '');
    validate('description', 'descriptionError', document.getElementById('description').value.trim() === '');

    if (valid) this.submit();
});
</script>

</section>
@endsection
