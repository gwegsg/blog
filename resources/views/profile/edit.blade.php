@extends('layouts.app')

@section('title', 'Редактирование профиля')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold mb-6">Редактирование профиля</h1>

        @if (session('status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            <div class="mb-4">
                <label for="name" class="block text-gray-700 mb-2">Имя</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label for="email" class="block text-gray-700 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('email')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors">
                    Сохранить
                </button>
            </div>
        </form>

        <div class="mt-8 border-t pt-6">
            <h2 class="text-xl font-bold mb-4">Удаление аккаунта</h2>
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <p class="text-gray-600 mb-4">
                    После удаления аккаунта все ваши данные будут безвозвратно удалены.
                </p>

                <button type="submit" 
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-colors"
                        onclick="return confirm('Вы уверены, что хотите удалить свой аккаунт?')">
                    Удалить аккаунт
                </button>
            </form>
        </div>
    </div>
</div>
@endsection