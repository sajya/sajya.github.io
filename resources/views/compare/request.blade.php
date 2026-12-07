<section class="wrap hero-demo compare-wrap compare-example terminal-pane" id="compare-request"
    aria-labelledby="compare-request-title">
    <h2 id="compare-request-title">One order, two calls</h2>

    <table class="compare-arguments" role="table" aria-label="Where the action and arguments go">
        <thead role="rowgroup">
            <tr role="row">
                <th scope="col" role="columnheader" id="compare-rest-column">REST</th>
                <th scope="col" role="columnheader" id="compare-jsonrpc-column">
                    JSON-RPC fields
                    <small><code>POST /api/rpc</code></small>
                </th>
            </tr>
        </thead>
        <tbody role="rowgroup">
            <tr role="row">
                <th scope="rowgroup" role="rowheader" colspan="2" id="compare-lookup">Look up the order</th>
            </tr>
            <tr role="row">
                <td role="cell" headers="compare-lookup compare-rest-column">
                    <span class="compare-protocol" aria-hidden="true">REST</span>
                    <code>GET <span>/orders/<wbr><mark>731</mark></span></code>
                    <small>ID in URL</small>
                </td>
                <td role="cell" headers="compare-lookup compare-jsonrpc-column">
                    <span class="compare-protocol" aria-hidden="true">JSON-RPC fields · POST /api/rpc</span>
                    <code>method: <span>order@<wbr>getStatus</span></code>
                    <small><code><strong>params.<wbr>order_id</strong>: <mark>731</mark></code></small>
                </td>
            </tr>
        </tbody>
        <tbody role="rowgroup">
            <tr role="row">
                <th scope="rowgroup" role="rowheader" colspan="2" id="compare-scan">Record a label scan</th>
            </tr>
            <tr role="row">
                <td role="cell" headers="compare-scan compare-rest-column">
                    <span class="compare-protocol" aria-hidden="true">REST</span>
                    <code>POST <span>/scans</span></code>
                    <small><code>{"order_id":<wbr><mark>731</mark>}</code></small>
                    <small>ID in body</small>
                </td>
                <td role="cell" headers="compare-scan compare-jsonrpc-column">
                    <span class="compare-protocol" aria-hidden="true">JSON-RPC fields · POST /api/rpc</span>
                    <code>method: <span>order@<wbr>recordScan</span></code>
                    <small><code><strong>params.<wbr>order_id</strong>: <mark>731</mark></code></small>
                </td>
            </tr>
        </tbody>
    </table>

    <p class="compare-takeaway">
        Both JSON-RPC calls put <code>order_id</code> inside the <code>params</code> object. When inputs move between
        URLs, headers, and bodies, people and AI can put them in the wrong place.
    </p>
</section>
