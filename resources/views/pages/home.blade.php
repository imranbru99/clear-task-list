@extends('layouts.app')

@section('title', 'Clearlist')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Auckland</p>
        <h1>Clearlist</h1>
        <p>Clearlist holds only tasks with a visible next action. Vague tasks are sent back.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Clear</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each Clear Task List record.</li><li><strong>Next action</strong> — stored on each Clear Task List record.</li><li><strong>Clear enough</strong> — stored on each Clear Task List record.</li><li><strong>What is still vague</strong> — stored on each Clear Task List record.</li></ul>
    </div>
</section>
@endsection
