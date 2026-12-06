<section class="compare-section" id="compare-notification" aria-labelledby="compare-notification-title">
    <div class="compare-measure">
        <h2 id="compare-notification-title">Send and move on</h2>
        <p class="compare-factor"><strong>≈16×</strong> faster HTTP acknowledgement before the write in this local test</p>
        <p class="compare-takeaway">
            Send a notification when the client needs no result. The page-view notification got an HTTP reply
            in 8.2&nbsp;ms. Waiting for the same write took 130&nbsp;ms.
        </p>
    </div>
    <p class="compare-note">
        Local PHP-FPM test over a Unix socket. Median of 12 runs per case with the same simulated 120 ms write.
        <a href="/docs/notifications">See notifications</a> ·
        <a href="/benchmarks/notification-acknowledgement.json" rel="nofollow" download>Download the measurements</a>.
    </p>
</section>
