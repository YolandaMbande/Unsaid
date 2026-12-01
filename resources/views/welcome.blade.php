<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Unsaid — A space to let it out</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --background: #f7f3ed;
            --surface: #fffdf9;
            --text: #2d2722;
            --muted: #756b61;
            --accent: #b08a57;
            --accent-dark: #8c6a3f;
            --border: rgba(45, 39, 34, 0.09);
        }

        html, body {
            height: 100dvh;
            overflow: hidden;
        }

        body {
            display: flex;
            flex-direction: column;
            background: var(--background);
            color: var(--text);
            font-family: "DM Sans", sans-serif;
        }

        nav {
            width: min(1100px, calc(100% - 40px));
            margin: 0 auto;
            padding: 16px 0 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .logo {
            font-family: "Playfair Display", serif;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .nav-button {
            padding: 9px 18px;
            border: 1px solid var(--border);
            border-radius: 50px;
            background: var(--surface);
            color: var(--text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .nav-button:hover {
            transform: translateY(-2px);
            border-color: var(--accent);
        }

        main {
            width: min(1100px, calc(100% - 40px));
            margin: 0 auto;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 28px;
            min-height: 0;
        }

        .hero {
            text-align: center;
            padding: 0;
        }

        .hero-content {
            max-width: 720px;
            margin: 0 auto;
        }

        .eyebrow {
            display: inline-block;
            margin-bottom: 10px;
            color: var(--accent);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        h1 {
            margin-bottom: 14px;
            font-family: "Playfair Display", serif;
            font-size: clamp(42px, 6.5vh, 72px);
            font-weight: 500;
            line-height: 0.96;
            letter-spacing: -2.5px;
        }

        h1 em {
            color: var(--accent);
        }

        .hero-text {
            max-width: 550px;
            margin: 0 auto 20px;
            color: var(--muted);
            font-size: 16px;
            line-height: 1.55;
        }

        .start-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 24px;
            border-radius: 50px;
            background: #3a3028;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 10px 24px rgba(58, 48, 40, 0.16);
            transition: 0.25s ease;
        }

        .start-button:hover {
            transform: translateY(-2px);
            background: var(--accent-dark);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .feature {
            padding: 24px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            text-align: left;
        }

        .feature-number {
            display: block;
            margin-bottom: 16px;
            color: var(--accent);
            font-size: 12px;
            font-weight: 700;
        }

        .feature h2 {
            margin-bottom: 8px;
            font-size: 18px;
        }

        .feature p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.55;
        }

        footer {
            padding: 12px 0;
            border-top: 1px solid var(--border);
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            flex-shrink: 0;
        }

        @media (max-width: 768px) {
            html, body {
                height: auto;
                min-height: 100dvh;
                overflow-y: auto;
            }

            nav, main {
                width: min(100% - 30px, 1100px);
            }

            main {
                padding: 24px 0 36px;
                gap: 32px;
            }

            h1 {
                font-size: clamp(40px, 10vw, 58px);
                letter-spacing: -1.5px;
            }

            .features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">unsaid.</div>

        <a href="{{ url('/chat') }}" class="nav-button">
            Open Unsaid
        </a>
    </nav>

    <main>
        <section class="hero">
            <div class="hero-content">
                <span class="eyebrow">A space to let it out</span>

                <h1>
                    Say the things<br>
                    you leave <em>unsaid.</em>
                </h1>

                <p class="hero-text">
                    A private space to talk through your thoughts,
                    unload your day, and make sense of whatever is
                    on your mind — without having to figure out
                    how to say it first.
                </p>

                <a href="{{ url('/chat') }}" class="start-button">
                    Start talking
                    <span>→</span>
                </a>
            </div>
        </section>

        <section class="features">
            <div class="feature">
                <span class="feature-number">01</span>
                <h2>Just talk</h2>
                <p>
                    No perfect words required. Start wherever
                    your thoughts are.
                </p>
            </div>

            <div class="feature">
                <span class="feature-number">02</span>
                <h2>A judgment-free space</h2>
                <p>
                    Talk through your thoughts at your own pace,
                    whenever you need to.
                </p>
            </div>

            <div class="feature">
                <span class="feature-number">03</span>
                <h2>Say it out loud</h2>
                <p>
                    Voice conversations are coming, so you can
                    talk naturally instead of typing everything.
                </p>
            </div>
        </section>
    </main>

    <footer>
        <p>© {{ date('Y') }} Unsaid. A space to talk.</p>
    </footer>

</body>
</html>
