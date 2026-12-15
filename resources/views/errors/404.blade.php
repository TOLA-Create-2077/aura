@extends('layouts.app')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center px-6 py-20" style="background-color: rgb(242, 245, 242);">
    <div class="max-w-md w-full text-center p-8 md:p-12 rounded-3xl shadow-2xl bg-white border border-gray-100">
        <!-- Icon / Badge -->
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-50 text-emerald-800 mb-6 shadow-inner">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>

        <!-- Heading -->
        <h1 class="text-4xl font-bold font-serif-custom text-gray-900 mb-2">404</h1>
        <h2 class="text-lg font-semibold text-gray-700 mb-3">Page Not Found</h2>
        
        <!-- Description -->
        <p class="text-xs md:text-sm text-gray-500 mb-8 leading-relaxed">
            Oops! The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
        </p>

        <!-- Action Button -->
        <div class="space-y-3">
            <a href="{{ url('/') }}" class="w-full inline-block py-3 px-6 rounded-xl font-medium text-xs text-white transition shadow-lg bg-[rgb(13,79,59)] hover:opacity-90">
                Back to Home
            </a>
            <a href="javascript:history.back()" class="w-full inline-block py-2.5 px-6 rounded-xl font-medium text-xs text-gray-600 transition bg-gray-100 hover:bg-gray-200">
                Go Previous Page
            </a>
        </div>
    </div>
</div>
@endsection