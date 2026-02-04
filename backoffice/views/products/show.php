<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-semibold text-gray-800">รายละเอียดสินค้า</h2>
            <div class="flex gap-2">
                <a href="<?= BASE_URL ?>products/<?= $product['id'] ?>/edit" class="px-3 py-1.5 text-sm text-gray-600 hover:text-gray-800">
                    <i class="fa-solid fa-pen mr-1"></i>แก้ไข
                </a>
                <a href="<?= BASE_URL ?>products" class="px-3 py-1.5 text-sm text-gray-600 hover:text-gray-800">
                    <i class="fa-solid fa-arrow-left mr-1"></i>กลับ
                </a>
            </div>
        </div>
        <div class="p-4">
            <div class="flex flex-col sm:flex-row gap-6">
                <!-- Image -->
                <div class="shrink-0">
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?= $uploadUrl . $product['image'] ?>" alt="" class="w-48 h-48 object-cover rounded border">
                    <?php else: ?>
                        <div class="w-48 h-48 bg-gray-100 rounded border flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-image text-4xl"></i>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Info -->
                <div class="flex-1 space-y-3">
                    <div>
                        <p class="text-xs text-gray-400">ชื่อสินค้า</p>
                        <p class="text-gray-800 font-medium"><?= htmlspecialchars($product['name']) ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">ราคา</p>
                        <p class="text-gray-800 font-medium text-lg">฿<?= number_format($product['price'], 2) ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">รายละเอียด</p>
                        <p class="text-gray-600 text-sm"><?= nl2br(htmlspecialchars($product['description'] ?? '-')) ?></p>
                    </div>
                    <?php if (!empty($product['created_at'])): ?>
                    <div>
                        <p class="text-xs text-gray-400">สร้างเมื่อ</p>
                        <p class="text-gray-600 text-sm"><?= $product['created_at'] ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
