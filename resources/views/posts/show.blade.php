@extends('layouts.app')

@section('title', $posts->title)

@section('content')
    <div class="card p-4">
        <h2>{{ $posts->title }}</h2>
        <p class="mt-3">{{ $posts->content }}</p>

        <a href="{{ route('posts.index') }}" class="btn btn-primary mt-3">⬅️ العودة للرئيسية</a>
    </div>
@endsection
