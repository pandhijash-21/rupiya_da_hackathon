<?php
$pageTitle = 'Residue-Free Farming | rupiya.app';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/components/process-diagram.php';
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <section class="page-hero text-center text-md-start">
        <div class="container">
            <p class="section-eyebrow">Residue-Free Farming Program</p>
            <h1>Residue-free farming, simplified.</h1>
            <p class="lead text-muted">Rupiya.app unifies satellite-based soil intelligence, agronomists, AI crop monitoring, residue-free inputs, parametric insurance, and assured buy-back.</p>
            <div class="mt-4">
                <a href="<?php echo asset('contact.php'); ?>" class="btn btn-primary me-2">Pilot a cluster</a>
                <a href="<?php echo asset('farmers.php'); ?>" class="btn btn-outline-primary">Farmer playbook</a>
            </div>
            <div class="mini-metrics mt-4">
                <div class="mini-pill">Weekly SOP nudges</div>
                <div class="mini-pill">Zero-residue inputs</div>
                <div class="mini-pill">Assured buy-back</div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white reveal-on-scroll">
        <div class="container">
            <div class="row g-4">
                <?php
                $features = [
                    ['title' => 'Satellite soil testing', 'description' => 'Remote sensing + ground samples map organic carbon, micronutrients, and residue levels to design custom interventions.'],
                    ['title' => 'AI crop monitoring & traceability', 'description' => 'NDVI, EVI, thermal bands + IoT combine to monitor stress, forecast harvest, and assign QR-backed traceability.'],
                    ['title' => 'Agronomical advisory', 'description' => 'Hybrid model: AI-driven playbooks + on-ground agronomists translate weekly tasks in vernacular languages.'],
                    ['title' => '35 residue-free inputs', 'description' => 'Portfolio of bio-stimulants, pest repellers, soil conditioners, and microbial consortia tested for zero residue.'],
                    ['title' => 'Parametric insurance', 'description' => 'Instant claim triggers for excess rain, humidity shocks, temperature variance, and wildlife damage.'],
                    ['title' => 'Farm credit support', 'description' => 'Embedded credit scoring plus pre-approved crop loans aligned with agronomy plans.'],
                    ['title' => 'Buy-back from farm gate', 'description' => 'Institutional buyers lock volumes upfront, ensuring farmers skip middlemen and logistics leakages.'],
                ];
                foreach ($features as $feature): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="grid-card h-100">
                            <h5 class="fw-semibold"><?php echo htmlspecialchars($feature['title']); ?></h5>
                            <p class="text-muted small mb-0"><?php echo htmlspecialchars($feature['description']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="media-card">
                        <!-- Unsplash placeholder for agronomy teams -->
                        <img src="https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=60"
                            alt="Agronomists capturing soil data" loading="lazy">
                        <div class="media-overlay">
                            <p class="mb-0 small">Field ops + satellite overlays recorded for each cluster.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-eyebrow">Tangible visuals</p>
                    <h3>Residue-free journeys are documented</h3>
                    <p class="text-muted">Every visit logs photos, GPS coordinates, and lab references. Buyers and investors receive these visuals as part of the traceability dossier.</p>
                    <ul class="text-muted small">
                        <li>Soil sampling photos + QR-coded bags.</li>
                        <li>Spray diary snapshots for compliance evidence.</li>
                        <li>Warehouse shots before dispatch.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <div class="text-center mb-5">
                <p class="section-eyebrow">Farm-to-market flow</p>
                <h2>Soil test → Monitoring → Advisory → Inputs → Insurance → Buy-back</h2>
            </div>
            <div class="process-flow">
                <?php
                $flow = ['Soil test kits delivered', 'Satellite layers analyzed', 'Advisory issued weekly', 'Residue-free inputs dispatched', 'Insurance triggers on anomalies', 'Buy-back truck at farm gate', 'Invoice + payment settlement'];
                foreach ($flow as $item): ?>
                    <div class="flow-item"><?php echo htmlspecialchars($item); ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php
    renderProcessDiagram([
        ['title' => 'Cluster selection', 'description' => 'Identify 1,000+ contiguous hectares with single cropping pattern.'],
        ['title' => 'Baseline & onboarding', 'description' => 'Collect soil, crop, and farmer data; digitize plots via GIS.'],
        ['title' => 'Protocol execution', 'description' => 'Weekly advisory tasks, residue-free input adherence, IoT data capture.'],
        ['title' => 'Verification & payouts', 'description' => 'MRL testing, carbon credit measurement, farmer settlements.'],
    ], 'Residue-free deployment blueprint');
    ?>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

