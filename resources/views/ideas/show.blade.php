@extends('layout.layout')

@section('content')
    <div class="row">
        <div class="col-3">
            @include('shared.left-sidebar')
        </div>
        <div class="col-6">
            @if (session()->has('success'))
                @include('shared.success-message')
            @endif

            @include('ideas.shared.submit-idea')
            <hr>

            <div class="mt-3">
                @include('ideas.shared.idea-card')
            </div>

        </div>
        <div class="col-3">
            @include('shared.search-bar')
            @include('shared.follow-box')
        </div>
    </div>
@endsection
