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
            {{-- Display validation errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Success message --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('maincategory.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Main Category Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter category name" required>
                </div>
                 <div class="mb-4">
                    <label class="form-label">Slug Name</label>
                    <input type="text" id="slug" name="slug" class="form-control" placeholder="Enter category slug" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary rounded">Save Category</button>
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
