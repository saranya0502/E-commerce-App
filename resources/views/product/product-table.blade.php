@extends('layouts.app')
@section('content')
@include('includes.alert')
<section class="content-main">

    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Product List</h2>
            <p>List of all products in the store.</p>
        </div>
        <div>
            <a href="{{ route('product.create') }}" class="btn btn-primary btn-sm rounded">+ Add Product</a>
        </div>
    </div>
    <div class="card mb-4">
    <header class="card-header">
            <form method="GET" action="{{ route('product.table') }}" class="w-100">
                <div class="row gx-3 align-items-center">
                    <div class="col-md-4 col-12">
                        <input type="text" name="search" placeholder="Search..." class="form-control" value="{{ $search }}" />
                    </div>
                    <div class="col-md-2 col-6">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">Status - All</option>
                            <option value="1" {{ $status == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $status == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-6">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                    @if($search || $status)
                    <div class="col-md-2 col-6">
                        <a href="{{ route('product.table') }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                    @endif
                </div>
            </form>
        </header>
        <div class="card-body">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>No.</th>
                <th>Product Image</th>   <!-- Added -->
                <th>Product Name</th>
                <th>Price</th>
                <th>Tax Rate</th>
                <th>Stock Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <!-- Product Image Column -->
                <td>
                    @if($product->productimage)
                        <img src="{{ asset('uploads/products/' . $product->productimage) }}" 
                             alt="Product Image" 
                             width="60" height="60" 
                             style="object-fit: cover;">
                    @else
                        <span class="text-muted">No Image</span>
                    @endif
                </td>

               <td>
              <a href="{{ route('product.view', $product->id) }}">
                  {{ $product->productname }}
                       </a>
               </td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->tax_rate }}</td>
                 <td>
                    <form action="{{ route('product.toggle', $product->id) }}" method="POST" style="display:inline-block;" 
                        onsubmit="return confirm('Are you sure you want to change the status of this product?');">
                         @csrf
                         @method('PATCH')

                      @if($product->status == 1)
                        <button type="submit" class="badge rounded-pill bg-danger">Inactive</button>
                       @else
                         <button type="submit" class="badge rounded-pill bg-success">Active</button>
                       @endif
                     </form>


                 </td>

                <td>
                    <a href="{{ route('product.edit', $product->id) }}" class="btn btn-sm btn-warning">  <i class="bi bi-pencil-square me-1"></i></a>
                    <form action="{{ route('product.destroy', $product->id) }}" 
                          method="POST" 
                          style="display:inline-block;">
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
                @if ($products->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">&laquo;</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $products->appends(request()->query())->previousPageUrl() }}" aria-label="Previous">
                            &laquo;
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                    @if ($page == $products->currentPage())
                        <li class="page-item active">
                            <a class="page-link" href="#">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a>
                        </li>
                    @else
                        @if ($page == 1 || $page == $products->lastPage() || abs($page - $products->currentPage()) <= 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}{{ strpos($url, '?') ? '&' : '?' }}{{ http_build_query(request()->query()) }}">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a>
                            </li>
                        @elseif (abs($page - $products->currentPage()) == 2)
                            <li class="page-item disabled">
                                <span class="page-link dot">...</span>
                            </li>
                        @endif
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($products->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $products->appends(request()->query())->nextPageUrl() }}" aria-label="Next">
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
