
@extends('layouts.app')

@section('title', 'Edit Transaction')

@section('content')

<div class="pagetitle">
    <h1>EDIT TRANSACTION</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('transaction.index') }}">Transactions</a>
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

                    <form action="{{ route('transaction.update', $transaction->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            <!-- Name -->
                            <div class="col-md-4 mt-2">
                                <label class="form-label">NAME</label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter"
                                    value="{{ old('name', $transaction->name) }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-4 mt-2">
                                <label class="form-label">STATUS</label>
                                <select name="status"
                                    class="form-select @error('status') is-invalid @enderror">

                                    <option value="">Select Status</option>

                                    <option value="1"
                                        {{ old('status', $transaction->status) == '1' ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0"
                                        {{ old('status', $transaction->status) == '0' ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <a href="{{ route('transaction.index') }}"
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
