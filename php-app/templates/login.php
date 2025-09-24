<?php
$title = 'Login - PRU';
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <!-- Tab Navigation -->
                <ul class="nav nav-tabs mb-4" id="authTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?= ($tab ?? 'login') === 'login' ? 'active' : '' ?>" 
                                id="login-tab" data-bs-toggle="tab" data-bs-target="#login" 
                                type="button" role="tab">
                            Login
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?= ($tab ?? '') === 'register' ? 'active' : '' ?>" 
                                id="register-tab" data-bs-toggle="tab" data-bs-target="#register" 
                                type="button" role="tab">
                            Criar conta
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="authTabsContent">
                    <!-- Login Tab -->
                    <div class="tab-pane fade <?= ($tab ?? 'login') === 'login' ? 'show active' : '' ?>" 
                         id="login" role="tabpanel">
                        <h4 class="card-title mb-3">Login</h4>
                        
                        <?php if (isset($errors) && ($tab ?? 'login') === 'login'): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <div><?= htmlspecialchars($error) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="/login">
                            <div class="mb-3">
                                <label for="loginName" class="form-label">Nome</label>
                                <input type="text" class="form-control" id="loginName" name="name" 
                                       value="<?= htmlspecialchars($data['name'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="loginPassword" class="form-label">Senha</label>
                                <input type="password" class="form-control" id="loginPassword" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Confirmar</button>
                        </form>
                    </div>

                    <!-- Register Tab -->
                    <div class="tab-pane fade <?= ($tab ?? '') === 'register' ? 'show active' : '' ?>" 
                         id="register" role="tabpanel">
                        <h4 class="card-title mb-3">Criar conta</h4>
                        
                        <?php if (isset($errors) && ($tab ?? '') === 'register'): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <div><?= htmlspecialchars($error) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="/register">
                            <div class="mb-3">
                                <label for="registerName" class="form-label">Nome</label>
                                <input type="text" class="form-control" id="registerName" name="name" 
                                       value="<?= htmlspecialchars($data['name'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="registerPassword" class="form-label">Senha</label>
                                <input type="password" class="form-control" id="registerPassword" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirmPassword" class="form-label">Confirmar senha</label>
                                <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Confirmar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>