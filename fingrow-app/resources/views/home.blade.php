@extends('layout')

@section('content')
<header class="hero text-white text-center py-5">
  <div class="container py-4">
    <h1 class="display-5 fw-bold">Your money, your future</h1>
    <p class="lead">Learn the basics of budgeting, saving, and investing at your own pace.</p>
    <a class="btn btn-light btn-lg" href="#lessons">Start learning</a>
  </div>
</header>

<section id="lessons" class="container py-5">
  <h2 class="mb-4">Lessons</h2>
  <div class="row g-4">
    @forelse ($lessons as $lesson)
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h3 class="h5"><a class="stretched-link link-success" href="{{ route('lesson', $lesson->slug) }}">{{ $lesson->title }}</a></h3>
            <p class="text-muted mb-0">{{ $lesson->summary }}</p>
          </div>
        </div>
      </div>
    @empty
      <p>No lessons yet. Run php artisan db:seed.</p>
    @endforelse
  </div>
</section>

<section id="calculator" class="container py-5">
  <h2 class="mb-4">Compound interest calculator</h2>
  <form id="calc" class="row g-3">
    @foreach ([['principal', 'Starting amount (EGP)', 10000, 0, 1000000000], ['monthly', 'Monthly saving (EGP)', 500, 0, 10000000], ['rate', 'Assumed yearly return (%)', 10, 0, 100], ['years', 'Years', 10, 1, 60]] as [$id, $label, $value, $min, $max])
      <div class="col-sm-6 col-lg-3">
        <label class="form-label" for="{{ $id }}">{{ $label }}</label>
        <input class="form-control" type="number" id="{{ $id }}" value="{{ $value }}" min="{{ $min }}" max="{{ $max }}" step="{{ $id === 'years' ? 1 : 'any' }}" required>
      </div>
    @endforeach
    <div class="col-12"><button class="btn btn-success">Calculate</button></div>
  </form>
  <p id="result" class="h5 mt-3" aria-live="polite"></p>
  <p class="text-muted small">An estimate only. Returns are not guaranteed.</p>
</section>

<section id="contact" class="container py-5">
  <h2 class="mb-3">Contact us</h2>
  <p>FinGrow helps millennials build financial habits that last. Send us a question.</p>
  @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
  @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
  <form method="POST" action="{{ route('contact') }}" class="col-lg-6">
    @csrf
    <label class="form-label" for="name">Name</label>
    <input class="form-control mb-3" id="name" name="name" value="{{ old('name') }}" maxlength="80" required>
    <label class="form-label" for="email">Email</label>
    <input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" maxlength="120" required>
    <label class="form-label" for="body">Message</label>
    <textarea class="form-control mb-3" id="body" name="body" rows="4" maxlength="1000" required>{{ old('body') }}</textarea>
    <button class="btn btn-success">Send message</button>
  </form>
</section>
@endsection
