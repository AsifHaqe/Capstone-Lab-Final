<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DIU Canteen')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f5f7fb; color: #202938; }
        header { background: #183b32; color: white; padding: 16px 5%; display:flex; justify-content:space-between; align-items:center; gap:16px; }
        header a { color:white; text-decoration:none; margin-left:16px; }
        main { max-width: 1100px; margin: 32px auto; padding: 0 18px; }
        h1 { margin-top:0; }
        .muted { color:#667085; }
        .card { background:white; border:1px solid #e4e7ec; border-radius:12px; padding:20px; margin-bottom:16px; }
        .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:16px; }
        label { display:block; font-weight:600; margin:12px 0 6px; }
        input, select { width:100%; padding:11px; border:1px solid #cfd4dc; border-radius:7px; font:inherit; }
        button, .button { display:inline-block; border:0; border-radius:7px; padding:10px 15px; background:#176b52; color:white; text-decoration:none; cursor:pointer; font:inherit; }
        .secondary { background:#475467; } .danger { background:#b42318; } .warning { background:#9a6700; }
        .actions { display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
        table { width:100%; border-collapse:collapse; background:white; }
        th,td { text-align:left; padding:12px; border-bottom:1px solid #eaecf0; }
        th { background:#f9fafb; }
        .badge { display:inline-block; border-radius:20px; padding:4px 9px; font-size:12px; background:#dcfae6; color:#067647; }
        .badge.off { background:#fee4e2; color:#b42318; }
        .alert { padding:12px 15px; border-radius:8px; margin-bottom:16px; background:#dcfae6; color:#067647; }
        .errors { background:#fee4e2; color:#b42318; padding:12px 30px; border-radius:8px; }
        .price { font-size:20px; font-weight:700; color:#176b52; }
        .pagination { margin-top:18px; }
        @media(max-width:650px) { header { align-items:flex-start; flex-direction:column; } header a { margin:0 12px 0 0; } table { font-size:13px; } th,td { padding:8px; } }
    </style>
</head>
<body>
<header>
    <strong>DIU Canteen Food Ordering</strong>
    <nav>
        <a href="{{ route('menu.index') }}">Customer Menu</a>
        <a href="{{ route('admin.menu.index') }}">Admin Menu</a>
    </nav>
</header>
<main>
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="errors">
            <strong>Please correct the following:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
