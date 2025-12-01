@extends('layouts.app')
@section('content')
@include('includes.alert')
<section class="content-main">
<div class="container mt-4">
    <div class="content-header">
        <div>
             <h2>Admin Notifications</h2>
        </div>
        <div>
            <a href="{{ route('notifications.table') }}" class="btn btn-primary mb-3">Back to All Notifications</a>
        </div>
  </div>
     <!-- Table -->
       <div class="card mb-4">
        <header class="card-header">
            <form method="GET" action="{{ route('notifications.admin') }}" class="w-100">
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
                        <a href="{{ route('notifications.admin') }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                    @endif
                </div>
            </form>
        </header>

        <div class="card-body">
                    <div class="table-responsive table-centered">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Title</th>
                                    <th>Message</th>
                                    <th>From Role</th>
                                    <th>To Role</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($notifications->isNotEmpty())
                                    @foreach ($notifications as $item)
                                    @php
                                        $notifUser = $item->recipients->first();
                                        $currentUserId = auth()->id();
                                        $isRead = false;
                                        
                                        if ($notifUser) {
                                            $users = $notifUser->users;
                                            if (is_string($users)) {
                                                $users = json_decode($users, true);
                                            }
                                            if (is_array($users)) {
                                                foreach ($users as $user) {
                                                    if ($user['id'] == $currentUserId && $user['status'] === 'read') {
                                                        $isRead = true;
                                                        break;
                                                    }
                                                }
                                            }
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <a href="{{ route('notifications.view', $item->id) }}">
                                                {{ $item->title ?? 'N/A' }}
                                            </a>
                                        </td>
                                        <td>{{ Str::limit($item->message ?? '', 40) }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ ucfirst($item->from_role ?? 'N/A') }}</span>
                                        </td>
                                        <td>
                                            @php
                                                $roles = $item->recipients->pluck('role')->unique();
                                            @endphp
                                            @foreach($roles as $role)
                                                <span class="badge bg-info">{{ ucfirst($role) }}</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            @if($isRead)
                                                <span class="badge bg-success">Read</span>
                                            @else
                                                <span class="badge bg-warning">Unread</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($notifUser && !$isRead)
                                                <button class="btn btn-primary btn-sm mark-read-btn" data-id="{{ $notifUser->id }}">
                                                    <i class='bx bx-show'></i> Mark as Read
                                                </button>
                                            @else
                                                <button class="btn btn-secondary btn-sm" disabled>
                                                    <i class='bx bx-show'></i> Read
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7" class="text-center">No Admin Notifications Available</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div> <!-- end table -->
</div>
                                    </div>

{{-- Mark Read AJAX logic --}}
<script>
document.querySelectorAll('.mark-read-btn').forEach(button => {
    button.addEventListener('click', function(e){
        e.preventDefault();
        let id = this.dataset.id;
        let btn = this;
        
        fetch("{{ route('notifications.markRead') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ notification_user_id: id })
        })
        .then(res => res.json())
        .then(res => {
            if(res.status === 'success'){
                // Update button
                btn.className = 'btn btn-secondary btn-sm';
                btn.disabled = true;
                btn.innerHTML = '<i class="bx bx-show"></i> Read';
                
                // Update status badge in the table row (6th column)
                let row = btn.closest('tr');
                let statusCell = row.querySelector('td:nth-child(6)');
                statusCell.innerHTML = '<span class="badge bg-success">Read</span>';
                
                console.log('Notification marked as read');
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Error marking notification as read');
        });
    });
});
</script>
  <div class="pagination-area mt-30 mb-50">
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-start">
                {{-- Previous Page Link --}}
                @if ($notifications->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">&laquo;</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $notifications->appends(request()->query())->previousPageUrl() }}" aria-label="Previous">
                            &laquo;
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($notifications->getUrlRange(1, $notifications->lastPage()) as $page => $url)
                    @if ($page == $notifications->currentPage())
                        <li class="page-item active">
                            <a class="page-link" href="#">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a>
                        </li>
                    @else
                        @if ($page == 1 || $page == $notifications->lastPage() || abs($page - $notifications->currentPage()) <= 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}{{ strpos($url, '?') ? '&' : '?' }}{{ http_build_query(request()->query()) }}">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a>
                            </li>
                        @elseif (abs($page - $notifications->currentPage()) == 2)
                            <li class="page-item disabled">
                                <span class="page-link dot">...</span>
                            </li>
                        @endif
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($notifications->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $notifications->appends(request()->query())->nextPageUrl() }}" aria-label="Next">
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
