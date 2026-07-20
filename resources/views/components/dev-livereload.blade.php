@env('local')
<script>
    (function() {
        let lastTimestamp = null;
        setInterval(() => {
            fetch('/_dev/ping')
                .then(res => res.json())
                .then(data => {
                    if (lastTimestamp === null) {
                        lastTimestamp = data.timestamp;
                    } else if (lastTimestamp !== data.timestamp) {
                        console.log('LiveReload: Change detected, refreshing...');
                        location.reload();
                    }
                })
                .catch(() => {});
        }, 1500);
    })();
</script>
@endenv