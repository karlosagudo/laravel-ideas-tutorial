<div>
    @auth
        @if (auth()->user()->likesIdea($idea))
            <form action="{{ route('ideas.unlike', $idea->id) }}" method="post">
                @csrf
                <button type="submit" class="btn btn-link btn-sm"> <span class="fas fa-heart me-1">
                    </span> {{ $idea->likes_count}} </button>
            </form>
        @else
            <form action="{{ route('ideas.like', $idea->id) }}" method="post">
                @csrf
                <button type="submit" class="btn btn-link btn-sm"> <span class="far fa-heart me-1">
                    </span> {{ $idea->likes_count }} </button>
            </form>
        @endif
    @endauth
    @guest
        <a href="{{ route('login') }}">
            <span class="far fa-heart me-1">
                {{ $idea->likes_count }} </span>
        </a>
    @endguest
</div>
