# Sajya

> Sajya (`sajya/server`) gives a Laravel app one JSON-RPC 2.0 endpoint for many named PHP operations.

Register procedure classes with `Route::rpc()`. With the default `@` separator, a public `ping()` method on a class marked `#[Procedure('tennis')]` handles `tennis@ping`. Put named arguments in the `params` object. Use a string `id` for calls that expect a reply and omit it for notifications.

## Start here

- [Quick Start]({{ url('/docs/quickstart.md') }}): Build the `tennis@ping` example and get `pong` back with `curl`.
- [Installation]({{ url('/docs/installation.md') }}): Composer command and supported PHP and Laravel versions.
- [API conventions]({{ url('/docs/conventions.md') }}): Naming and payload rules, with a complete procedure and tests. Start here when adding a method or changing a published call.

## Protocol reference

- [JSON-RPC 2.0]({{ url('/docs/specification.md') }}): Request and response fields, including when to send `id` and how it matches a reply to a call.
- [Batch requests]({{ url('/docs/batch.md') }}): Send several calls in one HTTP request, match replies by `id`, and set `max_batch_size`.
- [Notifications]({{ url('/docs/notifications.md') }}): What to send when you only need to record an event, and what the HTTP client receives.
- [Error handling]({{ url('/docs/errors.md') }}): How Sajya turns exceptions into `error` responses and how to define a code with `RpcException`.

## Build and test an API

- [Validation and data]({{ url('/docs/requests.md') }}): Read inputs in a procedure and validate them with Laravel’s `Request` or a form request.
- [Model binding]({{ url('/docs/binding.md') }}): See how keys in `params` map to typed arguments, and how to resolve an Eloquent model.
- [Authentication]({{ url('/docs/authentication.md') }}): Protect an RPC route with Sanctum, HTTP Basic, or token authentication.
- [Testing]({{ url('/docs/testing.md') }}): Call a registered endpoint with `MakesRpcRequests` and check `result`, `error.code`, and the echoed `id`.

## Optional

- [Upgrade guide]({{ url('/docs/upgrade.md') }}): Replace the old procedure base class with `#[Procedure]` and update feature tests for 8.1.
- [HTTP JSON-RPC client]({{ url('/docs/client.md') }}): Make calls, batches, and notifications from PHP with `sajya/client`.
- [Documentation generator]({{ url('/docs/api-docs-generator.md') }}): Generate API documentation from `#[RpcMethod]` attributes.
- [Server source code](https://github.com/sajya/server): Look up the implementation and release tags for `sajya/server`.
