@extends('layouts.app')

@section('title', 'كل المقالات')

@section('content')
    <div class="card p-4">
        <h3 class="mb-3">📝 قائمة المقالات</h3>

        @if($posts->count())
            <ul class="list-group">
                @foreach ($posts as $post)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a>
                        <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-muted">🚨 لا يوجد مقالات بعد</p>
        @endif

        <a href="{{ route('posts.create') }}" class="btn btn-primary mt-3">➕ إضافة مقال جديد</a>
    </div>
@endsection
