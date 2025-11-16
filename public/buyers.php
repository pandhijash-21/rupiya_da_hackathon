<?php
$pageTitle = 'For Institutional Buyers | rupiya.app';
require_once __DIR__ . '/../includes/config.php';
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="section-eyebrow">Institutional Buyers</p>
            <h1>Traceable, residue-free supply.</h1>
            <p class="lead text-muted">ITC, Reliance, Mother Dairy, exporters—secure consistent quality produce, digital documentation, and carbon-positive storytelling.</p>
            <div class="mini-metrics mt-4">
                <div class="mini-pill">Plot-to-pallet</div>
                <div class="mini-pill">MRL tested</div>
                <div class="mini-pill">Scope 3 ready</div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white reveal-on-scroll">
        <div class="container">
            <div class="row g-4">
                <?php
                $pillars = [
                    ['icon' => 'bi-shield-check', 'title' => 'Quality consistency', 'desc' => 'Residue-free SOPs + rapid MRL testing ensure export-ready lots.'],
                    ['icon' => 'bi-qr-code-scan', 'title' => 'Traceability', 'desc' => 'Plot-to-pallet data with QR codes, satellite overlays, and logistics timestamps.'],
                    ['icon' => 'bi-patch-check', 'title' => 'Certifications', 'desc' => 'Structure ready for APEDA, GlobalG.A.P, and carbon credit certifications (placeholder content).'],
                    ['icon' => 'bi-basket', 'title' => 'Crop portfolio', 'desc' => 'Basmati, chili, turmeric, cotton, pulses, fruits, and emerging superfoods.'],
                    ['icon' => 'bi-diagram-2', 'title' => 'Procurement process', 'desc' => 'Simple onboarding: share specs → lock clusters → monitor digitally → receive shipments.'],
                ];
                foreach ($pillars as $pillar): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="grid-card h-100">
                            <div class="icon-circle mb-3"><i class="bi <?php echo htmlspecialchars($pillar['icon']); ?>"></i></div>
                            <h5><?php echo htmlspecialchars($pillar['title']); ?></h5>
                            <p class="text-muted small mb-0"><?php echo htmlspecialchars($pillar['desc']); ?></p>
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
                        <!-- Unsplash placeholder for inspection visuals -->
                        <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=1200&q=60"
                            alt="Quality inspection lab" loading="lazy">
                        <div class="media-overlay">
                            <p class="small mb-0">Visual QA results shipped alongside each lot.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-eyebrow">Interactive QA</p>
                    <h3>Embed photo & video walkthroughs</h3>
                    <p class="text-muted">Use this gallery to showcase cleaning, grading, and loading. Replace with your own lab + warehouse media during demo day.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <h3 class="mb-4">Procurement steps</h3>
            <div class="row g-4">
                <?php
                $steps = [
                    'Share commodity specs + timelines',
                    'Rupiya.app allocates clusters & shares traceability access',
                    'MRL + quality testing schedule confirmed',
                    'Logistics + cold chain coordinated',
                    'Final delivery & sustainability reporting pack',
                ];
                foreach ($steps as $index => $step): ?>
                    <div class="col-md-4 col-lg-2">
                        <div class="process-step h-100 text-center p-3">
                            <span class="step-number"><?php echo $index + 1; ?></span>
                            <p class="mt-3 mb-0 small fw-semibold"><?php echo htmlspecialchars($step); ?></p>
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
                    <h3>Traceability dossier</h3>
                    <p>Each shipment comes with:</p>
                    <ul class="text-muted small">
                        <li>Satellite imagery snapshots</li>
                        <li>Soil & water lab results</li>
                        <li>Input usage logs & advisory compliance</li>
                        <li>Transportation temperature & humidity logs (when applicable)</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="cta-highlight">
                        <h4>Tell a better climate story</h4>
                        <p class="mb-3">Carbon credits generated in the same clusters help offset scope 3 emissions. (Placeholder for actual calculator widget.)</p>
                        <a href="<?php echo asset('contact.php'); ?>" class="btn btn-light text-dark">Share sourcing brief</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

