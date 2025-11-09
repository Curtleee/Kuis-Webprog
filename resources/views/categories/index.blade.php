@extends('layouts.app')
@section('content')
<h3>Categories</h3>
<div class="row g-3 mt-1">
  @foreach($categories as $c)
  <div class="col-md-6">
    <a class="btn btn-outline-dark w-100 py-4" href="{{ route('categories.show',$c->slug) }}">
      {{ $c->name }}
    </a>
  </div>
  @endforeach
</div>
@endsection
