<section class="compare-section" id="compare-grpc" aria-labelledby="compare-grpc-title">
    <h2 id="compare-grpc-title">A first lookup for AI</h2>
    <p class="compare-factor"><strong>2.65×</strong> smaller transcript in this test, counting gRPC setup</p>
    <p class="compare-evidence">
        <strong>79</strong> JSON-RPC · <strong>209</strong> gRPC tokens
        <small>Shell commands and output.
            Reflection and <code>grpcurl</code> were unavailable.</small>
    </p>
    <dl class="compare-paths">
        <dt>gRPC</dt>
        <dd>
            <ol role="list">
                <li>Read .proto</li>
                <li>Build stub</li>
                <li>Call</li>
            </ol>
        </dd>
        <dt>JSON-RPC</dt>
        <dd>
            <ol role="list">
                <li>Call with curl</li>
            </ol>
        </dd>
    </dl>
    <p class="compare-takeaway">JSON-RPC returns readable JSON. The gRPC client converts Protobuf first.</p>
    <p class="compare-note">
        <a href="/benchmarks/first-order-lookup.json" rel="nofollow" download>Download token counts and test setup (JSON)</a>.
    </p>
</section>
