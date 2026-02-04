<div class="space-y-6">
    <!-- Info -->
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start gap-3">
        <i class="fa-solid fa-circle-info text-blue-500 mt-0.5"></i>
        <div>
            <p class="text-sm text-blue-800 font-medium">Admin Template</p>
            <p class="text-sm text-blue-700 mt-0.5">PHP Backoffice Template พร้อมใช้งาน พัฒนาด้วย MVC Pattern</p>
        </div>
    </div>

    <!-- Features -->
    <div>
        <p class="text-xs text-gray-400 uppercase tracking-wider mb-3">Features</p>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-shield-halved text-gray-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">CSRF Protection</p>
                        <p class="text-xs text-gray-500 mt-1">ป้องกัน Cross-Site Request Forgery ทุก Form</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-lock text-gray-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">Authentication</p>
                        <p class="text-xs text-gray-500 mt-1">ระบบ Login/Logout พร้อม Session</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-layer-group text-gray-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">MVC Pattern</p>
                        <p class="text-xs text-gray-500 mt-1">แยก Model, View, Controller ชัดเจน</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-route text-gray-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">Custom Router</p>
                        <p class="text-xs text-gray-500 mt-1">กำหนด Route เองได้ รองรับ GET, POST, PUT, DELETE</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-database text-gray-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">PDO Database</p>
                        <p class="text-xs text-gray-500 mt-1">BaseModel พร้อม CRUD Methods</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-mobile-screen text-gray-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">Responsive</p>
                        <p class="text-xs text-gray-500 mt-1">รองรับทุกขนาดหน้าจอ ด้วย Tailwind CSS</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Code Examples -->
    <div>
        <p class="text-xs text-gray-400 uppercase tracking-wider mb-3">ตัวอย่างการใช้งาน</p>
        <div class="grid lg:grid-cols-2 gap-4">
            
            <!-- Route -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-route text-gray-400"></i>
                        <span class="text-sm font-medium text-gray-700">กำหนด Route</span>
                    </div>
                    <span class="text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded">route.php</span>
                </div>
                <div class="p-4 text-xs font-mono leading-relaxed">
                    <div class="text-gray-400">// เพิ่ม route ใหม่</div>
                    <div><span class="text-purple-600">$router</span>-><span class="text-blue-600">get</span>(<span class="text-green-600">'<span class="bg-yellow-100 px-0.5">your-page</span>'</span>, <span class="text-green-600">'<span class="bg-yellow-100 px-0.5">YourController</span>@index'</span>);</div>
                    <div><span class="text-purple-600">$router</span>-><span class="text-blue-600">get</span>(<span class="text-green-600">'<span class="bg-yellow-100 px-0.5">your-page</span>/<span class="text-orange-500">{id}</span>'</span>, <span class="text-green-600">'<span class="bg-yellow-100 px-0.5">YourController</span>@show'</span>);</div>
                    <div><span class="text-purple-600">$router</span>-><span class="text-blue-600">post</span>(<span class="text-green-600">'<span class="bg-yellow-100 px-0.5">your-page</span>/store'</span>, <span class="text-green-600">'<span class="bg-yellow-100 px-0.5">YourController</span>@store'</span>);</div>
                </div>
            </div>

            <!-- Controller -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-code text-gray-400"></i>
                        <span class="text-sm font-medium text-gray-700">สร้าง Controller</span>
                    </div>
                    <span class="text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded">controllers/</span>
                </div>
                <div class="p-4 text-xs font-mono leading-relaxed">
                    <div><span class="text-blue-600">class</span> <span class="bg-yellow-100 px-0.5 text-gray-800">YourController</span> <span class="text-blue-600">extends</span> <span class="text-purple-600">AuthenticatedController</span></div>
                    <div>{</div>
                    <div class="pl-4"><span class="text-blue-600">public function</span> <span class="text-amber-600">index</span>()</div>
                    <div class="pl-4">{</div>
                    <div class="pl-8"><span class="text-purple-600">$this</span>-><span class="text-blue-600">view</span>(<span class="text-green-600">'<span class="bg-yellow-100 px-0.5">your-page/index</span>'</span>, [</div>
                    <div class="pl-12"><span class="text-green-600">'title'</span> => <span class="text-green-600 bg-yellow-100 px-0.5">'ชื่อหน้า'</span></div>
                    <div class="pl-8">]);</div>
                    <div class="pl-4">}</div>
                    <div>}</div>
                </div>
            </div>

            <!-- Model -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-database text-gray-400"></i>
                        <span class="text-sm font-medium text-gray-700">สร้าง Model</span>
                    </div>
                    <span class="text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded">models/</span>
                </div>
                <div class="p-4 text-xs font-mono leading-relaxed">
                    <div><span class="text-blue-600">class</span> <span class="bg-yellow-100 px-0.5 text-gray-800">YourModel</span> <span class="text-blue-600">extends</span> <span class="text-purple-600">BaseModel</span></div>
                    <div>{</div>
                    <div class="pl-4"><span class="text-blue-600">protected string</span> <span class="text-purple-600">$table</span> = <span class="text-green-600 bg-yellow-100 px-0.5">'your_table'</span>;</div>
                    <div class="pl-4 text-gray-400 mt-2">// Methods พร้อมใช้:</div>
                    <div class="pl-4 text-gray-400">// all(), find($id), create($data)</div>
                    <div class="pl-4 text-gray-400">// update($id, $data), delete($id)</div>
                    <div>}</div>
                </div>
            </div>

            <!-- CSRF -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved text-gray-400"></i>
                        <span class="text-sm font-medium text-gray-700">CSRF ใน Form</span>
                    </div>
                    <span class="text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded">views/</span>
                </div>
                <div class="p-4 text-xs font-mono leading-relaxed">
                    <div class="text-gray-400">// ใส่ใน Form ทุกครั้ง</div>
                    <div>&lt;<span class="text-blue-600">form</span> <span class="text-purple-600">method</span>=<span class="text-green-600">"POST"</span>&gt;</div>
                    <div class="pl-4 bg-yellow-100">&lt;<span class="text-blue-600">input</span> <span class="text-purple-600">type</span>=<span class="text-green-600">"hidden"</span> <span class="text-purple-600">name</span>=<span class="text-green-600">"_token"</span></div>
                    <div class="pl-10 bg-yellow-100"><span class="text-purple-600">value</span>=<span class="text-green-600">"&lt;?= $_token ?&gt;"</span>&gt;</div>
                    <div>&lt;/<span class="text-blue-600">form</span>&gt;</div>
                    <div class="text-gray-400 mt-2">// ตรวจสอบใน Controller</div>
                    <div><span class="text-purple-600">$this</span>-><span class="bg-yellow-100 px-0.5 text-blue-600">validateCsrf</span>();</div>
                </div>
            </div>

            <!-- Flash Message -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-message text-gray-400"></i>
                        <span class="text-sm font-medium text-gray-700">Flash Message</span>
                    </div>
                    <span class="text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded">controllers/</span>
                </div>
                <div class="p-4 text-xs font-mono leading-relaxed">
                    <div class="text-gray-400">// แจ้งสำเร็จ (สีเขียว)</div>
                    <div><span class="text-purple-600">$this</span>-><span class="text-blue-600">setFlash</span>(<span class="text-green-600 bg-green-100 px-0.5">'success'</span>, <span class="text-green-600">'บันทึกสำเร็จ'</span>);</div>
                    <div class="text-gray-400 mt-2">// แจ้งข้อผิดพลาด (สีแดง)</div>
                    <div><span class="text-purple-600">$this</span>-><span class="text-blue-600">setFlash</span>(<span class="text-green-600 bg-red-100 px-0.5">'error'</span>, <span class="text-green-600">'เกิดข้อผิดพลาด'</span>);</div>
                    <div class="text-gray-400 mt-2">// Redirect</div>
                    <div><span class="text-purple-600">$this</span>-><span class="text-blue-600">redirect</span>(<span class="text-green-600">'<span class="bg-yellow-100 px-0.5">your-page</span>'</span>);</div>
                </div>
            </div>

            <!-- View -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-eye text-gray-400"></i>
                        <span class="text-sm font-medium text-gray-700">สร้าง View</span>
                    </div>
                    <span class="text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded">views/</span>
                </div>
                <div class="p-4 text-xs font-mono leading-relaxed">
                    <div class="text-gray-400">// สร้างไฟล์ views/<span class="bg-yellow-100 px-0.5 text-gray-600">your-page</span>/index.php</div>
                    <div class="mt-2">&lt;<span class="text-blue-600">div</span>&gt;</div>
                    <div class="pl-4">&lt;<span class="text-blue-600">h1</span>&gt;&lt;?= <span class="text-purple-600 bg-yellow-100 px-0.5">$title</span> ?&gt;&lt;/<span class="text-blue-600">h1</span>&gt;</div>
                    <div class="pl-4 text-gray-400">// ใช้ตัวแปรที่ส่งมาจาก Controller</div>
                    <div class="pl-4">&lt;?php <span class="text-blue-600">foreach</span> (<span class="text-purple-600 bg-yellow-100 px-0.5">$items</span> <span class="text-blue-600">as</span> <span class="text-purple-600">$item</span>): ?&gt;</div>
                    <div class="pl-8">...</div>
                    <div class="pl-4">&lt;?php <span class="text-blue-600">endforeach</span>; ?&gt;</div>
                    <div>&lt;/<span class="text-blue-600">div</span>&gt;</div>
                </div>
            </div>

        </div>
    </div>

   

    <!-- Structure -->
    <div>
        <p class="text-xs text-gray-400 uppercase tracking-wider mb-3">โครงสร้างโฟลเดอร์</p>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <pre class="text-sm text-gray-600 leading-relaxed"><code>backoffice/
├── config/          # ตั้งค่า Database
├── controllers/     # Controllers
├── core/            # Router, App
├── models/          # Models
├── views/           # Views & Layouts
├── index.php        # Entry Point
└── route.php        # กำหนด Routes</code></pre>
        </div>
    </div>
</div>
