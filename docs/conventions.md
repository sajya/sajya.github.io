---
title: API conventions
description: Naming, parameters, responses, and tests for Sajya JSON-RPC APIs.
extends: _layouts.documentation
section: content
---

A Sajya endpoint groups Laravel operations such as `invoice@send` and `order@getStatus` under one URL. Use these conventions for new methods and follow the published contract when calling an existing API.

## Procedure and method names

The `method` string uses `<procedure>@<method>` with Sajya's default `@` separator. The first part is the name in `#[Procedure(...)]`. The second part is the name of the public PHP method.

| Part | Convention | Example |
| --- | --- | --- |
| PHP class | `PascalCase` with the `Procedure` suffix | `CalendarDayProcedure` |
| Procedure name | Singular noun or domain name in `snake_case` | `calendar_day` |
| PHP method | Verb or predicate in `camelCase` | `isWeekend()` |
| JSON fields in `params` and `result` | `snake_case` | `day_of_week`, `is_weekend` |

Both `test@test` and `test_test@test` fit the format. In an API, use names that describe the domain and operation, such as `calendar_day@isWeekend`. Use unique procedure names within each endpoint and keep helper methods private or protected.

## Parameters and responses

For HTTP calls, send a JSON body with `Content-Type: application/json`. Send credentials in the header required by the endpoint's [authentication middleware](/docs/authentication).

- Send named fields in the `params` JSON object. Omit `params` for a method with no input. Validate the RPC payload directly with Laravel. With [automatic binding](/docs/binding), match flat keys to the PHP argument names. Automatic binding drops values such as `0` and `false`.
- Use a string `id`, such as `"1"` or `"2"`, for each request that expects a response. Use distinct IDs within a batch. Omit `id` for a [notification](/docs/notifications). Sajya also treats `""` and `"0"` as notification IDs. If a notification handler reads the RPC request from Laravel's container, send that notification individually so the handler gets its own parameters.
- Return the operation's data directly. Sajya wraps it in `result`. For structured results, use named fields. Sajya maps a Laravel `ValidationException` from a procedure to `error.code` `-32602`. Publish stable integer codes for [application errors](/docs/errors).

## Example

`calendar_day@isWeekend` takes a lowercase English day name. The result field `is_weekend` is `true` for Saturday and Sunday.

Save the procedure in `app/Http/Procedures/CalendarDayProcedure.php`. The method receives Sajya's RPC `Request` through Laravel's container. Keep keys in `params` distinct from injected argument names such as `request`, because Sajya binds matching keys before Laravel injects dependencies.

```php
<?php

namespace App\Http\Procedures;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Sajya\Server\Attributes\Procedure;
use Sajya\Server\Http\Request;

#[Procedure('calendar_day')]
class CalendarDayProcedure
{
    public function isWeekend(Request $request): array
    {
        $input = $request->getParams()->all();
        $params = Validator::validate($input, [
            'day_of_week' => [
                'required',
                'string',
                Rule::in([
                    'monday', 'tuesday', 'wednesday', 'thursday',
                    'friday', 'saturday', 'sunday',
                ]),
            ],
        ]);

        $day = $params['day_of_week'];
        $isWeekend = $day === 'saturday' || $day === 'sunday';

        return ['is_weekend' => $isWeekend];
    }
}
```

Add the code below to `routes/api.php` and reuse any imports already in the file. If you have the `rpc.endpoint` route from [Quick Start](/docs/quickstart#route-registration), add `CalendarDayProcedure::class` to its procedure list.

```php
use App\Http\Procedures\CalendarDayProcedure;
use Illuminate\Support\Facades\Route;

Route::rpc('/v1/endpoint', [CalendarDayProcedure::class])
    ->name('rpc.endpoint');
```

With Laravel API routing enabled and its default `/api` prefix, send this JSON to `POST /api/v1/endpoint`.

```json
{
    "jsonrpc": "2.0",
    "method": "calendar_day@isWeekend",
    "params": {
        "day_of_week": "saturday"
    },
    "id": "1"
}
```

The response echoes the request `id`.

```json
{
    "jsonrpc": "2.0",
    "result": {
        "is_weekend": true
    },
    "id": "1"
}
```

## Feature tests

Use [`MakesRpcRequests`](/docs/testing) to call the registered endpoint. Assert the JSON-RPC result or error as well as the HTTP status. An HTTP 200 response can contain an RPC error.

Save the test in `tests/Feature/CalendarDayProcedureTest.php`.

```php
<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use Sajya\Server\Testing\MakesRpcRequests;
use Tests\TestCase;

class CalendarDayProcedureTest extends TestCase
{
    use MakesRpcRequests;

    #[Test]
    #[TestWith(['friday', false])]
    #[TestWith(['saturday', true])]
    #[TestWith(['sunday', true])]
    public function reports_weekend_status(
        string $day,
        bool $weekend,
    ): void {
        $this->withRpcEndpoint(route('rpc.endpoint'))
            ->rpc(
                'calendar_day@isWeekend',
                ['day_of_week' => $day],
                id: '1',
            )
            ->assertOk()
            ->assertJsonPath('id', '1')
            ->assertJsonPath('result.is_weekend', $weekend);
    }

    #[Test]
    #[TestWith([[]])]
    #[TestWith([['day_of_week' => true]])]
    #[TestWith([['day_of_week' => 'funday']])]
    public function rejects_invalid_params(array $params): void
    {
        $url = route('rpc.endpoint', [
            'day_of_week' => 'saturday',
        ]);

        $this->withRpcEndpoint($url)
            ->rpc('calendar_day@isWeekend', $params)
            ->assertOk()
            ->assertJsonPath('error.code', -32602)
            ->assertJsonMissingPath('result');
    }
}
```

## Changing a published method

Check the `Route::rpc()` registration and its feature tests before changing a call. Document the method name, parameter types and defaults, result fields, and error codes. For methods that write data, document the side effects and whether a client can safely retry the call.

Update the examples and tests together. If a change breaks existing callers, publish a new method or versioned endpoint and document the migration.
