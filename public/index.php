<?php
$pageTitle = 'Rupiya.app | Residue-free farming, carbon credits, financial inclusion';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/components/hero.php';
require_once __DIR__ . '/../includes/components/stats-section.php';
require_once __DIR__ . '/../includes/components/audience-cards.php';
require_once __DIR__ . '/../includes/components/process-diagram.php';
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <?php
    renderHero();

    renderStatsSection([
        ['value' => '35+', 'label' => 'Residue-free agri inputs'],
        ['value' => '200+', 'label' => 'Traceable clusters'],
        ['value' => '₹800', 'label' => 'Per carbon credit (farmer share)'],
        ['value' => '6+ yrs', 'label' => 'Soil regeneration expertise'],
    ]);

    renderAudienceCards([
        [
            'icon' => 'bi-people',
            'title' => 'Farmers',
            'description' => 'Residue-free protocols, agronomy, insurance, and assured buy-back.',
            'link' => 'farmers.php',
        ],
        [
            'icon' => 'bi-diagram-3',
            'title' => 'FPOs',
            'description' => 'Carbon credit revenue, training, and digitized aggregation.',
            'link' => 'fpos.php',
        ],
        [
            'icon' => 'bi-truck',
            'title' => 'Institutional Buyers',
            'description' => 'Residue-free supply, traceability, and consistent quality.',
            'link' => 'buyers.php',
        ],
        [
            'icon' => 'bi-graph-up-arrow',
            'title' => 'Investors & Carbon Markets',
            'description' => 'Verified credits, impact reporting, and climate-scale outcomes.',
            'link' => 'investors.php',
        ],
    ]);
    ?>

    <section class="section-padding bg-white reveal-on-scroll">
        <div class="container">
            <div class="text-center mb-5">
                <p class="section-eyebrow">Core solutions</p>
                <h2 class="section-title">Three product lanes. One platform.</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="icon-tile h-100">
                        <i class="bi bi-crop"></i>
                        <h4 class="mb-2">Smart Farming</h4>
                        <p class="text-muted small mb-3">Satellite soil tests, AI crop monitoring, agronomy tasks, and assured buy-back.</p>
                        <ul class="text-muted small mb-3">
                            <li>Digital SOP + vernacular nudges</li>
                            <li>35 residue-free inputs</li>
                            <li>Parametric insurance triggers</li>
                        </ul>
                        <a class="btn btn-outline-primary btn-sm" href="<?php echo asset('residue-farming.php'); ?>">Residue-free playbook</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="icon-tile h-100">
                        <i class="bi bi-globe2"></i>
                        <h4 class="mb-2">Carbon Credits</h4>
                        <p class="text-muted small mb-3">Regenerative acres verified with Carboneg for ₹800-per-credit farmer upside.</p>
                        <ul class="text-muted small mb-3">
                            <li>MRV snapshots + dashboards</li>
                            <li>Marketplace & payout tooling</li>
                            <li>Impact storytelling packs</li>
                        </ul>
                        <a class="btn btn-outline-primary btn-sm" href="<?php echo asset('carbon-credits.php'); ?>">Carbon brief</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="icon-tile h-100">
                        <i class="bi bi-wallet2"></i>
                        <h4 class="mb-2">Digital Wallet</h4>
                        <p class="text-muted small mb-3">Recharge, bookings, insurance, gold tech, and loans inside one farmer-friendly app.</p>
                        <ul class="text-muted small mb-3">
                            <li>Cashback-ready flows</li>
                            <li>Multilingual UX cards</li>
                            <li>API-ready for PSPs</li>
                        </ul>
                        <a class="btn btn-outline-primary btn-sm" href="<?php echo asset('financial-inclusivity.php'); ?>">Wallet roadmap</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <p class="section-eyebrow">Stories from the field</p>
                    <h2 class="section-title mb-3">Visual proof of residue-free transformation</h2>
                    <p class="text-muted">Every batch is backed by imagery—satellite passes, drone flyovers, and on-ground photography. Replace these stock photos with your own library when the next pilot goes live.</p>
                    <ul class="text-muted small">
                        <li>Left: Soil sampling in Telangana (Unsplash placeholder).</li>
                        <li>Right: FPO aggregation center preparing produce for traceable shipment.</li>
                        <li>Bottom: Satellite overlay showing vegetation index (placeholder gradient).</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <!-- Stock imagery via Unsplash. Replace with licensed assets when available. -->
                    <div class="image-collage">
                        <img src="https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=900&q=60"
                            alt="Farmer inspecting crops" loading="lazy">
                        <img src="https://images.unsplash.com/photo-1504593811423-6dd665756598?auto=format&fit=crop&w=900&q=60"
                            alt="Traceable produce crates" loading="lazy">
                        <img src="https://images.unsplash.com/photo-1480409370139-e0132c086e2a?auto=format&fit=crop&w=900&q=60"
                            alt="Agronomist working with data tablet" loading="lazy">
                        <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=60"
                            alt="Climate-positive crops" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <div class="interactive-panel">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                    <div>
                        <p class="section-eyebrow">Interactive insight</p>
                        <h2 class="section-title">Pick an audience to see instant value</h2>
                    </div>
                    <div class="insight-buttons btn-group flex-wrap mt-3 mt-md-0" role="group" aria-label="Audience selector">
                        <button type="button" class="btn btn-outline-primary active" data-insight-button
                            data-title="Farmers grow residue-free"
                            data-description="Advisory + inputs + insurance unlock predictable harvests while carbon credits add ₹800 per verified ton of CO₂e."
                            data-image="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=1000&q=60"
                            data-metrics="Residue compliance:98% clusters|Carbon payouts:₹1,600 / acre (illustrative)|Water saved:22% via precision irrigation">
                            Farmers
                        </button>
                        <button type="button" class="btn btn-outline-primary" data-insight-button
                            data-title="FPOs become climate hubs"
                            data-description="Training, MRV workflows, and shared dashboards put FPOs at the center of carbon-ready supply chains."
                            data-image="https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=1000&q=60"
                            data-metrics="Clusters digitized:200+|Buyer MoUs:12 in pipeline|Credit unlocked:₹8 Cr (placeholder)">
                            FPOs
                        </button>
                        <button type="button" class="btn btn-outline-primary" data-insight-button
                            data-title="Buyers get traceability"
                            data-description="Every pallet carries farm-to-fork telemetry, residue test results, and carbon-offset storytelling."
                            data-image="https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1000&q=60"
                            data-metrics="MRL tests:100% batches|Fulfillment SLA:48 hrs dispatch|Scope 3 offsets:Up to 30% per lot">
                            Buyers
                        </button>
                        <button type="button" class="btn btn-outline-primary" data-insight-button
                            data-title="Investors track impact"
                            data-description="Live dashboards display hectares, carbon credits, payouts, and financial inclusivity adoption."
                            data-image="https://images.unsplash.com/photo-1473187983305-f615310e7daa?auto=format&fit=crop&w=1000&q=60"
                            data-metrics="Hectares onboarded:5,00,000 target|Credits issued:1.2M / yr placeholder|Fintech adoption:65% kiosks">
                            Investors
                        </button>
                    </div>
                </div>
                <div class="row g-4 align-items-center mt-4">
                    <div class="col-lg-6">
                        <div class="insight-content">
                            <h3 class="fw-bold" data-insight-field="title">Farmers grow residue-free</h3>
                            <p class="text-muted" data-insight-field="description">Advisory + inputs + insurance unlock predictable harvests while carbon credits add ₹800 per verified ton of CO₂e.</p>
                        </div>
                        <div class="insight-metrics mt-3" data-insight-field="metrics">
                            <div class="insight-metric-card">
                                <h6>Residue compliance</h6>
                                <p>98% clusters</p>
                            </div>
                            <div class="insight-metric-card">
                                <h6>Carbon payouts</h6>
                                <p>₹1,600 / acre*</p>
                            </div>
                            <div class="insight-metric-card">
                                <h6>Water saved</h6>
                                <p>22%</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="media-card">
                            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=1000&q=60"
                                alt="Farmers adopting technology" data-insight-field="image" loading="lazy">
                            <div class="media-overlay">
                                <span class="badge text-bg-light floating-badge text-dark">Live program</span>
                                <p class="small mb-0">Imagery via Unsplash placeholders.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    renderProcessDiagram([
        ['title' => 'Map clusters via satellite', 'description' => 'Identify soil health, historical residue, and micro-climate variations.'],
        ['title' => 'Onboard farmers & FPOs', 'description' => 'Combine digital onboarding with agronomist-led field diagnostics.'],
        ['title' => 'Enable residue-free protocols', 'description' => 'Deploy advisory, inputs, insurance, credit, and traceability apps.'],
        ['title' => 'Measure, verify, and transact', 'description' => 'Carbon credits, buy-back of produce, and climate reporting dashboards.'],
        ['title' => 'Distribute value', 'description' => 'Revenue shares to farmers, FPOs, and logistics partners on time.'],
        ['title' => 'Loop insights', 'description' => 'Continuous improvement using AI + ground truth data.'],
    ]);
    ?>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

