@extends('layouts.app')
@section('content')
<section class="content-main">

    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Add Sub Category</h2>
            <p>Create a new sub category under a main category.</p>
        </div>
        <div>
            <a href="{{ route('subcategory.index') }}" class="btn btn-light rounded">← Back to List</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">

            {{-- Backend Laravel Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Create Subcategory Form --}}
            <form id="subcategoryForm" action="{{ route('subcategory.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Subcategory Name --}}
                <div class="row mb-4">
                    <label class="col-lg-2 col-form-label">Sub Category Name</label>
                    <div class="col-lg-6">
                        <input type="text" id="name" name="name" class="form-control"
                            placeholder="Enter Sub Category Name" value="{{ old('name') }}">
                    </div>
                </div>

                {{-- Slug --}}
                <div class="row mb-4">
                    <label class="col-lg-2 col-form-label">Slug Name</label>
                    <div class="col-lg-6">
                        <input type="text" id="slug" name="slug" class="form-control"
                            placeholder="Enter Slug Name" value="{{ old('slug') }}">
                    </div>
                </div>

                {{-- Parent Category --}}
                <div class="row mb-4">
                    <label class="col-lg-2 col-form-label">Parent Category</label>
                    <div class="col-lg-6">
                        <select id="parentCategory" name="main_category_id" class="form-select">
                            <option value="">-- Select Parent Main Category --</option>
                            @foreach($maincategories as $main)
                                <option value="{{ $main->id }}" {{ old('main_category_id') == $main->id ? 'selected' : '' }}>
                                    {{ $main->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Status --}}
                <div class="row mb-4">
                    <label class="col-lg-2 col-form-label">Status</label>
                    <div class="col-lg-6">
                        <select id="status" name="status" class="form-select">
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                {{-- Image Upload --}}
                <div class="row mb-4">
                    <label class="col-lg-2 col-form-label">Subcategory Image</label>
                    <div class="col-lg-6">
                        <input type="file" id="subimage" name="subimage" class="form-control">
                        <small class="text-muted d-block mt-1">Optional. JPG, JPEG, PNG, GIF only.</small>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <button type="submit" class="btn btn-primary">Save Sub Category</button>
                        <a href="{{ route('subcategory.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </div>

            </form>

        </div>
    </div>

</section>

{{-- Full Frontend Validation --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    const parentSelect = document.getElementById('parentCategory');
    const statusSelect = document.getElementById('status');
    const imageInput = document.getElementById('subimage');
    const form = document.getElementById('subcategoryForm');

    // Create Error Text
    function createError(input, message) {
        let err = input.parentNode.querySelector("small.error-text");
        if (!err) {
            err = document.createElement("small");
            err.classList.add("text-danger", "error-text");
            input.parentNode.appendChild(err);
        }
        err.innerText = message;
    }

    function clearError(input) {
        let err = input.parentNode.querySelector("small.error-text");
        if (err) err.remove();
    }

    // Auto Slug
    nameInput.addEventListener('input', function () {
        let slug = this.value.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        slugInput.value = slug;
        clearError(nameInput);
        clearError(slugInput);
    });

    slugInput.addEventListener('input', () => clearError(slugInput));
    parentSelect.addEventListener('change', () => clearError(parentSelect));
    statusSelect.addEventListener('change', () => clearError(statusSelect));

    // Image validation
    imageInput.addEventListener('change', function () {
        const allowed = /\.(jpg|jpeg|png|gif)$/i;
        if (this.value && !allowed.test(this.value)) {
            createError(imageInput, "Only JPG, JPEG, PNG, GIF allowed.");
        } else {
            clearError(imageInput);
        }
    });

    // On Submit Validation
    form.addEventListener('submit', function (e) {
        let valid = true;

        if (nameInput.value.trim() === "") {
            createError(nameInput, "Please enter subcategory name.");
            valid = false;
        }

        if (slugInput.value.trim() === "") {
            createError(slugInput, "Slug cannot be empty.");
            valid = false;
        }

        if (parentSelect.value === "") {
            createError(parentSelect, "Please select a parent category.");
            valid = false;
        }

        const allowed = /\.(jpg|jpeg|png|gif)$/i;
        if (imageInput.value && !allowed.test(imageInput.value)) {
            createError(imageInput, "Only JPG, JPEG, PNG, GIF allowed.");
            valid = false;
        }

        if (statusSelect.value === "") {
            createError(statusSelect, "Please select status.");
            valid = false;
        }

        if (!valid) e.preventDefault();
    });

});
</script>

@endsection
