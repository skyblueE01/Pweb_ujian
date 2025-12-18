<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'Laravel CRUD')</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    /* sederhana, jika mau pakai Bootstrap ganti saja */
    body { font-family: Arial, sans-serif; background:#f7f7f7; padding:20px; }
    .container { max-width:900px; margin:0 auto; background:white; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.06); border-radius:8px; }
    table { width:100%; border-collapse:collapse; }
    th, td { padding:10px; border-bottom:1px solid #eee; text-align:left; }
    .btn { display:inline-block; padding:8px 12px; border-radius:6px; text-decoration:none; background:#3490dc; color:white; }
    .btn.red { background:#e3342f; }
    .btn.gray { background:#6c757d; }
    .alert { padding:10px; background:#e6ffed; border:1px solid #b6f2c7; margin-bottom:12px; border-radius:6px; }
    form.inline { display:inline; }
    input[type="text"], input[type="email"] { width:100%; padding:8px; border:1px solid #ddd; border-radius:4px; }
    label { font-weight:600; display:block; margin-bottom:6px; }
    .field { margin-bottom:12px; }
  </style>
  @stack('head')
</head>
<body>
  <div class="container">
    <h1>@yield('title', 'Laravel CRUD')</h1>
    @if(session('success'))
      <div class="alert">{{ session('success') }}</div>
    @endif

    @yield('content')
  </div>

  <script src="{{ asset('js/app.js') }}"></script>
  @stack('scripts')
</body>
</html>
