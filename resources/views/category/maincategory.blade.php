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
        
    <header class="card-header">
            <form method="GET" action="{{ route('maincategory.index') }}" class="w-100">
                <div class="row gx-3 align-items-center">
                    <div class="col-md-4 col-12">
                        <input type="text" name="search" placeholder="Search..." class="form-control" value="{{ $search }}" />
                    </div>
                    <div class="col-md-2 col-6">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">Status - All</option>
                            <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-6">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                    @if($search || $status)
                    <div class="col-md-2 col-6">
                        <a href="{{ route('maincategory.index') }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                    @endif
                </div>
            </form>
        </header>
    
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Main Category Name</th>
                            <th>Slug</th>
                            <th>Image</th>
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

                    {{-- Display Image --}}
                    <td>
                      @if($main->image)
                      <img src="{{ asset($main->image) }}" alt="{{ $main->name }}"   width="60" height="60" 
                             style="object-fit: cover;">
                      @else
                       <span class="text-muted">No Image</span>
                      @endif
                     </td>

        {{-- Status toggle --}}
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

        {{-- Actions --}}
        <td class="text-end">
            <a href="{{ route('maincategory.edit', $main->id) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square me-1"></i></a>
            <form action="{{ route('maincategory.destroy', $main->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash me-1"></i></button>
            </form>
        </td>
    </tr>
                      @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
  <div class="pagination-area mt-30 mb-50">
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-start">
                {{-- Previous Page Link --}}
                @if ($maincategories->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">&laquo;</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $maincategories->appends(request()->query())->previousPageUrl() }}" aria-label="Previous">
                            &laquo;
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($maincategories->getUrlRange(1, $maincategories->lastPage()) as $page => $url)
                    @if ($page == $maincategories->currentPage())
                        <li class="page-item active">
                            <a class="page-link" href="#">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a>
                        </li>
                    @else
                        @if ($page == 1 || $page == $maincategories->lastPage() || abs($page - $maincategories->currentPage()) <= 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}{{ strpos($url, '?') ? '&' : '?' }}{{ http_build_query(request()->query()) }}">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a>
                            </li>
                        @elseif (abs($page - $maincategories->currentPage()) == 2)
                            <li class="page-item disabled">
                                <span class="page-link dot">...</span>
                            </li>
                        @endif
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($maincategories->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $maincategories->appends(request()->query())->nextPageUrl() }}" aria-label="Next">
                            &raquo;
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link">&raquo;</span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</section>
@endsection
