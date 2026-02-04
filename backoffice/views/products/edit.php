<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-200">
            <h2 class="font-semibold text-gray-800">แก้ไขสินค้า</h2>
        </div>
        <form id="productForm" action="<?= BASE_URL ?>products/<?= $product['id'] ?>/update" method="POST" enctype="multipart/form-data" class="p-4 space-y-4">
            <input type="hidden" name="_token" value="<?= htmlspecialchars($_token ?? '') ?>">
            
            <div>
                <label class="block text-sm text-gray-600 mb-1">ชื่อสินค้า <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
            </div>
            
            <div>
                <label class="block text-sm text-gray-600 mb-1">รายละเอียด</label>
                <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>
            
            <div>
                <label class="block text-sm text-gray-600 mb-1">ราคา <span class="text-red-500">*</span></label>
                <input type="number" name="price" step="0.01" min="0" value="<?= $product['price'] ?>" required class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
            </div>
            
            <div>
                <label class="block text-sm text-gray-600 mb-1">รูปสินค้า</label>
                <?php if (!empty($product['image'])): ?>
                    <div class="mb-2">
                        <img src="<?= $uploadUrl . $product['image'] ?>" alt="" class="w-32 h-32 object-cover rounded border">
                        <p class="text-xs text-gray-400 mt-1">รูปปัจจุบัน</p>
                    </div>
                <?php endif; ?>
                <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" id="imageInput" class="w-full px-3 py-2 border border-gray-300 rounded text-sm focus:outline-none focus:border-gray-500">
                <p class="text-xs text-gray-400 mt-1">เลือกไฟล์ใหม่เพื่อเปลี่ยนรูป (สูงสุด <?= round(($maxFileSize ?? 2097152) / 1048576, 1) ?> MB)</p>
                <div id="imagePreview" class="mt-2 hidden">
                    <img src="" alt="Preview" class="w-32 h-32 object-cover rounded border">
                </div>
                <p id="fileSizeError" class="text-red-500 text-xs mt-1 hidden"></p>
            </div>
            
            <div class="flex gap-2 pt-2">
                <button type="submit" id="submitBtn" class="px-4 py-2 bg-gray-900 hover:bg-black text-white text-sm rounded-lg transition disabled:bg-gray-400 disabled:cursor-not-allowed">
                    <i class="fa-solid fa-check mr-1"></i>บันทึก
                </button>
                <a href="<?= BASE_URL ?>products" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm rounded-lg transition">
                    ยกเลิก
                </a>
            </div>
        </form>
    </div>
</div>

<?php 
$maxSize = $maxFileSize ?? 2097152;
$this->data['scripts'] = <<<HTML
<script>
const maxFileSize = {$maxSize};
let fileValid = true;

const imageInput = document.getElementById('imageInput');
const preview = document.getElementById('imagePreview');
const previewImg = preview.querySelector('img');
const errorEl = document.getElementById('fileSizeError');
const submitBtn = document.getElementById('submitBtn');
const form = document.getElementById('productForm');

// ตรวจสอบไฟล์เมื่อเลือก
imageInput.addEventListener('change', function() {
    const file = this.files[0];
    
    // Reset
    errorEl.classList.add('hidden');
    preview.classList.add('hidden');
    fileValid = true;
    submitBtn.disabled = false;
    
    if (!file) return;
    
    // ตรวจสอบขนาด
    if (file.size > maxFileSize) {
        const maxMB = (maxFileSize / 1048576).toFixed(1);
        const fileMB = (file.size / 1048576).toFixed(1);
        errorEl.textContent = 'ไฟล์มีขนาด ' + fileMB + ' MB เกินขนาดที่กำหนด (สูงสุด ' + maxMB + ' MB)';
        errorEl.classList.remove('hidden');
        fileValid = false;
        submitBtn.disabled = true;
        this.value = ''; // Clear input
        return;
    }
    
    // ตรวจสอบประเภท
    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        errorEl.textContent = 'รองรับเฉพาะไฟล์รูปภาพ (JPG, PNG, GIF, WEBP)';
        errorEl.classList.remove('hidden');
        fileValid = false;
        submitBtn.disabled = true;
        this.value = '';
        return;
    }
    
    // แสดง Preview
    const reader = new FileReader();
    reader.onload = function(e) {
        previewImg.src = e.target.result;
        preview.classList.remove('hidden');
    }
    reader.readAsDataURL(file);
});

// ตรวจสอบอีกครั้งก่อน Submit
form.addEventListener('submit', function(e) {
    const file = imageInput.files[0];
    
    if (file && file.size > maxFileSize) {
        e.preventDefault();
        alert('ไฟล์มีขนาดเกินที่กำหนด กรุณาเลือกไฟล์ใหม่');
        return false;
    }
    
    if (!fileValid) {
        e.preventDefault();
        alert('กรุณาแก้ไขข้อผิดพลาดก่อนบันทึก');
        return false;
    }
});
</script>
HTML;
?>
