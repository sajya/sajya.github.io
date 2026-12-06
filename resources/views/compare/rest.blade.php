<section class="compare-section" id="compare-rest" aria-labelledby="compare-rest-title">
    <div class="compare-measure">
        <h2 id="compare-rest-title">Retry jobs together</h2>
        <p class="compare-factor"><strong>100×</strong> fewer HTTP requests with one batch vs. 100 individual calls</p>
        <p class="compare-takeaway">Send all 100 job retries in one HTTP request. Each retry gets its own outcome.</p>
    </div>
    <p class="compare-note">This example uses a batch limit of 100. <a href="/docs/batch#set-the-batch-size-limit">Set the batch size limit</a>.</p>
</section>
