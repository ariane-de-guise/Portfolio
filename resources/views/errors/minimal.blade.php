<!DOCTYPE html>
<html lang="{{ __('site.html_lang') }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title') · adegiz</title>
        <style nonce="{{ Vite::cspNonce() }}">
            body {
                margin: 0;
                min-height: 100vh;
                display: grid;
                place-items: center;
                background: #e9f2ff;
                color: #0f2240;
                font-family: ui-sans-serif, system-ui, sans-serif;
            }
            main {
                text-align: center;
                padding: 2rem;
            }
            .code {
                display: inline-block;
                padding: 0.25rem 1rem;
                border: 2px solid #0f2240;
                border-radius: 1rem;
                background: #c4b5fd;
                box-shadow: 4px 4px 0 #0f2240;
                font-size: 2.5rem;
                font-weight: 800;
            }
            a {
                color: #1e44d8;
                font-weight: 600;
            }
        </style>
    </head>
    <body>
        <main>
            <p class="code">@yield('code')</p>
            <h1>@yield('message')</h1>
            <p><a href="/">adegiz.com</a></p>
        </main>
    </body>
</html>
