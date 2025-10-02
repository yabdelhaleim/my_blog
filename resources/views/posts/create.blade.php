@extends('layouts.app')

@section('title', 'إضافة مقال جديد')

@section('content')
    <div class="card p-4">
        <h3 class="mb-4">✍️ إضافة مقال جديد</h3>

        <form method="POST" action="{{ route('posts.store') }}">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">العنوان</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">المحتوى</label>
                <textarea name="content" id="content" rows="5" class="form-control" required></textarea>
            </div>

            <button type="submit" class="btn btn-success">💾 حفظ</button>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
@endsection
