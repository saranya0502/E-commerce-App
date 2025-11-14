@extends('layouts.app')
@section('content')
@include('includes.alert')
<section class="content-main">

    <!-- ==================== SUB CATEGORY TABLE ==================== -->
    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Sub Categories</h2>
            <p>Each sub category shows its parent main category.</p>
        </div>
        <div>
            <a href="{{ route('subcategory.create') }}" class="btn btn-primary btn-sm rounded">+ Add Sub Category</a>
        </div>
    </div>

    <div class="card mb-5">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Sub Category Name</th>
                            <th>Slug Name</th>
                            <th>Parent Category</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subcategories as $sub)
                            <tr>
                                <td>{{ $sub->id }}</td>
                                <td><b>{{ $sub->name }}</b></td>
                                <td>{{ $sub->slug }}</td>
                                <td>{{ $sub->mainCategory->name ?? '—' }}</td>
                                <td>
                                            <form action="{{ route('subcategory.toggle', $sub->id) }}" method="POST" style="display:inline-block;" 
                                                    onsubmit="return confirm('Are you sure you want to change the status of this sub category?');">
                                                @csrf
                                                @method('PATCH')
                                                @if($sub->status == 'active')
                                                    <button type="submit" class="badge rounded-pill bg-danger">Inactive</button>
                                                @else
                                                    <button type="submit" class="badge rounded-pill bg-success">Active</button>
                                                @endif
                                            </form>

                                        </td>
                                <td class="text-end">
                                    <a href="{{ route('subcategory.edit', $sub->id) }}" class="btn btn-sm btn-light">Edit</a>
                                    <form action="{{ route('subcategory.destroy', $sub->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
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
