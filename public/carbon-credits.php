<?php
$pageTitle = 'Carbon Credits | rupiya.app';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/components/process-diagram.php';
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="section-eyebrow">Carbon credits</p>
            <h1>Carbon credits that pay farmers.</h1>
            <p class="lead text-muted">We partner with Carboneg (Europe) to train and onboard 50,000+ farmers (5,00,000 hectares) onto verifiable regenerative practices that unlock premium carbon markets.</p>
            <div class="mt-4 d-flex flex-wrap gap-3">
                <span class="metric-pill"><i class="bi bi-globe"></i> Carboneg exclusive partner</span>
                <span class="metric-pill"><i class="bi bi-tree"></i> Soil organic carbon focus</span>
                <span class="metric-pill"><i class="bi bi-currency-rupee"></i> ₹800 shared with farmers</span>
            </div>
            <div class="mini-metrics mt-3">
                <div class="mini-pill">MRV stack ready</div>
                <div class="mini-pill">Farmer-first payouts</div>
                <div class="mini-pill">Scope 3 stories</div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white reveal-on-scroll">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="section-card h-100">
                        <h4>What is a carbon credit?</h4>
                        <p>One carbon credit represents one ton of CO₂e removed or avoided. Rupiya.app focuses on soil carbon sequestration through regenerative agriculture that captures atmospheric carbon into soil organic matter.</p>
                        <p class="mb-0">Farm-ready language: “Every acre that regenerates soil can earn extra ₹800 per credit once verified.”</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="section-card h-100">
                        <h4>How regenerative agriculture helps</h4>
                        <ul class="text-muted small mb-0">
                            <li>Residue incorporation & cover crops increase soil organic carbon.</li>
                            <li>Bio-fertilizers and microbial inputs reduce synthetic usage.</li>
                            <li>Precision irrigation prevents nitrous oxide emissions.</li>
                            <li>Data-backed proof enables premium carbon buyers.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <div class="row g-4">
    <section class="section-padding bg-light reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="media-card">
                        <!-- Unsplash placeholder for soil testing visuals -->
                        <img src="https://images.unsplash.com/photo-1524592094714-0f0654e20314?auto=format&fit=crop&w=1200&q=60"
                            alt="Soil organic carbon measurement" loading="lazy">
                        <div class="media-overlay">
                            <p class="small mb-0">MRV snapshots get embedded into investor-facing data rooms.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-eyebrow">Visual MRV evidence</p>
                    <h3>Photographs accompany every MRV milestone</h3>
                    <p class="text-muted">Soil sampling events, cover crop adoption, and agroforestry additions are captured with timestamps and geotags. Replace these placeholders with your own MRV gallery.</p>
                    <ul class="text-muted small">
                        <li>Baseline sampling</li>
                        <li>Practice adoption (mulching, drip lines, bio-inputs)</li>
                        <li>Verification visits + farmer payouts</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

                <?php
                $steps = [
                    ['title' => 'Adopt regenerative practices', 'description' => 'Residue-free cultivation, cover crops, micro irrigation, organic amendments.'],
                    ['title' => 'Measure soil organic carbon', 'description' => 'Satellite + soil lab baseline and yearly assessments.'],
                    ['title' => 'Verify credits', 'description' => 'Carboneg protocols, third-party auditors, digital MRV stack.'],
                    ['title' => 'Sell credits', 'description' => 'Forward contracts with corporates & marketplaces.'],
                    ['title' => 'Share income with farmers', 'description' => '₹800 per credit distributed via FPOs & direct bank transfers.'],
                ];
                foreach ($steps as $step): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="grid-card h-100">
                            <div class="icon-circle mb-3"><i class="bi bi-check2-circle"></i></div>
                            <h5><?php echo htmlspecialchars($step['title']); ?></h5>
                            <p class="text-muted small mb-0"><?php echo htmlspecialchars($step['description']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php
    renderProcessDiagram([
        ['title' => 'Farmer onboarding', 'description' => 'Training sessions, vernacular content, and baseline data capture.'],
        ['title' => 'MRV stack', 'description' => 'Measurement, reporting, verification pipeline using soil testing + satellite analytics.'],
        ['title' => 'Credit issuance', 'description' => 'Registry documentation, Carboneg validation, issuance certificates.'],
        ['title' => 'Marketplace & payout', 'description' => 'Sell credits to institutional buyers and share income transparently.'],
    ], 'Farmer-friendly carbon credit cycle');
    ?>

    <section class="section-padding bg-light reveal-on-scroll">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h3>Story for buyers & investors</h3>
                    <p>Institutional carbon buyers demand verifiable, traceable, and high-additionality credits. Rupiya.app uses AI + agronomy to deliver transparent data rooms, ensuring zero greenwashing.</p>
                </div>
                <div class="col-lg-6">
                    <div class="chart-placeholder"></div>
                </div>
            </div>
            <div class="cta-highlight mt-5 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <div>
                    <h4>Each verified carbon credit = ₹800 additional farmer income</h4>
                    <p class="mb-0">Documented via payout dashboards for every cluster. (Placeholder data—replace with live metrics when available.)</p>
                </div>
                <a href="<?php echo asset('investors.php'); ?>" class="btn btn-light text-dark mt-3 mt-md-0">View investor deck</a>
            </div>
        </div>
    </section>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

