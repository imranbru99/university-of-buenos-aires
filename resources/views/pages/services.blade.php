@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Buenoslane offers Scholar Skills Diagnostic, Social Science Methods Coaching, Archive Literature Block, Plaza Lab Studio, Southern Scholar Cohort, and Dean Progress Review across Buenos Aires, La Plata, Quilmes, Avellaneda & Metro BA.</p>
        <div class="grid-3">
            @foreach([
                ['scholar-skills-diagnostic','Scholar Skills Diagnostic','https://images.unsplash.com/photo-1582719478250-c89cae1dc537?auto=format&fit=crop&w=1600&q=80'],
                ['social-science-methods-coaching','Social Science Methods Coaching','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
                ['archive-literature-block','Archive Literature Block','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['plaza-lab-studio','Plaza Lab Studio','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['southern-scholar-cohort','Southern Scholar Cohort','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1588196749392-9758473b7b0b?auto=format&fit=crop&w=1600&q=80'],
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
