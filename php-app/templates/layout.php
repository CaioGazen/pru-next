<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'PRU - Pigeon Marketplace' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
    <style>
        /* Home icon style */
        .home-icon {
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <!-- Spacer for fixed navigation -->
    <div class="h-32"></div>
    
    <!-- Fixed Navigation (matching original) -->
    <div class="fixed top-0 start-0 z-50 flex flex-row h-24 w-full bg-slate-400 shadow-2xl">
        <!-- Logo section -->
        <div class="basis-1/12">
            <a href="/">
                <img src="/assets/images/logo.png" alt="PRU" class="object-contain object-left h-full">
            </a>
        </div>
        
        <!-- Navigation links -->
        <div class="basis-10/12 flex px-10 justify-start items-center space-x-8">
            <a href="/" class="p-4 align-middle w-auto h-auto shadow-2xl rounded-3xl bg-slate-300 hover:bg-black hover:text-white hover:rounded-sm transition-all duration-300 ease-linear">
                <span class="home-icon">🏠</span>
            </a>
            <a href="/purchase" class="px-4 py-2 align-middle w-auto h-auto shadow-2xl rounded-3xl bg-slate-300 hover:bg-black hover:text-white hover:rounded-sm transition-all duration-300 ease-linear">
                Finalizar Compra
            </a>
            <a href="/add-pigeon" class="px-4 py-2 align-middle w-auto h-auto shadow-2xl rounded-3xl bg-slate-300 hover:bg-black hover:text-white hover:rounded-sm transition-all duration-300 ease-linear">
                Adicionar Pombo
            </a>
        </div>
        
        <!-- User section -->
        <div class="basis-1/12 flex justify-center my-auto mx-auto">
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['logged_in']): ?>
                <div class="flex space-x-2">
                    <span class="px-4 py-2 text-sm">Olá, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                    <a href="/logout" class="px-4 py-2 align-middle w-auto h-auto shadow-2xl rounded-3xl bg-slate-300 hover:bg-black hover:text-white hover:rounded-sm transition-all duration-300 ease-linear">
                        Sair
                    </a>
                </div>
            <?php else: ?>
                <a href="/login" class="px-4 py-2 align-middle w-auto h-auto shadow-2xl rounded-3xl bg-slate-300 hover:bg-black hover:text-white hover:rounded-sm transition-all duration-300 ease-linear">
                    Fazer login
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Main Content -->
    <?php if (isset($_GET['success'])): ?>
        <div class="mx-auto max-w-7xl px-4 mb-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="mx-auto max-w-7xl px-4 mb-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        </div>
    <?php endif; ?>

    <?= $content ?? '' ?>
</body>
</html>