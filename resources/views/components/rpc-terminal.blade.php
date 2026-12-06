<section class="terminal" aria-label="JSON-RPC playground">
    <div class="terminal-pane terminal-request">
        <h2><label for="rpc-request">Request</label><small>Editable JSON</small></h2>
        <div class="terminal-editor">
            <pre class="terminal-highlight" aria-hidden="true"></pre>
            <textarea id="rpc-request" spellcheck="false" autocapitalize="off" autocomplete="off" translate="no" readonly>{
  "jsonrpc": "2.0",
  "method": "order@getStatus",
  "params": {
    "order_id": 731
  },
  "id": "1"
}</textarea>
        </div>
    </div>

    <div class="terminal-pane">
        <h2 id="rpc-response-label">Response <small>Browser simulation</small></h2>
        <pre class="terminal-response" id="rpc-response" aria-labelledby="rpc-response-label" aria-live="polite" tabindex="0">{
  "jsonrpc": "2.0",
  "result": {
    "order_id": 731,
    "status": "held",
    "reason": "Out of stock"
  },
  "id": "1"
}</pre>
    </div>

    <div class="terminal-controls" role="group" aria-label="JSON-RPC examples">
        <button type="button" data-example="single" aria-pressed="true" disabled>Single</button>
        <button type="button" data-example="notification" aria-pressed="false" disabled>Notification</button>
        <button type="button" data-example="batch" aria-pressed="false" disabled>Batch</button>
    </div>
</section>
