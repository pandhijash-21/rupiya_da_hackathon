<?php
$pageTitle = 'For Farmers | rupiya.app';
require_once __DIR__ . '/../includes/config.php';
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="section-eyebrow">Farmers</p>
            <h1>Residue-free playbook.</h1>
            <p class="lead text-muted">Switch to residue-free cultivation, unlock carbon credits (₹800 per credit), and access assured buy-back with weekly advisory.</p>
            <div class="mini-metrics mt-4">
                <div class="mini-pill">Residue-free kits</div>
                <div class="mini-pill">MRL certification</div>
                <div class="mini-pill">Digital wallet</div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white reveal-on-scroll">
        <div class="container">
            <h3 class="mb-4">Crops we support</h3>
            <div class="row g-4">
                <?php
                $crops = ['Basmati Rice', 'Chili', 'Turmeric', 'Cotton', 'Tomato', 'Maize', 'Soybean', 'Pulses'];
                foreach ($crops as $crop): ?>
                    <div class="col-6 col-md-3">
                        <div class="grid-card text-center">
                            <i class="bi bi-flower1 display-6 text-success"></i>
                            <p class="mt-2 mb-0 fw-semibold"><?php echo htmlspecialchars($crop); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="media-card">
                        <!-- Unsplash placeholder showing farmers adopting technology -->
                        <img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1200&q=60"
                            alt="Farmers reviewing advisory on a tablet" loading="lazy">
                        <div class="media-overlay">
                            <p class="small mb-0">Weekly advisory delivered in vernacular languages.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-eyebrow">In-field UX</p>
                    <h3>Visual advisory + voice notes</h3>
                    <p class="text-muted">Use this section during demos to show how instructions arrive via WhatsApp, IVR, and community meetings.</p>
                    <ul class="text-muted small">
                        <li>Illustrated tasks for each crop stage</li>
                        <li>Voice notes for non-literate farmers</li>
                        <li>Offline-friendly checklists</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <h3 class="mb-4">Shift to residue-free farming in 4 steps</h3>
            <div class="row g-4">
                <?php
                $steps = [
                    'Digital onboarding & soil sampling',
                    'Residue-free advisory with input kit',
                    'Weekly monitoring + parametric insurance',
                    'MRL test clearance + buy-back payment',
                ];
                foreach ($steps as $index => $step): ?>
                    <div class="col-md-3">
                        <div class="process-step h-100 text-center p-4">
                            <span class="step-number"><?php echo $index + 1; ?></span>
                            <p class="mt-3 mb-0 fw-semibold"><?php echo htmlspecialchars($step); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <h3>How carbon credit income works</h3>
                    <p>Each verified ton of CO₂e = one carbon credit. With regenerative practices, farmers can secure ₹800 per credit, shared transparently after verification.</p>
                    <ul class="text-muted small">
                        <li>Illustrative: 2 credits per acre per year = ₹1,600 additional income. (Actual values depend on practice and verification.)</li>
                        <li>Credits sold to global buyers through Carboneg partnership.</li>
                        <li>Dashboard + SMS confirms deposits to farmer bank accounts.</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="grid-card">
                        <h5 class="mb-3">Impact metrics (illustrative placeholders)</h5>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="metric-pill"><i class="bi bi-arrow-up-right"></i> +18% yield</div>
                            <div class="metric-pill"><i class="bi bi-droplet-half"></i> -22% chemical use</div>
                            <div class="metric-pill"><i class="bi bi-currency-rupee"></i> +₹12,000 per acre</div>
                        </div>
                        <p class="text-muted small mt-3 mb-0">*Replace with real data from ongoing pilots when available.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <div class="cta-highlight text-center">
                <h4>Ready to onboard your village cluster?</h4>
                <p class="mb-4">Residue-free kits, agronomy advisory, carbon credits, buy-back, and insurance in one workflow.</p>
                <a href="<?php echo asset('contact.php'); ?>" class="btn btn-light text-dark">Talk to our agronomy team</a>
            </div>
        </div>
    </section>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

