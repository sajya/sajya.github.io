@extends('_layouts.master')

@section('nav-toggle')
    @include('_nav.menu-toggle')
@endsection

@section('body')
<div class="docs-layout">
    <aside class="docs-sidebar">
        <nav id="js-nav-menu" class="nav-menu" aria-label="Documentation">
            @include('_nav.menu', ['items' => $page->navigation])
        </nav>
    </aside>

    <main class="documentation docs-content" id="main-content">
        @yield('content')
    </main>
</div>
@endsection
