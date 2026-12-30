<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign out | RoyalTech</title>
    <style>
        body { margin: 0; display: grid; place-items: center; min-height: 100vh; background: #f5f8fc; color: #1d315a; font: 1rem/1.5 system-ui,sans-serif; }
        main { margin: 1rem; padding: clamp(1.5rem,5vw,3rem); background: white; border: 1px solid #dce4ef; border-radius: 1rem; }
        h1 { margin: 0 0 1.5rem; font-size: 1.5rem; }
        button, a { font: inherit; font-weight: 600; }
        button { background: #1d315a; border: 0; border-radius: .5rem; color: white; padding: .75rem 1.5rem; margin-right: 1rem; cursor: pointer; }
        a { color: #1d315a; }
    </style>
</head>
<body>
    <main>
        <h1>Sign out of RoyalTech?</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Sign out</button>
            <a href="{{ route(auth()->user()->is_admin ? 'admin.home' : 'dashboard') }}">Stay signed in</a>
        </form>
    </main>
</body>
</html>
