@extends('layouts.app')
@section('content')
<section class="content-main">
    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Edit Sub Category</h2>
            <p>Update the details of your sub category.</p>
        </div>
        <div>
            <a href="{{ route('subcategory.index') }}" class="btn btn-light rounded">← Back to List</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Edit Form --}}
          <form action="{{ route('subcategory.update', $sub->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row mb-4">
        <label class="col-lg-2 col-form-label">Sub Category Name</label>
        <div class="col-lg-6">
            <input type="text"  id="name" name="name" class="form-control" 
                   value="{{ old('name', $sub->name) }}" required>
        </div>
    </div>

    <div class="row mb-4">
        <label class="col-lg-2 col-form-label">Slug Name</label>
        <div class="col-lg-6">
            <input type="text" id="slug" name="slug" class="form-control" 
                   value="{{ old('slug', $sub->slug) }}" required>
        </div>
    </div>

    <div class="row mb-4">
        <label class="col-lg-2 col-form-label">Parent Category</label>
        <div class="col-lg-6">
            <select name="main_category_id" class="form-select" required>
                <option value="">-- Select Parent Main Category --</option>
                @foreach($maincategories as $main)
                    <option value="{{ $main->id }}" 
                        {{ $sub->main_category_id == $main->id ? 'selected' : '' }}>
                        {{ $main->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row mb-4">
        <label class="col-lg-2 col-form-label">Status</label>
        <div class="col-lg-6">
            <select name="status" class="form-select">
                <option value="active" {{ $sub->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $sub->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>

    {{-- Subcategory Image Field --}}
   <div class="mb-3">
    <label class="form-label">Category Image</label>
    <input type="file" name="subimage" class="form-control">

    @if($sub->subimage)
        <div class="mt-2">
            <img src="{{ asset($sub->subimage) }}" 
                 alt="{{ $sub->name }}" width="120" class="rounded">
        </div>
    @endif
</div>


    <div class="row">
        <div class="col-lg-8 offset-lg-2">
            <button type="submit" class="btn btn-primary">Update Sub Category</button>
            <a href="{{ route('subcategory.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </div>
          </form>


        </div>
    </div>
</section>
<script>
    // Auto-generate slug when typing name
    document.getElementById('name').addEventListener('input', function() {
        let slug = this.value.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        document.getElementById('slug').value = slug;
    });
</script>
@endsection
