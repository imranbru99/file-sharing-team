@extends('layouts.app')

@section('title', 'Teamshare')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Colombo</p>
        <h1>Teamshare</h1>
        <p>Teamshare records a file shared with a team, the link label, and who shared it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Shares</a>
        </div>
        <ul><li><strong>File</strong> — stored on each File Sharing Team record.</li><li><strong>Team</strong> — stored on each File Sharing Team record.</li><li><strong>Shared by</strong> — stored on each File Sharing Team record.</li><li><strong>Date</strong> — stored on each File Sharing Team record.</li></ul>
    </div>
</section>
@endsection
