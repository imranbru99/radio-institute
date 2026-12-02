@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Radiospan offers On-Air Skills Diagnostic, Audience Metrics Coaching, Copy & Voice Block, Music Square Broadcast Lab, Radio Host Cohort, and Program Director Progress Review across Nashville, Music Row, East Nashville, Franklin & Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['on-air-skills-diagnostic','On-Air Skills Diagnostic','https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=1600&q=80'],
                ['audience-metrics-coaching','Audience Metrics Coaching','https://images.unsplash.com/photo-1511673958251-ce02176a1cf0?auto=format&fit=crop&w=1600&q=80'],
                ['copy-voice-block','Copy & Voice Block','https://images.unsplash.com/photo-1514528163-7a1f3e006991?auto=format&fit=crop&w=1600&q=80'],
                ['music-square-broadcast-lab','Music Square Broadcast Lab','https://images.unsplash.com/photo-1598481211123-39f4ba6b5c89?auto=format&fit=crop&w=1600&q=80'],
                ['radio-host-cohort','Radio Host Cohort','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
                ['program-director-progress-review','Program Director Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
