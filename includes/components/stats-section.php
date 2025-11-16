<?php
if (!function_exists('renderStatsSection')) {
    function renderStatsSection(array $stats, string $title = 'Impact Snapshot'): void
    {
        ?>
        <section class="section-padding bg-light reveal-on-scroll">
            <div class="container">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center mb-4">
                    <div>
                        <p class="section-eyebrow">Impact</p>
                        <h2 class="section-title"><?php echo htmlspecialchars($title); ?></h2>
                    </div>
                    <a href="<?php echo asset('impact-technology.php'); ?>" class="btn btn-link text-primary">See technology & impact</a>
                </div>
                <div class="row g-4">
                    <?php foreach ($stats as $stat): ?>
                        <div class="col-6 col-md-3">
                            <div class="stat-card p-4 text-center h-100">
                                <p class="stat-value mb-1"><?php echo htmlspecialchars($stat['value']); ?></p>
                                <p class="text-muted small mb-0"><?php echo htmlspecialchars($stat['label']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}

