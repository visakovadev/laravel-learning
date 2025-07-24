@extends('layouts.main')
@section('content')
    <div>
        <div>
            <a href="{{ route('post.create') }}" class="btn btn-primary mb-3">Add one</a>
        </div>
        @foreach($posts as $num => $post)
            <div>
                <a href="{{ route('post.show', $post->id) }}">
                    {{ $num + 1 }}. {{ $post->title }}
                </a>
            </div>
        @endforeach
        <div>
            {{ $posts->withQueryString()->links() }}
        </div>
    </div>
@endsection
