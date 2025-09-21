@extends('layouts.app')

@section('title', $post->title)

@section('content')
<article class="p-3 border rounded">
    <h1>{{ $post->title }}</h1>
    <p>Автор: {{ $post->user->name }} | Дата: {{ $post->created_at->format('d.m.Y') }}</p>
    @if($post->image)
        <img src="{{ asset('storage/'.$post->image) }}" style="max-width:100%; margin-bottom:15px;">
    @endif
    <div>{!! nl2br(e($post->body)) !!}</div>

    <div class="mt-3">
        @if(auth()->check() && auth()->id() === $post->user_id)
            <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Редактировать</a>
            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Удалить</button>
            </form>
        @endif
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Вернуться к списку</a>
    </div>
</article>
@endsection
