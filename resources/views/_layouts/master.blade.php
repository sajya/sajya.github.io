<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#fdfcf9" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#1d2321" media="(prefers-color-scheme: dark)">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <x-meta
        title="{{ View::getSection('title') ?  View::getSection('title') . ' | ' : '' }}{{ config('site.name') }}"
        description="{{ View::getSection('description', config('site.description')) }}"
        image="https://opengraph.githubassets.com/master/sajya/server"
    />

    <meta name="google-site-verification" content="CezCm3VnIMolzHC65_TaI0DMhs4fJv2A7fWTPJrnp9s" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/svg+xml" sizes="any" href="/favicon.svg">
    <link rel="manifest" href="/site.webmanifest">
    <meta name="msapplication-TileColor" content="#fdfcf9">

    @stack('meta')

    <link rel="home" href="{{config('app.url')}}">

    <link rel="preload" href="/fonts/Bitter-Roman.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/Jost-Roman.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/Jost-Italic.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body class="@yield('page-class')">
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header">
    <div class="wrap site-header-inner">
        @include('_layouts.brand')
        <nav class="site-nav" aria-label="Main navigation">
            <a href="/docs" @if(request()->is('docs', 'docs/index')) aria-current="page" @endif>Handbook</a>
            <a href="/docs/specification" @if(request()->is('docs/specification')) aria-current="page" @endif>Reference</a>
            <a href="/compare" @if(request()->routeIs('compare')) aria-current="page" @endif>Compare</a>
            <a class="site-source-link" href="https://github.com/sajya/server" aria-label="Source Code">
                <span class="site-source-label">Source Code <span aria-hidden="true">↗</span></span>
                <span class="site-source-icon" aria-hidden="true"></span>
            </a>
        </nav>
    </div>
</header>

@yield('body')

<footer class="site-footer">
    <div class="wrap site-footer-inner">
        <p class="site-footer-headline">
            Open source for the Laravel community
            @if(request()->routeIs('welcome'))
                <span class="site-footer-since">Sajya · Est. <time datetime="2020">2020</time></span>
            @endif
        </p>
        <nav class="site-footer-links" aria-label="Project resources">
            <a class="footer-laravel" href="https://laravel.com" aria-label="Laravel">
                @include('_layouts.laravel-logo')
            </a>
            <a class="footer-jsonrpc" href="https://www.jsonrpc.org/specification" aria-label="JSON-RPC 2.0 specification">
                <span aria-hidden="true">JSON<span>RPC</span></span>
            </a>
            <a class="footer-icon" href="https://github.com/sajya/server" aria-label="Sajya source code on GitHub">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 .75a11.25 11.25 0 0 0-3.56 21.92c.56.1.77-.24.77-.54l-.02-2.1c-3.13.68-3.79-1.33-3.79-1.33-.51-1.3-1.25-1.65-1.25-1.65-1.02-.7.08-.69.08-.69 1.13.08 1.72 1.16 1.72 1.16 1 1.72 2.64 1.22 3.28.94.1-.73.39-1.22.71-1.5-2.5-.29-5.13-1.25-5.13-5.57 0-1.23.44-2.23 1.16-3.02-.12-.28-.5-1.43.11-2.97 0 0 .95-.3 3.1 1.15a10.7 10.7 0 0 1 5.64 0c2.15-1.46 3.1-1.15 3.1-1.15.61 1.54.23 2.69.11 2.97.72.79 1.16 1.8 1.16 3.02 0 4.33-2.63 5.28-5.14 5.56.4.35.76 1.03.76 2.08l-.01 3.09c0 .3.2.65.78.54A11.25 11.25 0 0 0 12 .75Z"/>
                </svg>
            </a>
            <a class="footer-icon" href="https://github.com/sajya/server/releases" aria-label="Sajya releases">
                <svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M16 1a15 15 0 1 1 0 30 15 15 0 0 1 0-30ZM7.5 8v8.25L16.75 25 25 16.75 16.25 8Zm4.75 2.7a1.8 1.8 0 1 0 0 3.6 1.8 1.8 0 0 0 0-3.6Z"/></svg>
            </a>
        </nav>
        <p class="site-footer-credit">&copy; {{ date('Y') }} Sajya contributors <span aria-hidden="true">·</span> <a href="https://github.com/sajya/server/blob/master/LICENSE.md">MIT License</a></p>
    </div>
</footer>

<script src="{{ mix('js/app.js') }}"></script>
@stack('scripts')

<!-- Insert analytics code here -->
@env('production')
    <!-- Yandex.Metrika counter -->
    <script type="text/javascript" >
        (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
        (window, document, "script", "https://cdn.jsdelivr.net/npm/yandex-metrica-watch/tag.js", "ym");

        ym(61197199, "init", {
            clickmap:true,
            trackLinks:true,
            accurateTrackBounce:true,
            webvisor:true
        });
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/61197199" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->


    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-39757298-6"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-39757298-6');
   </script>
@endenv

</body>
</html>
