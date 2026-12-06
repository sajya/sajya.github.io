@extends('_layouts.master')

@section('title', $title ?? '')
@section('description', $description ?? '')
@section('keywords', $keywords ?? '')
@section('page-class', 'page-docs')

@section('body')
<div class="wrap docs-layout">
    <aside class="docs-sidebar">
        @include('_layouts.brand')
        <details class="docs-menu" open>
            <summary class="docs-menu-toggle">Contents</summary>
            <x-docs-menu :current-path="$currentPath"/>
        </details>
    </aside>

    <main class="documentation" id="main-content">
        <article class="docs-article">
            <header class="docs-header">
                <h1>{{ $title }}</h1>
            </header>

            <div class="docs-content">
                <x-docs-content :content="$content"/>
            </div>
        </article>
    </main>
</div>
@endsection

@push('scripts')
    <script type="module" src="/js/docs.js"></script>
@endpush
