<?php
if (!function_exists('renderHero')) {
    function renderHero(array $options = []): void
    {
        $defaults = [
            'eyebrow' => 'किसान की हर ज़रूरत का डिजिटल साथी',
            'title' => 'Smart farming, carbon credits, and digital wallet in one stack.',
            'description' => 'Residue-free crops, traceable supply chains, climate income, and fintech rails so every farmer, FPO, buyer, and investor sees value in minutes.',
            'primaryCtas' => [
                ['label' => 'I am a Farmer', 'url' => 'farmers.php'],
                ['label' => 'I am an FPO', 'url' => 'fpos.php'],
                ['label' => 'I am a Buyer', 'url' => 'buyers.php'],
                ['label' => 'I am an Investor', 'url' => 'investors.php'],
            ],
            'heroImage' => 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1200&q=60', // Placeholder
        ];

        $config = array_merge($defaults, $options);
        ?>
        <section class="hero py-5 py-lg-6">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <p class="hero-eyebrow text-uppercase small fw-semibold mb-2"><?php echo htmlspecialchars($config['eyebrow']); ?></p>
                        <h1 class="display-5 fw-bold mb-4"><?php echo htmlspecialchars($config['title']); ?></h1>
                        <p class="lead text-muted mb-4"><?php echo htmlspecialchars($config['description']); ?></p>
                        <div class="row g-2">
                            <?php foreach ($config['primaryCtas'] as $cta): ?>
                                <div class="col-6 col-md-3">
                                    <a class="btn btn-outline-primary w-100 hero-cta"
                                        href="<?php echo asset($cta['url']); ?>"><?php echo htmlspecialchars($cta['label']); ?></a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="impact-strip mt-4">
                            <div class="impact-item">
                                <span class="impact-value" data-counter data-target="50000">50,000+</span>
                                <span class="impact-label">Farmers</span>
                            </div>
                            <div class="impact-item">
                                <span class="impact-value" data-counter data-target="500000">5,00,000 ha</span>
                                <span class="impact-label">Regenerative goal</span>
                            </div>
                            <div class="impact-item">
                                <span class="impact-value">₹800</span>
                                <span class="impact-label">Per carbon credit</span>
                            </div>
                        </div>
                        <div class="pill-nav mt-4">
                            <a class="btn btn-sm btn-outline-primary" href="<?php echo asset('residue-farming.php'); ?>">Smart Farming</a>
                            <a class="btn btn-sm btn-outline-primary" href="<?php echo asset('carbon-credits.php'); ?>">Carbon Credit</a>
                            <a class="btn btn-sm btn-outline-primary" href="<?php echo asset('financial-inclusivity.php'); ?>">Digital Wallet</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-visual shadow-lg rounded-4 overflow-hidden">
                            <img src="<?php echo htmlspecialchars($config['heroImage']); ?>" class="img-fluid" data-parallax
                                alt="Farmers adopting residue-free agriculture">
                            <div class="hero-visual-label">
                                <span class="badge text-bg-light">Satellite + AI oversight</span>
                                <p class="small mb-0">Remote sensing + on-ground agronomists deliver traceability for every batch.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}

