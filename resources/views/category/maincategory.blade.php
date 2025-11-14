@extends('layouts.app')
@section('content')
@include('includes.alert')
<section class="content-main">

    <!-- ==================== MAIN CATEGORY TABLE ==================== -->
    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Main Categories</h2>
            <p>List of all main categories in the store.</p>
        </div>
        <div>
            <a href="{{ route('maincategory.create') }}" class="btn btn-primary btn-sm rounded">+ Add Main Category</a>
        </div>
    </div>

    <div class="card mb-5">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Main Category Name</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                                   
                        @foreach($maincategories as $main)
                            <tr>
                                <td>{{ $main->id }}</td>
                                <td><b>{{ $main->name }}</b></td>
                                <td>{{ $main->slug }}</td>
                                <td>
                                            <form action="{{ route('maincategory.toggle', $main->id) }}" method="POST" style="display:inline-block;" 
                                                    onsubmit="return confirm('Are you sure you want to change the status of this main category?');">
                                                @csrf
                                                @method('PATCH')
                                                @if($main->status == 'active')
                                                    <button type="submit" class="badge rounded-pill bg-danger">Inactive</button>
                                                @else
                                                    <button type="submit" class="badge rounded-pill bg-success">Active</button>
                                                @endif
                                            </form>

                                        </td>
                                <td class="text-end">
                                    <a href="{{ route('maincategory.edit', $main->id) }}" class="btn btn-sm btn-light">Edit</a>
                                    <form action="{{ route('maincategory.destroy', $main->id) }}" method="POST" class="d-inline">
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
