<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, follow">
    <link rel="canonical" href="{{ route('product', $item->slung) }}">
    <title>{{ $item->name }} | RoyalTech</title>
    @include('partials.google-tag-manager')
    @include('partials.fonts')
    <style>
        * { box-sizing: border-box }
        body { margin: 0; font: 500 14px/1.5 Montserrat, sans-serif; color: #1d315a; background: white }
        main { display: grid; grid-template-columns: 46% 1fr; min-height: 100vh; align-items: center }
        section { min-width: 0; padding: clamp(18px, 3.5vw, 40px) }
        .gallery { text-align: center }
        #photo { width: 100%; height: clamp(180px, 50vh, 370px); object-fit: contain }
        .thumbs { display: flex; justify-content: center; gap: 8px; margin-top: 16px }
        button, input { font: inherit; color: inherit }
        button { cursor: pointer; background: white; border-radius: 9px; border: 1px solid #d6deeb }
        .thumbs button { padding: 4px; width: min(22%, 62px); aspect-ratio: 1 }
        .thumbs img { display: block; width: 100%; height: 100%; object-fit: contain }
        .thumbs [aria-pressed=true] { border-color: #007571; box-shadow: 0 0 0 1px #007571 }
        .details { background: #f5f8fc; align-self: stretch; display: flex; flex-direction: column; justify-content: center; overflow-wrap: anywhere }
        .status { font-size: 12px; font-weight: 700; color: #973524 }
        .available { color: #006959 }
        h1 { font-size: clamp(19px, 2.65vw, 28px); line-height: 1.3; letter-spacing: -.025em; margin: 10px 0 }
        .price { display: flex; flex-wrap: wrap; align-items: baseline; gap: 10px }
        strong { font-size: 23px }
        del, dt { color: #56657b }
        dl { display: grid; grid-template-columns: auto 1fr; gap: 5px 16px; padding: 14px 0; border-block: 1px solid #dae2ed }
        dd { margin: 0; font-weight: 600 }
        form { display: flex; align-items: center; gap: 8px; flex-wrap: wrap }
        input, form button { height: 46px; border-radius: 9px; padding: 0 10px }
        input { width: 72px; border: 1px solid #bec9da }
        form button { flex: 1; background: #1d315a; border: 0; color: white; font-weight: 700 }
        form button:hover { background: #0a6467 }
        form button:disabled { opacity: .7; cursor: wait }
        a { display: block; margin-top: 16px; color: #006965; font-weight: 700; text-underline-offset: 4px }
        [role=alert] { color: #943321; margin-bottom: 0 }
        @media (max-width: 600px) {
            main { grid-template-columns: 1fr }
            #photo { height: 28vh }
            .thumbs button { max-width: 48px }
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
