<?php
$title = 'PRU - Pigeon Marketplace';
ob_start();
?>

<main class="page">
    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-container">
            <div class="hero-text">
                <h1>pru</h1>
                <h4>pru pru</h4>
            </div>
        </div>
    </header>

    <!-- Pigeon Container -->
    <section class="pigeon-container">
        <!-- Tags Container -->
        <div class="tags-container">
            <h4>pigeon</h4>
            <div class="tags-list">
                <a href="/?search=black">black</a>
                <a href="/?search=grey">grey</a>
                <a href="/?search=brown">brown</a>
                <a href="/?search=white">white</a>
            </div>
        </div>

        <!-- Pigeons List -->
        <div class="pigeons-list">
            <?php if (empty($pigeons)): ?>
                <div class="pigeon">
                    <div>
                        <h5>No pigeons found</h5>
                        <p>
                            <?= isset($searchQuery) ? 'No pigeons match your search criteria.' : 'No pigeons available at the moment.' ?>
                        </p>
                        <a href="/add-pigeon" class="btn">Add a Pigeon</a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($pigeons as $pigeon): ?>
                    <div class="pigeon border p-4 rounded-sm shadow">
                        <img src="<?= htmlspecialchars($pigeon['image_path'] ?: '/assets/images/default-pigeon.jpg') ?>" 
                             alt="<?= htmlspecialchars($pigeon['pigeon_name'] ?: 'pigeon') ?>" 
                             class="pigeon-img object-scale-down rounded-sm">
                        
                        <h5><?= htmlspecialchars($pigeon['pigeon_name'] ?: 'Unknown') ?></h5>
                        
                        <p class="flex justify-between items-center">
                            <span>
                                Price: R$ <?= number_format($pigeon['price'] ?? 0, 2, ',', '.') ?> | 
                                Name: <?= htmlspecialchars($pigeon['name'] ?: 'Unknown') ?>
                            </span>
                            <a href="/login" class="btn">
                                🛒
                            </a>
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
$content = ob_get_clean();
include 'layout.php';
?>