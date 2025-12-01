@extends('layouts.app')

@section('content')
<section class="content-main">
    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Edit Main Category</h2>
            <p>Update details for your main category.</p>
        </div>
        <div>
            <a href="{{ route('maincategory.index') }}" class="btn btn-light rounded">← Back to List</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('maincategory.update', $main->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mb-4">
                    <label class="col-lg-2 col-form-label">Category Name</label>
                    <div class="col-lg-6">
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $main->name) }}" required>
                    </div>
                </div>
                 <div class="row mb-4">
                    <label class="col-lg-2 col-form-label">Slug Name</label>
                    <div class="col-lg-6">
                        <input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', $main->slug) }}" required>
                    </div>
                </div>
           <div class="mb-3">
    <label for="image" class="form-label">Category Image</label>
    <input type="file" name="image" id="image" class="form-control">

    @if($main->image)
        <div class="mt-2">
            <img src="{{ asset('uploads/maincategories/' . $main->image) }}" 
                 alt="{{ $main->name }}" width="120" class="rounded">
        </div>
    @endif
</div>


                <div class="row mb-4">
                    <label class="col-lg-2 col-form-label">Status</label>
                    <div class="col-lg-6">
                        <select name="status" class="form-select">
                            <option value="active" {{ $main->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $main->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <button type="submit" class="btn btn-primary">Update Category</button>
                        <a href="{{ route('maincategory.index') }}" class="btn btn-light">Cancel</a>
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
