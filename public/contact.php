<?php
$pageTitle = 'Contact rupiya.app';
require_once __DIR__ . '/../includes/config.php';

$submitted = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $audience = trim($_POST['audience'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required.';
    }
    if ($message === '') {
        $errors[] = 'Message is required.';
    }

    if (!$errors) {
        // Placeholder: integrate actual email or CRM logic here.
        $submitted = true;
    }
}

include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/navbar.php';
?>

<main>
    <section class="page-hero text-center">
        <div class="container">
            <p class="section-eyebrow">Contact</p>
            <h1>Talk to the rupiya.app team.</h1>
            <p class="lead text-muted">Drop a message to discuss pilots, procurement, investments, or partnerships.</p>
            <div class="mini-metrics mt-4 justify-content-center">
                <div class="mini-pill">Demo ready</div>
                <div class="mini-pill">API friendly</div>
                <div class="mini-pill">Hackathon support</div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white reveal-on-scroll">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="contact-form-card">
                        <?php if ($submitted): ?>
                            <div class="alert alert-success">
                                Thank you, <?php echo htmlspecialchars($name); ?>. Our team will reach out shortly. (Email logic placeholder.)
                            </div>
                        <?php elseif ($errors): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <div><?php echo htmlspecialchars($error); ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <form method="post" id="contactForm" novalidate>
                            <div class="mb-3">
                                <label class="form-label" for="name">Name</label>
                                <input class="form-control" type="text" id="name" name="name" required value="<?php echo htmlspecialchars($name ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input class="form-control" type="email" id="email" name="email" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="phone">Phone (optional)</label>
                                <input class="form-control" type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="audience">I am a</label>
                                <select class="form-select" id="audience" name="audience" required>
                                    <option value="">Select audience</option>
                                    <?php
                                    $options = ['Farmer', 'FPO', 'Buyer', 'Investor'];
                                    foreach ($options as $option):
                                        $selected = ($audience ?? '') === $option ? 'selected' : '';
                                        ?>
                                        <option <?php echo $selected; ?> value="<?php echo $option; ?>"><?php echo $option; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="message">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="4" required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                            </div>
                            <button class="btn btn-primary w-100" type="submit">Submit</button>
                            <p class="text-muted small mt-2 mb-0">*Email sending placeholder. Integrate SMTP or API in production.</p>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="grid-card h-100">
                        <h4>Contact details</h4>
                        <p class="mb-1">Email: <a href="mailto:<?php echo CONTACT_EMAIL; ?>"><?php echo CONTACT_EMAIL; ?></a></p>
                        <p class="mb-1">Phone: <?php echo CONTACT_PHONE; ?></p>
                        <p>Address: <?php echo CONTACT_ADDRESS; ?></p>
                        <hr>
                        <h5>For hackathon juries</h5>
                        <p class="text-muted small">Use this site as a live demo. Deck, documentation, and APIs available upon request.</p>
                        <div class="media-card mt-4">
                            <!-- Unsplash placeholder for office imagery -->
                            <img src="https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=1200&q=60"
                                alt="Rupiya office placeholder" loading="lazy">
                            <div class="media-overlay">
                                <p class="small mb-0">Swap with your office / field photos for authenticity.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

