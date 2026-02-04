<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'เข้าสู่ระบบ') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
    <div class="w-full max-w-sm">
        <!-- Header -->
        <div class="text-center mb-6">
            <div class="w-14 h-14 bg-gray-800 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-cube text-white text-2xl"></i>
            </div>
            <h1 class="text-xl font-bold text-gray-800">Backoffice</h1>
        </div>
        
        <!-- Login Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <?php
            $flash = $_SESSION['flash'] ?? null;
            if ($flash):
                unset($_SESSION['flash']);
            ?>
                <div class="mb-4 p-3 rounded-lg text-sm flex items-center gap-2 <?= $flash['type'] === 'error' ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600' ?>">
                    <i class="fa-solid <?= $flash['type'] === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?>"></i>
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>
            
            <form action="<?= BASE_URL ?>login" method="POST">
                <input type="hidden" name="_token" value="<?= htmlspecialchars($_token ?? '') ?>">
                
                <div class="mb-4">
                    <label for="username" class="block text-sm text-gray-600 mb-1.5">Username</label>
                    <input type="text" id="username" name="username" required autofocus
                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-gray-400 focus:bg-white transition">
                </div>
                
                <div class="mb-6">
                    <label for="password" class="block text-sm text-gray-600 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:border-gray-400 focus:bg-white transition">
                </div>
                
                <button type="submit" class="w-full py-2.5 bg-gray-800 hover:bg-gray-900 text-white rounded-lg transition font-medium">
                    เข้าสู่ระบบ
                </button>
            </form>
        </div>
    </div>
</body>
</html>
