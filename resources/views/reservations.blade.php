@extends('layouts.app')
@section('title', 'Reservation - AURA')

{{-- The form is in components/reservation-modal and opens by itself on this URL (duplicates are blocked) --}}
@section('content')
    <div class="min-h-screen flex flex-col items-center justify-center gap-6 text-center px-6">
        <h1 class="font-serif text-4xl">Reserve Your Table</h1>
        <button type="button" onclick="window.dispatchEvent(new Event('open-reservation'))"
                class="px-8 py-3 rounded-full bg-cream text-ink font-semibold">Book a table</button>
    </div>
    @include('components.reservation-modal')
@endsection