@extends('layouts.app')
@section('content')
<div class="row g-4">
  <div class="col-12">
    <div class="p-4 bg-light rounded">
      <h2 class="mb-2">Welcome to EduFun</h2>
      <p>Free IT learning materials. Tracks: Interactive Multimedia & Software Engineering.</p>
    </div>
  </div>
  <div class="col-12"><h3>Latest Articles</h3></div>
  @forelse($latest as $post)
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="card-title">{{ $post->title }}</h5>
        <div class="text-muted small mb-2">
          {{ $post->published_at?->format('d M Y') }} • {{ $post->writer->name }} • {{ $post->category->name }}
        </div>
        <p class="card-text">{{ $post->excerpt }}</p>
        <a href="{{ route('posts.show',$post->slug) }}" class="btn btn-sm btn-primary">read more…</a>
      </div>
    </div>
  </div>
  @empty
  <p>No posts yet.</p>
  @endforelse
</div>
@endsection
