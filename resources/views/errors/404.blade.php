@extends('errors::layout')

@section('title', __('Not Found'))
@section('code', '404')
{{-- @section('message', __('Not Found')) --}}
@section('message')
    <div class="text-center">
        <svg xmlns="http://www.w3.org/2000/svg" height="50" fill="currentColor"
            class="bi bi-file-earmark-x mb-4 text-body-tertiary" viewBox="0 0 16 16">
            <path
                d="M6.854 7.146a.5.5 0 1 0-.708.708L7.293 9l-1.147 1.146a.5.5 0 0 0 .708.708L8 9.707l1.146 1.147a.5.5 0 0 0 .708-.708L8.707 9l1.147-1.146a.5.5 0 0 0-.708-.708L8 8.293z" />
            <path
                d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z" />
        </svg>
        <h1 class="fs-1 fw-bold">404</h1>
        <h6 class="fs-6 fw-normal text-body-tertiary mb-5">Page Not Found</h6>
        <a href="{{ route('root') }}" class="text-body-tertiary">
            <small>
                {{ env('APP_NAME') }}
            </small>
        </a>
    </div>
@endsection
