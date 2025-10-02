<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'المدونة')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Tajawal", sans-serif;
        }
        nav {
            background-color: #343a40;
        }
        nav a {
            color: #fff !important;
            margin-left: 15px;
            font-weight: bold;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg p-3">
        <div class="container">
            <a class="navbar-brand text-white" href="{{ route('posts.index') }}">📖 المدونة</a>
            <div>
                <a href="{{ route('posts.index') }}" class="nav-link d-inline">الرئيسية</a>
                <a href="{{ route('posts.create') }}" class="nav-link d-inline">➕ أضف مقال</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
