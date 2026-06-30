<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} — @yield('title', 'Home')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; background: #f3f4f6; margin: 0; color: #111827; }
        .wrap { max-width: 420px; margin: 48px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 12px; padding: 28px; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        h1 { font-size: 20px; margin: 0 0 20px; }
        label { display: block; font-size: 13px; font-weight: 600; margin: 14px 0 6px; }
        input[type=text], input[type=email], input[type=password] {
            width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;
        }
        button, .btn {
            display: inline-block; margin-top: 18px; padding: 10px 16px; border: 0; border-radius: 8px;
            background: #4f46e5; color: #fff; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none;
        }
        button.secondary, .btn.secondary { background: #6b7280; }
        button.danger, .btn.danger { background: #dc2626; }
        .muted { color: #6b7280; font-size: 13px; }
        .links { margin-top: 18px; font-size: 13px; }
        .links a { color: #4f46e5; }
        .alert { background: #ecfdf5; color: #065f46; padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .errors { background: #fef2f2; color: #991b1b; padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .errors ul { margin: 0; padding-left: 18px; }
        .qr { text-align: center; margin: 18px 0; }
        .qr svg { width: 200px; height: 200px; }
        code { background: #f3f4f6; padding: 2px 6px; border-radius: 4px; font-size: 13px; word-break: break-all; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="wrap">
        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            @yield('content')
        </div>
    </div>
</body>
</html>
