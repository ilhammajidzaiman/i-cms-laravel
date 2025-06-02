@extends('errors::layout')

@section('title', __('Server Error'))
@section('code', '500')
{{-- @section('message', __('Server Error')) --}}
@section('message')
    <div class="text-center">
        <svg xmlns="http://www.w3.org/2000/svg" height="50" fill="currentColor"
            class="bi bi-hdd-rack mb-4 text-body-tertiary" viewBox="0 0 16 16">
            <path
                d="M4.5 5a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1M3 4.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0m2 7a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0m-2.5.5a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1" />
            <path
                d="M2 2a2 2 0 0 0-2 2v1a2 2 0 0 0 2 2h1v2H2a2 2 0 0 0-2 2v1a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-1a2 2 0 0 0-2-2h-1V7h1a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zm13 2v1a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1m0 7v1a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-1a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1m-3-4v2H4V7z" />
        </svg>
        <h1 class="fs-1 fw-bold">500</h1>
        <h6 class="fs-6 fw-normal text-body-tertiary mb-5">Server Error</h6>
        <a href="{{ route('root') }}" class="text-body-tertiary">
            <small>
                {{ env('APP_NAME') }}
            </small>
        </a>
    </div>
@endsection
