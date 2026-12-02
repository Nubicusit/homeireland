@extends('layouts.website.main')
@section('content')
@php
    $title = $automobile->name ?: trim(implode(' ', array_filter([$automobile->aname, $brandName, $automobile->version, $automobile->year])));
    $photos = collect([$automobile->main_image ?: $automobile->image])
        ->merge($automobile->Automobile_images->pluck('image'))->filter()->unique()->values();
@endphp

<main class="container mt-5 pt-5">
    <nav aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> / <a href="{{ url('automobiles') }}">Automobiles</a>
    </nav>

    <div class="row g-4 my-3">
        <div class="col-lg-8">
            <h1>{{ $title ?: 'Vehicle listing' }}</h1>
            @if ($automobile->price !== null)
                <p class="fs-4">€{{ number_format($automobile->price) }}</p>
            @endif
            <img class="img-fluid w-100 rounded" id="vehicle-photo"
                src="{{ $photos->isNotEmpty() ? asset('uploads/automobiles/' . $photos->first()) : asset('website/images/no-image.jpg') }}"
                alt="{{ $title ?: 'Vehicle listing' }}">
            @if ($photos->count() > 1)
                <div class="d-flex flex-wrap gap-2 mt-2" aria-label="Vehicle photos">
                    @foreach ($photos as $photo)
                        <button class="btn p-0" type="button" data-vehicle-photo="{{ asset('uploads/automobiles/' . $photo) }}"
                            aria-label="Show vehicle photo {{ $loop->iteration }}">
                            <img src="{{ asset('uploads/automobiles/' . $photo) }}" alt="" width="84" loading="lazy">
                        </button>
                    @endforeach
                </div>
            @endif

            <dl class="row mt-4">
                @foreach ([
                    'Year' => $automobile->year ?: $automobile->year_manufactured,
                    'County' => $automobile->county,
                    'Mileage' => $automobile->milage ?: $automobile->kilometer_driven,
                    'Fuel' => $automobile->fuel_type ?: $automobile->fuel,
                    'Published' => $automobile->created_at?->format('j M Y'),
                    'Views' => $automobile->view_count ?? 0,
                ] as $label => $value)
                    @if ($value !== null && $value !== '')
                        <dt class="col-5 col-sm-3">{{ $label }}</dt>
                        <dd class="col-7 col-sm-9">{{ $value }}</dd>
                    @endif
                @endforeach
            </dl>
            @if (filled($automobile->description))
                <p class="text-break">{{ $automobile->description }}</p>
            @endif
        </div>

        <div class="col-lg-4">
            <form method="POST" action="{{ url('contact-enquiry') }}" class="card card-body">
                @csrf
                <input type="hidden" name="automobile_id" value="{{ $automobile->id }}">
                <h2 class="h4">Quick enquiry</h2>
                @if (session('success'))
                    <p class="alert alert-success" role="status">{{ session('success') }}</p>
                @endif
                @foreach ($errors->all() as $error)
                    <p class="text-danger mb-1" role="alert">{{ $error }}</p>
                @endforeach
                @foreach (['name' => 'text', 'email' => 'email', 'phone' => 'tel'] as $field => $type)
                    <label for="vehicle-enquiry-{{ $field }}" class="form-label mt-2">{{ ucfirst($field) }}</label>
                    <input class="form-control" id="vehicle-enquiry-{{ $field }}" name="{{ $field }}"
                        value="{{ old($field) }}" type="{{ $type }}" required>
                @endforeach
                <label for="vehicle-enquiry-message" class="form-label mt-2">Message</label>
                <textarea class="form-control" id="vehicle-enquiry-message" name="message" rows="4" required>{{ old('message') }}</textarea>
                <button type="submit" class="btn btn-danger mt-3">Send enquiry</button>
            </form>
        </div>
    </div>
</main>
<script>
    document.querySelectorAll('[data-vehicle-photo]').forEach(button => {
        button.addEventListener('click', () => {
            document.getElementById('vehicle-photo').src = button.dataset.vehiclePhoto;
        });
    });
</script>
@endsection
