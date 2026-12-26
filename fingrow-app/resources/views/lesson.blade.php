@extends('layout')

@section('title', $lesson->title.' | FinGrow')

@section('content')
<div class="container py-4 lesson">
  <a class="link-success" href="{{ route('home') }}#lessons">Back to lessons</a>
  <h1 class="my-3">{{ $lesson->title }}</h1>
  @foreach ($lesson->sections as $heading => $text)
    <div class="card mb-3"><div class="card-body">
      <h2 class="h5">{{ $heading }}</h2>
      <p class="mb-0">{{ $text }}</p>
    </div></div>
  @endforeach
  <div class="card"><div class="card-body">
    <h2 class="h5">Quick check</h2>
    <p>{{ $lesson->question }}</p>
    @foreach ($lesson->options as [$label, $correct, $message])
      <button type="button" class="btn btn-outline-success me-2 mb-2 option" data-correct="{{ $correct ? 'true' : 'false' }}" data-feedback="{{ $message }}">{{ $label }}</button>
    @endforeach
    <p id="feedback" class="fw-bold mb-0" aria-live="polite"></p>
  </div></div>
</div>
@endsection
