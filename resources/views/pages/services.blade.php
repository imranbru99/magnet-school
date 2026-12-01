@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Polaris offers Magnet Application, Specialty Track Enrollment, STEM Lab Block, Parent Progress Conference, After-School Lab, and Summer Magnet Intensive across Dallas, Irving, Plano, Richardson & DFW Metro.</p>
        <div class="grid-3">
            @foreach([
                ['magnet-application','Magnet Application','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80'],
                ['specialty-track-enrollment','Specialty Track Enrollment','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['stem-lab-block','STEM Lab Block','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['parent-progress-conference','Parent Progress Conference','https://images.unsplash.com/photo-1560081316-cd05fb763d9a?auto=format&fit=crop&w=1600&q=80'],
                ['after-school-lab','After-School Lab','https://images.unsplash.com/photo-1516629744875-9da4a9110a4b?auto=format&fit=crop&w=1600&q=80'],
                ['summer-magnet-intensive','Summer Magnet Intensive','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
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
