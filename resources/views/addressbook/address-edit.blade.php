@extends('layouts.app')

@section('content')
<section class="content-main">
    <div class="content-header d-flex justify-content-between align-items-center">
        <h2 class="content-title">Edit Address</h2>
        <!-- <a href="{{ route('addressbook.table') }}" class="btn btn-secondary">Cancel</a> -->
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('addressbook.update', $address->id) }}" method="POST">
                @csrf
                <div class="row">
                    <!-- Customer -->
                    <div class="col-md-6 mb-3">
                        <label>Customer</label>
                        <select name="customer_id" class="form-control" required>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ $c->id == $address->customer_id ? 'selected' : '' }}>
                                    {{ $c->username }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Customer Type -->
                    <div class="col-md-6 mb-3">
                        <label>Customer Type</label>
                        <select name="customer_type" class="form-control">
                            <option value="1" {{ $address->customer_type == 1 ? 'selected' : '' }}>Customer</option>
                            <option value="0" {{ $address->customer_type == 0 ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <!-- Title -->
                    <div class="col-md-6 mb-3">
                        <label>Title</label>
                        <input type="text" name="title" value="{{ $address->title }}" class="form-control" placeholder="Home / Office">
                    </div>

                    <!-- Name -->
                    <!-- <div class="col-md-6 mb-3">
                        <label>Name</label>
                        <input type="text" name="name" value="{{ $address->name }}" class="form-control" required>
                    </div> -->

                    

                    <!-- Phone -->
                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" value="{{ $address->phone }}" class="form-control" required>
                    </div>

                   

                    <!-- Landmark -->
                    <div class="col-md-6 mb-3">
                        <label>Landmark</label>
                        <input type="text" name="landmark" value="{{ $address->landmark }}" class="form-control">
                    </div>

                    <!-- City -->
                    <div class="col-md-6 mb-3">
                        <label>City</label>
                        <input type="text" name="city" value="{{ $address->city }}" class="form-control" required>
                    </div>

                    <!-- State -->
                    <div class="col-md-6 mb-3">
                        <label>State</label>
                        <input type="text" name="state" value="{{ $address->state }}" class="form-control" required>
                    </div>

                    <!-- Pincode -->
                    <div class="col-md-6 mb-3">
                        <label>Pincode</label>
                        <input type="text" name="pincode" value="{{ $address->pincode }}" class="form-control" required>
                    </div>

                    <!-- Country -->
                    <div class="col-md-6 mb-3">
                        <label>Country</label>
                        <input type="text" name="country" value="{{ $address->country }}" class="form-control" required>
                    </div>

                    <!-- Latitude -->
                    <div class="col-md-6 mb-3">
                        <label>Latitude</label>
                        <input type="text" name="latitude" value="{{ $address->latitude }}" class="form-control">
                    </div>

                    <!-- Longitude -->
                    <div class="col-md-6 mb-3">
                        <label>Longitude</label>
                        <input type="text" name="longitude" value="{{ $address->longitude }}" class="form-control">
                    </div>

                    <!-- Default -->
                    <div class="col-md-6 mb-3">
                        <label>Default Address</label>
                        <select name="is_default" class="form-control">
                            <option value="0" {{ $address->is_default == 0 ? 'selected' : '' }}>No</option>
                            <option value="1" {{ $address->is_default == 1 ? 'selected' : '' }}>Yes</option>
                        </select>
                    </div>
                    
                     <!-- Address -->
                    <div class="col-md-12 mb-3">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="3" required>{{ $address->address }}</textarea>
                    </div>
                    
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('addressbook.table') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</section>
@endsection
