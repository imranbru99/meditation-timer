@extends('layouts.app')

@section('title', 'Stillminute')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Taipei</p>
        <h1>Stillminute</h1>
        <p>Stillminute records a sit: the minutes, the style, and whether the timer finished.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Sits</a>
        </div>
        <ul><li><strong>Minutes</strong> — stored on each Meditation Timer record.</li><li><strong>Style</strong> — stored on each Meditation Timer record.</li><li><strong>Finished</strong> — stored on each Meditation Timer record.</li><li><strong>Note</strong> — stored on each Meditation Timer record.</li></ul>
    </div>
</section>
@endsection
