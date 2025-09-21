@extends('layouts.app')

@section('title', 'Список постов')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Кнопка создания поста для авторизованных пользователей -->
    @auth
    <div class="mb-6 text-right">
        <a href="{{ route('posts.create') }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg inline-flex items-center transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Новый пост
        </a>
    </div>
    @endauth

    <!-- Форма поиска -->
    <form method="GET" action="{{ route('posts.index') }}" class="mb-6">
        <div class="flex items-center">
            <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Поиск по блогу" 
                   class="px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                   style="width: 300px;">
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-r-lg hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                Поиск
            </button>
        </div>
    </form>

    <!-- Список постов -->
    @forelse($posts as $post)
    <article class="mb-6 p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow">
        <h2 class="text-2xl font-bold mb-2">
            <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:text-blue-800 hover:underline">
                {{ $post->title }}
            </a>
        </h2>
        
        <p class="text-gray-600 text-sm mb-3">
            Автор: {{ $post->user->name }} | Дата: {{ $post->created_at->format('d.m.Y H:i') }}
        </p>
        
        @if($post->image)
            <div class="mb-4">
                <img src="{{ asset('storage/'.$post->image) }}" alt="{{ $post->title }}" 
                     class="rounded-lg shadow-md max-w-full h-auto" style="max-width: 300px;">
            </div>
        @endif
        
        <p class="text-gray-700 mb-4 leading-relaxed">
            {{ \Illuminate\Support\Str::limit($post->body, 200) }}
            @if(strlen($post->body) > 200)
                <a href="{{ route('posts.show', $post) }}" class="text-blue-500 hover:text-blue-700 text-sm">Читать далее...</a>
            @endif
        </p>
        
        @auth
        @if(auth()->id() === $post->user_id)
            <div class="flex space-x-2 mt-4">
                <a href="{{ route('posts.edit', $post) }}" 
                   class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors text-sm">
                    Редактировать
                </a>
                <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Удалить этот пост?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors text-sm">
                        Удалить
                    </button>
                </form>
            </div>
        @endif
        @endauth
    </article>
    @empty
    <div class="bg-white p-6 rounded-lg shadow-sm text-center">
        <p class="text-gray-600 text-lg">Посты не найдены</p>
        @if($q)
            <p class="text-gray-500">Попробуйте изменить поисковый запрос</p>
        @else
            @auth
            <p class="text-gray-500 mt-2">
                <a href="{{ route('posts.create') }}" class="text-blue-500 hover:text-blue-700">Создайте первый пост</a>
            </p>
            @else
            <p class="text-gray-500 mt-2">Войдите в систему, чтобы создать пост</p>
            @endauth
        @endif
    </div>
    @endforelse

    <!-- Пагинация -->
    @if($posts->hasPages())
    <div class="mt-8">
        {{ $posts->links() }}
    </div>
    @endif
</div>
@endsection