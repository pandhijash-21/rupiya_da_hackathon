<?php
$pageTitle = 'About rupiya.app';
require_once __DIR__ . '/../includes/config.php';
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <section class="page-hero text-center">
        <div class="container">
            <p class="section-eyebrow">About us</p>
            <h1>Farmer-first, climate-positive.</h1>
            <p class="lead text-muted">Rupiya.app is a tech-first agritech company powering residue-free farming, carbon credits, and rural financial inclusion.</p>
            <div class="mini-metrics mt-4 justify-content-center">
                <div class="mini-pill">Farmer-first</div>
                <div class="mini-pill">Climate focus</div>
                <div class="mini-pill">Fintech stack</div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white reveal-on-scroll">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="grid-card h-100">
                        <h5>Mission</h5>
                        <p class="text-muted small mb-0">Equip every farmer with regenerative protocols, digital traceability, and climate income streams.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="grid-card h-100">
                        <h5>Vision</h5>
                        <p class="text-muted small mb-0">Make climate-smart agriculture the default supply chain for India and emerging markets.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="grid-card h-100">
                        <h5>Values</h5>
                        <ul class="text-muted small mb-0">
                            <li>Farmer-first outcomes</li>
                            <li>Transparent data sharing</li>
                            <li>Climate accountability</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="media-card">
                        <!-- Unsplash placeholder for team collaboration -->
                        <img src="https://images.unsplash.com/photo-1529333166437-7750a6dd5a70?auto=format&fit=crop&w=1200&q=60"
                            alt="Rupiya team collaboration" loading="lazy">
                        <div class="media-overlay">
                            <p class="small mb-0">Slot in actual team photos for authenticity.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-eyebrow">Culture</p>
                    <h3>People, planet, product</h3>
                    <p class="text-muted">Use this section to highlight leadership quotes, hackathon wins, or milestones. Animations will automatically trigger as visitors scroll.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding reveal-on-scroll">
        <div class="container">
            <h3 class="mb-4">Our story</h3>
            <p class="text-muted">We began as an agronomy advisory for farmer groups seeking better price realization. Over time, we integrated satellite analytics, AI-driven insights, and a strong network of institutional buyers—unlocking residue-free compliance and premium pricing. Carbon credit programs became the next frontier, and soon financial inclusivity was a natural extension.</p>
        </div>
    </section>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

