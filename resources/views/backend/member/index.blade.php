
@extends('layouts.app')

@section('title', 'Master Member')

@section('content')

<div class="pagetitle">
    <h1>Master Member</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item active">Master Members</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">

                 <div class="row align-items-center mt-3 mb-3">

                        <!-- Search Form -->
                        <div class="col-lg-8">
                            <form action="{{ route('member.index') }}"
                                  method="GET"
                                  class="row g-3">

                                <div class="col-md-4">
                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           placeholder="Search by name"
                                           value="{{ request('name') }}">
                                </div>

                                <div class="col-md-3">
                                    <select name="status" class="form-select">
                                        <option value="">All Status</option>
                                        <option value="1"
                                            {{ request('status') === '1' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="0"
                                            {{ request('status') === '0' ? 'selected' : '' }}>
                                            Inactive
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-5">
                                    <button type="submit"
                                            class="btn btn-primary"
                                            style="background-color: #ffffff; color: #21A1FC; border-color: #21A1FC;">
                                        <i class="bi bi-search"></i> Search
                                    </button>

                                    <a href="{{ route('member.index') }}"
                                       class="btn btn-secondary">
                                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                                    </a>
                                </div>

                            </form>
                        </div>

                        <!-- Create Button -->
                        <div class="col-lg-4 text-end mt-2">
                            <a href="{{ route('member.create') }}"
                               class="btn btn-primary"
                               style="background-color: #21A1FC; color: #ffffff; border-color: #21A1FC;">
                                <i class="bi bi-plus-lg"></i> Create
                            </a>
                        </div>

                    </div>

                    <!-- Create Button -->
                    {{-- <div class="row align-items-center mt-3 mb-3">
                        <div class="col-lg-12 text-end">
                            <a href="{{ route('member.create') }}"
                               class="btn btn-primary"
                               style="background-color: #21A1FC; color: #ffffff; border-color: #21A1FC;">
                                <i class="bi bi-plus-lg"></i> Create
                            </a>
                        </div>
                    </div> --}}

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert">
                            </button>
                        </div>
                    @endif

                    <!-- Member Table -->
                    <div class="table-responsive border rounded-3 overflow-hidden mt-3"
                         style="border: 1px solid #e3e3e3 !important;">

                        <table class="table align-middle mb-0">

                            <thead>
                                <tr>
                                    <th style="width: 6%; background-color: #A2D2FF; color: #000000;">
                                        #
                                    </th>

                                    <th style="background-color: #A2D2FF; color: #000000;">
                                        Name
                                    </th>

                                    <th style="background-color: #A2D2FF; color: #000000;">
                                        Designation
                                    </th>

                                    <th style="background-color: #A2D2FF; color: #000000;">
                                        Email
                                    </th>

                                    <th style="background-color: #A2D2FF; color: #000000;">
                                        Team
                                    </th>

                                    <th style="width: 10%; background-color: #A2D2FF; color: #000000;">
                                        Status
                                    </th>

                                    <th style="width: 8%; background-color: #A2D2FF; color: #000000;">
                                        Action
                                    </th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($data as $item)

                                    <tr>
                                        <td>{{ $item->id }}</td>

                                        <td>{{ $item->name }}</td>

                                        <td>{{ $item->designation }}</td>

                                        <td>{{ $item->email }}</td>

                                        <td>{{ $item->team->name ?? '-' }}</td>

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
                                            <a href="{{ route('member.edit', $item->id) }}"
                                               class="btn btn-sm"
                                               style="color: #21A1FC; border: 1px solid #21A1FC; background-color: transparent;">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center">
                                            No Members found.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-end mt-3">
                        {{ $data->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
