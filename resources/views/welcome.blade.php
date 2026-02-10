<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MiniandMe — POS & Inventory</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('miniandme.png') }}">
<link rel="shortcut icon" href="{{ asset('miniandme.png') }}">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            /*background: linear-gradient(135deg, #06b6d4, #0891b2);*/
            color: #fff;
        }

        .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .card {
            background: #0f172a;
            max-width: 420px;
            width: 100%;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,.35);
            text-align: center;
        }

        .logo {
            width: 72px;
            margin-bottom: 16px;
        }

        h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }

        p {
            margin-top: 10px;
            opacity: .85;
            line-height: 1.5;
        }

        .btn {
            display: block;
            margin-top: 28px;
            padding: 14px;
            border-radius: 10px;
            background: #06b6d4;
            color: #000;
            text-decoration: none;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn:hover {
            background: #22d3ee;
        }

        .sub {
            margin-top: 16px;
            font-size: 13px;
            opacity: .7;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">

            <img src="{{ asset('miniandme.png') }}" class="logo" alt="Mini&me Logo">


        <h1>Mini&me</h1>
        <p>
            Simple POS & Inventory system <br>
            built for speed, clarity, and control.
        </p>

        {{-- NOT LOGGED IN --}}
        @guest
            <a href="{{ route('filament.admin.auth.login') }}" class="btn">
                Login to Dashboard
            </a>

            <div class="sub">
                Secure • Fast • Retail-ready
            </div>
        @endguest

        {{-- LOGGED IN --}}
        @auth
            @if(auth()->user()->role === 'cashier')
                <a href="{{ route('filament.admin.resources.orders.index') }}" class="btn">
                    Go to Orders
                </a>
            @else
                <a href="{{ route('filament.admin.pages.dashboard') }}" class="btn">
                    Go to Dashboard
                </a>
            @endif

            <div class="sub">
                Welcome back, {{ auth()->user()->name }}
            </div>
        @endauth

    </div>
</div>

</body>
</html>
