@extends('layouts.app')

@section('content')
<section class="content-main">

    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Add Child Category</h2>
            <p>Create a new child category under an existing sub category.</p>
        </div>
        <div>
            <a href="{{ route('childcategory.index') }}" class="btn btn-light btn-sm rounded">← Back to List</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">

            {{-- Backend Laravel Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="childCategoryForm" action="{{ route('childcategory.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Child Name --}}
                <div class="mb-3">
                    <label class="form-label">Child Category Name</label>
                    <input type="text" id="name" name="name" class="form-control"
                        placeholder="Enter child category name">
                </div>

                {{-- Slug --}}
                <div class="mb-3">
                    <label class="form-label">Slug Name</label>
                    <input type="text" id="slug" name="slug" class="form-control"
                        placeholder="Enter slug name">
                </div>

                {{-- Sub Category --}}
                <div class="mb-3">
                    <label class="form-label">Select Sub Category</label>
                    <select name="sub_category_id" id="sub_category_id" class="form-select">
                        <option value="">-- Select Sub Category --</option>
                        @foreach($subcategories as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label class="form-label">Child Category Image</label>
                    <input type="file" id="childimage" name="childimage" class="form-control">
                    <small class="text-muted d-block mt-1">Optional. Only JPG, JPEG, PNG, or GIF allowed.</small>
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                {{-- Submit --}}
                <div class="text-end">
                    <button type="submit" class="btn btn-primary rounded">Save Child Category</button>
                </div>

            </form>

        </div>
    </div>

</section>

{{-- FULL JAVASCRIPT VALIDATION --}}
<script>

document.addEventListener("DOMContentLoaded", function () {

    const nameInput = document.getElementById("name");
    const slugInput = document.getElementById("slug");
    const subCategorySelect = document.getElementById("sub_category_id");
    const statusSelect = document.getElementById("status");
    const imageInput = document.getElementById("childimage");
    const form = document.getElementById("childCategoryForm");

    // Create Error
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
    nameInput.addEventListener("input", function () {
        let slug = this.value.toLowerCase()
            .replace(/ /g, "-")
            .replace(/[^\w-]+/g, "");
        slugInput.value = slug;

        clearError(nameInput);
        clearError(slugInput);
    });

    slugInput.addEventListener("input", () => clearError(slugInput));
    subCategorySelect.addEventListener("change", () => clearError(subCategorySelect));
    statusSelect.addEventListener("change", () => clearError(statusSelect));

    // Image validation
    imageInput.addEventListener("change", function () {
        const allowed = /\.(jpg|jpeg|png|gif)$/i;
        if (this.value && !allowed.test(this.value)) {
            createError(imageInput, "Only JPG, JPEG, PNG, GIF allowed.");
        } else {
            clearError(imageInput);
        }
    });

    // Submit Validation
    form.addEventListener("submit", function (e) {

        let valid = true;

        if (nameInput.value.trim() === "") {
            createError(nameInput, "Please enter child category name.");
            valid = false;
        }

        if (slugInput.value.trim() === "") {
            createError(slugInput, "Slug cannot be empty.");
            valid = false;
        }

        if (subCategorySelect.value === "") {
            createError(subCategorySelect, "Please select a sub category.");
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

        if (!valid) {
            e.preventDefault();
        }

    });

});

</script>

@endsection
