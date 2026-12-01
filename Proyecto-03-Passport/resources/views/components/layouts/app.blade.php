<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'API Academica Passport' }}</title>
    <style>
        :root { color-scheme: light; font-family: system-ui, sans-serif; }
        body { background: #f4f6f8; color: #17202a; margin: 0; }
        main { max-width: 760px; margin: 3rem auto; padding: 2rem; background: white; border-radius: 12px; box-shadow: 0 8px 30px #0001; }
        h1 { margin-top: 0; }
        label { display: block; font-weight: 600; margin-top: 1rem; }
        input { box-sizing: border-box; width: 100%; padding: .7rem; margin-top: .35rem; }
        button, .button { display: inline-block; border: 0; border-radius: 6px; padding: .7rem 1rem; background: #1d4ed8; color: white; cursor: pointer; text-decoration: none; }
        button.secondary { background: #475569; }
        button.danger { background: #b91c1c; }
        form.inline { display: inline-block; margin: .25rem; }
        .notice { padding: .8rem; border-radius: 6px; background: #dcfce7; }
        .error { padding: .8rem; border-radius: 6px; background: #fee2e2; }
        .muted { color: #64748b; }
        ul { line-height: 1.7; }
    </style>
</head>
<body>
<main>
    @if (session('status'))
        <p class="notice">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{ $slot }}
</main>
</body>
</html>
