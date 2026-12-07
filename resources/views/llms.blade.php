# Sajya

> Sajya is the `sajya/server` Composer package for building JSON-RPC 2.0 APIs in Laravel.

With the default separator, a method such as `calendar_day@isWeekend` combines the name in `#[Procedure(...)]` with a public PHP method name. Send named arguments as a JSON object in `params`. Omit `id` to send a notification.

## Start here

- [Quick Start]({{ url('/docs/quickstart.md') }}): Register a procedure with `Route::rpc()` and send the first HTTP request.
- [Installation]({{ url('/docs/installation.md') }}): Check the supported PHP and Laravel versions and install the package with Composer.
- [API conventions]({{ url('/docs/conventions.md') }}): Follow the naming, request, response, and test conventions for new methods.

## Protocol reference

- [JSON-RPC 2.0]({{ url('/docs/specification.md') }}): Look up the request and response format and standard error codes.
- [Batch requests]({{ url('/docs/batch.md') }}): Group calls in one JSON array and configure the batch size limit.
- [Notifications]({{ url('/docs/notifications.md') }}): Send a request that does not expect a JSON-RPC response.
- [Error handling]({{ url('/docs/errors.md') }}): Return and customize JSON-RPC errors.

## Build and test an API

- [Validation and data]({{ url('/docs/requests.md') }}): Read and validate request parameters with Laravel.
- [Model binding]({{ url('/docs/binding.md') }}): Bind parameters to PHP method arguments and Eloquent models.
- [Authentication]({{ url('/docs/authentication.md') }}): Protect an RPC route with Laravel middleware.
- [Testing]({{ url('/docs/testing.md') }}): Use `MakesRpcRequests` and assert JSON-RPC results and errors.

## Optional

- [Upgrade guide]({{ url('/docs/upgrade.md') }}): Migrate procedure classes from Sajya 7.x to 8.0.
- [HTTP JSON-RPC client]({{ url('/docs/client.md') }}): Call a JSON-RPC endpoint from PHP.
- [Documentation generator]({{ url('/docs/api-docs-generator.md') }}): Describe your RPC methods and generate API documentation.
- [Server source code and releases](https://github.com/sajya/server): Check implementation details and release history.
