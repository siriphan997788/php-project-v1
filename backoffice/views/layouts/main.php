<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Backoffice') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php if (isset($styles)): ?><?= $styles ?><?php endif; ?>
</head>
<body class="bg-gray-100">
    <?php 
    $currentUrl = $_GET['url'] ?? '';
    $userName = $_SESSION['user']['full_name'] ?? $_SESSION['user']['username'] ?? 'Guest';
    $uiMenus = [
        'Landing Page' => [
            'icon' => 'fa-layer-group',
            'items' => [
                'banner' => 'Banner Section',
                'features' => 'Features Section',
                'footer' => 'Footer Section',
            ]
        ],
        'Product Page' => [
            'icon' => 'fa-box-open',
            'items' => [
                'grid' => 'Product Grid',
                'detail' => 'Product Detail',
            ]
        ],
    ];
    ?>
    
    <div class="min-h-screen lg:flex">
        <!-- Mobile Header -->
        <header class="lg:hidden bg-gray-800 text-white px-4 h-14 flex items-center justify-between fixed top-0 left-0 right-0 z-50">
            <span class="font-bold text-sm"><i class="fa-solid fa-cube mr-2"></i>Backoffice</span>
            <button onclick="toggleSidebar()" class="w-10 h-10 flex items-center justify-center">
                <i class="fa-solid fa-bars"></i>
            </button>
        </header>

        <!-- Overlay -->
        <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:sticky top-0 left-0 h-screen w-56 bg-gray-800 z-50 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform">
            <!-- Logo -->
            <div class="text-white px-4 h-14 flex items-center justify-between shrink-0">
                <span class="font-bold text-sm"><i class="fa-solid fa-cube mr-2"></i>Backoffice</span>
                <button onclick="toggleSidebar()" class="lg:hidden w-8 h-8 flex items-center justify-center text-gray-400 hover:text-white">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <!-- User Info -->
            <div class="px-4 py-3 border-t border-b border-gray-700">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($userName) ?>&background=4f46e5&color=fff&size=40" 
                             alt="Avatar" class="w-10 h-10 rounded-full">
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-gray-800 rounded-full"></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-white text-sm font-medium truncate"><?= htmlspecialchars($userName) ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Menu (Scrollable) -->
            <nav class="flex-1 overflow-y-auto py-2">
                <a href="<?= BASE_URL ?>" class="flex items-center px-4 py-2.5 text-sm text-gray-400 hover:text-white hover:bg-gray-700 <?= $currentUrl === '' ? 'bg-gray-700 text-white' : '' ?>">
                    <i class="fa-solid fa-house w-5 mr-3"></i>หน้าแรก
                </a>
                <a href="<?= BASE_URL ?>dashboard" class="flex items-center px-4 py-2.5 text-sm text-gray-400 hover:text-white hover:bg-gray-700 <?= $currentUrl === 'dashboard' ? 'bg-gray-700 text-white' : '' ?>">
                    <i class="fa-solid fa-gauge-high w-5 mr-3"></i>Dashboard
                </a>
                <a href="<?= BASE_URL ?>products" class="flex items-center px-4 py-2.5 text-sm text-gray-400 hover:text-white hover:bg-gray-700 <?= strpos($currentUrl, 'products') === 0 ? 'bg-gray-700 text-white' : '' ?>">
                    <i class="fa-solid fa-box w-5 mr-3"></i>สินค้า
                </a>
                <a href="<?= BASE_URL ?>example" class="flex items-center px-4 py-2.5 text-sm text-gray-400 hover:text-white hover:bg-gray-700 <?= $currentUrl === 'example' ? 'bg-gray-700 text-white' : '' ?>">
                    <i class="fa-solid fa-file w-5 mr-3"></i>ตัวอย่างหน้าเปล่า
                </a>
                <!-- <a href="<?= BASE_URL ?>components" class="flex items-center px-4 py-2.5 text-sm text-gray-400 hover:text-white hover:bg-gray-700 <?= $currentUrl === 'components' ? 'bg-gray-700 text-white' : '' ?>">
                    <i class="fa-solid fa-palette w-5 mr-3"></i>UI Components
                </a> -->
                <div class="px-4 mt-4 mb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    UI Components
                </div>

                <?php foreach ($uiMenus as $pageName => $menuData): ?>
                    <?php 
                        $isActiveGroup = isset($_GET['page']) && $_GET['page'] === $pageName; 
                    ?>
                    
                    <details class="group" <?= $isActiveGroup ? 'open' : '' ?>>
                        <summary class="flex items-center justify-between px-4 py-2.5 text-sm text-gray-400 hover:text-white hover:bg-gray-700 cursor-pointer list-none select-none">
                            <div class="flex items-center">
                                <i class="fa-solid <?= $menuData['icon'] ?> w-5 mr-3"></i>
                                <?= $pageName ?>
                            </div>
                            <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200 group-open:rotate-180"></i>
                        </summary>
                        
                        <div class="bg-gray-900/50 pb-1">
                            <?php foreach ($menuData['items'] as $key => $label): ?>
                                <?php 
                                    // สร้าง URL: /components?page=PageName&section=key
                                    $linkUrl = BASE_URL . 'components?page=' . urlencode($pageName) . '&section=' . $key;
                                    $isActiveItem = $isActiveGroup && (isset($_GET['section']) && $_GET['section'] === $key);
                                ?>
                                <a href="<?= $linkUrl ?>" 
                                   class="flex items-center pl-12 pr-4 py-2 text-sm text-gray-400 hover:text-white hover:bg-gray-700 <?= $isActiveItem ? 'text-white bg-gray-700' : '' ?>">
                                    <i class="fa-solid fa-circle text-[6px] mr-3 opacity-50"></i>
                                    <?= $label ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </details>
                <?php endforeach; ?>
            </nav>
            
            <!-- Logout -->
            <div class="border-t border-gray-700 shrink-0">
                <a href="<?= BASE_URL ?>logout" class="flex items-center px-4 py-3 text-sm text-gray-400 hover:text-red-400 hover:bg-gray-700">
                    <i class="fa-solid fa-right-from-bracket w-5 mr-3"></i>ออกจากระบบ
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="flex-1 min-h-screen p-4 lg:p-6 pt-20 lg:pt-6">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-xl font-bold text-gray-800"><?= htmlspecialchars($title ?? 'Backoffice') ?></h1>
            </div>
            
            <!-- Flash Messages -->
            <?php if ($flash = $_SESSION['flash'] ?? null): unset($_SESSION['flash']); ?>
                <div class="mb-6 p-4 rounded-xl text-sm flex items-center gap-2 <?= $flash['type'] === 'error' ? 'bg-red-50 text-red-600 border border-red-100' : 'bg-green-50 text-green-600 border border-green-100' ?>">
                    <i class="fa-solid <?= $flash['type'] === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?>"></i>
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>
            
            <!-- Page Content -->
            <?= $content ?>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('overlay').classList.toggle('hidden');
        }
    </script>
    <?php if (isset($scripts)): ?><?= $scripts ?><?php endif; ?>
</body>
</html>
