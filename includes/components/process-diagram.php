<?php
if (!function_exists('renderProcessDiagram')) {
    function renderProcessDiagram(array $steps, string $title = 'How rupiya.app works'): void
    {
        ?>
        <section class="section-padding process-diagram reveal-on-scroll">
            <div class="container">
                <div class="text-center mb-5">
                    <p class="section-eyebrow">Process</p>
                    <h2 class="section-title"><?php echo htmlspecialchars($title); ?></h2>
                </div>
                <div class="row g-4 align-items-center">
                    <?php foreach ($steps as $index => $step): ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="process-step h-100 text-center p-4">
                                <span class="step-number"><?php echo $index + 1; ?></span>
                                <h5 class="mt-3"><?php echo htmlspecialchars($step['title']); ?></h5>
                                <p class="text-muted small mb-0"><?php echo htmlspecialchars($step['description']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}

