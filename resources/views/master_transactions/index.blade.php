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
          <a href="{{ route('master.create') }}" class="btn btn-primary float-end">Create New Transaction</a>  
          </div>
        </div>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>ID</th>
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
        </td>
                </tr>
              @empty
                <tr>
                  <td colspan="3" class="text-center">No transactions found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection