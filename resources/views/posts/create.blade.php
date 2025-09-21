@extends('layouts.app')

@section('title', 'Создать пост')

@section('content')
<h1>Создать пост</h1>
@include('posts.form', ['action' => route('posts.store'), 'method' => 'POST'])
@endsection

