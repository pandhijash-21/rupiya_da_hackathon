<?php
$currentPage = basename($_SERVER['PHP_SELF']);

$primaryLinks = [
    'index.php' => 'Home',
    'residue-farming.php' => 'Residue-Free Farming',
    'carbon-credits.php' => 'Carbon Credits',
    'financial-inclusivity.php' => 'Digital Wallet',
    'impact-technology.php' => 'Impact & Technology',
    'about.php' => 'About',
    'contact.php' => 'Contact',
];

$audienceLinks = []; // retained for future audience-specific nav extensions
?>
<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-2">
        <div class="container">
            <div class="d-flex align-items-center">
                <a class="navbar-brand fw-bold text-uppercase tracking-wide me-2" href="<?php echo asset('index.php'); ?>">
                    rupiya<span class="text-primary">.app</span>
                    <small class="d-block text-muted fw-normal">Residue-free · Carbon · Wallet</small>
                </a>
            </div>
            <div class="d-flex align-items-center">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-3 mb-lg-0 align-items-lg-center">
                    <?php foreach ($primaryLinks as $file => $label): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $currentPage === $file ? 'active fw-semibold' : ''; ?>"
                            href="<?php echo asset($file); ?>">
                            <?php echo htmlspecialchars($label); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div class="nav-buttons d-flex flex-column flex-lg-row gap-2 mt-3 mt-lg-0">
                    <a class="btn btn-outline-primary btn-sm" href="https://rupiya.app/" target="_blank"
                        rel="noopener">Download App</a>
                    <a class="btn btn-primary btn-sm" href="<?php echo asset('contact.php'); ?>">Talk to us</a>
                </div>
            </div>
        </div>
    </nav>
</header>

