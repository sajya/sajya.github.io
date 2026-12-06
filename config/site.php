<?php

use \Illuminate\Support\Str;

return [
    'name' => 'JSON-RPC API Server for Laravel',
    'description' => 'Easy implementation of the JSON-RPC 2.0 server for the Laravel framework.',

    'navigation' => [
        'Handbook' => [
            'Introduction' => '/docs',
            'Installation' => '/docs/installation',
            'Quick Start' => '/docs/quickstart',
            'API conventions' => '/docs/conventions',
        ],
        'Protocol reference' => [
            'Specification' => '/docs/specification',
            'Batch requests' => '/docs/batch',
            'Notifications' => '/docs/notifications',
            'Error handling' => '/docs/errors',
        ],
        'Application' => [
            'Authentication' => '/docs/authentication',
            'Validation and data' => '/docs/requests',
            'Model binding' => '/docs/binding',
            'Testing' => '/docs/testing',
            'Security' => '/docs/security',
            'Compression' => '/docs/compression',
        ],
        'Integrations' => [
            'HTTP client' => '/docs/client',
            'Proxy' => '/docs/proxy',
            'Basic application' => '/docs/basic-application',
            'Docs generator' => '/docs/api-docs-generator',
        ],
    ],

    // helpers
    'isContains' => function ($page, $path) {
        return Str::contains(trimPath($page->getPath()), trimPath($path));
    },

    'isActive' => function ($page, $path) {
        return Str::endsWith(trimPath($page->getPath()), trimPath($path));
    },
    'isActiveParent' => function ($page, $menuItem) {
        if (is_object($menuItem) && $menuItem->children) {
            return $menuItem->children->contains(function ($child) use ($page) {
                return trimPath($page->getPath()) == trimPath($child);
            });
        }
    },
    'url' => function ($page, $path) {
        return Str::startsWith($path, 'http') ? $path : '/' . trimPath($path);
    },
];
