<?php
if (!function_exists('renderAudienceCards')) {
    function renderAudienceCards(array $audiences): void
    {
        ?>
        <section class="section-padding reveal-on-scroll">
            <div class="container">
                <div class="text-center mb-5">
                    <p class="section-eyebrow">Multi-audience platform</p>
                    <h2 class="section-title">Precision outcomes for every stakeholder</h2>
                </div>
                <div class="row g-4">
                    <?php foreach ($audiences as $audience): ?>
                        <div class="col-md-6 col-lg-3">
                            <div class="audience-card h-100 p-4 border rounded-4">
                                <div class="icon-circle mb-3">
                                    <i class="bi <?php echo htmlspecialchars($audience['icon']); ?>"></i>
                                </div>
                                <h5 class="fw-semibold"><?php echo htmlspecialchars($audience['title']); ?></h5>
                                <p class="text-muted small"><?php echo htmlspecialchars($audience['description']); ?></p>
                                <a href="<?php echo asset($audience['link']); ?>" class="stretched-link text-primary fw-semibold">Explore</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}

