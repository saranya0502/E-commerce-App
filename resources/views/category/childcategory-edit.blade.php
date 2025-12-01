@extends('layouts.app')

@section('content')
<section class="content-main">
    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Edit Child Category</h2>
            <p>Update details of your child category.</p>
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
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('childcategory.update', $child->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Child Category Name</label>
                    <input type="text" name="name" id="name" value="{{ $child->name }}" class="form-control" placeholder="Enter child category name" required>
                </div>
               
                <div class="mb-3">
                    <label for="slug" class="form-label">Slug Name</label>
                    <input type="text" name="slug" id="slug" value="{{ $child->slug }}" class="form-control" placeholder="Enter slug name">
                </div>

                <div class="mb-3">
                    <label for="sub_category_id" class="form-label">Select Sub Category</label>
                    <select name="sub_category_id" id="sub_category_id" class="form-select" required>
                        <option value="">-- Select Sub Category --</option>
                        @foreach($subcategories as $sub)
                            <option value="{{ $sub->id }}" {{ $child->sub_category_id == $sub->id ? 'selected' : '' }}>
                                {{ $sub->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

     <div class="mb-3">
    <label class="form-label">Category Image</label>
    <input type="file" name="childimage" class="form-control">

    @if($child->childimage)
        <div class="mt-2">
            <img src="{{ asset($child->childimage) }}" 
                 alt="{{ $child->name }}" width="120" class="rounded">
        </div>
    @endif
</div>


                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="active" {{ $child->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $child->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary rounded">Update Child Category</button>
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
