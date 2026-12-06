<nav class="docs-nav" aria-label="Documentation chapters">
    @foreach($menu as $group => $items)
        <details class="docs-group" @if(in_array($currentPath, $items, true)) open @endif>
            <summary class="docs-group-toggle">{{ $group }}</summary>
            <ul role="list">
                @foreach($items as $label => $link)
                    <li>
                        <a href="{{ $link }}" @if($link === $currentPath) aria-current="page" @endif>
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </details>
    @endforeach

    <a class="docs-source-link" href="https://github.com/sajya/server">Source code <span aria-hidden="true">↗</span></a>
</nav>
