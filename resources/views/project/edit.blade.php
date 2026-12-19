@extends('layouts.app')

@section('title', 'Update Project')

@section('content')

<div class="pagetitle">
    <h1>UPDATE PROJECT</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('project.index') }}">Project</a>
            </li>
            <li class="breadcrumb-item active">Update</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body pt-3">

                    @include('layouts.partials.flash')

                    <form action="{{ route('project.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            {{-- Project Name --}}
                            <div class="col-md-6 mt-2">
                                <label class="form-label">PROJECT NAME</label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter"
                                    value="{{ old('name', $data->name) }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Category --}}
                            <div class="col-md-3 mt-2">
                                <label class="form-label">CATEGORY</label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">Select</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $data->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Client --}}
                            <div class="col-md-3 mt-2">
                                <label class="form-label">CLIENT</label>
                                <select name="client_id" class="form-select @error('client_id') is-invalid @enderror">
                                    <option value="">Select</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}"
                                            {{ old('client_id', $data->client_id) == $client->id ? 'selected' : '' }}>
                                            {{ $client->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('client_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Start Date --}}
                            <div class="col-md-3 mt-3">
                                <label class="form-label">START DATE</label>
                                <input type="datetime-local" name="start_date"
                                    class="form-control @error('start_date') is-invalid @enderror"
                                    value="{{ old('start_date', $data->start_date?->format('Y-m-d\TH:i')) }}">
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- End Date --}}
                            <div class="col-md-3 mt-3">
                                <label class="form-label">END DATE</label>
                                <input type="datetime-local" name="end_date"
                                    class="form-control @error('end_date') is-invalid @enderror"
                                    value="{{ old('end_date', $data->end_date?->format('Y-m-d\TH:i')) }}">
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Budget --}}
                            <div class="col-md-3 mt-3">
                                <label class="form-label">BUDGET</label>
                                <input type="number" name="budget" step="0.01" min="0"
                                    class="form-control @error('budget') is-invalid @enderror"
                                    placeholder="Enter"
                                    value="{{ old('budget', $data->budget) }}">
                                @error('budget')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Technology --}}
                            <div class="col-md-3 mt-3">
                                <label class="form-label">TECHNOLOGY</label>
                                <select name="technology_id" class="form-select @error('technology_id') is-invalid @enderror">
                                    <option value="">Select</option>
                                    @foreach($technologies as $technology)
                                        <option value="{{ $technology->id }}"
                                            {{ old('technology_id', $data->technology_id) == $technology->id ? 'selected' : '' }}>
                                            {{ $technology->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('technology_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Team --}}
                            <div class="col-md-3 mt-3">
                                <label class="form-label">TEAM</label>
                                <select name="team_id" class="form-select @error('team_id') is-invalid @enderror">
                                    <option value="">Select</option>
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

                            {{-- Logo --}}
                            <div class="col-md-3 mt-3">
                                <label class="form-label">LOGO</label>
                                <input type="file" name="logo" accept="image/*"
                                    class="form-control @error('logo') is-invalid @enderror">
                                @if($data->logo)
                                    <img src="{{ \App\Http\Helper\CommonHelper::url($data->logo, 'project', $data->id) }}" alt="logo" class="mt-2" style="height: 50px;">
                                @endif
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-md-3 mt-3">
                                <label class="form-label">STATUS</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="">Select Status</option>
                                    <option value="1" {{ old('status', $data->status) == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $data->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Project Overview --}}
                            <div class="col-md-12 mt-3">
                                <label class="form-label">PROJECT OVERVIEW</label>
                                <textarea name="overview" rows="4"
                                    class="form-control @error('overview') is-invalid @enderror"
                                    placeholder="Enter">{{ old('overview', $data->overview) }}</textarea>
                                @error('overview')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mt-4">
                            <a href="{{ route('project.index') }}"
                                class="btn btn-light border me-2">Cancel</a>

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
