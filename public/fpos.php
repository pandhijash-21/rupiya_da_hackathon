<?php
$pageTitle = 'For FPOs | rupiya.app';
require_once __DIR__ . '/../includes/config.php';
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="section-eyebrow">Farmer Producer Organizations</p>
            <h1>Climate revenue for every FPO.</h1>
            <p class="lead text-muted">Rupiya.app embeds training, digital traceability, and buyer contracts so FPOs can scale residue-free produce and carbon income.</p>
            <div class="mini-metrics mt-4">
                <div class="mini-pill">MRV-ready clusters</div>
                <div class="mini-pill">Buyer MoUs</div>
                <div class="mini-pill">Fintech kiosks</div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white reveal-on-scroll">
        <div class="container">
            <div class="row g-4">
                <?php
                $benefits = [
                    ['title' => 'FPO empowerment', 'desc' => 'Digital dashboards for member management, crop planning, and payouts.'],
                    ['title' => 'Training support', 'desc' => 'Agronomist bootcamps + WhatsApp playbooks for field coordinators.'],
                    ['title' => 'Carbon credit revenue', 'desc' => 'Cluster-level MRV ensures transparent distribution to member farmers.'],
                    ['title' => 'Buy-back & supply chain', 'desc' => 'Contracts with ITC, Reliance Retail, Mother Dairy, and exporters.'],
                    ['title' => 'Market access', 'desc' => 'Residue-free certifications unlock premium price discovery.'],
                    ['title' => 'Collaboration benefits', 'desc' => 'FPOs co-create traceability reports and co-own fintech kiosks.'],
                ];
                foreach ($benefits as $benefit): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="grid-card h-100">
                            <h5><?php echo htmlspecialchars($benefit['title']); ?></h5>
                            <p class="text-muted small mb-0"><?php echo htmlspecialchars($benefit['desc']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="media-card">
                        <!-- Unsplash placeholder capturing FPO logistics -->
                        <img src="https://images.unsplash.com/photo-1435527173128-983b87201f4d?auto=format&fit=crop&w=1200&q=60"
                            alt="FPO aggregation center" loading="lazy">
                        <div class="media-overlay">
                            <p class="small mb-0">Aggregation, grading, and QR tagging inside an FPO hub.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-eyebrow">Immersive storytelling</p>
                    <h3>Photo-led buyer presentations</h3>
                    <p class="text-muted">Pair these placeholders with real warehouse + training pictures so institutional buyers can visualize your operations instantly.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <h3>Standardized quality & traceability</h3>
                    <p>Every batch is geotagged, digitally signed, and accompanied by soil + crop telemetry. Buyers see exactly what was applied and when.</p>
                    <ul class="text-muted small">
                        <li>IoT & satellite overlays for every plot.</li>
                        <li>Digital SOP checklists for village entrepreneurs.</li>
                        <li>Certification placeholders ready for APEDA/GlobalG.A.P (replace with actual logos later).</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="chart-placeholder"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light reveal-on-scroll">
        <div class="container">
            <div class="cta-highlight text-center text-md-start">
                <h4>Co-create rural fintech kiosks</h4>
                <p class="mb-0">FPO-run service centers process loan applications, insurance, and carbon payouts. This doubles up as data rooms for investors.</p>
            </div>
        </div>
    </section>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

