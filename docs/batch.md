---
title: Batch Requests
description: Send multiple JSON-RPC calls in one HTTP request by grouping them in a JSON array.
extends: _layouts.documentation
section: content
---


Send multiple JSON-RPC calls in one HTTP request by grouping them in a JSON array.

To illustrate the difference with the REST approach, consider the following scenario: you are using a messaging app and are communicating with your friends when the bus you are riding on enters a tunnel and your internet connection drops. In the REST approach, each message would be sent individually as soon as the connection is reestablished, leading to two separate requests. With batch processing, you can instead send both messages in a single request as shown below:

<!--
![JSON RPC Batch Requests](/assets/img/batch-requests.svg)
-->

```json
[
  {
    "jsonrpc": "2.0",
    "method": "message@create",
    "params": "...",
    "id": 1
  },
  {
    "jsonrpc": "2.0",
    "method": "message@create",
    "params": "...",
    "id": 2
  }
]
```

Note that in this scenario, the individual requests are independent and can therefore be placed in the batch request in any order. The responses to the batch request may also appear in a different order, but the `id` property can be used to match individual requests with their corresponding responses.

To try out batch processing, you can use the following `curl` command:

```bash
curl --location --request POST 'http://127.0.0.1:8000/api/v1/endpoint' \
--header 'Content-Type: application/json' \
--data-raw '[
  {
    "jsonrpc": "2.0",
    "method": "tennis@ping",
    "id": 1
  },
  {
    "jsonrpc": "2.0",
    "method": "tennis@ping",
    "id": 2
  }
]'
```

The execution result should be as follows:

```json
[
  {
    "id": "1",
    "result": "pong",
    "jsonrpc": "2.0"
  },
  {
    "id": "2",
    "result": "pong",
    "jsonrpc": "2.0"
  }
]
```

## Set the batch size limit

Set `max_batch_size` to `100` in `config/sajya.php` to accept up to 100 calls in one batch. Sajya rejects batches that exceed the configured limit.
