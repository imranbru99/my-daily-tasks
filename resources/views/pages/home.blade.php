@extends('layouts.app')

@section('title', 'Myday')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Taipei</p>
        <h1>Myday</h1>
        <p>Myday is a private daily list with a mood for the day and a personal stake, not a shared assignment.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Mine</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each My Daily Tasks record.</li><li><strong>Mood</strong> — stored on each My Daily Tasks record.</li><li><strong>Why I care</strong> — stored on each My Daily Tasks record.</li><li><strong>Done</strong> — stored on each My Daily Tasks record.</li><li><strong>Private note</strong> — stored on each My Daily Tasks record.</li></ul>
    </div>
</section>
@endsection
