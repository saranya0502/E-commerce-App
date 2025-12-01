@extends('layouts.app')
@section('content')
@include('includes.alert')
           <section class="content-main">
                <div class="content-header">
                    <h2 class="content-title">Customer Registration</h2>
                </div>
                <div class="card">
                    <div class="card-body">
                        
                            <div class="col-lg-9">
                                <section class="content-body p-xl-4">
                                    <form method="POST" action="{{ route('store') }}">
                                       @csrf
                                        <div class="row gx-3">
                                            <div class="col-6 mb-3">
                                                <label class="form-label">User name</label>
                                                <input name="username" class="form-control" type="text" placeholder="User Name" pattern="[a-zA-Z0-9._@+-]+" title="Only letters, numbers, and . _ @ + - allowed" value="{{ old('username') }}">
                                                @error('username') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>

                                            <div class="col-lg-6 mb-3">
                                               <label class="form-label">Email</label>
                                               <input name="email" class="form-control" type="email" placeholder="example@mail.com" value="{{ old('email') }}">
                                               @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>

                                            <div class="col-lg-6 mb-3">
                                                <label class="form-label">Password</label>
                                                <input name="password" class="form-control" type="password" placeholder="password" value="{{ old('password') }}">
                                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>
                                           
                                           
                                             <div class="col-lg-6 mb-3">
                                                <label class="form-label">Confirm Password</label>
                                                <input name="confirm_password" class="form-control" type="password" placeholder="password" value="{{ old('confirm_password') }}">
                                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>
                                           
                                            

                                            

                                            <div class="col-lg-6 mb-3">
                                                <label class="form-label">Phone</label>
                                                <input name="mobilenumber" class="form-control" type="tel" placeholder="+1234567890" value="{{ old('mobilenumber') }}">
                                                 @error('mobilenumber') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div> 
                                            
                                            <div class="col-lg-6 mb-3">
                                               <label class="form-label">Pin</label>
                                               <input name="pin" class="form-control" type="text" placeholder="Pin no" value="{{ old('pin') }}">
                                               @error('pin') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>
                                            
                                            <div class="col-lg-12 mb-3">
                                               <label class="form-label">Address</label>
                                               <input name="address" class="form-control" type="text" placeholder="Address" value="{{ old('address') }}">
                                               @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>

                                        </div>

                                    <br>
                                       <button class="btn btn-primary" type="submit">Save changes</button>
                                    </form>

                                    
                                    <!-- row.// -->
                                </section>
                                <!-- content-body .// -->
                            </div>
                            <!-- col.// -->
                        
                        <!-- row.// -->
                    </div>
                    <!-- card body end// -->
                </div>
                <!-- card end// -->
            </section>


<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if validation error exists only for confirm_password
    @if ($errors->has('confirm_password') && !$errors->has('password'))
        let pwd = "{{ old('password') }}";
        document.getElementById('password').value = pwd;
    @endif
});
</script>

         @endsection   