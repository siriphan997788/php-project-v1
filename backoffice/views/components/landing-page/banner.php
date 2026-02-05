<?php
// เตรียมข้อมูล (ใช้ ?? เพื่อกัน Error กรณี Database ว่าง)
$sRow = $data['banners']['main_slider'] ?? [];
$slider = [
    'title'    => $sRow['title'] ?? '',
    'btn_text' => $sRow['btn_text'] ?? '',
    'btn_url'  => $sRow['btn_url'] ?? '',
    'images'   => $sRow['images'] ?? []
];

$tRow = $data['banners']['side_top'] ?? [];
$sideTop = [
    'btn_text' => $tRow['btn_text'] ?? '',
    'btn_url'  => $tRow['btn_url'] ?? '',
    'image'    => ($tRow['images'][0] ?? '') // รูปแรกของ array
];

$bRow = $data['banners']['side_bottom'] ?? [];
$sideBottom = [
    'btn_text' => $bRow['btn_text'] ?? '',
    'btn_url'  => $bRow['btn_url'] ?? '',
    'image'    => ($bRow['images'][0] ?? '')
];

$imgBaseUrl = BASE_URL . 'uploads/banners/';
?>

<form action="<?= BASE_URL ?>components/update?section=banner" method="POST" enctype="multipart/form-data" class="space-y-6">
    
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">จัดการ Banner Section</h2>
            <p class="text-sm text-gray-500">แก้ไขรูปภาพและข้อความในส่วนหัวของเว็บไซต์</p>
        </div>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-save"></i> บันทึก
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="font-semibold text-gray-700">Main Slider</h3>
                    <span class="text-xs text-blue-600 bg-blue-50 px-2 py-1 rounded">Multiple Images</span>
                </div>
                
                <div class="p-6 space-y-6">
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <h4 class="text-sm font-bold text-gray-500 mb-3">Static Overlay</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">หัวข้อ (Title)</label>
                                <input type="text" name="slider_title" value="<?= htmlspecialchars($slider['title']) ?>" class="w-full border-gray-300 rounded-md shadow-sm border px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">ข้อความปุ่ม</label>
                                <input type="text" name="slider_btn_text" value="<?= htmlspecialchars($slider['btn_text']) ?>" class="w-full border-gray-300 rounded-md shadow-sm border px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">ลิงก์ (URL)</label>
                                <input type="text" name="slider_btn_url" value="<?= htmlspecialchars($slider['btn_url']) ?>" class="w-full border-gray-300 rounded-md shadow-sm border px-3 py-2">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">รูปภาพ (สไลด์)</label>
                        <div class="flex gap-2 overflow-x-auto pb-2 mb-2">
                            <?php if(!empty($slider['images'])): ?>
                                <?php foreach ($slider['images'] as $img): ?>
                                    <div class="relative flex-shrink-0 w-24 h-16 group">
                                        <img src="<?= $imgBaseUrl . $img ?>" class="w-full h-full object-cover rounded border border-gray-200" onerror="this.src='https://via.placeholder.com/150?text=No+Img'">
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-sm text-gray-400">ยังไม่มีรูปภาพ</div>
                            <?php endif; ?>
                            
                            <label class="w-24 h-16 flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded cursor-pointer hover:bg-gray-50">
                                <i class="fa-solid fa-plus text-gray-400"></i>
                                <span class="text-[10px] text-gray-500">เพิ่มรูป</span>
                                <input type="file" name="slider_images[]" multiple class="hidden" accept="image/*">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 relative overflow-hidden group">
                <div class="absolute top-0 right-0 bg-yellow-400 text-xs font-bold px-2 py-1 rounded-bl z-10">ขวาบน</div>
                <div class="h-32 bg-gray-100 w-full relative">
                    <img id="preview_top" src="<?= $sideTop['image'] ? $imgBaseUrl . $sideTop['image'] : 'https://via.placeholder.com/300x150?text=No+Image' ?>" class="w-full h-full object-cover">
                    <label class="absolute inset-0 bg-black/50 flex flex-col items-center justify-center text-white opacity-0 group-hover:opacity-100 transition cursor-pointer">
                        <i class="fa-solid fa-camera"></i>
                        <input type="file" name="top_image" class="hidden" onchange="previewImage(this, 'preview_top')">
                    </label>
                </div>
                <div class="p-4 space-y-3">
                    <input type="text" name="top_btn_text" value="<?= htmlspecialchars($sideTop['btn_text']) ?>" placeholder="ข้อความปุ่ม" class="w-full border-gray-300 rounded-md border px-2 py-1 text-sm">
                    <input type="text" name="top_btn_url" value="<?= htmlspecialchars($sideTop['btn_url']) ?>" placeholder="ลิงก์ URL" class="w-full border-gray-300 rounded-md border px-2 py-1 text-sm text-gray-500">
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 relative overflow-hidden group">
                <div class="absolute top-0 right-0 bg-orange-400 text-xs font-bold px-2 py-1 rounded-bl z-10">ขวาล่าง</div>
                <div class="h-32 bg-gray-100 w-full relative">
                    <img id="preview_bottom" src="<?= $sideBottom['image'] ? $imgBaseUrl . $sideBottom['image'] : 'https://via.placeholder.com/300x150?text=No+Image' ?>" class="w-full h-full object-cover">
                    <label class="absolute inset-0 bg-black/50 flex flex-col items-center justify-center text-white opacity-0 group-hover:opacity-100 transition cursor-pointer">
                        <i class="fa-solid fa-camera"></i>
                        <input type="file" name="bottom_image" class="hidden" onchange="previewImage(this, 'preview_bottom')">
                    </label>
                </div>
                <div class="p-4 space-y-3">
                    <input type="text" name="bottom_btn_text" value="<?= htmlspecialchars($sideBottom['btn_text']) ?>" placeholder="ข้อความปุ่ม" class="w-full border-gray-300 rounded-md border px-2 py-1 text-sm">
                    <input type="text" name="bottom_btn_url" value="<?= htmlspecialchars($sideBottom['btn_url']) ?>" placeholder="ลิงก์ URL" class="w-full border-gray-300 rounded-md border px-2 py-1 text-sm text-gray-500">
                </div>
            </div>

        </div>
    </div>
</form>

<script>
    function previewImage(input, imgId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) { document.getElementById(imgId).src = e.target.result; }
            reader.readAsDataURL(input.files[0]);
        }
    }