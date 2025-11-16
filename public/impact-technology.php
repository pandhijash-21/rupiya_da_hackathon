<?php
$pageTitle = 'Impact & Technology | rupiya.app';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/components/process-diagram.php';
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <section class="page-hero text-center">
        <div class="container">
            <p class="section-eyebrow">Technology + impact</p>
            <h1>Satellite, AI, and agronomists.</h1>
            <p class="lead text-muted">A hybrid stack that keeps farmers residue-free, buyers compliant, and investors confident.</p>
            <div class="mini-metrics mt-4 justify-content-center">
                <div class="mini-pill">NDVI + SAR</div>
                <div class="mini-pill">IoT & soil labs</div>
                <div class="mini-pill">Live dashboards</div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white reveal-on-scroll">
        <div class="container">
    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="media-card">
                        <!-- Unsplash placeholder for satellite imagery -->
                        <img src="https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?auto=format&fit=crop&w=1200&q=60"
                            alt="Satellite imagery mock" loading="lazy">
                        <div class="media-overlay">
                            <p class="small mb-0">Overlay NDVI layers + IoT pins when real data is ready.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-eyebrow">Data cockpit</p>
                    <h3>Layer satellite, weather, and agronomy signals</h3>
                    <p class="text-muted">Use the collage to show how multiple data sources sync on a single dashboard. Replace with screenshots of your actual console.</p>
                </div>
            </div>
        </div>
    </section>

            <div class="row g-4">
                <?php
                $tech = [
                    ['title' => 'Satellite data', 'desc' => 'NDVI, SAR, and thermal imagery detect crop stress, moisture, and biomass in near real-time.'],
                    ['title' => 'AI models', 'desc' => 'Predictive models benchmark growth stages, detect anomalies, and trigger insurance claims.'],
                    ['title' => 'On-ground agronomists', 'desc' => 'Local experts translate AI recommendations into vernacular tasks for farmers.'],
                ];
                foreach ($tech as $item): ?>
                    <div class="col-md-4">
                        <div class="grid-card h-100">
                            <h5><?php echo htmlspecialchars($item['title']); ?></h5>
                            <p class="text-muted small mb-0"><?php echo htmlspecialchars($item['desc']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php
    renderProcessDiagram([
        ['title' => 'Data ingestion', 'description' => 'Satellite tiles, IoT sensors, farmer updates feed into the AI core.'],
        ['title' => 'Insight generation', 'description' => 'Yield forecasts, residue alerts, soil carbon projections generated weekly.'],
        ['title' => 'Action layer', 'description' => 'Advisory broadcast via WhatsApp + local agronomists.'],
        ['title' => 'Impact measurement', 'description' => 'Dashboards for carbon credits, farmer incomes, and buyer QA.'],
    ], 'Technology stack');
    ?>

    <section class="section-padding bg-light reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <h3>Impact metrics</h3>
                    <p>Placeholder values for hackathon demo. Replace with real numbers:</p>
                    <ul class="text-muted small">
                        <li>Farmers supported: 12,450 (illustrative)</li>
                        <li>Residue-free SKUs delivered: 1.8M (illustrative)</li>
                        <li>CO₂e mitigated: 45,000 tons (illustrative)</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="chart-placeholder"></div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

