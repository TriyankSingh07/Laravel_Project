
@extends('layouts.app')

@section('title', 'Create Technology')

@section('content')

<div class="pagetitle">
    <h1>Create Technology</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('technology.index') }}">Technology</a>
            </li>
            <li class="breadcrumb-item active">Create</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">

                    <!-- Flash Message -->
                    @include('layouts.partials.flash')

                    <form action="{{ route('technology.store') }}" method="POST">
                        @csrf

                        <div class="row">

                            <div class="col-md-4 mt-2">
                                <label class="form-label">NAME</label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter"
                                    value="{{ old('name') }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-2">
                            <a href="{{ route('technology.index') }}"
                                class="btn btn-light border me-2">Cancel</a>

                            <button type="submit" class="btn btn-primary">
                                Create
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
