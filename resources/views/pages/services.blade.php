@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kyotovale offers Heritage Skills Diagnostic, Quantitative Methods Coaching, Scholarly Source Review, Temple Quarter Lab Studio, Graduate Research Cohort, and Mentor Progress Review across Kyoto, Otsu, Uji, Nara & Kansai Metro.</p>
        <div class="grid-3">
            @foreach([
                ['heritage-skills-diagnostic','Heritage Skills Diagnostic','https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-methods-coaching','Quantitative Methods Coaching','https://images.unsplash.com/photo-1528164343709-0636f72af76f?auto=format&fit=crop&w=1600&q=80'],
                ['scholarly-source-review','Scholarly Source Review','https://images.unsplash.com/photo-1542810634-71277d95dcbb?auto=format&fit=crop&w=1600&q=80'],
                ['temple-quarter-lab-studio','Temple Quarter Lab Studio','https://images.unsplash.com/photo-1475485279303-608987a6e1a9?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-research-cohort','Graduate Research Cohort','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['mentor-progress-review','Mentor Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
