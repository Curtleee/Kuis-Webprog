@extends('layouts.app')
@section('content')
<article class="mx-auto" style="max-width: 820px;">
  <h2>{{ $post->title }}</h2>
  <div class="text-muted small mb-3">
    {{ $post->published_at?->format('d M Y') }} • {{ $post->writer->name }} • {{ $post->category->name }}
  </div>
  <div class="mb-3"><em>{{ $post->excerpt }}</em></div>
  <div>{!! $post->body !!}</div>
</article>
@endsection
