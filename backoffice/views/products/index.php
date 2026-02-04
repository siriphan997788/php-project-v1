<div class="space-y-4">
    <!-- Info -->
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start gap-3">
        <i class="fa-solid fa-circle-info text-blue-500 mt-0.5"></i>
        <div class="flex-1">
            <p class="text-sm text-blue-800">ตัวอย่างระบบ CRUD พร้อม Upload รูปภาพ</p>
        </div>
        <a href="<?= BASE_URL ?>products/create" class="inline-flex items-center px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-sm rounded-lg transition shrink-0">
            <i class="fa-solid fa-plus mr-2"></i>เพิ่มสินค้า
        </a>
    </div>
    
    <!-- Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table id="productsTable" class="w-full text-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>รูป</th>
                    <th>ชื่อสินค้า</th>
                    <th>ราคา</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $index => $product): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <?php if (!empty($product['image'])): ?>
                                <img src="<?= $uploadUrl . $product['image'] ?>" alt="" class="w-10 h-10 object-cover rounded">
                            <?php else: ?>
                                <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center text-gray-300">
                                    <i class="fa-solid fa-image"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td>฿<?= number_format($product['price'], 2) ?></td>
                        <td>
                            <div class="flex items-center gap-1">
                                <a href="<?= BASE_URL ?>products/<?= $product['id'] ?>" class="p-1.5 text-gray-400 hover:text-gray-600" title="ดู">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="<?= BASE_URL ?>products/<?= $product['id'] ?>/edit" class="p-1.5 text-gray-400 hover:text-gray-600" title="แก้ไข">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="<?= BASE_URL ?>products/<?= $product['id'] ?>/delete" method="POST" class="inline" onsubmit="return confirm('ยืนยันการลบสินค้านี้?')">
                                    <input type="hidden" name="_token" value="<?= $_token ?>">
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500" title="ลบ">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
$this->data['styles'] = <<<HTML
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.0/css/dataTables.dataTables.min.css">
<style>
    /* Hide table before init */
    #productsTable { visibility: hidden; }
    #productsTable.dt-ready { visibility: visible; }
    
    /* Minimal DataTable */
    table.dataTable { border-collapse: collapse !important; width: 100% !important; }
    table.dataTable thead th { 
        background: transparent;
        border: none !important;
        border-bottom: 1px solid #e5e7eb !important;
        padding: 12px 16px !important;
        font-weight: 500;
        color: #9ca3af;
        font-size: 12px;
    }
    table.dataTable tbody td { 
        padding: 12px 16px !important; 
        border: none !important;
        border-bottom: 1px solid #f3f4f6 !important;
        color: #374151;
    }
    table.dataTable tbody tr:hover { background: #fafafa !important; }
    table.dataTable tbody tr:last-child td { border-bottom: none !important; }
    
    /* Search & Length */
    .dt-container .dt-search input {
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 13px;
        outline: none;
        background: #fafafa;
        color: #374151;
    }
    .dt-container .dt-search input:focus { 
        border-color: #d1d5db; 
        background: white;
    }
    .dt-container .dt-length select {
        border: 1px solid #e5e7eb !important;
        border-radius: 6px !important;
        padding: 6px 10px !important;
        font-size: 13px !important;
        background: #fafafa !important;
        color: #374151 !important;
        -webkit-appearance: menulist !important;
        appearance: menulist !important;
    }
    
    /* Pagination */
    .dt-paging-button {
        border: none !important;
        border-radius: 6px !important;
        padding: 6px 10px !important;
        margin: 0 1px !important;
        background: transparent !important;
        color: #6b7280 !important;
    }
    .dt-paging-button:hover { background: #f3f4f6 !important; }
    .dt-paging-button.disabled { opacity: 0.3 !important; }
    
    /* Info & Labels */
    .dt-container .dt-info,
    .dt-container .dt-search label,
    .dt-container .dt-length label { 
        color: #9ca3af; 
        font-size: 13px; 
    }
    
    /* Layout */
    .dt-container .dt-layout-row { padding: 12px 16px; }
    .dt-container .dt-layout-row:first-child { border-bottom: 1px solid #f3f4f6; }
    .dt-container .dt-layout-row:last-child { border-top: 1px solid #f3f4f6; }
    
    /* Empty */
    table.dataTable tbody td.dt-empty { color: #9ca3af; }
</style>
HTML;

$this->data['scripts'] = <<<HTML
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.0/js/dataTables.min.js"></script>
<script>
$(document).ready(function() {
    var table = $('#productsTable').DataTable({
        language: {
            search: "",
            searchPlaceholder: "ค้นหา...",
            lengthMenu: "_MENU_",
            info: "_START_-_END_ / _TOTAL_",
            infoEmpty: "0",
            infoFiltered: "",
            zeroRecords: "ไม่พบข้อมูล",
            emptyTable: "ไม่มีข้อมูล",
            paginate: {
                first: '<i class="fa-solid fa-angles-left"></i>',
                last: '<i class="fa-solid fa-angles-right"></i>',
                next: '<i class="fa-solid fa-chevron-right"></i>',
                previous: '<i class="fa-solid fa-chevron-left"></i>'
            }
        },
        pageLength: 10,
        order: [],
        columnDefs: [
            { orderable: false, targets: [1, 4] },
            { width: "50px", targets: 0 },
            { width: "60px", targets: 1 },
            { width: "100px", targets: 4 }
        ],
        drawCallback: function() {
            $('.dt-paging-button.current').css({'color':'#fff','background':'#111827'});
        },
        initComplete: function() {
            $('#productsTable').addClass('dt-ready');
        }
    });
});
</script>
HTML;
?>
