@extends('layouts.app')

@section('title', 'Blank Page')

@section('content')
<div class="pagetitle">
  <h1>Blank Page</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
      <li class="breadcrumb-item active">Blank</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Example Card</h5>
          <p>This is a blank page template. Add your content here.</p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
