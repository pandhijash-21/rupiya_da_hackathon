<?php
$pageTitle = 'Financial Inclusivity Roadmap | rupiya.app';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/components/timeline.php';
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <section class="page-hero text-center">
        <div class="container">
            <p class="section-eyebrow">Future roadmap</p>
            <h1>Digital wallet for rural services.</h1>
            <p class="lead text-muted">A unified platform that lets farmers, FPOs, and agri micro-entrepreneurs access bill payments, insurance, credit, travel bookings, and digital gold—all contextualized to their agronomy cycles.</p>
            <div class="mini-metrics mt-4 justify-content-center">
                <div class="mini-pill">Recharge + cashback</div>
                <div class="mini-pill">Travel + bookings</div>
                <div class="mini-pill">Gold & loans</div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white reveal-on-scroll">
        <div class="container">
            <div class="row g-4">
    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="media-card">
                        <!-- Unsplash placeholder for fintech kiosks -->
                        <img src="https://images.unsplash.com/photo-1514477917009-389c76a86b68?auto=format&fit=crop&w=1200&q=60"
                            alt="Village entrepreneur using a digital device" loading="lazy">
                        <div class="media-overlay">
                            <p class="small mb-0">Village entrepreneurs become financial service operators.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-eyebrow">Experience mockups</p>
                    <h3>Interactive kiosks meet mobile-first UX</h3>
                    <p class="text-muted">Borrow the storytelling in hackathon demos: show kiosk photos, UI mockups, and vernacular tooltips explaining each financial product.</p>
                    <ul class="text-muted small">
                        <li>Dual-language UI (English + local language placeholders)</li>
                        <li>Illustrations for each financial service</li>
                        <li>Animations showing onboarding flows</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

                <?php
                $services = [
                    ['title' => 'Recharge & bill payments', 'desc' => 'Utility, mobile, and DTH payments integrated into village entrepreneur kiosks.', 'status' => 'Live pilots'],
                    ['title' => 'Digital gold savings', 'desc' => 'Micro-savings linked to harvest cycles with 24k digital gold ledger.', 'status' => 'Coming soon'],
                    ['title' => 'Travel bookings', 'desc' => 'Bus/train bookings for seasonal migration and market visits.', 'status' => 'Coming soon'],
                    ['title' => 'Insurance hub', 'desc' => 'Crop, health, and livestock insurance comparisons + instant policy issuance.', 'status' => 'Beta'],
                    ['title' => 'Credit marketplace', 'desc' => 'Embedded scoring from agronomy data to unlock low-interest working capital.', 'status' => 'Design phase'],
                    ['title' => 'Farmer-centric services', 'desc' => 'Document locker, subsidy tracking, and WhatsApp notifications.', 'status' => 'Roadmap'],
                ];
                foreach ($services as $service): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="grid-card h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5><?php echo htmlspecialchars($service['title']); ?></h5>
                                <span class="badge badge-coming"><?php echo htmlspecialchars($service['status']); ?></span>
                            </div>
                            <p class="text-muted small mb-0"><?php echo htmlspecialchars($service['desc']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php
    renderTimeline([
        ['time' => 'Q1 2025', 'title' => 'Payments layer', 'description' => 'Recharge + bill payments rolled out to 100 kiosks.'],
        ['time' => 'Q2 2025', 'title' => 'Insurance beta', 'description' => 'Crop + health insurance APIs integrated for season launch.'],
        ['time' => 'Q4 2025', 'title' => 'Credit marketplace', 'description' => 'Scorecards from residue-free compliance to enable collateral-lite loans.'],
        ['time' => '2026+', 'title' => 'Full rural fintech suite', 'description' => 'Travel bookings, digital gold, and savings pods go national.'],
    ], 'Vision roadmap');
    ?>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <h3>Why this matters</h3>
                    <ul class="text-muted small">
                        <li>Residue-free compliance already captures verified farmer data—perfect foundation for credit underwriting.</li>
                        <li>Carbon credit payouts can be invested immediately into insurance and inputs via the same platform.</li>
                        <li>FPO-led kiosks become rural fintech hubs, reducing friction for villagers.</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="cta-highlight text-start text-md-center">
                        <p class="mb-1 text-uppercase small">Coming soon</p>
                        <h4>Unified farmer wallet</h4>
                        <p class="mb-3">One ledger for input spends, carbon income, insurance premiums, and savings. (Placeholder feature, awaiting API integration.)</p>
                        <a href="<?php echo asset('contact.php'); ?>" class="btn btn-light text-dark">Partner with us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

