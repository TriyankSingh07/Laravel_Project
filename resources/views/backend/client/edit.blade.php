
@extends('layouts.app')

@section('title', 'Edit Client')

@section('content')

<div class="pagetitle">
    <h1>EDIT CLIENT</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('client.index') }}">Clients</a>
            </li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">

                    <form action="{{ route('client.update', $client->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            <!-- Name -->
                            <div class="col-md-4 mt-2">
                                <label class="form-label">NAME</label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter"
                                    value="{{ old('name', $client->name) }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-4 mt-2">
                                <label class="form-label">EMAIL</label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Enter"
                                    value="{{ old('email', $client->email) }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="col-md-4 mt-2">
                                <label class="form-label">PHONE</label>
                                <input type="text" name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="Enter"
                                    value="{{ old('phone', $client->phone) }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-4 mt-3">
                                <label class="form-label">STATUS</label>
                                <select name="status"
                                    class="form-select @error('status') is-invalid @enderror">

                                    <option value="">Select Status</option>

                                    <option value="1"
                                        {{ old('status', $client->status) == '1' ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0"
                                        {{ old('status', $client->status) == '0' ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mt-3">
                            <a href="{{ route('client.index') }}"
                                class="btn btn-light border me-2">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary"
                               style="background-color: #21A1FC; color: #ffffff; border-color: #21A1FC;">
                                Update
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
