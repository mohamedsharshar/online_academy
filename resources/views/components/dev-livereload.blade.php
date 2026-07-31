@env('local')
<script>
    (function() {
        let lastTimestamp = null;
        let reloadCount = 0;
        const MAX_RELOADS = 5;
        const RESET_INTERVAL = 30000; // Reset counter every 30s
        const POLL_INTERVAL = 3000; // Poll every 3s (was 1.5s)

        // Reset reload counter periodically
        setInterval(() => { reloadCount = 0; }, RESET_INTERVAL);

        setInterval(() => {
            if (reloadCount >= MAX_RELOADS) {
                console.warn('LiveReload: Too many reloads detected, pausing auto-reload.');
                return;
            }
            fetch('/_dev/ping')
                .then(res => res.json())
                .then(data => {
                    if (lastTimestamp === null) {
                        lastTimestamp = data.timestamp;
                    } else if (lastTimestamp !== data.timestamp) {
                        console.log('LiveReload: Change detected, refreshing...');
                        reloadCount++;
                        lastTimestamp = data.timestamp;
                        location.reload();
                    }
                })
                .catch(() => {});
        }, POLL_INTERVAL);
    })();
</script>
@endenv