<?php
$pageTitle = 'Investors & Carbon Credit Buyers | rupiya.app';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/components/timeline.php';
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="section-eyebrow">Investors & carbon buyers</p>
            <h1>Scale climate impact with rupiya.</h1>
            <p class="lead text-muted">Residue-free farming + carbon credits + future financial infrastructure for rural India.</p>
            <div class="mini-metrics mt-4">
                <div class="mini-pill">Impact dashboards</div>
                <div class="mini-pill">Carbon MRV</div>
                <div class="mini-pill">Fintech rails</div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white reveal-on-scroll">
        <div class="container">
            <div class="row g-4">
                <?php
                $impact = [
                    ['label' => 'Farmers (pipeline)', 'value' => '50,000+', 'desc' => 'Digitally mapped with KYC-ready data.'],
                    ['label' => 'Hectares targeted', 'value' => '5,00,000', 'desc' => 'Regenerative, residue-free farming.'],
                    ['label' => 'Projected credits', 'value' => '1.2M / yr', 'desc' => 'Placeholder forecast—update post MRV.'],
                    ['label' => 'MRR growth', 'value' => '18% QoQ', 'desc' => 'Illustrative growth placeholder for deck.'],
                ];
                foreach ($impact as $item): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card text-center h-100">
                            <p class="stat-value"><?php echo htmlspecialchars($item['value']); ?></p>
                            <p class="mb-1 text-muted small"><?php echo htmlspecialchars($item['label']); ?></p>
                            <p class="text-muted small mb-0"><?php echo htmlspecialchars($item['desc']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
    <section class="section-padding bg-light reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="media-card">
                        <!-- Unsplash placeholder for investor meetings -->
                        <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=60"
                            alt="Investor presentation" loading="lazy">
                        <div class="media-overlay">
                            <p class="small mb-0">Use this space to drop in real boardroom photos.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-eyebrow">Show, don’t tell</p>
                    <h3>Interactive impact rooms</h3>
                    <p class="text-muted">Link this visual with a live Notion / Airtable / Superset dashboard showing hectares, payouts, and carbon issuance.</p>
                </div>
            </div>
        </div>
    </section>

        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <h3>Growth trajectory</h3>
                    <p>Residue-free inputs + carbon credits + embedded finance create multiple revenue streams. Chart shown below is a static placeholder for hackathon demos—replace with actual metrics when ready.</p>
                </div>
                <div class="col-lg-6">
                    <div class="chart-placeholder"></div>
                </div>
            </div>
        </div>
    </section>

    <?php
    renderTimeline([
        ['time' => '2024', 'title' => 'Residue-free scale up', 'description' => 'Launch of 200 clusters, 1,000+ FPO members.'],
        ['time' => '2025', 'title' => 'Carbon verification', 'description' => 'Carboneg certification and marketplace integration.'],
        ['time' => '2026', 'title' => 'Financial inclusivity', 'description' => 'Rural fintech stack with credit + insurance.'],
        ['time' => '2027', 'title' => 'Global expansion', 'description' => 'Partnering with African & Southeast Asian farmer networks.'],
    ], 'Milestones & scale');
    ?>

    <section class="section-padding bg-light reveal-on-scroll">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="grid-card h-100">
                        <h4>Collaborations & MoUs</h4>
                        <p class="text-muted small">Placeholder section to insert MoU logos (ITC, Mother Dairy, etc.). Keep this structure and add actual partner logos later.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="grid-card h-100">
                        <h4>Farmer feedback</h4>
                        <blockquote class="blockquote">
                            “Weekly advisory + residue-free inputs helped us secure higher prices from buyers while protecting soil health.” — Placeholder farmer quote.
                        </blockquote>
                        <p class="text-muted small mb-0">Replace with verified testimonials during pilot storytelling.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <div class="cta-highlight text-center">
                <h4>Download investor materials</h4>
                <p class="mb-4">Deck, carbon MRV methodology, and financial model available on request.</p>
                <a href="<?php echo asset('contact.php'); ?>" class="btn btn-light text-dark">Request access</a>
            </div>
        </div>
    </section>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

