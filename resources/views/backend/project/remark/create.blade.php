@extends('layouts.app')

@section('title', 'Create Remark')

@section('content')

<div class="pagetitle">
    <h1>CREATE REMARK</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('project.index') }}">Project</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('project.view', $project->id) }}">{{ $project->name }}</a>
            </li>
            <li class="breadcrumb-item active">Create Remark</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body pt-3">

                    <form action="{{ route('project.remark.store', $project->id) }}" method="POST">
                        @csrf

                        <div class="row">

                            {{-- Date And Time --}}
                            <div class="col-md-4 mt-2">
                                <label class="form-label">DATE AND TIME</label>
                                <input type="datetime-local" name="remark_date"
                                    class="form-control @error('remark_date') is-invalid @enderror"
                                    value="{{ old('remark_date') }}">
                                @error('remark_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Remark --}}
                            <div class="col-md-12 mt-3">
                                <label class="form-label">REMARK</label>
                                <textarea name="remark" rows="4"
                                    class="form-control @error('remark') is-invalid @enderror"
                                    placeholder="Enter">{{ old('remark') }}</textarea>
                                @error('remark')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mt-4">
                            <a href="{{ route('project.view', $project->id) }}"
                                class="btn btn-light border me-2">Cancel</a>

                            <button type="submit" class="btn btn-primary"
                                style="background-color: #21A1FC; color: #ffffff; border-color: #21A1FC;">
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
