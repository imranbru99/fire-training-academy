@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Firetrainwell offers Firefighter Skills Diagnostic, Hazmat Calculation Coaching, Incident Report Block, Seton Ave Study Lab, Recruit Firefighter Cohort, and Battalion Chief Review across Emmitsburg, Frederick, Hagerstown, Thurmont & Western MD.</p>
        <div class="grid-3">
            @foreach([
                ['firefighter-skills-diagnostic','Firefighter Skills Diagnostic','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['hazmat-calculation-coaching','Hazmat Calculation Coaching','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['incident-report-block','Incident Report Block','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['seton-ave-study-lab','Seton Ave Study Lab','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['recruit-firefighter-cohort','Recruit Firefighter Cohort','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['battalion-chief-review','Battalion Chief Review','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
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
