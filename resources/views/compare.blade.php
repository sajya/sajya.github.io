@extends('_layouts.master')

@section('title', 'JSON-RPC vs REST vs gRPC')
@section('description', 'Compare JSON-RPC with REST and gRPC. See how batching cuts HTTP requests, notifications cut client wait, and JSON fits AI tools.')
@section('page-class', 'page-compare')

@section('body')
<main id="main-content">
    <section class="hero" aria-labelledby="compare-title">
        <x-page-intro title-id="compare-title">
            <x-slot:title>One endpoint. <em>Less work.</em></x-slot:title>

            <strong>Sajya</strong> gives apps and AI tools one Laravel endpoint for named JSON-RPC actions, events, and batches.
        </x-page-intro>

        @include('compare.request')
    </section>

    <div class="wrap compare-wrap">
        <div class="compare-results">
            @include('compare.notification')
            @include('compare.rest')
            @include('compare.grpc')
        </div>

        <p class="compare-next">
            <a class="compare-link" href="/docs/quickstart">Set up Sajya in Laravel <span aria-hidden="true">→</span></a>
        </p>
    </div>
</main>
@endsection
