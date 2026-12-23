@extends('layouts.app')

@section('title', 'Edit Link')

@section('content')

<div class="pagetitle">
    <h1>EDIT LINK</h1>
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
            <li class="breadcrumb-item active">Edit Link</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body pt-3">

                    <form action="{{ route('project.link.update', $data->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            {{-- Title --}}
                            <div class="col-md-6 mt-2">
                                <label class="form-label">TITLE</label>
                                <input type="text" name="title"
                                    class="form-control @error('title') is-invalid @enderror"
                                    placeholder="Enter"
                                    value="{{ old('title', $data->title) }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Link --}}
                            <div class="col-md-6 mt-2">
                                <label class="form-label">LINK</label>
                                <input type="url" name="url"
                                    class="form-control @error('url') is-invalid @enderror"
                                    placeholder="https://example.com"
                                    value="{{ old('url', $data->url) }}">
                                @error('url')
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
