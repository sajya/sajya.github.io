<section class="compare-section" id="compare-grpc" aria-labelledby="compare-grpc-title">
    <div class="compare-measure">
        <h2 id="compare-grpc-title">Look up an order</h2>
        <p class="compare-factor"><strong>2.65×</strong> fewer shell transcript tokens in this first lookup with Python gRPC client generation</p>
        <dl class="compare-paths">
            <dt>gRPC (Python)</dt>
            <dd>
                <ol role="list">
                    <li>Schema</li>
                    <li>Build</li>
                    <li>Call</li>
                </ol>
            </dd>
            <dt>JSON-RPC</dt>
            <dd>
                <ol role="list">
                    <li>Call</li>
                </ol>
            </dd>
        </dl>
        <p class="compare-takeaway">
            Order #731 took 79 tokens with JSON-RPC and 209 with gRPC.
            The JSON-RPC reply arrived as plain JSON.
        </p>
    </div>
    <p class="compare-note">
        One API request each. The gRPC lookup ran without <code>grpcurl</code> or reflection.
        The GPT-4.1 tokenizer counted shell commands and output.
        JSON-RPC used 30 read + 49 written tokens, and gRPC used 89 read + 120 written.
        <a href="/benchmarks/first-order-lookup.json" rel="nofollow" download>Download the test trace</a>.
    </p>
</section>
