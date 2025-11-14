@extends('layouts.app')

@section('content')
<section class="content-main">
    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Add Child Category</h2>
            <p>Create a new child category under an existing sub category.</p>
        </div>
        <div>
            <a href="{{ route('childcategory.index') }}" class="btn btn-light btn-sm rounded">Back to List</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('childcategory.store') }}" method="POST">
                @csrf
                 <div class="mb-3">
                    <label for="name" class="form-label">Child Category Name</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter child category name" required>
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">Slug Name</label>
                    <input type="text" name="slug" id="slug" class="form-control" placeholder="Enter slug name (optional)">
                </div>
                <div class="mb-3">
                    <label for="sub_category_id" class="form-label">Select Sub Category</label>
                    <select name="sub_category_id" id="sub_category_id" class="form-select" required>
                        <option value="">-- Select Sub Category --</option>
                        @foreach($subcategories as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>

               
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary rounded">Save Child Category</button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    // Auto-generate slug from name
    document.getElementById('name').addEventListener('input', function() {
        let slug = this.value.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        document.getElementById('slug').value = slug;
    });
</script>
@endsection
