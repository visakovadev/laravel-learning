@extends('layouts.main')

@section('content')
    <div>
        <div>{{ $post->id }}. {{ $post->title }}</div>
        <div>{{ $post->content }}</div>
    </div>

    <div class="mt-3">
        <a href="{{ route('post.edit', $post->id) }}" class="btn btn-primary">Edit</a>
    </div>

    <div class="mt-2">
        <form action="{{ route('post.delete', $post->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <input type="submit" value="Delete" class="btn btn-danger">
        </form>
    </div>

    <div class="mt-3">
        <a href="{{ route('post.index') }}" class="btn btn-secondary">Back</a>
    </div>
@endsection

