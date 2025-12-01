@extends('layouts.app')
@section('content')
<section class="content-main">

    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Add Main Category</h2>
            <p>Create a new main category for your store.</p>
        </div>
        <div>
            <a href="{{ route('maincategory.index') }}" class="btn btn-light rounded">← Back to List</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">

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

            <form id="mainCategoryForm" method="POST" action="{{ route('maincategory.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Main Category Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter category name">
                    <small id="nameError" class="text-danger d-none">Please enter a category name.</small>
                </div>

                <div class="mb-4">
                    <label class="form-label">Slug Name</label>
                    <input type="text" id="slug" name="slug" class="form-control" placeholder="Enter category slug">
                    <small id="slugError" class="text-danger d-none">Slug cannot be empty.</small>
                </div>

                {{-- Image Field --}}
                <div class="mb-4">
                    <label class="form-label">Category Image</label>
                    <input type="file" id="image" name="image" class="form-control">
                    <small id="imageError" class="text-danger d-none"></small>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    <small id="statusError" class="text-danger d-none">Please select status.</small>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary rounded">Save Category</button>
                </div>
            </form>

        </div>
    </div>

</section>

{{-- JAVASCRIPT VALIDATION --}}
<script>

// Auto-generate slug
document.getElementById('name').addEventListener('input', function() {
    let slug = this.value.toLowerCase()
                .replace(/ /g, '-')
                .replace(/[^\w-]+/g, '');
    document.getElementById('slug').value = slug;

    // Remove error when typing
    document.getElementById('nameError').classList.add('d-none');
    document.getElementById('slugError').classList.add('d-none');
});

document.getElementById('slug').addEventListener('input', function() {
    document.getElementById('slugError').classList.add('d-none');
});

// Live image validation
document.getElementById('image').addEventListener('change', function() {
    const allowedExtensions = /\.(jpg|jpeg|png|gif)$/i;
    if (!allowedExtensions.test(this.value)) {
        document.getElementById('imageError').innerHTML = "Only JPG, JPEG, PNG, GIF allowed.";
        document.getElementById('imageError').classList.remove('d-none');
    } else {
        document.getElementById('imageError').classList.add('d-none');
    }
});

// Form Validation on Submit
document.getElementById('mainCategoryForm').addEventListener('submit', function(e) {

    let isValid = true;

    // Name validation
    const name = document.getElementById('name').value.trim();
    if (name === "") {
        document.getElementById('nameError').classList.remove('d-none');
        isValid = false;
    }

    // Slug validation
    const slug = document.getElementById('slug').value.trim();
    if (slug === "") {
        document.getElementById('slugError').classList.remove('d-none');
        isValid = false;
    }

    // Image validation
    const imagePath = document.getElementById('image').value;
    const allowedExtensions = /\.(jpg|jpeg|png|gif)$/i;

    if (imagePath && !allowedExtensions.test(imagePath)) {
        document.getElementById('imageError').innerHTML = "Only JPG, JPEG, PNG, GIF allowed.";
        document.getElementById('imageError').classList.remove('d-none');
        isValid = false;
    }

    // Status validation
    const status = document.getElementById('status').value;
    if (status === "") {
        document.getElementById('statusError').classList.remove('d-none');
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }

});
</script>

@endsection
