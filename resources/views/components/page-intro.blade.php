@props(['titleId'])

<header class="page-intro">
    <h1 class="wrap" id="{{ $titleId }}">{{ $title }}</h1>
    <p class="wrap page-intro-summary">{{ $slot }}</p>
</header>
