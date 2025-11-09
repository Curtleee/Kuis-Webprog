@extends('layouts.app')
@section('content')
<div class="d-flex align-items-center gap-3 mb-3">
  <img src="{{ $writer->photo_url }}" width="96" height="96" class="rounded-circle" alt="photo">
  <div>
    <h3 class="mb-0">{{ $writer->name }}</h3>
    <div class="text-muted small">{{ $writer->email }}</div>
  </div>
</div>
<p>{{ $writer->bio }}</p>
<hr>
<h5>Articles</h5>
@foreach($posts as $p)
  <div class="mb-3">
    <a href="{{ route('posts.show',$p->slug) }}" class="fw-semibold">{{ $p->title }}</a>
    <div class="small text-muted">{{ $p->published_at?->format('d M Y') }} • {{ $p->category->name }}</div>
  </div>
@endforeach
<div class="mt-3">{{ $posts->links() }}</div>
@endsection
