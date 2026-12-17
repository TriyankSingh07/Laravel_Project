@extends('layouts.app')

@section('title', 'Update Member')

@section('content')

<div class="pagetitle">
    <h1>UPDATE MEMBER</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('member.index') }}">Members</a>
            </li>
            <li class="breadcrumb-item active">Update</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">

                    <form action="{{ route('member.update', $data->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            {{-- Team --}}
                            <div class="col-md-4 mt-2">
                                <label class="form-label">TEAM</label>

                                <select name="team_id"
                                    class="form-select @error('team_id') is-invalid @enderror">

                                    <option value="">Select Team</option>

                                    @foreach($teams as $team)
                                        <option value="{{ $team->id }}"
                                            {{ old('team_id', $data->team_id) == $team->id ? 'selected' : '' }}>
                                            {{ $team->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('team_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Member Name --}}
                            <div class="col-md-4 mt-2">
                                <label class="form-label">MEMBER NAME</label>

                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter Member Name"
                                    value="{{ old('name', $data->name) }}">

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Designation --}}
                            <div class="col-md-4 mt-2">
                                <label class="form-label">DESIGNATION</label>

                                <input type="text" name="designation"
                                    class="form-control @error('designation') is-invalid @enderror"
                                    placeholder="Enter Designation"
                                    value="{{ old('designation', $data->designation) }}">

                                @error('designation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="col-md-4 mt-2">
                                <label class="form-label">EMAIL</label>

                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Enter Email"
                                    value="{{ old('email', $data->email) }}">

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Phone --}}
                            <div class="col-md-4 mt-2">
                                <label class="form-label">PHONE NUMBER</label>

                                <input type="text" name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="Enter Phone Number"
                                    value="{{ old('phone', $data->phone) }}">

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-md-4 mt-2">
                                <label class="form-label">STATUS</label>

                                <select name="status"
                                    class="form-select @error('status') is-invalid @enderror">

                                    <option value="">Select Status</option>
                                    <option value="1"
                                        {{ old('status', $data->status) == '1' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="0"
                                        {{ old('status', $data->status) == '0' ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                        </div>

                        <div class="mt-3">
                            <a href="{{ route('member.index') }}"
                                class="btn btn-light border me-2">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary">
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