@extends('layout.layout')

@section('title',$user->name)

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


            <div class="mt-3">
                @include('shared.user-card')
            </div>
            <hr>
            @forelse ($ideas as $idea)
                <div class="mt-3">
                    @include('ideas.shared.idea-card')
                </div>
            @empty
                <div class="alert alert-info">
                    No ideas found
                </div>
            @endforelse

            <div class="mt-3">
                {{ $ideas->withQueryString('search')->links() }}
            </div>


        </div>
        <div class="col-3">
            @include('shared.search-bar')
            @include('shared.follow-box')
        </div>
    </div>
@endsection
