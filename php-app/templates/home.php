<?php
$title = 'PRU - Pigeon Marketplace';
ob_start();
?>

<!-- Hero Section -->
<header class="hero">
    <div class="container">
        <div class="hero-text">
            <h1>pru</h1>
            <h4>pru pru</h4>
        </div>
    </div>
</header>

<!-- Main Content -->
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

    <!-- Search Bar -->
    <div class="mb-4">
        <form method="GET" action="/search" class="d-flex">
            <input type="text" name="q" class="form-control me-2" placeholder="Search pigeons..." 
                   value="<?= htmlspecialchars($searchQuery ?? '') ?>">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <!-- Pigeons List -->
    <div class="pigeons-list">
        <?php if (empty($pigeons)): ?>
            <div class="col-12 text-center">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">No pigeons found</h5>
                        <p class="card-text">
                            <?= isset($searchQuery) ? 'No pigeons match your search criteria.' : 'No pigeons available at the moment.' ?>
                        </p>
                        <a href="/add-pigeon" class="btn btn-primary">Add a Pigeon</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($pigeons as $pigeon): ?>
                <div class="pigeon">
                    <img src="<?= htmlspecialchars($pigeon['image_path'] ?: '/assets/images/default-pigeon.jpg') ?>" 
                         alt="<?= htmlspecialchars($pigeon['pigeon_name'] ?: 'pigeon') ?>" 
                         class="pigeon-img">
                    
                    <h5><?= htmlspecialchars($pigeon['pigeon_name'] ?: 'Unknown') ?></h5>
                    
                    <p>
                        <span>
                            Price: R$ <?= number_format($pigeon['price'] ?? 0, 2, ',', '.') ?> | 
                            Name: <?= htmlspecialchars($pigeon['name'] ?: 'Unknown') ?>
                        </span>
                        <a href="/purchase" class="btn btn-sm">
                            <i class="bi bi-cart-plus"></i>
                        </a>
                    </p>
                    
                    <?php if (!empty($pigeon['description'])): ?>
                        <div class="px-3 pb-3">
                            <small class="text-muted">
                                <?= htmlspecialchars(substr($pigeon['description'], 0, 100)) ?>
                                <?= strlen($pigeon['description']) > 100 ? '...' : '' ?>
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php
$content = ob_get_clean();
include 'layout.php';
?>