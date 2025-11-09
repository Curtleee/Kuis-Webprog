@extends('layouts.app')
@section('content')
<h3>Writers</h3>
<div class="row g-4 mt-1">
@foreach($writers as $w)
  <div class="col-md-4">
    <div class="card h-100">
      <img src="{{ $w->photo_url }}" class="card-img-top" alt="photo">
      <div class="card-body">
        <h5 class="card-title">{{ $w->name }}</h5>
        <p class="card-text small">{{ Str::limit($w->bio, 120) }}</p>
        <a href="{{ route('writers.show',$w->id) }}" class="btn btn-sm btn-outline-primary">View</a>
      </div>
    </div>
  </div>
@endforeach
</div>
@endsection
