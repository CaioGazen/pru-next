<?php
$title = 'Add Pigeon - PRU';
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h2 class="card-title mb-4">Add a New Pigeon</h2>
                
                <?php if (isset($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $field => $error): ?>
                            <div><?= htmlspecialchars($error) ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="/add-pigeon">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="pigeon_name" class="form-label">Pigeon Name *</label>
                                <input type="text" class="form-control" id="pigeon_name" name="pigeon_name" 
                                       value="<?= htmlspecialchars($data['pigeon_name'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Owner Name *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= htmlspecialchars($data['name'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price" class="form-label">Price (R$) *</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" 
                                       value="<?= htmlspecialchars($data['price'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image_path" class="form-label">Image URL</label>
                                <input type="url" class="form-control" id="image_path" name="image_path" 
                                       value="<?= htmlspecialchars($data['image_path'] ?? '') ?>" 
                                       placeholder="https://example.com/pigeon.jpg">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" 
                                  placeholder="Tell us about this pigeon..."><?= htmlspecialchars($data['description'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Add Pigeon</button>
                    </div>
                    
                    <div class="mt-3 text-center">
                        <a href="/" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>