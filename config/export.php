<?php

return [
    'paths' => [
        'llms.txt',
        ...array_map(
            fn (string $file) => 'docs/'.basename($file),
            glob(base_path('docs/*.md')),
        ),
    ],
];
