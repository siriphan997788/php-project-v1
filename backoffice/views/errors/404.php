<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - ไม่พบหน้าที่ต้องการ</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome 6 Free -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
    <div class="text-center">
        <div class="text-9xl font-bold text-gray-200">404</div>
        <div class="text-6xl text-gray-400 mt-4 mb-6">
            <i class="fa-regular fa-face-frown"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-700 mb-2">ไม่พบหน้าที่ต้องการ</h2>
        <p class="text-gray-500 mb-8">หน้าที่คุณกำลังมองหาอาจถูกลบหรือไม่มีอยู่</p>
        <a href="<?= BASE_URL ?>" 
           class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
            <i class="fa-solid fa-house mr-2"></i>กลับหน้าแรก
        </a>
    </div>
</body>
</html>
