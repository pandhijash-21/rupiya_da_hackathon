<?php
if (!function_exists('renderTimeline')) {
    function renderTimeline(array $milestones, string $title = 'Roadmap'): void
    {
        ?>
        <section class="section-padding bg-light reveal-on-scroll">
            <div class="container">
                <div class="text-center mb-5">
                    <p class="section-eyebrow">Roadmap</p>
                    <h2 class="section-title"><?php echo htmlspecialchars($title); ?></h2>
                </div>
                <div class="timeline">
                    <?php foreach ($milestones as $milestone): ?>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <p class="timeline-date"><?php echo htmlspecialchars($milestone['time']); ?></p>
                                <h5><?php echo htmlspecialchars($milestone['title']); ?></h5>
                                <p class="text-muted small mb-0"><?php echo htmlspecialchars($milestone['description']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}

