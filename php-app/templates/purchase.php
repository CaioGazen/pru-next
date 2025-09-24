<?php
$title = 'Purchase - PRU';
ob_start();
?>

<div class="row">
    <!-- Available Pigeons -->
    <div class="col-md-6">
        <h4 class="mb-3">Available Pigeons</h4>
        
        <?php if (empty($pigeons)): ?>
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">No pigeons available</h5>
                    <p class="card-text">Please check back later or add some pigeons.</p>
                    <a href="/add-pigeon" class="btn btn-primary">Add a Pigeon</a>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach (array_slice($pigeons, 0, 3) as $pigeon): ?>
                    <div class="col-12 mb-3">
                        <div class="card">
                            <div class="row g-0">
                                <div class="col-4">
                                    <img src="<?= htmlspecialchars($pigeon['image_path'] ?: '/assets/images/default-pigeon.jpg') ?>" 
                                         class="img-fluid rounded-start h-100" style="object-fit: cover;" 
                                         alt="<?= htmlspecialchars($pigeon['pigeon_name'] ?: 'pigeon') ?>">
                                </div>
                                <div class="col-8">
                                    <div class="card-body">
                                        <h6 class="card-title"><?= htmlspecialchars($pigeon['pigeon_name'] ?: 'Unknown') ?></h6>
                                        <p class="card-text">
                                            <small class="text-muted">
                                                Price: R$ <?= number_format($pigeon['price'] ?? 0, 2, ',', '.') ?> | 
                                                Name: <?= htmlspecialchars($pigeon['name'] ?: 'Unknown') ?>
                                            </small>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Payment Form -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Método de pagamento</h5>
                <small class="text-muted">Total: R$ <?= number_format(array_sum(array_column($pigeons, 'price')) / count($pigeons ?: [1]), 2, ',', '.') ?></small>
            </div>
            <div class="card-body">
                <?php if (isset($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $field => $error): ?>
                            <div><?= htmlspecialchars($error) ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="/purchase">
                    <!-- Payment Method Selection -->
                    <div class="mb-4">
                        <label class="form-label">Payment Method</label>
                        <div class="row">
                            <div class="col-6">
                                <div class="payment-option <?= ($data['payment_method'] ?? '') === 'card' ? 'active' : '' ?>">
                                    <input type="radio" name="payment_method" value="card" id="card" 
                                           <?= ($data['payment_method'] ?? 'card') === 'card' ? 'checked' : '' ?>>
                                    <label for="card" class="w-100">
                                        <i class="bi bi-credit-card"></i>
                                        <div>Cartão</div>
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="payment-option <?= ($data['payment_method'] ?? '') === 'paypal' ? 'active' : '' ?>">
                                    <input type="radio" name="payment_method" value="paypal" id="paypal"
                                           <?= ($data['payment_method'] ?? '') === 'paypal' ? 'checked' : '' ?>>
                                    <label for="paypal" class="w-100">
                                        <i class="bi bi-paypal"></i>
                                        <div>Paypal</div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Details -->
                    <div id="cardDetails">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   placeholder="Nome Sobrenome" value="<?= htmlspecialchars($data['name'] ?? '') ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="card_number" class="form-label">Número do Cartão</label>
                            <input type="text" class="form-control" id="card_number" name="card_number" 
                                   placeholder="1234 5678 9012 3456" value="<?= htmlspecialchars($data['card_number'] ?? '') ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <label for="expiry_month" class="form-label">Mês</label>
                                <select class="form-select" id="expiry_month" name="expiry_month">
                                    <option value="">Mês</option>
                                    <?php for ($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?= $i ?>" <?= ($data['expiry_month'] ?? '') == $i ? 'selected' : '' ?>>
                                            <?= str_pad($i, 2, '0', STR_PAD_LEFT) ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label for="expiry_year" class="form-label">Ano</label>
                                <select class="form-select" id="expiry_year" name="expiry_year">
                                    <option value="">Ano</option>
                                    <?php for ($i = 0; $i < 10; $i++): ?>
                                        <?php $year = date('Y') + $i; ?>
                                        <option value="<?= $year ?>" <?= ($data['expiry_year'] ?? '') == $year ? 'selected' : '' ?>>
                                            <?= $year ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <label for="cvc" class="form-label">CVC</label>
                            <input type="text" class="form-control" id="cvc" name="cvc" 
                                   placeholder="123" maxlength="4" value="<?= htmlspecialchars($data['cvc'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Complete Purchase</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentOptions = document.querySelectorAll('.payment-option');
    const cardDetails = document.getElementById('cardDetails');
    
    paymentOptions.forEach(option => {
        option.addEventListener('click', function() {
            paymentOptions.forEach(opt => opt.classList.remove('active'));
            this.classList.add('active');
            
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            
            if (radio.value === 'card') {
                cardDetails.style.display = 'block';
            } else {
                cardDetails.style.display = 'none';
            }
        });
    });
});
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
?>