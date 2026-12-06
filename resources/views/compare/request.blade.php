<section class="compare-section" id="compare-request" aria-labelledby="compare-request-title">
    <h2 id="compare-request-title">One order, two calls</h2>

    <table class="compare-arguments" aria-label="Where the action and arguments go">
        <thead>
            <tr>
                <th scope="col" id="compare-rest-column">REST</th>
                <th scope="col" id="compare-jsonrpc-column">
                    JSON-RPC
                    <small><code>POST /api/rpc</code></small>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th scope="rowgroup" colspan="2" id="compare-lookup">Look up the order</th>
            </tr>
            <tr>
                <td headers="compare-lookup compare-rest-column">
                    <code>GET <span>/orders/<mark>731</mark></span></code>
                    <small>Order ID in the URL</small>
                </td>
                <td headers="compare-lookup compare-jsonrpc-column">
                    <code>order@<wbr>getStatus</code>
                    <small><code>params.order_id</code> <mark>731</mark></small>
                </td>
            </tr>
        </tbody>
        <tbody>
            <tr>
                <th scope="rowgroup" colspan="2" id="compare-scan">Record a label scan</th>
            </tr>
            <tr>
                <td headers="compare-scan compare-rest-column">
                    <code>POST <span>/scans</span></code>
                    <small><code>{"order_id": <mark>731</mark>}</code></small>
                </td>
                <td headers="compare-scan compare-jsonrpc-column">
                    <code>order@<wbr>recordScan</code>
                    <small><code>params.order_id</code> <mark>731</mark></small>
                </td>
            </tr>
        </tbody>
    </table>

    <p class="compare-takeaway">
        Both Sajya calls send <code>params.order_id</code> to <code>POST /api/rpc</code>.
        Here, REST reads the ID from the URL for the lookup and from the body for the scan.
    </p>
    <p class="compare-note">
        REST inputs can also come from headers. A teammate or AI agent copying a call can miss where an endpoint reads them.
        <a href="/docs/quickstart">Quick Start for Laravel</a>.
    </p>
</section>
