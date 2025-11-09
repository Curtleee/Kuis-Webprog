@extends('layouts.app')
@section('content')
<h3>Popular</h3>
<div class="row g-4 mt-1">
@foreach($posts as $p)
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="card-title">{{ $p->title }}</h5>
        <div class="small text-muted mb-2">
          {{ $p->published_at?->format('d M Y') }} • {{ $p->writer->name }} • {{ $p->category->name }}
        </div>
        <p class="card-text">{{ $p->excerpt }}</p>
        <a href="{{ route('posts.show',$p->slug) }}" class="btn btn-sm btn-primary">read more…</a>
      </div>
    </div>
  </div>
@endforeach
</div>
<div class="mt-3">{{ $posts->links() }}</div>
@endsection
