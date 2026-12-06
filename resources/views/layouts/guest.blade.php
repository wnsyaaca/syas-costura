<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        {{ Route::is('login') ? 'Login' : 'Register' }} | Sya's Costura
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: #E8EDF1;
            color: #34343A;
        }

        .auth-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
        }

        /* LEFT VISUAL PANEL */

        .auth-visual {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
            isolation: isolate;
            background: #536D80;
        }

        .auth-visual img {
            position: absolute;
            inset: 0;
            z-index: -2;
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 45%;
            transform: scale(1.02);
        }

        .auth-visual::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background:
                linear-gradient(
                    180deg,
                    rgba(30, 42, 54, 0.08) 0%,
                    rgba(45, 60, 75, 0.20) 35%,
                    rgba(37, 49, 63, 0.86) 100%
                ),
                linear-gradient(
                    110deg,
                    rgba(183, 208, 224, 0.20),
                    transparent 65%
                );
        }

        .visual-content {
            position: absolute;
            z-index: 2;
            left: 9%;
            right: 9%;
            bottom: 10%;
            color: #FFFFFF;
        }

        .visual-content .eyebrow {
            display: inline-block;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 3.5px;
            text-transform: uppercase;
            color: #D8EAF5;
            margin-bottom: 20px;
        }

        .visual-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 5vw, 65px);
            line-height: 1.1;
            font-weight: 500;
            margin: 0;
            color: #FFFFFF;
            text-shadow: 0 2px 18px rgba(20, 30, 40, 0.18);
        }

        .visual-content p {
            max-width: 390px;
            margin-top: 20px;
            color: #E8F0F5;
            line-height: 1.9;
            font-size: 14px;
            text-shadow: 0 1px 8px rgba(20, 30, 40, 0.25);
        }

        /* RIGHT LOGIN PANEL */

        .auth-panel {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 9%;
            background: #FFFFFF;
        }

        .auth-content {
            width: 100%;
            max-width: 440px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 600;
            letter-spacing: 0.5px;
            color: #34343A;
        }

        .brand-caption {
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #829FB4;
            margin-top: 5px;
        }

        .auth-heading {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            line-height: 1.2;
            font-weight: 500;
            color: #34343A;
            margin-top: 48px;
        }

        .auth-description {
            color: #687783;
            font-size: 14px;
            margin-top: 10px;
            margin-bottom: 30px;
        }

        .auth-label {
            display: block;
            color: #536D80;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .auth-input {
            display: block;
            width: 100%;
            border: 1px solid #D5DEE5;
            border-radius: 9px;
            padding: 14px 15px;
            background: #FFFFFF;
            color: #34343A;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        .auth-input:focus {
            border-color: #829FB4;
            box-shadow: 0 0 0 3px rgba(130, 159, 180, 0.16);
        }

        .auth-input::placeholder {
            color: #A0ADB7;
        }

        .auth-field {
            margin-bottom: 21px;
        }

        .auth-button {
            display: block;
            width: 100%;
            border: none;
            border-radius: 9px;
            background: #829FB4;
            color: white;
            padding: 15px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.25s;
        }

        .auth-button:hover {
            background: #6E8CA2;
            transform: translateY(-1px);
        }

        .auth-link {
            color: #687783;
            text-decoration: none;
            font-size: 13px;
        }

        .auth-link:hover {
            color: #536D80;
            text-decoration: underline;
        }

        .auth-error {
            color: #B04444;
            font-size: 12px;
            margin-top: 7px;
        }

        .auth-divider {
            height: 1px;
            background: #D5DEE5;
            margin: 27px 0;
        }

        .auth-footer {
            color: #82909B;
            font-size: 11px;
            text-align: center;
            margin-top: 35px;
            letter-spacing: 0.5px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            color: #687783;
        }

        .remember-label input {
            accent-color: #829FB4;
            width: 15px;
            height: 15px;
        }

        /* RESPONSIVE */

        @media (max-width: 800px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }

            .auth-visual {
                min-height: 280px;
                height: 280px;
            }

            .auth-visual img {
                object-position: center 42%;
            }

            .visual-content {
                left: 7%;
                right: 7%;
                bottom: 9%;
            }

            .visual-content h1 {
                font-size: 35px;
            }

            .visual-content p {
                display: none;
            }

            .visual-content .eyebrow {
                margin-bottom: 9px;
                font-size: 9px;
            }

            .auth-panel {
                min-height: auto;
                padding: 45px 7%;
            }

            .auth-heading {
                margin-top: 35px;
                font-size: 33px;
            }
        }

        @media (max-width: 420px) {
            .auth-visual {
                min-height: 240px;
                height: 240px;
            }

            .visual-content h1 {
                font-size: 31px;
            }

            .visual-content .eyebrow {
                letter-spacing: 2.5px;
            }

            .auth-panel {
                padding: 38px 7%;
            }
        }
    </style>
</head>

<body>

    <main class="auth-shell">

        <section class="auth-visual">

            <img
                src="https://images.pexels.com/photos/7147464/pexels-photo-7147464.jpeg?auto=compress&cs=tinysrgb&w=1600"
                alt="Fashion atelier with mannequin and sewing machine"
                onerror="this.onerror=null;this.src='https://images.pexels.com/photos/7147607/pexels-photo-7147607.jpeg?auto=compress&cs=tinysrgb&w=1600';"
            >

            <div class="visual-content">

                <div class="eyebrow">
                    SYA'S COSTURA <span aria-hidden="true">•</span> EST. ATELIER
                </div>

                <h1>
                    The Art of<br>
                    Tailoring.
                </h1>

                <p>
                    Every stitch tells a story. Discover the beauty of
                    custom-made fashion, crafted with care and made for you.
                </p>

            </div>
        </section>

        <section class="auth-panel">
            <div class="auth-content">

                <a href="{{ route('home') }}" style="text-decoration:none;">
                    <div class="brand-name">Sya's Costura</div>
                    <div class="brand-caption">Timeless Luxury Atelier</div>
                </a>

                {{ $slot }}

                <div class="auth-footer">
                    © {{ date('Y') }} Sya's Costura. Made with care.
                </div>

            </div>
        </section>

    </main>

</body>
</html>
