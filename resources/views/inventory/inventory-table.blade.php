@extends('layouts.app')
@section('content')
@include('includes.alert')
<section class="content-main">
<div class="container mt-4">
    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Inventory List</h2>
            <!-- <p>List of all main categories in the store.</p> -->
        </div>
        <div>
            <a href="{{ route('inventory.create') }}" class="btn btn-primary btn-sm rounded">+ Add Inventory</a>
        </div>
    </div>
    <div class="card mb-4">
    <header class="card-header">
            <form method="GET" action="{{ route('inventory.table') }}" class="w-100">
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
                        <a href="{{ route('inventory.table') }}" class="btn btn-secondary w-100">Clear</a>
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
                <th>Product Name</th>
                <th>SKU</th>
                <th>Warehouse</th>
                <th>Stock</th>
                <th>Reserved</th>
                <th>Reorder Level</th>
                <th>Last Stock In</th>
                <th>Last Stock Out</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
          @foreach($inventories as $inv)
           <tr>
            <td>{{ $loop->iteration }}</td>
           <td>
    <a href="{{ route('inventory.view', $inv->id) }}">
        {{ $inv->product->productname ?? 'N/A' }}
    </a>
</td>

          <td>{{ $inv->sku }}</td>
          <td>{{ $inv->warehouse_location }}</td>
          <td>{{ $inv->stock_level }}</td>
          <td>{{ $inv->reserved }}</td>
          <td>{{ $inv->reorder_level }}</td>
         <td>{{ $inv->last_stock_in }}</td>
         <td>{{ $inv->last_stock_out }}</td>

        <td>
        <a href="{{ route('inventory.edit', $inv->id) }}" class="btn btn-sm btn-warning ">
            <i class="bi bi-pencil-square me-1"></i>
        </a>

        <form action="{{ route('inventory.destroy', $inv->id) }}" method="POST" style="display:inline-block">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger " onclick="return confirm('Delete?')">
                 <i class="bi bi-trash me-1"></i>
            </button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>
</div>
</div>
<div class="pagination-area mt-30 mb-50">
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-start">
                {{-- Previous Page Link --}}
                @if ($inventories->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">&laquo;</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $inventories->appends(request()->query())->previousPageUrl() }}" aria-label="Previous">
                            &laquo;
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($inventories->getUrlRange(1, $inventories->lastPage()) as $page => $url)
                    @if ($page == $inventories->currentPage())
                        <li class="page-item active">
                            <a class="page-link" href="#">{{ str_pad($page, 2, '1', STR_PAD_LEFT) }}</a>
                        </li>
                    @else
                        @if ($page == 1 || $page == $inventories->lastPage() || abs($page - $inventories->currentPage()) <= 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}{{ strpos($url, '?') ? '&' : '?' }}{{ http_build_query(request()->query()) }}">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a>
                            </li>
                        @elseif (abs($page - $inventories->currentPage()) == 2)
                            <li class="page-item disabled">
                                <span class="page-link dot">...</span>
                            </li>
                        @endif
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($inventories->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $inventories->appends(request()->query())->nextPageUrl() }}" aria-label="Next">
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
