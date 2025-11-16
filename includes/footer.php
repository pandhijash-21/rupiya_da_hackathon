<?php require_once __DIR__ . '/config.php'; ?>
<footer class="site-footer text-white mt-5 pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold">rupiya.app</h5>
                <p>Building residue-free farming economies with carbon-positive impact
                    and future-ready financial access.</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-uppercase small fw-semibold">Contact</h6>
                <p class="mb-1">Email: <a href="mailto:<?php echo CONTACT_EMAIL; ?>"
                        class="text-white text-decoration-underline"><?php echo CONTACT_EMAIL; ?></a></p>
                <p class="mb-1">Phone: <?php echo CONTACT_PHONE; ?></p>
                <p class="mb-0">Address: <?php echo CONTACT_ADDRESS; ?></p>
            </div>
            <div class="col-md-4">
                <h6 class="text-uppercase small fw-semibold">Quick Navigation</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?php echo asset('index.php'); ?>">Home</a></li>
                    <li><a href="<?php echo asset('impact-technology.php'); ?>">Impact & Technology</a></li>
                    <li><a href="<?php echo asset('contact.php'); ?>">Contact</a></li>
                </ul>
            </div>
        </div>
        <hr class="border-light opacity-25 my-4">
        <div class="d-flex flex-column flex-md-row justify-content-between text-white-50 small">
            <span>&copy; <?php echo date('Y'); ?> rupiya.app. All rights reserved.</span>
            <span>Built for hackathon demos &amp; rapid investor conversations.</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<script src="<?php echo asset('assets/js/main.js'); ?>"></script>
</body>

</html>

