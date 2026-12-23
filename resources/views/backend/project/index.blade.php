@extends('layouts.app')

@section('title', 'Projects')

@section('content')

<div class="pagetitle">
    <h1>PROJECTS</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item active">Project</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">

                    <!-- Search and Create Section -->
                    <div class="row align-items-center mt-3 mb-3">

                        <!-- Search Form -->
                        <div class="col-lg-11">
                            <form action="{{ route('project.index') }}" method="GET" class="row g-2">

                                <div class="col-md-2">
                                    <input type="text" name="name" class="form-control"
                                           placeholder="Search By Name" value="{{ request('name') }}">
                                </div>

                                <div class="col-md-2">
                                    <input type="text" name="client" class="form-control"
                                           placeholder="Search By Client" value="{{ request('client') }}">
                                </div>

                                <div class="col-md-2">
                                    <select name="category_id" class="form-select">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <select name="team_id" class="form-select">
                                        <option value="">Select Team</option>
                                        @foreach($teams as $team)
                                            <option value="{{ $team->id }}"
                                                {{ request('team_id') == $team->id ? 'selected' : '' }}>
                                                {{ $team->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <select name="status" class="form-select">
                                        <option value="">Select Status</option>
                                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary"
                                            style="background-color: #ffffff; color: #21A1FC; border-color: #21A1FC;">
                                        <i class="bi bi-search"></i> Search
                                    </button>

                                    <a href="{{ route('project.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </a>
                                </div>

                            </form>
                        </div>

                        <!-- Create Button -->
                        <div class="col-lg-1 text-end">
                            <a href="{{ route('project.create') }}" class="btn btn-primary"
                               style="background-color: #21A1FC; color: #ffffff; border-color: #21A1FC;">
                                <i class="bi bi-plus-lg"></i> Create
                            </a>
                        </div>

                    </div>

                    <!-- Flash Message -->
                    @include('layouts.partials.flash')

                    <!-- Project Table -->
                    <div class="table-responsive border rounded-3 overflow-hidden mt-3"
                         style="border: 1px solid #e3e3e3 !important;">

                        <table class="table align-middle mb-0">

                            <thead>
                                <tr>
                                    <th style="background-color: #A2D2FF; color: #000000;">#</th>
                                    <th style="background-color: #A2D2FF; color: #000000;">Project ID</th>
                                    <th style="background-color: #A2D2FF; color: #000000;">Project Name</th>
                                    <th style="background-color: #A2D2FF; color: #000000;">Client</th>
                                    <th style="background-color: #A2D2FF; color: #000000;">Category</th>
                                    <th style="background-color: #A2D2FF; color: #000000;">Team</th>
                                    <th style="background-color: #A2D2FF; color: #000000;">Members</th>
                                    <th style="background-color: #A2D2FF; color: #000000;">Start Date</th>
                                    <th style="background-color: #A2D2FF; color: #000000;">End Date</th>
                                    <th style="background-color: #A2D2FF; color: #000000;">Budget</th>
                                    <th style="background-color: #A2D2FF; color: #000000;">Status</th>
                                    <th style="background-color: #A2D2FF; color: #000000;">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($data as $item)

                                    <tr>
                                        <td>{{ $data->firstItem() + $loop->index }}</td>
                                        <td>{{ $item->project_code }}</td>
                                        <td>
                                            <a href="{{ route('project.view', $item->id) }}"
                                               style="color: #21A1FC; text-decoration: underline;">
                                                {{ $item->name }}
                                            </a>
                                        </td>
                                        <td>{{ $item->client->name ?? '-' }}</td>
                                        <td>{{ $item->category->name ?? '-' }}</td>
                                        <td>{{ $item->team->name ?? '-' }}</td>
                                        <td>{{ $item->members_count }}</td>
                                        <td>{{ $item->start_date?->format('d/m/Y H:i') }}</td>
                                        <td>{{ $item->end_date?->format('d/m/Y H:i') }}</td>
                                        <td>₹ {{ $item->budget + 0 }}</td>

                                        <td>
                                            @if($item->status == 1)
                                                <span class="badge"
                                                      style="background-color: #EAF3FF; color: #1685B9; border-radius: 17px; padding: 12px;">
                                                    Active
                                                </span>
                                            @else
                                                <span class="badge"
                                                      style="background-color: #ffeaea; color: #b91616; border-radius: 17px; padding: 12px;">
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <a href="{{ route('project.edit', $item->id) }}"
                                               class="btn btn-sm"
                                               style="color: #21A1FC; border: 1px solid #21A1FC; background-color: transparent;">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="12" class="text-center">
                                            No Project found.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Showing <b>{{ $data->firstItem() ?? 0 }}-{{ $data->lastItem() ?? 0 }}</b> of <b>{{ $data->total() }}</b> items.
                        </div>
                        <div>
                            {{ $data->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
