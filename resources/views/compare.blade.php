@extends('_layouts.master')

@section('title', 'JSON-RPC vs REST vs gRPC')
@section('description', 'Compare JSON-RPC with REST and gRPC. See how batching cuts HTTP requests, notifications cut client wait, and JSON fits AI tools.')
@section('page-class', 'page-compare')

@section('body')
<main id="main-content">
    <div class="compare-cover">
        <div class="wrap compare-wrap compare-cover-inner">
            <div>
                <x-page-intro title-id="compare-title">
                    <x-slot:title>One endpoint. <em>Many actions.</em></x-slot:title>

                    Sajya brings JSON&#8209;RPC to Laravel. See how it compares with REST and gRPC.
                </x-page-intro>

                <ul class="compare-fit" role="list">
                    <li>Choose <strong>JSON-RPC</strong> for named actions in plain JSON.</li>
                    <li>Choose <strong>REST</strong> for resource APIs built on HTTP methods.</li>
                    <li>Choose <strong>gRPC</strong> for typed service contracts or streaming.</li>
                </ul>

                <p class="compare-start">
                    <a href="/#rpc-request">Open the order lookup demo <span aria-hidden="true">→</span></a>
                </p>
            </div>

            @include('compare.request')
        </div>
    </div>

    <div class="wrap compare-wrap">
        <div class="compare-results">
            @include('compare.notification')
            @include('compare.rest')
            @include('compare.grpc')
        </div>

        <p class="compare-next">
            <a class="compare-link" href="/docs/quickstart">Try JSON-RPC in Laravel <span aria-hidden="true">→</span></a>
        </p>
    </div>
</main>
@endsection
