@extends('_layouts.master')

@section('page-class', 'page-home')

@push('meta')
    <link rel="canonical" href="{{ route('welcome') }}/">
@endpush

@section('body')
<main id="main-content">
    <section class="hero" aria-labelledby="hero-title">
        <x-page-intro title-id="hero-title">
            <x-slot:title>JSON-RPC APIs <em>for Laravel</em></x-slot:title>

            With <strong>Sajya</strong>, one route can handle many actions. Clients call your PHP methods by name.
        </x-page-intro>

        <div class="wrap hero-demo">
            <x-rpc-terminal/>
        </div>
    </section>

    <div class="wrap landing-guide">
        <p class="install-command"><code>composer require sajya/server</code></p>

        <div class="landing-overview">
            <p>
                <strong>Sajya</strong> is the most popular open-source package for Laravel that makes it easy to implement the
                <a href="/docs/specification">JSON-RPC 2.0 server specification</a> including
                <a href="/docs/requests">validation of parameters</a>, support for <a href="/docs/batch">batch</a> and
                <a href="/docs/notifications">notification requests</a>, and more.
            </p>
            <p>
                A warehouse dashboard and a handheld scanner can share the same API. When either needs a new action,
                add it to the route you already use.
                Use Laravel's <a href="/docs/binding">model binding</a> and <a href="/docs/testing">test tools</a> for your RPC methods.
            </p>
        </div>

        <nav class="landing-actions" aria-label="Get started with Sajya">
            <a href="/docs">
                <img src="/img/handbook.svg" width="72" height="72" alt="">
                <span>Handbook</span>
            </a>
            <a href="/docs/installation">
                <img src="/img/install.svg" width="72" height="72" alt="">
                <span>Installation</span>
            </a>
            <a href="https://github.com/sajya/server">
                <img src="/img/source.svg" width="72" height="72" alt="">
                <span>Source code</span>
            </a>
        </nav>
    </div>
</main>
@endsection

@push('scripts')
    <script type="module" src="/js/playground.js"></script>
@endpush
