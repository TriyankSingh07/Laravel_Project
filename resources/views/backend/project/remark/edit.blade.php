@extends('layouts.app')

@section('title', 'Edit Remark')

@section('content')

<div class="pagetitle">
    <h1>EDIT REMARK</h1>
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
            <li class="breadcrumb-item active">Edit Remark</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body pt-3">

                    <form action="{{ route('project.remark.update', $data->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            {{-- Date And Time --}}
                            <div class="col-md-4 mt-2">
                                <label class="form-label">DATE AND TIME</label>
                                <input type="datetime-local" name="remark_date"
                                    class="form-control @error('remark_date') is-invalid @enderror"
                                    value="{{ old('remark_date', $data->remark_date?->format('Y-m-d\TH:i')) }}">
                                @error('remark_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Remark --}}
                            <div class="col-md-12 mt-3">
                                <label class="form-label">REMARK</label>
                                <textarea name="remark" rows="4"
                                    class="form-control @error('remark') is-invalid @enderror"
                                    placeholder="Enter">{{ old('remark', $data->remark) }}</textarea>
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
