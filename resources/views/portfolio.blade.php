@extends('common.main')
@section('title', 'Portfolio')
@section('content')

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --pink-50: #fff0f6;
            --pink-100: #ffd6e8;
            --pink-200: #ffadd2;
            --pink-400: #f06292;
            --pink-600: #e91e8c;
            --fuchsia-400: #d63384;
            --fuchsia-600: #c2185b;
            --violet-100: #ede7f6;
            --violet-200: #ce93d8;
            --violet-400: #ab47bc;
            --violet-600: #7b1fa2;
            --violet-800: #4a148c;
            --white: #ffffff;
            --soft-bg: #fdf4f9;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, #fff0f6 0%, #fce4ec 40%, #ede7f6 100%);
            min-height: 100vh;
            color: #3a003a;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 600px 400px at 10% 20%, rgba(240,98,146,0.08) 0%, transparent 70%),
                radial-gradient(ellipse 500px 500px at 90% 80%, rgba(171,71,188,0.10) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .page-wrapper {
            position: relative;
            z-index: 1;
            padding: 2.5rem 1.5rem;
            max-width: 1280px;
            margin: 0 auto;
        }

        .main-grid {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 2.5rem;
            align-items: start;
        }

        @media (max-width: 900px) {
            .main-grid { grid-template-columns: 1fr; }
        }

        .login-card {
            background: rgba(255,255,255,0.85);
            border: 1.5px solid var(--pink-100);
            border-radius: 20px;
            padding: 2.2rem 2rem;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 32px rgba(233,30,140,0.08), 0 1px 4px rgba(123,31,162,0.06);
            position: sticky;
            top: 2rem;
        }

        .login-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            color: var(--fuchsia-600);
            margin-bottom: 0.6rem;
            text-align: center;
            letter-spacing: 0.02em;
        }

        .login-icon {
            display: block;
            text-align: center;
            font-size: 2rem;
            color: var(--fuchsia-400);
            margin-bottom: 1.4rem;
            line-height: 1;
        }

        .form-group { margin-bottom: 1.2rem; }

        .form-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--violet-600);
            margin-bottom: 0.4rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .form-group input {
            width: 100%;
            padding: 0.65rem 1rem;
            border: 1.5px solid var(--pink-200);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            background: var(--pink-50);
            color: #3a003a;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus {
            border-color: var(--fuchsia-400);
            box-shadow: 0 0 0 3px rgba(214,51,132,0.12);
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1.6rem;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--fuchsia-400), var(--violet-400));
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 0.65rem 1.6rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
            letter-spacing: 0.02em;
        }

        .btn-login:hover { opacity: 0.88; transform: translateY(-1px); }
        .btn-login:active { transform: scale(0.97); }

        .forgot-link {
            font-size: 0.85rem;
            color: var(--fuchsia-600);
            text-decoration: none;
            transition: color 0.2s;
        }

        .forgot-link:hover { color: var(--violet-600); text-decoration: underline; }

        .right-col { display: flex; flex-direction: column; gap: 2.5rem; }

        .motto-section { text-align: center; }

        .motto-section h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 600;
            color: var(--fuchsia-600);
            letter-spacing: 0.01em;
            margin-bottom: 1rem;
        }

        .motto-section p {
            font-size: 0.97rem;
            color: #6b2050;
            line-height: 1.75;
            max-width: 580px;
            margin: 0 auto;
        }

        .motto-cite {
            display: block;
            text-align: right;
            max-width: 580px;
            margin: 0.4rem auto 0;
            font-size: 0.85rem;
            color: var(--violet-400);
            font-style: normal;
            font-weight: 500;
            letter-spacing: 0.06em;
        }

        .section-label {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            font-style: italic;
            color: var(--violet-600);
            margin-bottom: 0.8rem;
            text-align: center;
        }

        .image-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        @media (max-width: 680px) {
            .image-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 420px) {
            .image-grid { grid-template-columns: 1fr; }
        }

        .image-slot {
            aspect-ratio: 4/3;
            border: 2px dashed var(--pink-200);
            border-radius: 14px;    
            background: rgba(255,255,255,0.6);
            overflow: hidden;
            position: relative;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .image-slot:hover {
            border-color: var(--fuchsia-400);
            box-shadow: 0 4px 18px rgba(214,51,132,0.14);
        }

        .image-slot img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .image-slot.has-image .placeholder { opacity: 0; }

        .favorites-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            color: var(--fuchsia-600);
            text-align: center;
            margin-bottom: 1.2rem;
            letter-spacing: 0.02em;
        }

        .fav-grid {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(3, 1fr);
        }

        @media (max-width: 560px) {
            .fav-grid { grid-template-columns: repeat(2, 1fr); }
        }

        .fav-card {
            background: rgba(255,255,255,0.82);
            border: 1.5px solid var(--pink-100);
            border-radius: 16px;
            padding: 1.4rem 1.2rem 1.2rem;
            text-align: center;
            backdrop-filter: blur(6px);
            box-shadow: 0 2px 12px rgba(233,30,140,0.07);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .fav-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 28px rgba(171,71,188,0.16);
        }

        .fav-emoji { font-size: 2.2rem; line-height: 1; }

        .fav-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--violet-400);
            font-weight: 500;
        }

        .fav-value {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            color: var(--fuchsia-600);
            font-weight: 600;
            line-height: 1.3;
        }

        .dots-divider {
            text-align: center;
            color: var(--pink-200);
            letter-spacing: 0.4em;
            font-size: 1.2rem;
            margin: 0.2rem 0;
        }
    </style>


<div class="page-wrapper">
    <div class="main-grid">

        <aside>
            <div class="login-card">
                <h2>Welcome Back ✦</h2>


                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="name@email.com" autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password">
                </div>

                <div class="form-actions">
                    <button class="btn-login" type="button">Login</button>
                    <a href="#" class="forgot-link">Forgot password?</a>
                </div>
            </div>
        </aside>

        <main class="right-col">

            <section class="motto-section">
                <h1>My Motto</h1>
                <div class="dots-divider">✦ ✦ ✦</div>
                <p>
                    If someone says you can't do it, do it twice, and take a picture.
                </p>
                <cite class="motto-cite">&mdash; Vogue</cite>
            </section>

            <section>
                <p class="section-label">~ my gallery ~</p>
                <div class="image-grid">

                    @php
                        $photos = [
                            'photo1.jpg',
                            'photo2.jpg',
                            'photo3.jpg',
                            'photo4.jpg',
                            'photo5.jpg',
                            'photo6.jpg',
                        ];
                    @endphp

                    @foreach($photos as $index => $photo)
                    <div class="image-slot has-image">
                        <img src="{{ asset('images/' . $photo) }}" alt="Photo {{ $index + 1 }}">
                    </div>
                    @endforeach

                </div>
            </section>

            <section class="favorites-section">
                <h2>My Favorites <i class="bi bi-arrow-through-heart login-icon"></i></h2>

                <div class="fav-grid">
                    <div class="fav-card">
                        <div class="fav-emoji">🐾</div>
                        <div class="fav-label">Animal</div>
                        <div class="fav-value">Cat</div>
                    </div>
                    <div class="fav-card">
                        <div class="fav-emoji">🎨</div>
                        <div class="fav-label">Color</div>
                        <div class="fav-value">Pink</div>
                    </div>
                    <div class="fav-card">
                        <div class="fav-emoji">🌸</div>
                        <div class="fav-label">Flower</div>
                        <div class="fav-value">Tulip</div>
                    </div>
                    <div class="fav-card">
                        <div class="fav-emoji">🎧</div>
                        <div class="fav-label">Music</div>
                        <div class="fav-value">Indie / OPM</div>
                    </div>
                    <div class="fav-card">
                        <div class="fav-emoji">🎬</div>
                        <div class="fav-label">Movie Genre</div>
                        <div class="fav-value">RomCom</div>
                    </div>
                    <div class="fav-card">
                        <div class="fav-emoji">🐙</div>
                        <div class="fav-label">Food</div>
                        <div class="fav-value">Takoyaki</div>
                    </div>
                </div>
            </section>

        </main>
    </div>
</div>
@endsection