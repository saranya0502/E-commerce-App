@extends('layouts.app')
@section('content')
<section class="content-main">
<div class="container mt-4">
    <div class="content-header">
        <div>
            <h2>Edit Notification</h2>
        </div>
        <div>
            <a href="{{ route('notifications.table') }}" class="btn btn-primary mb-3">Back to All Notifications</a>
        </div>
    </div>

    <form action="{{ route('notifications.update', $notification->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">

            <!-- Type -->
            <div class="mb-3">
                <label for="type" class="form-label"><strong>Notification Type *</strong></label>
                <select name="type" id="type" class="form-control" required>
                    <option value="">-- Select Type --</option>
                    <option value="normal" {{ old('type', $notification->type) == 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="high" {{ old('type', $notification->type) == 'high' ? 'selected' : '' }}>High Priority</option>
                    <option value="admin" {{ old('type', $notification->type) == 'admin' ? 'selected' : '' }}>Admin Only</option>
                </select>
            </div>

            <!-- Title -->
            <div class="mb-3">
                <label for="title" class="form-label"><strong>Notification Title *</strong></label>
                <input type="text" id="title" name="title" class="form-control"
                       value="{{ old('title', $notification->title) }}" required>
            </div>

            <!-- Message -->
            <div class="mb-3">
                <label for="message" class="form-label"><strong>Message *</strong></label>
                <textarea id="message" name="message" class="form-control" rows="4" required>{{ old('message', $notification->message) }}</textarea>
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

            <!-- Buttons -->
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Notification</button>
                <a href="{{ route('notifications.table') }}" class="btn btn-secondary btn-lg">Cancel</a>
            </div>

        </div>
    </form>
</div>
</section>

<script>
const admins = @json($admins);
const customers = @json($customers);
const selectedRecipients = @json($recipients);

console.log('Admins:', admins);
console.log('Customers:', customers);
console.log('Selected Recipients:', selectedRecipients);

function loadUsers() {
    const role = document.getElementById('role').value;
    const usersSection = document.getElementById('usersSection');
    const usersList = document.getElementById('usersList');
    
    console.log('Role selected:', role);
    
    if (role === '') {
        usersSection.style.display = 'none';
        usersList.innerHTML = '';
        return;
    }
    
    usersSection.style.display = 'block';
    const users = role === 'admin' ? admins : customers;
    
    console.log('Users for role:', users);
    
    let html = '';
    if (!users || users.length === 0) {
        html = '<p class="text-muted">No users available for this role</p>';
    } else {
        users.forEach(user => {
            const isChecked = selectedRecipients.includes(user.id) ? 'checked' : '';
            html += `
                <div class="form-check mb-2">
                    <input class="form-check-input user-checkbox" type="checkbox" name="user_id[]" value="${user.id}" id="user_${user.id}" ${isChecked}>
                    <label class="form-check-label" for="user_${user.id}" style="cursor: pointer; padding: 5px;">
                        <strong>${user.name}</strong> <span class="text-muted">${user.email}</span>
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

document.querySelector('form').addEventListener('submit', function(e) {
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
    this.submit();
});
</script>
@endsection
