<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>David Alexander Chango Santacruz</title>

        <style>
            :root {
                color-scheme: light;
                --bg: #f3efe6;
                --panel: rgba(255, 255, 255, 0.8);
                --text: #1f2937;
                --muted: #6b7280;
                --accent: #0f766e;
                --accent-soft: #ccfbf1;
                --border: rgba(15, 118, 110, 0.18);
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                display: grid;
                place-items: center;
                padding: 24px;
                font-family: Georgia, "Times New Roman", serif;
                color: var(--text);
                background:
                    radial-gradient(circle at top left, rgba(15, 118, 110, 0.18), transparent 35%),
                    radial-gradient(circle at bottom right, rgba(245, 158, 11, 0.18), transparent 30%),
                    linear-gradient(135deg, #f7f4ec 0%, var(--bg) 100%);
            }

            .card {
                width: min(720px, 100%);
                padding: 48px 36px;
                border: 1px solid var(--border);
                border-radius: 28px;
                background: var(--panel);
                backdrop-filter: blur(10px);
                box-shadow: 0 24px 80px rgba(31, 41, 55, 0.12);
            }

            .badge {
                display: inline-block;
                padding: 8px 14px;
                border-radius: 999px;
                font-size: 13px;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                background: var(--accent-soft);
                color: var(--accent);
            }

            h1 {
                margin: 20px 0 12px;
                font-size: clamp(2.2rem, 5vw, 4rem);
                line-height: 1.05;
            }

            p {
                margin: 0;
                font-size: 1.05rem;
                line-height: 1.8;
                color: var(--muted);
            }

            .footer {
                margin-top: 28px;
                padding-top: 20px;
                border-top: 1px solid var(--border);
                font-family: "Segoe UI", Tahoma, sans-serif;
                font-size: 0.95rem;
                color: var(--muted);
            }

            strong {
                color: var(--accent);
            }
        </style>
    </head>
    <body>
        <main class="card">
            <span class="badge">Proyecto personalizado</span>
            <h1>David Alexander Chango Santacruz</h1>
            <p>
                Esta aplicacion Laravel fue personalizada para presentarse a nombre de
                <strong>david alexander chango santacruz</strong>.
            </p>
            <div class="footer">
                Laravel v{{ Illuminate\Foundation\Application::VERSION }} | PHP v{{ PHP_VERSION }}
            </div>
        </main>
    </body>
</html>
