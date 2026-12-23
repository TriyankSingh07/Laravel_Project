@extends('layouts.app')

@section('title', $data->name)

@section('content')

<div class="pagetitle">
    <h1>PROJECT</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('project.index') }}">Project</a>
            </li>
            <li class="breadcrumb-item active">View</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body pt-3">

                    <!-- Flash Message -->
                    @include('layouts.partials.flash')

                    <!-- Project Details -->
                    <div class="rounded-3 p-4" style="background-color: #F7F7F7;">

                        <div class="d-flex align-items-center mb-3">
                            @if($data->logo)
                                <img src="{{ \App\Http\Helper\CommonHelper::url($data->logo, 'project', $data->id) }}"
                                     alt="logo" class="rounded-circle border"
                                     style="width: 52px; height: 52px; object-fit: cover;">
                            @else
                                <span class="rounded-circle border bg-white d-inline-flex align-items-center justify-content-center"
                                      style="width: 52px; height: 52px;">
                                    <i class="bi bi-folder fs-4"></i>
                                </span>
                            @endif

                            <div class="ms-2">
                                <h5 class="fw-semibold mb-0">{{ $data->name }}</h5>
                                <small>{{ $data->project_code }}</small>
                            </div>

                            <a href="{{ route('project.edit', $data->id) }}"
                               class="btn btn-sm ms-auto" aria-label="Edit Project"
                               style="color: #21A1FC; border: 1px solid #21A1FC; background-color: transparent;">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </div>

                        <div class="row g-3">
                            <div class="col-lg-6">
                                <div class="row g-3">
                                    <div class="col-md-6"><b>Client:</b> {{ $data->client->name ?? '-' }}</div>
                                    <div class="col-md-6"><b>Category:</b> {{ $data->category->name ?? '-' }}</div>
                                    <div class="col-md-6"><b>Start Date:</b> {{ $data->start_date?->format('d/m/Y H:i') ?? '-' }}</div>
                                    <div class="col-md-6"><b>End Date:</b> {{ $data->end_date?->format('d/m/Y H:i') ?? '-' }}</div>
                                    <div class="col-md-6"><b>Team:</b> {{ $teams->pluck('name')->implode(', ') ?: '-' }}</div>
                                    <div class="col-md-6">
                                        <b>Members:</b>
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#membersModal">{{ $members->count() }}</a>
                                    </div>
                                    <div class="col-md-6"><b>Budget:</b> ₹ {{ $data->budget + 0 }}</div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <b>Project Overview:</b>
                                <div class="mt-1" style="white-space: pre-line; overflow-wrap: anywhere;">{{ $data->overview ?: '-' }}</div>
                            </div>
                        </div>

                    </div>

                    <!-- Important Remarks -->
                    @include('backend.project.remark.view', ['project' => $data, 'remarks' => $remarks])

                    <!-- Important Links -->
                    @include('backend.project.link.view', ['project' => $data, 'links' => $links])

                </div>
            </div>

        </div>
    </div>
</section>

<!-- Members List -->
<div class="modal fade" id="membersModal" tabindex="-1" aria-labelledby="membersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="membersModalLabel">Members</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @forelse($members as $member)
                    <div class="py-2 border-bottom">
                        {{ $member->name }}
                        <small class="text-muted d-block">{{ $member->designation }} ({{ $member->team->name ?? '-' }})</small>
                    </div>
                @empty
                    <div class="text-center">No Member found.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
