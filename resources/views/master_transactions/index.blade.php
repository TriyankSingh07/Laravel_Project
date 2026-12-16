@extends('layouts.app')

@section('title', 'Master Transactions')

@section('content')
<div class="pagetitle">
  <h1>Master Transaction List</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Master Transactions</li>
    </ol>
  </nav>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">

        <div class="row">
          <div class="col-lg-6">
            <h5 class="card-title">Transactions</h5>
          </div>
          <div class="col-lg-6 text-end mt-3">
          <a href="{{ route('client.create') }}" class="btn btn-primary float-end">Create New Client</a>  
          </div>
        </div>

          <form action="{{ route('master.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
              <input
                type="text"
                name="name"
                class="form-control"
                placeholder="Search by name"
                value="{{ request('name') }}"
              >
            </div>
            <div class="col-md-3">
              <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
              </select>
            </div>
            <div class="col-md-5">
              <button type="submit" class="btn btn-primary">Search</button>
              <a href="{{ route('master.index') }}" class="btn btn-secondary">Reset</a>
            </div>
          </form>

          <table class="table table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Status</th>
                 <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($data as $item)
                <tr>
                  <td>{{ $item->id }}</td>
                  <td>{{ $item->name }}</td>
                  <td>
                    @if($item->status == 1)
                      <span class="badge bg-success">Active</span>
                    @else
                      <span class="badge bg-danger">Inactive</span>
                    @endif
                  </td>
                  <td>
                 <a href="{{ route('master.edit', $item->id) }}"
                    class="btn btn-sm btn-primary">
                <i class="bi bi-pencil-square"></i>
                </a>
                </td>
                </tr>
              @empty
                <tr>
                  <td colspan="3" class="text-center">No transactions found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>

          <div class="mt-3">
            {{ $data->onEachSide(1)->links('pagination::bootstrap-5') }}
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection