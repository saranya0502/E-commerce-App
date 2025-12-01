@extends('layouts.app')
@section('content')
<section class="content-main">
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h2>Create Notification</h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="notificationForm" action="{{ route('notifications.store') }}" method="POST">
                @csrf

                <!-- Type -->
                <div class="mb-3">
                    <label for="type" class="form-label"><strong>Notification Type *</strong></label>
                    <select name="type" id="type" class="form-control" required>
                        <option value="">-- Select Type --</option>
                        <option value="normal" {{ old('type') == 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="high" {{ old('type') == 'high' ? 'selected' : '' }}>High Priority</option>
                        <option value="admin" {{ old('type') == 'admin' ? 'selected' : '' }}>Admin Only</option>
                    </select>
                </div>

                <!-- Title -->
                <div class="mb-3">
                    <label for="title" class="form-label"><strong>Notification Title *</strong></label>
                    <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                <!-- Message -->
                <div class="mb-3">
                    <label for="message" class="form-label"><strong>Message *</strong></label>
                    <textarea id="message" name="message" class="form-control" rows="4" required>{{ old('message') }}</textarea>
                </div>

                 <!--From role-->
                  <div class="mb-3">
                    <label for="from_role" class="form-label"><strong>From Role *</strong></label>
                    <select name="from_role" id="from_role" class="form-control" required>
                        <option value="">-- Select Type --</option>
                        <option value="customer" {{ old('from_role') == 'customer' ? 'selected' : '' }}>Customer</option>
                        <option value="admin" {{ old('from_role') == 'admin' ? 'selected' : '' }}>Admin </option>
                    </select>
                </div>

                <!-- Send To Role -->
                <div class="mb-3">
                    <label for="role" class="form-label"><strong>Send To Role *</strong></label>
                    <select name="role" id="role" class="form-control" onchange="loadUsers()" required>
                        <option value="">-- Select Role --</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admins</option>
                        <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customers</option>
                    </select>
                </div>

                <!-- Select Users -->
                <div class="mb-3" id="usersSection" style="display:none;">
                    <label><strong>Select Users *</strong></label>
                    <div class="border p-3 rounded" style="max-height: 400px; overflow-y: auto; background-color: #f9f9f9;">
                        <div id="usersList"></div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Send Notification</button>
                    <a href="{{ route('notifications.table') }}" class="btn btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
</section>

<script>
// Convert Laravel collections to JavaScript arrays
const admins = @json($admins);
const customers = @json($customers);

console.log('Admins:', admins);
console.log('Customers:', customers);

function loadUsers() {
    const role = document.getElementById('role').value;
    const usersSection = document.getElementById('usersSection');
    const usersList = document.getElementById('usersList');

    usersSection.style.display = 'block';

    let users = [];
    if (role === 'customer') {
        users = customers;
    } else if (role === 'admin') {
        users = admins;
    }

    let html = '';

    if (!users || users.length === 0) {
        html = '<p class="text-muted">No users available for this role</p>';
    } else {
        users.forEach(user => {
            html += `
                <div class="form-check mb-2">
                    <input class="form-check-input user-checkbox" type="checkbox" 
                           name="user_id[]" value="${user.id}" id="user_${user.id}">
                    <label class="form-check-label" for="user_${user.id}">
                        <strong>${user.name}</strong> 
                        <span class="text-muted">${user.email}</span>
                    </label>
                </div>
            `;
        });
    }

    usersList.innerHTML = html;
}


// Load users if role is already selected (on page load)
window.addEventListener('load', function() {
    const role = document.getElementById('role').value;
    if (role) {
        loadUsers();
    }
});

document.getElementById('notificationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const title = document.getElementById('title').value.trim();
    const message = document.getElementById('message').value.trim();
    const type = document.getElementById('type').value;
    const role = document.getElementById('role').value;
    const selectedUsers = Array.from(document.querySelectorAll('input.user-checkbox:checked')).length;

    if (!title) {
        alert('❌ Please enter notification title');
        document.getElementById('title').focus();
        return;
    }
    if (!message) {
        alert('❌ Please enter message');
        document.getElementById('message').focus();
        return;
    }
    if (!type) {
        alert('❌ Please select notification type');
        document.getElementById('type').focus();
        return;
    }
    if (!role) {
        alert('❌ Please select a role');
        document.getElementById('role').focus();
        return;
    }
    if (selectedUsers === 0) {
        alert('❌ Please select at least one user');
        return;
    }

    console.log('Form valid. Submitting...');
    console.log('Selected users:', selectedUsers);
    this.submit();
});
</script>
@endsection
