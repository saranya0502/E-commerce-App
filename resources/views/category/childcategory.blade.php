@extends('layouts.app')
@section('content')
@include('includes.alert')
<section class="content-main">

    <!-- ==================== CHILD CATEGORY TABLE ==================== -->
    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Child Categories</h2>
            <p>Each child category is linked to its parent sub category.</p>
        </div>
        <div>
            <a href="{{ route('childcategory.create') }}" class="btn btn-primary btn-sm rounded">+ Add Child Category</a>
        </div>
    </div>

    <div class="card mb-5">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Child Category Name</th>
                            <th>Slug Name</th>
                            <th>Parent Sub Category</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($childcategories as $child)
                            <tr>
                                <td>{{ $child->id }}</td>
                                <td><b>{{ $child->name }}</b></td>
                                <td>{{ $child->slug }}</td>
                                <td>{{ $child->subCategory->name ?? '—' }}</td>
                                 <td>
                                            <form action="{{ route('childcategory.toggle', $child->id) }}" method="POST" style="display:inline-block;" 
                                                    onsubmit="return confirm('Are you sure you want to change the status of this child category?');">
                                                @csrf
                                                @method('PATCH')
                                                @if($child->status == 'active')
                                                    <button type="submit" class="badge rounded-pill bg-danger">Inactive</button>
                                                @else
                                                    <button type="submit" class="badge rounded-pill bg-success">Active</button>
                                                @endif
                                            </form>

                                        </td>
                                <td class="text-end">
                                    <a href="{{ route('childcategory.edit', $child->id) }}" class="btn btn-sm btn-light">Edit</a>
                                    <form action="{{ route('childcategory.destroy', $child->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</section>
@endsection
