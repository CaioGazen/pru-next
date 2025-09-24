<?php
$title = 'Login - PRU';
ob_start();
?>

<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <!-- Tab Navigation -->
            <div class="mb-4">
                <nav class="flex space-x-4">
                    <button class="tab-btn <?= ($tab ?? 'login') === 'login' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500' ?> py-2 px-4 font-medium" 
                            onclick="showTab('login')">
                        Login
                    </button>
                    <button class="tab-btn <?= ($tab ?? '') === 'register' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500' ?> py-2 px-4 font-medium" 
                            onclick="showTab('register')">
                        Criar conta
                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <!-- Login Tab -->
            <div id="login-tab" class="tab-content <?= ($tab ?? 'login') === 'login' ? 'block' : 'hidden' ?>">
                <h2 class="text-2xl font-bold mb-4">Login</h2>
                
                <?php if (isset($errors) && ($tab ?? 'login') === 'login'): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php foreach ($errors as $error): ?>
                            <div><?= htmlspecialchars($error) ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="/login" class="space-y-4">
                    <div>
                        <label for="loginName" class="block text-sm font-medium text-gray-700">Nome</label>
                        <input type="text" id="loginName" name="name" 
                               value="<?= htmlspecialchars($data['name'] ?? '') ?>" 
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                               required>
                    </div>
                    <div>
                        <label for="loginPassword" class="block text-sm font-medium text-gray-700">Senha</label>
                        <input type="password" id="loginPassword" name="password" 
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                               required>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Confirmar
                    </button>
                </form>
            </div>

            <!-- Register Tab -->
            <div id="register-tab" class="tab-content <?= ($tab ?? '') === 'register' ? 'block' : 'hidden' ?>">
                <h2 class="text-2xl font-bold mb-4">Criar conta</h2>
                
                <?php if (isset($errors) && ($tab ?? '') === 'register'): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php foreach ($errors as $error): ?>
                            <div><?= htmlspecialchars($error) ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="/register" class="space-y-4">
                    <div>
                        <label for="registerName" class="block text-sm font-medium text-gray-700">Nome</label>
                        <input type="text" id="registerName" name="name" 
                               value="<?= htmlspecialchars($data['name'] ?? '') ?>" 
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                               required>
                    </div>
                    <div>
                        <label for="registerPassword" class="block text-sm font-medium text-gray-700">Senha</label>
                        <input type="password" id="registerPassword" name="password" 
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                               required>
                    </div>
                    <div>
                        <label for="confirmPassword" class="block text-sm font-medium text-gray-700">Confirmar senha</label>
                        <input type="password" id="confirmPassword" name="confirm_password" 
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                               required>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Confirmar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
        btn.classList.add('text-gray-500');
    });
    
    // Show selected tab
    document.getElementById(tabName + '-tab').classList.remove('hidden');
    event.target.classList.remove('text-gray-500');
    event.target.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
}
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
?>