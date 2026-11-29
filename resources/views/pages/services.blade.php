@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brightspine provides pediatric specialty consults, infusion therapy, diagnostic coordination, allergy/immunology visits, GI specialty clinics, and sibling-friendly scheduling across Greater Austin.</p>
        <div class="grid-3">
            @foreach([
                ['specialty-consult','Specialty Consult','https://images.unsplash.com/photo-1583912267550-d82489f0c261?auto=format&fit=crop&w=1600&q=80'],
                ['infusion-therapy','Infusion Therapy','https://images.unsplash.com/photo-1554224154-26032ffc0d08?auto=format&fit=crop&w=1600&q=80'],
                ['diagnostic-coord','Diagnostic Coord','https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1600&q=80'],
                ['allergy-immunology','Allergy / Immunology','https://images.unsplash.com/photo-1542744173-8e2bd53731be?auto=format&fit=crop&w=1600&q=80'],
                ['gi-specialty-clinic','GI Specialty Clinic','https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1600&q=80'],
                ['sibling-scheduling-block','Sibling Scheduling Block','https://images.unsplash.com/photo-1478144592103-22e98bdde893?auto=format&fit=crop&w=1600&q=80'],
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
