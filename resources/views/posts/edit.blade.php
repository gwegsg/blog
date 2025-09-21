@extends('layouts.app')

@section('title', 'Редактировать пост')

@section('content')
<h1>Редактировать пост</h1>
@include('posts.form', ['action' => route('posts.update', $post), 'method' => 'PUT', 'post' => $post])
@endsection

