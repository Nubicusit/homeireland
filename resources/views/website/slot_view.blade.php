@extends('layouts.website.main')
@section('content')
<main class="container mt-5 pt-5">
    <nav aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> / <a href="{{ url('parking-slots') }}">Parking slots</a>
    </nav>
    <div class="row g-4 my-3">
        <div class="col-lg-7">
            <img class="img-fluid w-100 rounded" alt="Parking listing"
                src="{{ asset($photo ? $photoDirectory . $photo : 'website/images/no-image.jpg') }}">
        </div>
        <div class="col-lg-5">
            <h1>{{ $property->name ?: ($property->address ?: 'Parking slot') }}</h1>
            @if ($property->transaction_type)
                <p>For {{ $property->transaction_type }}</p>
            @endif
            @if ($property->price !== null && $property->price !== '')
                <p class="fs-4">{{ $property->price }} {{ $property->currency ?: '€' }}</p>
            @endif
            <p>{{ $property->full_address ?: $property->town }}</p>
            <p class="text-break">{{ $property->description }}</p>
            @if ($property->phone || $property->gmail)
                <details class="mt-3">
                    <summary>Contact details</summary>
                    @if ($property->phone)
                        <p>{{ $property->phone }}</p>
                    @endif
                    @if ($property->gmail)
                        <a href="mailto:{{ $property->gmail }}">{{ $property->gmail }}</a>
                    @endif
                </details>
            @endif
        </div>
    </div>
</main>
@endsection
