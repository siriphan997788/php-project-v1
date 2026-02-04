<div class="space-y-6">
    <!-- Info -->
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start gap-3">
        <i class="fa-solid fa-circle-info text-blue-500 mt-0.5"></i>
        <div>
            <p class="text-sm text-blue-800 font-medium">UI Components Library</p>
            <p class="text-sm text-blue-700 mt-0.5">รวม UI Components สำหรับใช้ในโปรเจค - คลิก "ดูโค้ด" เพื่อดูตัวอย่างและคัดลอกไปใช้</p>
        </div>
    </div>

    <!-- Table of Contents -->
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="font-semibold text-gray-800 mb-4"><i class="fa-solid fa-list text-gray-400 mr-2"></i>สารบัญ (10 Components)</h3>
        <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-4 text-sm">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Basic</p>
                <ul class="space-y-1.5 text-gray-600">
                    <li><a href="#buttons" class="hover:text-gray-900 flex items-center gap-2"><i class="fa-solid fa-hand-pointer text-gray-300 w-4"></i>Buttons</a></li>
                </ul>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Form</p>
                <ul class="space-y-1.5 text-gray-600">
                    <li><a href="#inputs" class="hover:text-gray-900 flex items-center gap-2"><i class="fa-solid fa-keyboard text-gray-300 w-4"></i>Form Inputs</a></li>
                    <li><a href="#checkbox" class="hover:text-gray-900 flex items-center gap-2"><i class="fa-solid fa-square-check text-gray-300 w-4"></i>Checkbox / Radio</a></li>
                </ul>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Feedback</p>
                <ul class="space-y-1.5 text-gray-600">
                    <li><a href="#alerts" class="hover:text-gray-900 flex items-center gap-2"><i class="fa-solid fa-bell text-gray-300 w-4"></i>Alerts</a></li>
                    <li><a href="#badges" class="hover:text-gray-900 flex items-center gap-2"><i class="fa-solid fa-tag text-gray-300 w-4"></i>Badges</a></li>
                </ul>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Data & Editor</p>
                <ul class="space-y-1.5 text-gray-600">
                    <li><a href="#cards" class="hover:text-gray-900 flex items-center gap-2"><i class="fa-solid fa-grip text-gray-300 w-4"></i>Cards & Grid</a></li>
                    <li><a href="#upload" class="hover:text-gray-900 flex items-center gap-2"><i class="fa-solid fa-cloud-arrow-up text-gray-300 w-4"></i>File Upload</a></li>
                    <li><a href="#datatables" class="hover:text-gray-900 flex items-center gap-2"><i class="fa-solid fa-table text-gray-300 w-4"></i>DataTables</a></li>
                    <li><a href="#summernote" class="hover:text-gray-900 flex items-center gap-2"><i class="fa-solid fa-pen-fancy text-gray-300 w-4"></i>Summernote</a></li>
                </ul>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">Development</p>
                <ul class="space-y-1.5 text-gray-600">
                    <li><a href="#pagejs" class="hover:text-gray-900 flex items-center gap-2"><i class="fa-solid fa-code text-gray-300 w-4"></i>Page JS/CSS</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- ================================================================ -->
    <!-- SECTION: Basic Elements -->
    <!-- ================================================================ -->
    <div class="flex items-center gap-3 mt-2">
        <div class="h-px flex-1 bg-gray-200"></div>
        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Basic Elements</span>
        <div class="h-px flex-1 bg-gray-200"></div>
    </div>

    <!-- Buttons -->
    <div id="buttons" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Buttons</h3>
            <button onclick="toggleCode('btn-code')" class="text-xs px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition">
                <i class="fa-solid fa-code mr-1"></i> ดูโค้ด
            </button>
        </div>
        <div class="p-5 space-y-4">
            <div>
                <p class="text-xs text-gray-400 mb-2">Primary</p>
                <div class="flex flex-wrap gap-2">
                    <button class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-sm rounded-lg transition">Default</button>
                    <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition">Primary</button>
                    <button class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm rounded-lg transition">Success</button>
                    <button class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm rounded-lg transition">Danger</button>
                    <button class="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm rounded-lg transition">Warning</button>
                </div>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-2">Outline</p>
                <div class="flex flex-wrap gap-2">
                    <button class="px-4 py-2 border border-gray-300 hover:bg-gray-100 text-gray-700 text-sm rounded-lg transition">Default</button>
                    <button class="px-4 py-2 border border-blue-500 hover:bg-blue-50 text-blue-600 text-sm rounded-lg transition">Primary</button>
                    <button class="px-4 py-2 border border-green-500 hover:bg-green-50 text-green-600 text-sm rounded-lg transition">Success</button>
                    <button class="px-4 py-2 border border-red-500 hover:bg-red-50 text-red-600 text-sm rounded-lg transition">Danger</button>
                </div>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-2">With Icons</p>
                <div class="flex flex-wrap gap-2">
                    <button class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-sm rounded-lg transition inline-flex items-center gap-2"><i class="fa-solid fa-plus"></i> เพิ่ม</button>
                    <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition inline-flex items-center gap-2"><i class="fa-solid fa-save"></i> บันทึก</button>
                    <button class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm rounded-lg transition inline-flex items-center gap-2"><i class="fa-solid fa-trash"></i> ลบ</button>
                    <button class="px-4 py-2 border border-gray-300 hover:bg-gray-100 text-gray-700 text-sm rounded-lg transition inline-flex items-center gap-2"><i class="fa-solid fa-xmark"></i> ยกเลิก</button>
                </div>
            </div>
        </div>
        <!-- Code Block -->
        <div id="btn-code" class="hidden">
            <div class="bg-gray-900 text-gray-100 rounded-b-xl">
                <div class="flex items-center justify-between px-4 py-2 border-b border-gray-700">
                    <span class="text-xs text-gray-400">HTML</span>
                    <div class="flex items-center gap-2">
                        <button onclick="copyCode(this)" class="text-xs px-2 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-copy"></i> Copy
                        </button>
                        <button onclick="closeCode('btn-code')" class="text-xs px-2 py-1 bg-gray-700 hover:bg-red-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-xmark"></i> ปิด
                        </button>
                    </div>
                </div>
                <pre class="p-4 text-xs whitespace-pre-wrap break-words"><code class="text-green-400">&lt;!-- Primary Buttons --&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-sm rounded-lg transition</code><code>"&gt;Default&lt;/button&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition</code><code>"&gt;Primary&lt;/button&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm rounded-lg transition</code><code>"&gt;Success&lt;/button&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm rounded-lg transition</code><code>"&gt;Danger&lt;/button&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm rounded-lg transition</code><code>"&gt;Warning&lt;/button&gt;</code>

<code class="text-green-400">&lt;!-- Outline Buttons --&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 border border-gray-300 hover:bg-gray-100 text-gray-700 text-sm rounded-lg transition</code><code>"&gt;Default&lt;/button&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 border border-blue-500 hover:bg-blue-50 text-blue-600 text-sm rounded-lg transition</code><code>"&gt;Primary&lt;/button&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 border border-green-500 hover:bg-green-50 text-green-600 text-sm rounded-lg transition</code><code>"&gt;Success&lt;/button&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 border border-red-500 hover:bg-red-50 text-red-600 text-sm rounded-lg transition</code><code>"&gt;Danger&lt;/button&gt;</code>

<code class="text-green-400">&lt;!-- With Icons --&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-sm rounded-lg transition inline-flex items-center gap-2</code><code>"&gt;</code>
<code>    &lt;i class="fa-solid fa-plus"&gt;&lt;/i&gt; เพิ่ม</code>
<code>&lt;/button&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition inline-flex items-center gap-2</code><code>"&gt;</code>
<code>    &lt;i class="fa-solid fa-save"&gt;&lt;/i&gt; บันทึก</code>
<code>&lt;/button&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm rounded-lg transition inline-flex items-center gap-2</code><code>"&gt;</code>
<code>    &lt;i class="fa-solid fa-trash"&gt;&lt;/i&gt; ลบ</code>
<code>&lt;/button&gt;</code>
<code>&lt;button class="</code><code class="text-yellow-300">px-4 py-2 border border-gray-300 hover:bg-gray-100 text-gray-700 text-sm rounded-lg transition inline-flex items-center gap-2</code><code>"&gt;</code>
<code>    &lt;i class="fa-solid fa-xmark"&gt;&lt;/i&gt; ยกเลิก</code>
<code>&lt;/button&gt;</code></pre>
            </div>
        </div>
    </div>

    <!-- ================================================================ -->
    <!-- SECTION: Form Elements -->
    <!-- ================================================================ -->
    <div class="flex items-center gap-3 mt-2">
        <div class="h-px flex-1 bg-gray-200"></div>
        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Form Elements</span>
        <div class="h-px flex-1 bg-gray-200"></div>
    </div>

    <!-- Form Inputs -->
    <div id="inputs" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Form Inputs</h3>
            <button onclick="toggleCode('input-code')" class="text-xs px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition">
                <i class="fa-solid fa-code mr-1"></i> ดูโค้ด
            </button>
        </div>
        <div class="p-5">
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">Basic Input</label>
                    <input type="text" placeholder="กรอกข้อมูล..." class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-gray-400 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">With Icon</label>
                    <div class="relative">
                        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" placeholder="ค้นหา..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-gray-400 focus:bg-white transition">
                    </div>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">Select</label>
                    <select class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-gray-400 focus:bg-white transition">
                        <option>เลือก...</option>
                        <option>ตัวเลือก 1</option>
                        <option>ตัวเลือก 2</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">File Upload</label>
                    <input type="file" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm text-gray-600 mb-1.5">Textarea</label>
                    <textarea rows="2" placeholder="รายละเอียด..." class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-gray-400 focus:bg-white transition resize-none"></textarea>
                </div>
            </div>
        </div>
        <!-- Code Block -->
        <div id="input-code" class="hidden">
            <div class="bg-gray-900 text-gray-100 rounded-b-xl">
                <div class="flex items-center justify-between px-4 py-2 border-b border-gray-700">
                    <span class="text-xs text-gray-400">HTML</span>
                    <div class="flex items-center gap-2">
                        <button onclick="copyCode(this)" class="text-xs px-2 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-copy"></i> Copy
                        </button>
                        <button onclick="closeCode('input-code')" class="text-xs px-2 py-1 bg-gray-700 hover:bg-red-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-xmark"></i> ปิด
                        </button>
                    </div>
                </div>
                <pre class="p-4 text-xs whitespace-pre-wrap break-words"><code class="text-green-400">&lt;!-- Basic Input --&gt;</code>
<code>&lt;label class="</code><code class="text-yellow-300">block text-sm text-gray-600 mb-1.5</code><code>"&gt;Label&lt;/label&gt;</code>
<code>&lt;input type="text" placeholder="กรอกข้อมูล..." class="</code><code class="text-yellow-300">w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-gray-400 focus:bg-white transition</code><code>"&gt;</code>

<code class="text-green-400">&lt;!-- Input With Icon (Left) --&gt;</code>
<code>&lt;div class="</code><code class="text-yellow-300">relative</code><code>"&gt;</code>
<code>    &lt;i class="fa-solid fa-search </code><code class="text-yellow-300">absolute left-3 top-1/2 -translate-y-1/2 text-gray-400</code><code>"&gt;&lt;/i&gt;</code>
<code>    &lt;input type="text" placeholder="ค้นหา..." class="</code><code class="text-yellow-300">w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-gray-400 focus:bg-white transition</code><code>"&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- Select Dropdown --&gt;</code>
<code>&lt;select class="</code><code class="text-yellow-300">w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-gray-400 focus:bg-white transition</code><code>"&gt;</code>
<code>    &lt;option&gt;เลือก...&lt;/option&gt;</code>
<code>    &lt;option&gt;ตัวเลือก 1&lt;/option&gt;</code>
<code>    &lt;option&gt;ตัวเลือก 2&lt;/option&gt;</code>
<code>&lt;/select&gt;</code>

<code class="text-green-400">&lt;!-- File Upload --&gt;</code>
<code>&lt;input type="file" class="</code><code class="text-yellow-300">w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300</code><code>"&gt;</code>

<code class="text-green-400">&lt;!-- Textarea --&gt;</code>
<code>&lt;textarea rows="2" placeholder="รายละเอียด..." class="</code><code class="text-yellow-300">w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-gray-400 focus:bg-white transition resize-none</code><code>"&gt;&lt;/textarea&gt;</code></pre>
            </div>
        </div>
    </div>

    <!-- Checkbox & Radio & Toggle -->
    <div id="checkbox" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Checkbox / Radio / Toggle</h3>
            <button onclick="toggleCode('check-code')" class="text-xs px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition">
                <i class="fa-solid fa-code mr-1"></i> ดูโค้ด
            </button>
        </div>
        <div class="p-5">
            <div class="grid md:grid-cols-3 gap-6">
                <div>
                    <p class="text-xs text-gray-400 mb-3">Checkbox</p>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-gray-800 focus:ring-gray-500">
                            <span class="text-sm text-gray-700">ตัวเลือก 1</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" checked class="w-4 h-4 rounded border-gray-300 text-gray-800 focus:ring-gray-500">
                            <span class="text-sm text-gray-700">ตัวเลือก 2</span>
                        </label>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-400 mb-3">Radio</p>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="demo-radio" class="w-4 h-4 border-gray-300 text-gray-800 focus:ring-gray-500">
                            <span class="text-sm text-gray-700">ตัวเลือก A</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="demo-radio" checked class="w-4 h-4 border-gray-300 text-gray-800 focus:ring-gray-500">
                            <span class="text-sm text-gray-700">ตัวเลือก B</span>
                        </label>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-400 mb-3">Toggle</p>
                    <div class="space-y-3">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gray-800"></div>
                            <span class="ml-3 text-sm text-gray-700">Off</span>
                        </label>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                            <span class="ml-3 text-sm text-gray-700">On</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <!-- Code Block -->
        <div id="check-code" class="hidden">
            <div class="bg-gray-900 text-gray-100 rounded-b-xl">
                <div class="flex items-center justify-between px-4 py-2 border-b border-gray-700">
                    <span class="text-xs text-gray-400">HTML</span>
                    <div class="flex items-center gap-2">
                        <button onclick="copyCode(this)" class="text-xs px-2 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-copy"></i> Copy
                        </button>
                        <button onclick="closeCode('check-code')" class="text-xs px-2 py-1 bg-gray-700 hover:bg-red-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-xmark"></i> ปิด
                        </button>
                    </div>
                </div>
                <pre class="p-4 text-xs whitespace-pre-wrap break-words"><code class="text-green-400">&lt;!-- Checkbox --&gt;</code>
<code>&lt;label class="</code><code class="text-yellow-300">flex items-center gap-2 cursor-pointer</code><code>"&gt;</code>
<code>    &lt;input type="checkbox" class="</code><code class="text-yellow-300">w-4 h-4 rounded border-gray-300 text-gray-800 focus:ring-gray-500</code><code>"&gt;</code>
<code>    &lt;span class="text-sm text-gray-700"&gt;Label&lt;/span&gt;</code>
<code>&lt;/label&gt;</code>

<code class="text-green-400">&lt;!-- Radio --&gt;</code>
<code>&lt;label class="</code><code class="text-yellow-300">flex items-center gap-2 cursor-pointer</code><code>"&gt;</code>
<code>    &lt;input type="radio" name="group" class="</code><code class="text-yellow-300">w-4 h-4 border-gray-300 text-gray-800 focus:ring-gray-500</code><code>"&gt;</code>
<code>    &lt;span class="text-sm text-gray-700"&gt;Label&lt;/span&gt;</code>
<code>&lt;/label&gt;</code>

<code class="text-green-400">&lt;!-- Toggle --&gt;</code>
<code>&lt;label class="</code><code class="text-yellow-300">relative inline-flex items-center cursor-pointer</code><code>"&gt;</code>
<code>    &lt;input type="checkbox" class="sr-only peer"&gt;</code>
<code>    &lt;div class="</code><code class="text-yellow-300">w-11 h-6 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gray-800</code><code>"&gt;&lt;/div&gt;</code>
<code>    &lt;span class="ml-3 text-sm text-gray-700"&gt;Label&lt;/span&gt;</code>
<code>&lt;/label&gt;</code></pre>
            </div>
        </div>
    </div>

    <!-- ================================================================ -->
    <!-- SECTION: Feedback & Status -->
    <!-- ================================================================ -->
    <div class="flex items-center gap-3 mt-2">
        <div class="h-px flex-1 bg-gray-200"></div>
        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Feedback & Status</span>
        <div class="h-px flex-1 bg-gray-200"></div>
    </div>

    <!-- Alerts -->
    <div id="alerts" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Alerts</h3>
            <button onclick="toggleCode('alert-code')" class="text-xs px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition">
                <i class="fa-solid fa-code mr-1"></i> ดูโค้ด
            </button>
        </div>
        <div class="p-5 space-y-3">
            <div class="p-4 rounded-xl bg-blue-50 border border-blue-100 flex items-start gap-3">
                <i class="fa-solid fa-circle-info text-blue-500 mt-0.5"></i>
                <p class="text-sm text-blue-700">Info: ข้อความแจ้งข้อมูลทั่วไป</p>
            </div>
            <div class="p-4 rounded-xl bg-green-50 border border-green-100 flex items-start gap-3">
                <i class="fa-solid fa-circle-check text-green-500 mt-0.5"></i>
                <p class="text-sm text-green-700">Success: ดำเนินการสำเร็จ</p>
            </div>
            <div class="p-4 rounded-xl bg-orange-50 border border-orange-100 flex items-start gap-3">
                <i class="fa-solid fa-triangle-exclamation text-orange-500 mt-0.5"></i>
                <p class="text-sm text-orange-700">Warning: โปรดตรวจสอบข้อมูล</p>
            </div>
            <div class="p-4 rounded-xl bg-red-50 border border-red-100 flex items-start gap-3">
                <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5"></i>
                <p class="text-sm text-red-700">Error: เกิดข้อผิดพลาด</p>
            </div>
        </div>
        <!-- Code Block -->
        <div id="alert-code" class="hidden">
            <div class="bg-gray-900 text-gray-100 rounded-b-xl">
                <div class="flex items-center justify-between px-4 py-2 border-b border-gray-700">
                    <span class="text-xs text-gray-400">HTML</span>
                    <div class="flex items-center gap-2">
                        <button onclick="copyCode(this)" class="text-xs px-2 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-copy"></i> Copy
                        </button>
                        <button onclick="closeCode('alert-code')" class="text-xs px-2 py-1 bg-gray-700 hover:bg-red-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-xmark"></i> ปิด
                        </button>
                    </div>
                </div>
                <pre class="p-4 text-xs whitespace-pre-wrap break-words"><code class="text-green-400">&lt;!-- Info (Blue) --&gt;</code>
<code>&lt;div class="</code><code class="text-yellow-300">p-4 rounded-xl bg-blue-50 border border-blue-100 flex items-start gap-3</code><code>"&gt;</code>
<code>    &lt;i class="fa-solid fa-circle-info </code><code class="text-cyan-300">text-blue-500</code><code> mt-0.5"&gt;&lt;/i&gt;</code>
<code>    &lt;p class="text-sm </code><code class="text-cyan-300">text-blue-700</code><code>"&gt;ข้อความ&lt;/p&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- Success (Green) --&gt;</code>
<code>&lt;div class="</code><code class="text-yellow-300">p-4 rounded-xl bg-green-50 border border-green-100 flex items-start gap-3</code><code>"&gt;</code>
<code>    &lt;i class="fa-solid fa-circle-check </code><code class="text-cyan-300">text-green-500</code><code> mt-0.5"&gt;&lt;/i&gt;</code>
<code>    &lt;p class="text-sm </code><code class="text-cyan-300">text-green-700</code><code>"&gt;ข้อความ&lt;/p&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- Warning (Orange) --&gt;</code>
<code>&lt;div class="</code><code class="text-yellow-300">p-4 rounded-xl bg-orange-50 border border-orange-100 flex items-start gap-3</code><code>"&gt;</code>
<code>    &lt;i class="fa-solid fa-triangle-exclamation </code><code class="text-cyan-300">text-orange-500</code><code> mt-0.5"&gt;&lt;/i&gt;</code>
<code>    &lt;p class="text-sm </code><code class="text-cyan-300">text-orange-700</code><code>"&gt;ข้อความ&lt;/p&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- Error (Red) --&gt;</code>
<code>&lt;div class="</code><code class="text-yellow-300">p-4 rounded-xl bg-red-50 border border-red-100 flex items-start gap-3</code><code>"&gt;</code>
<code>    &lt;i class="fa-solid fa-circle-exclamation </code><code class="text-cyan-300">text-red-500</code><code> mt-0.5"&gt;&lt;/i&gt;</code>
<code>    &lt;p class="text-sm </code><code class="text-cyan-300">text-red-700</code><code>"&gt;ข้อความ&lt;/p&gt;</code>
<code>&lt;/div&gt;</code></pre>
            </div>
        </div>
    </div>

    <!-- Badges -->
    <div id="badges" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Badges</h3>
            <button onclick="toggleCode('badge-code')" class="text-xs px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition">
                <i class="fa-solid fa-code mr-1"></i> ดูโค้ด
            </button>
        </div>
        <div class="p-5 space-y-4">
            <div>
                <p class="text-xs text-gray-400 mb-2">Light</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2.5 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">Default</span>
                    <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">Primary</span>
                    <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs rounded-full">Success</span>
                    <span class="px-2.5 py-1 bg-red-100 text-red-700 text-xs rounded-full">Danger</span>
                    <span class="px-2.5 py-1 bg-orange-100 text-orange-700 text-xs rounded-full">Warning</span>
                </div>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-2">Solid</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2.5 py-1 bg-gray-800 text-white text-xs rounded-full">Default</span>
                    <span class="px-2.5 py-1 bg-blue-600 text-white text-xs rounded-full">Primary</span>
                    <span class="px-2.5 py-1 bg-green-600 text-white text-xs rounded-full">Success</span>
                    <span class="px-2.5 py-1 bg-red-600 text-white text-xs rounded-full">Danger</span>
                </div>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-2">With Dot</p>
                <div class="flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Online
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Offline
                    </span>
                </div>
            </div>
        </div>
        <!-- Code Block -->
        <div id="badge-code" class="hidden">
            <div class="bg-gray-900 text-gray-100 rounded-b-xl">
                <div class="flex items-center justify-between px-4 py-2 border-b border-gray-700">
                    <span class="text-xs text-gray-400">HTML</span>
                    <div class="flex items-center gap-2">
                        <button onclick="copyCode(this)" class="text-xs px-2 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-copy"></i> Copy
                        </button>
                        <button onclick="closeCode('badge-code')" class="text-xs px-2 py-1 bg-gray-700 hover:bg-red-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-xmark"></i> ปิด
                        </button>
                    </div>
                </div>
                <pre class="p-4 text-xs whitespace-pre-wrap break-words"><code class="text-green-400">&lt;!-- Light Badges --&gt;</code>
<code>&lt;span class="</code><code class="text-yellow-300">px-2.5 py-1 bg-gray-100 text-gray-700 text-xs rounded-full</code><code>"&gt;Default&lt;/span&gt;</code>
<code>&lt;span class="</code><code class="text-yellow-300">px-2.5 py-1 bg-blue-100 text-blue-700 text-xs rounded-full</code><code>"&gt;Primary&lt;/span&gt;</code>
<code>&lt;span class="</code><code class="text-yellow-300">px-2.5 py-1 bg-green-100 text-green-700 text-xs rounded-full</code><code>"&gt;Success&lt;/span&gt;</code>
<code>&lt;span class="</code><code class="text-yellow-300">px-2.5 py-1 bg-red-100 text-red-700 text-xs rounded-full</code><code>"&gt;Danger&lt;/span&gt;</code>
<code>&lt;span class="</code><code class="text-yellow-300">px-2.5 py-1 bg-orange-100 text-orange-700 text-xs rounded-full</code><code>"&gt;Warning&lt;/span&gt;</code>

<code class="text-green-400">&lt;!-- Solid Badges --&gt;</code>
<code>&lt;span class="</code><code class="text-yellow-300">px-2.5 py-1 bg-gray-800 text-white text-xs rounded-full</code><code>"&gt;Default&lt;/span&gt;</code>
<code>&lt;span class="</code><code class="text-yellow-300">px-2.5 py-1 bg-blue-600 text-white text-xs rounded-full</code><code>"&gt;Primary&lt;/span&gt;</code>
<code>&lt;span class="</code><code class="text-yellow-300">px-2.5 py-1 bg-green-600 text-white text-xs rounded-full</code><code>"&gt;Success&lt;/span&gt;</code>
<code>&lt;span class="</code><code class="text-yellow-300">px-2.5 py-1 bg-red-600 text-white text-xs rounded-full</code><code>"&gt;Danger&lt;/span&gt;</code>

<code class="text-green-400">&lt;!-- With Dot --&gt;</code>
<code>&lt;span class="</code><code class="text-yellow-300">inline-flex items-center gap-1.5 px-2.5 py-1 bg-gray-100 text-gray-700 text-xs rounded-full</code><code>"&gt;</code>
<code>    &lt;span class="</code><code class="text-yellow-300">w-1.5 h-1.5 bg-green-500 rounded-full</code><code>"&gt;&lt;/span&gt; Online</code>
<code>&lt;/span&gt;</code>
<code>&lt;span class="</code><code class="text-yellow-300">inline-flex items-center gap-1.5 px-2.5 py-1 bg-gray-100 text-gray-700 text-xs rounded-full</code><code>"&gt;</code>
<code>    &lt;span class="</code><code class="text-yellow-300">w-1.5 h-1.5 bg-gray-400 rounded-full</code><code>"&gt;&lt;/span&gt; Offline</code>
<code>&lt;/span&gt;</code></pre>
            </div>
        </div>
    </div>

    <!-- ================================================================ -->
    <!-- SECTION: Advanced Components -->
    <!-- ================================================================ -->
    <div class="flex items-center gap-3 mt-2">
        <div class="h-px flex-1 bg-gray-200"></div>
        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Advanced Components</span>
        <div class="h-px flex-1 bg-gray-200"></div>
    </div>

    <!-- Cards & Grid Layout -->
    <div id="cards" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Cards & Grid Layout</h3>
            <button onclick="toggleCode('card-code')" class="text-xs px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition">
                <i class="fa-solid fa-code mr-1"></i> ดูโค้ด
            </button>
        </div>
        <div class="p-5 space-y-6">
            <!-- Cards -->
            <div>
                <p class="text-xs text-gray-400 mb-3">Cards</p>
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 rounded-xl border border-gray-200 p-5">
                        <h3 class="font-semibold text-gray-800">Simple Card</h3>
                        <p class="text-sm text-gray-500 mt-2">เนื้อหาของ Card</p>
                    </div>
                    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200">
                            <h3 class="font-semibold text-gray-800 text-sm">Card with Header</h3>
                        </div>
                        <div class="p-5">
                            <p class="text-sm text-gray-500">เนื้อหาของ Card</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grid 2 Columns -->
            <div>
                <p class="text-xs text-gray-400 mb-3">Grid 2 Columns <span class="text-gray-300">(md:grid-cols-2)</span></p>
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 text-center text-sm text-blue-700">Col 1/2</div>
                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 text-center text-sm text-blue-700">Col 2/2</div>
                </div>
            </div>

            <!-- Grid 3 Columns -->
            <div>
                <p class="text-xs text-gray-400 mb-3">Grid 3 Columns <span class="text-gray-300">(md:grid-cols-3)</span></p>
                <div class="grid md:grid-cols-3 gap-4">
                    <div class="bg-green-50 border border-green-100 rounded-lg p-4 text-center text-sm text-green-700">Col 1/3</div>
                    <div class="bg-green-50 border border-green-100 rounded-lg p-4 text-center text-sm text-green-700">Col 2/3</div>
                    <div class="bg-green-50 border border-green-100 rounded-lg p-4 text-center text-sm text-green-700">Col 3/3</div>
                </div>
            </div>

            <!-- Grid 4 Columns -->
            <div>
                <p class="text-xs text-gray-400 mb-3">Grid 4 Columns <span class="text-gray-300">(sm:grid-cols-2 lg:grid-cols-4)</span></p>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-orange-50 border border-orange-100 rounded-lg p-4 text-center text-sm text-orange-700">Col 1/4</div>
                    <div class="bg-orange-50 border border-orange-100 rounded-lg p-4 text-center text-sm text-orange-700">Col 2/4</div>
                    <div class="bg-orange-50 border border-orange-100 rounded-lg p-4 text-center text-sm text-orange-700">Col 3/4</div>
                    <div class="bg-orange-50 border border-orange-100 rounded-lg p-4 text-center text-sm text-orange-700">Col 4/4</div>
                </div>
            </div>

            <!-- Sidebar Layout -->
            <div>
                <p class="text-xs text-gray-400 mb-3">Sidebar Layout <span class="text-gray-300">(md:grid-cols-4 + col-span)</span></p>
                <div class="grid md:grid-cols-4 gap-4">
                    <div class="bg-purple-50 border border-purple-100 rounded-lg p-4 text-center text-sm text-purple-700">Sidebar</div>
                    <div class="md:col-span-3 bg-purple-50 border border-purple-100 rounded-lg p-4 text-center text-sm text-purple-700">Main Content (col-span-3)</div>
                </div>
            </div>

            <!-- Mixed Columns -->
            <div>
                <p class="text-xs text-gray-400 mb-3">Mixed Layout <span class="text-gray-300">(grid-cols-12 + col-span)</span></p>
                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-12 md:col-span-8 bg-gray-100 border border-gray-200 rounded-lg p-4 text-center text-sm text-gray-600">8 Columns</div>
                    <div class="col-span-12 md:col-span-4 bg-gray-100 border border-gray-200 rounded-lg p-4 text-center text-sm text-gray-600">4 Columns</div>
                    <div class="col-span-6 md:col-span-3 bg-gray-100 border border-gray-200 rounded-lg p-4 text-center text-sm text-gray-600">3 Col</div>
                    <div class="col-span-6 md:col-span-6 bg-gray-100 border border-gray-200 rounded-lg p-4 text-center text-sm text-gray-600">6 Columns</div>
                    <div class="col-span-12 md:col-span-3 bg-gray-100 border border-gray-200 rounded-lg p-4 text-center text-sm text-gray-600">3 Col</div>
                </div>
            </div>
        </div>
        <!-- Code Block -->
        <div id="card-code" class="hidden">
            <div class="bg-gray-900 text-gray-100 rounded-b-xl">
                <div class="flex items-center justify-between px-4 py-2 border-b border-gray-700">
                    <span class="text-xs text-gray-400">HTML</span>
                    <div class="flex items-center gap-2">
                        <button onclick="copyCode(this)" class="text-xs px-2 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-copy"></i> Copy
                        </button>
                        <button onclick="closeCode('card-code')" class="text-xs px-2 py-1 bg-gray-700 hover:bg-red-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-xmark"></i> ปิด
                        </button>
                    </div>
                </div>
                <pre class="p-4 text-xs whitespace-pre-wrap break-words"><code class="text-green-400">&lt;!-- ============================================ --&gt;</code>
<code class="text-green-400">&lt;!-- Cards --&gt;</code>
<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>

<code class="text-green-400">&lt;!-- Simple Card --&gt;</code>
<code>&lt;div class="</code><code class="text-yellow-300">bg-white rounded-xl border border-gray-200 p-5</code><code>"&gt;</code>
<code>    &lt;h3 class="font-semibold text-gray-800"&gt;Title&lt;/h3&gt;</code>
<code>    &lt;p class="text-sm text-gray-500 mt-2"&gt;Content&lt;/p&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- Card with Header --&gt;</code>
<code>&lt;div class="</code><code class="text-yellow-300">bg-white rounded-xl border border-gray-200 overflow-hidden</code><code>"&gt;</code>
<code>    &lt;div class="</code><code class="text-yellow-300">px-5 py-3 bg-gray-50 border-b border-gray-200</code><code>"&gt;</code>
<code>        &lt;h3 class="font-semibold text-gray-800 text-sm"&gt;Header&lt;/h3&gt;</code>
<code>    &lt;/div&gt;</code>
<code>    &lt;div class="p-5"&gt;Content&lt;/div&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>
<code class="text-green-400">&lt;!-- Grid Layout (Responsive) --&gt;</code>
<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>

<code class="text-green-400">&lt;!-- 2 Columns (1 col mobile, 2 cols tablet+) --&gt;</code>
<code>&lt;div class="</code><code class="text-yellow-300">grid md:grid-cols-2 gap-4</code><code>"&gt;</code>
<code>    &lt;div&gt;Column 1&lt;/div&gt;</code>
<code>    &lt;div&gt;Column 2&lt;/div&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- 3 Columns --&gt;</code>
<code>&lt;div class="</code><code class="text-yellow-300">grid md:grid-cols-3 gap-4</code><code>"&gt;</code>
<code>    &lt;div&gt;Column 1&lt;/div&gt;</code>
<code>    &lt;div&gt;Column 2&lt;/div&gt;</code>
<code>    &lt;div&gt;Column 3&lt;/div&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- 4 Columns (2 cols mobile, 4 cols desktop) --&gt;</code>
<code>&lt;div class="</code><code class="text-yellow-300">grid sm:grid-cols-2 lg:grid-cols-4 gap-4</code><code>"&gt;</code>
<code>    &lt;div&gt;Column 1&lt;/div&gt;</code>
<code>    &lt;div&gt;Column 2&lt;/div&gt;</code>
<code>    &lt;div&gt;Column 3&lt;/div&gt;</code>
<code>    &lt;div&gt;Column 4&lt;/div&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- Sidebar Layout (1:3 ratio) --&gt;</code>
<code>&lt;div class="</code><code class="text-yellow-300">grid md:grid-cols-4 gap-4</code><code>"&gt;</code>
<code>    &lt;div&gt;Sidebar&lt;/div&gt;</code>
<code>    &lt;div class="</code><code class="text-cyan-300">md:col-span-3</code><code>"&gt;Main Content&lt;/div&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- 12-Column Grid (like Bootstrap) --&gt;</code>
<code>&lt;div class="</code><code class="text-yellow-300">grid grid-cols-12 gap-4</code><code>"&gt;</code>
<code>    &lt;div class="</code><code class="text-cyan-300">col-span-12 md:col-span-8</code><code>"&gt;8 columns&lt;/div&gt;</code>
<code>    &lt;div class="</code><code class="text-cyan-300">col-span-12 md:col-span-4</code><code>"&gt;4 columns&lt;/div&gt;</code>
<code>    &lt;div class="</code><code class="text-cyan-300">col-span-6 md:col-span-3</code><code>"&gt;3 columns&lt;/div&gt;</code>
<code>    &lt;div class="</code><code class="text-cyan-300">col-span-6 md:col-span-6</code><code>"&gt;6 columns&lt;/div&gt;</code>
<code>    &lt;div class="</code><code class="text-cyan-300">col-span-12 md:col-span-3</code><code>"&gt;3 columns&lt;/div&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>
<code class="text-green-400">&lt;!-- Responsive Breakpoints --&gt;</code>
<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>
<code class="text-green-400">&lt;!-- sm:  640px+  (mobile landscape) --&gt;</code>
<code class="text-green-400">&lt;!-- md:  768px+  (tablet) --&gt;</code>
<code class="text-green-400">&lt;!-- lg:  1024px+ (laptop) --&gt;</code>
<code class="text-green-400">&lt;!-- xl:  1280px+ (desktop) --&gt;</code>
<code class="text-green-400">&lt;!-- 2xl: 1536px+ (large desktop) --&gt;</code></pre>
            </div>
        </div>
    </div>

    <!-- File Upload with Preview -->
    <div id="upload" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">File Upload with Preview</h3>
            <button onclick="toggleCode('upload-code')" class="text-xs px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition">
                <i class="fa-solid fa-code mr-1"></i> ดูโค้ด
            </button>
        </div>
        <div class="p-5">
            <div class="max-w-md">
                <label class="block text-sm text-gray-600 mb-1.5">อัพโหลดรูปภาพ</label>
                <input type="file" id="demo-upload" accept="image/*" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300">
                <p class="text-xs text-gray-400 mt-1">รองรับ JPG, PNG, GIF, WEBP (สูงสุด 2 MB)</p>
                <p id="demo-error" class="text-xs text-red-500 mt-1 hidden"></p>
                <div id="demo-preview" class="mt-3 hidden">
                    <img src="" alt="Preview" class="w-32 h-32 object-cover rounded-lg border">
                    <p id="demo-fileinfo" class="text-xs text-gray-500 mt-1"></p>
                </div>
            </div>
        </div>
        <!-- Code Block -->
        <div id="upload-code" class="hidden">
            <div class="bg-gray-900 text-gray-100 rounded-b-xl">
                <div class="flex items-center justify-between px-4 py-2 border-b border-gray-700">
                    <span class="text-xs text-gray-400">HTML + JavaScript</span>
                    <div class="flex items-center gap-2">
                        <button onclick="copyCode(this)" class="text-xs px-2 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-copy"></i> Copy
                        </button>
                        <button onclick="closeCode('upload-code')" class="text-xs px-2 py-1 bg-gray-700 hover:bg-red-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-xmark"></i> ปิด
                        </button>
                    </div>
                </div>
                <pre class="p-4 text-xs whitespace-pre-wrap break-words"><code class="text-green-400">&lt;!-- HTML --&gt;</code>
<code>&lt;div&gt;</code>
<code>    &lt;label class="block text-sm text-gray-600 mb-1.5"&gt;อัพโหลดรูปภาพ&lt;/label&gt;</code>
<code>    &lt;input type="file" <span class="text-cyan-300">id="imageInput"</span> accept="image/*" </code>
<code>           class="</code><code class="text-yellow-300">w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm ...</code><code>"&gt;</code>
<code>    &lt;p class="text-xs text-gray-400 mt-1"&gt;รองรับ JPG, PNG (สูงสุด 2 MB)&lt;/p&gt;</code>
<code>    &lt;p <span class="text-cyan-300">id="errorMsg"</span> class="</code><code class="text-yellow-300">text-xs text-red-500 mt-1 hidden</code><code>"&gt;&lt;/p&gt;</code>
<code>    &lt;div <span class="text-cyan-300">id="preview"</span> class="</code><code class="text-yellow-300">mt-3 hidden</code><code>"&gt;</code>
<code>        &lt;img src="" alt="Preview" class="w-32 h-32 object-cover rounded-lg border"&gt;</code>
<code>    &lt;/div&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- JavaScript (ใส่ใน $this->data['scripts']) --&gt;</code>
<code class="text-purple-400">&lt;script&gt;</code>
<code class="text-orange-300">const</code> maxFileSize = <span class="text-cyan-300">2 * 1024 * 1024</span>; <code class="text-green-400">// 2MB</code>
<code class="text-orange-300">const</code> allowedTypes = [<span class="text-cyan-300">'image/jpeg', 'image/png', 'image/gif', 'image/webp'</span>];

<code>document.getElementById('imageInput').addEventListener('change', </code><code class="text-orange-300">function</code><code>() {</code>
<code>    </code><code class="text-orange-300">const</code><code> file = </code><code class="text-orange-300">this</code><code>.files[0];</code>
<code>    </code><code class="text-orange-300">const</code><code> errorEl = document.getElementById('errorMsg');</code>
<code>    </code><code class="text-orange-300">const</code><code> preview = document.getElementById('preview');</code>
<code>    </code>
<code>    </code><code class="text-green-400">// Reset</code>
<code>    errorEl.classList.add('hidden');</code>
<code>    preview.classList.add('hidden');</code>
<code>    </code>
<code>    </code><code class="text-orange-300">if</code><code> (!file) </code><code class="text-orange-300">return</code><code>;</code>
<code>    </code>
<code>    </code><code class="text-green-400">// ตรวจสอบขนาด</code>
<code>    </code><code class="text-orange-300">if</code><code> (file.size > maxFileSize) {</code>
<code>        errorEl.textContent = 'ไฟล์มีขนาดเกิน 2 MB';</code>
<code>        errorEl.classList.remove('hidden');</code>
<code>        </code><code class="text-orange-300">this</code><code>.value = ''; </code><code class="text-green-400">// Clear input</code>
<code>        </code><code class="text-orange-300">return</code><code>;</code>
<code>    }</code>
<code>    </code>
<code>    </code><code class="text-green-400">// ตรวจสอบประเภท</code>
<code>    </code><code class="text-orange-300">if</code><code> (!allowedTypes.includes(file.type)) {</code>
<code>        errorEl.textContent = 'รองรับเฉพาะไฟล์รูปภาพ';</code>
<code>        errorEl.classList.remove('hidden');</code>
<code>        </code><code class="text-orange-300">this</code><code>.value = '';</code>
<code>        </code><code class="text-orange-300">return</code><code>;</code>
<code>    }</code>
<code>    </code>
<code>    </code><code class="text-green-400">// แสดง Preview</code>
<code>    </code><code class="text-orange-300">const</code><code> reader = </code><code class="text-orange-300">new</code><code> FileReader();</code>
<code>    reader.onload = </code><code class="text-orange-300">function</code><code>(e) {</code>
<code>        preview.querySelector('img').src = e.target.result;</code>
<code>        preview.classList.remove('hidden');</code>
<code>    };</code>
<code>    reader.readAsDataURL(file);</code>
<code>});</code>
<code class="text-purple-400">&lt;/script&gt;</code></pre>
            </div>
        </div>
    </div>

    <!-- Page-specific JavaScript -->
    <div id="pagejs" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Page-specific JavaScript/CSS</h3>
            <button onclick="toggleCode('pagejs-code')" class="text-xs px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition">
                <i class="fa-solid fa-code mr-1"></i> ดูโค้ด
            </button>
        </div>
        <div class="p-5">
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
                <p class="text-sm text-blue-800 font-medium mb-2">วิธีเพิ่ม JavaScript/CSS เฉพาะหน้า</p>
                <p class="text-sm text-blue-700">ใช้ <code class="bg-blue-100 px-1 rounded">$this->data['scripts']</code> สำหรับ JS และ <code class="bg-blue-100 px-1 rounded">$this->data['styles']</code> สำหรับ CSS</p>
            </div>
        </div>
        <!-- Code Block -->
        <div id="pagejs-code" class="hidden">
            <div class="bg-gray-900 text-gray-100 rounded-b-xl">
                <div class="flex items-center justify-between px-4 py-2 border-b border-gray-700">
                    <span class="text-xs text-gray-400">PHP (ใส่ท้ายไฟล์ View)</span>
                    <div class="flex items-center gap-2">
                        <button onclick="copyCode(this)" class="text-xs px-2 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-copy"></i> Copy
                        </button>
                        <button onclick="closeCode('pagejs-code')" class="text-xs px-2 py-1 bg-gray-700 hover:bg-red-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-xmark"></i> ปิด
                        </button>
                    </div>
                </div>
                <pre class="p-4 text-xs whitespace-pre-wrap break-words"><code class="text-green-400">&lt;!-- views/your-page/index.php --&gt;</code>

<code class="text-green-400">&lt;!-- HTML Content ปกติ --&gt;</code>
<code>&lt;div class="..."&gt;</code>
<code>    ...</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- เพิ่ม CSS เฉพาะหน้า --&gt;</code>
<code class="text-purple-400">&lt;?php</code>
<code class="text-cyan-300">$this->data['styles']</code> = <code class="text-orange-300">&lt;&lt;&lt;HTML</code>
<code>&lt;style&gt;</code>
<code>    .my-custom-class {</code>
<code>        background: #f0f0f0;</code>
<code>    }</code>
<code>&lt;/style&gt;</code>
<code class="text-orange-300">HTML;</code>

<code class="text-green-400">// เพิ่ม JavaScript เฉพาะหน้า</code>
<code class="text-cyan-300">$this->data['scripts']</code> = <code class="text-orange-300">&lt;&lt;&lt;HTML</code>
<code>&lt;script src="https://cdn.example.com/library.js"&gt;&lt;/script&gt;</code>
<code>&lt;script&gt;</code>
<code>document.addEventListener('DOMContentLoaded', function() {</code>
<code>    // Your code here</code>
<code>    console.log('Page loaded!');</code>
<code>});</code>
<code>&lt;/script&gt;</code>
<code class="text-orange-300">HTML;</code>
<code class="text-purple-400">?&gt;</code>

<code class="text-green-400">// ============================================</code>
<code class="text-green-400">// ตัวอย่าง: DataTables</code>
<code class="text-green-400">// ============================================</code>

<code class="text-cyan-300">$this->data['styles']</code> = <code class="text-orange-300">&lt;&lt;&lt;HTML</code>
<code>&lt;link rel="stylesheet" href="https://cdn.datatables.net/2.0.0/css/dataTables.dataTables.min.css"&gt;</code>
<code class="text-orange-300">HTML;</code>

<code class="text-cyan-300">$this->data['scripts']</code> = <code class="text-orange-300">&lt;&lt;&lt;HTML</code>
<code>&lt;script src="https://code.jquery.com/jquery-3.7.1.min.js"&gt;&lt;/script&gt;</code>
<code>&lt;script src="https://cdn.datatables.net/2.0.0/js/dataTables.min.js"&gt;&lt;/script&gt;</code>
<code>&lt;script&gt;</code>
<code>$(document).ready(function() {</code>
<code>    $('#myTable').DataTable({</code>
<code>        language: {</code>
<code>            search: "",</code>
<code>            searchPlaceholder: "ค้นหา...",</code>
<code>            lengthMenu: "_MENU_",</code>
<code>            info: "_START_-_END_ / _TOTAL_",</code>
<code>            zeroRecords: "ไม่พบข้อมูล",</code>
<code>            emptyTable: "ไม่มีข้อมูล"</code>
<code>        },</code>
<code>        pageLength: 10</code>
<code>    });</code>
<code>});</code>
<code>&lt;/script&gt;</code>
<code class="text-orange-300">HTML;</code></pre>
            </div>
        </div>
    </div>

    <!-- DataTables Demo -->
    <div id="datatables" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">DataTables (Live Demo)</h3>
            <button onclick="toggleCode('dt-code')" class="text-xs px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition">
                <i class="fa-solid fa-code mr-1"></i> ดูโค้ด
            </button>
        </div>
        <div class="p-5">
            <!-- Live Demo Table -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <table id="demoTable" class="w-full text-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ชื่อสินค้า</th>
                            <th>หมวดหมู่</th>
                            <th>ราคา</th>
                            <th>สถานะ</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>iPhone 15 Pro Max</td>
                            <td>มือถือ</td>
                            <td>฿52,900</td>
                            <td><span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">พร้อมขาย</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>MacBook Pro 14" M3</td>
                            <td>คอมพิวเตอร์</td>
                            <td>฿69,900</td>
                            <td><span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">พร้อมขาย</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>AirPods Pro 2</td>
                            <td>หูฟัง</td>
                            <td>฿8,990</td>
                            <td><span class="px-2 py-0.5 bg-orange-100 text-orange-700 text-xs rounded-full">สินค้าใกล้หมด</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>iPad Pro 12.9"</td>
                            <td>แท็บเล็ต</td>
                            <td>฿44,900</td>
                            <td><span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">พร้อมขาย</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>Apple Watch Ultra 2</td>
                            <td>นาฬิกา</td>
                            <td>฿31,900</td>
                            <td><span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs rounded-full">สินค้าหมด</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td>Samsung Galaxy S24 Ultra</td>
                            <td>มือถือ</td>
                            <td>฿47,900</td>
                            <td><span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">พร้อมขาย</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>7</td>
                            <td>Sony WH-1000XM5</td>
                            <td>หูฟัง</td>
                            <td>฿12,990</td>
                            <td><span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">พร้อมขาย</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>8</td>
                            <td>Dell XPS 15</td>
                            <td>คอมพิวเตอร์</td>
                            <td>฿59,900</td>
                            <td><span class="px-2 py-0.5 bg-orange-100 text-orange-700 text-xs rounded-full">สินค้าใกล้หมด</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>9</td>
                            <td>Nintendo Switch OLED</td>
                            <td>เกม</td>
                            <td>฿12,490</td>
                            <td><span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">พร้อมขาย</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>10</td>
                            <td>PlayStation 5</td>
                            <td>เกม</td>
                            <td>฿18,990</td>
                            <td><span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs rounded-full">สินค้าหมด</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>11</td>
                            <td>Canon EOS R6 Mark II</td>
                            <td>กล้อง</td>
                            <td>฿89,900</td>
                            <td><span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">พร้อมขาย</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>12</td>
                            <td>GoPro Hero 12</td>
                            <td>กล้อง</td>
                            <td>฿16,500</td>
                            <td><span class="px-2 py-0.5 bg-orange-100 text-orange-700 text-xs rounded-full">สินค้าใกล้หมด</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>13</td>
                            <td>Dyson V15 Detect</td>
                            <td>เครื่องใช้ไฟฟ้า</td>
                            <td>฿27,900</td>
                            <td><span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">พร้อมขาย</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>14</td>
                            <td>LG UltraGear 27" 4K</td>
                            <td>จอมอนิเตอร์</td>
                            <td>฿19,900</td>
                            <td><span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">พร้อมขาย</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>15</td>
                            <td>Bose SoundLink Max</td>
                            <td>ลำโพง</td>
                            <td>฿14,900</td>
                            <td><span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full">พร้อมขาย</span></td>
                            <td>
                                <div class="flex gap-1">
                                    <button class="p-1.5 text-gray-400 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1.5 text-gray-400 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Code Block -->
        <div id="dt-code" class="hidden">
            <div class="bg-gray-900 text-gray-100 rounded-b-xl">
                <div class="flex items-center justify-between px-4 py-2 border-b border-gray-700">
                    <span class="text-xs text-gray-400">PHP + HTML + JavaScript</span>
                    <div class="flex items-center gap-2">
                        <button onclick="copyCode(this)" class="text-xs px-2 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-copy"></i> Copy
                        </button>
                        <button onclick="closeCode('dt-code')" class="text-xs px-2 py-1 bg-gray-700 hover:bg-red-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-xmark"></i> ปิด
                        </button>
                    </div>
                </div>
                <pre class="p-4 text-xs whitespace-pre-wrap break-words"><code class="text-green-400">&lt;!-- ============================================ --&gt;</code>
<code class="text-green-400">&lt;!-- 1. HTML Table Structure --&gt;</code>
<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>

<code>&lt;div class="bg-white rounded-xl border border-gray-200 overflow-hidden"&gt;</code>
<code>    &lt;table <span class="text-cyan-300">id="myTable"</span> class="w-full text-sm" <span class="text-orange-300">style="visibility: hidden;"</span>&gt;</code>
<code>        &lt;thead&gt;</code>
<code>            &lt;tr&gt;</code>
<code>                &lt;th&gt;#&lt;/th&gt;</code>
<code>                &lt;th&gt;ชื่อ&lt;/th&gt;</code>
<code>                &lt;th&gt;ราคา&lt;/th&gt;</code>
<code>                &lt;th&gt;สถานะ&lt;/th&gt;</code>
<code>                &lt;th&gt;&lt;/th&gt; <span class="text-green-400">&lt;!-- Actions column --&gt;</span></code>
<code>            &lt;/tr&gt;</code>
<code>        &lt;/thead&gt;</code>
<code>        &lt;tbody&gt;</code>
<code>            <span class="text-purple-400">&lt;?php foreach ($items as $index =&gt; $item): ?&gt;</span></code>
<code>            &lt;tr&gt;</code>
<code>                &lt;td&gt;<span class="text-purple-400">&lt;?= $index + 1 ?&gt;</span>&lt;/td&gt;</code>
<code>                &lt;td&gt;<span class="text-purple-400">&lt;?= htmlspecialchars($item['name']) ?&gt;</span>&lt;/td&gt;</code>
<code>                &lt;td&gt;฿<span class="text-purple-400">&lt;?= number_format($item['price'], 2) ?&gt;</span>&lt;/td&gt;</code>
<code>                &lt;td&gt;&lt;span class="<span class="text-yellow-300">px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full</span>"&gt;Active&lt;/span&gt;&lt;/td&gt;</code>
<code>                &lt;td&gt;</code>
<code>                    &lt;div class="flex gap-1"&gt;</code>
<code>                        &lt;a href="..." class="<span class="text-yellow-300">p-1.5 text-gray-400 hover:text-blue-600</span>"&gt;&lt;i class="fa-solid fa-eye"&gt;&lt;/i&gt;&lt;/a&gt;</code>
<code>                        &lt;a href="..." class="<span class="text-yellow-300">p-1.5 text-gray-400 hover:text-gray-600</span>"&gt;&lt;i class="fa-solid fa-pen"&gt;&lt;/i&gt;&lt;/a&gt;</code>
<code>                        &lt;button class="<span class="text-yellow-300">p-1.5 text-gray-400 hover:text-red-600</span>"&gt;&lt;i class="fa-solid fa-trash"&gt;&lt;/i&gt;&lt;/button&gt;</code>
<code>                    &lt;/div&gt;</code>
<code>                &lt;/td&gt;</code>
<code>            &lt;/tr&gt;</code>
<code>            <span class="text-purple-400">&lt;?php endforeach; ?&gt;</span></code>
<code>        &lt;/tbody&gt;</code>
<code>    &lt;/table&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>
<code class="text-green-400">&lt;!-- 2. CSS (ใส่ใน $this->data['styles']) --&gt;</code>
<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>

<code class="text-purple-400">&lt;?php</code>
<code class="text-cyan-300">$this->data['styles']</code> = <code class="text-orange-300">&lt;&lt;&lt;HTML</code>
<code>&lt;link rel="stylesheet" href="https://cdn.datatables.net/2.0.0/css/dataTables.dataTables.min.css"&gt;</code>
<code>&lt;style&gt;</code>
<code>    <span class="text-green-400">/* ซ่อนตารางก่อน init */</span></code>
<code>    #myTable { visibility: hidden; }</code>
<code>    #myTable.dt-ready { visibility: visible; }</code>
<code>    </code>
<code>    <span class="text-green-400">/* Minimal Table Style */</span></code>
<code>    table.dataTable { border-collapse: collapse !important; }</code>
<code>    table.dataTable thead th {</code>
<code>        background: transparent;</code>
<code>        border: none !important;</code>
<code>        border-bottom: 1px solid #e5e7eb !important;</code>
<code>        padding: 12px 16px !important;</code>
<code>        font-weight: 500;</code>
<code>        color: #9ca3af;</code>
<code>        font-size: 12px;</code>
<code>    }</code>
<code>    table.dataTable tbody td {</code>
<code>        padding: 12px 16px !important;</code>
<code>        border: none !important;</code>
<code>        border-bottom: 1px solid #f3f4f6 !important;</code>
<code>    }</code>
<code>    table.dataTable tbody tr:hover { background: #fafafa !important; }</code>
<code>    </code>
<code>    <span class="text-green-400">/* Search & Length */</span></code>
<code>    .dt-container .dt-search input {</code>
<code>        border: 1px solid #e5e7eb;</code>
<code>        border-radius: 6px;</code>
<code>        padding: 6px 12px;</code>
<code>        font-size: 13px;</code>
<code>    }</code>
<code>    .dt-container .dt-length select {</code>
<code>        border: 1px solid #e5e7eb;</code>
<code>        border-radius: 6px;</code>
<code>        padding: 6px 10px;</code>
<code>    }</code>
<code>    </code>
<code>    <span class="text-green-400">/* Pagination */</span></code>
<code>    .dt-paging-button {</code>
<code>        border: none !important;</code>
<code>        border-radius: 6px !important;</code>
<code>        padding: 6px 10px !important;</code>
<code>        background: transparent !important;</code>
<code>        color: #6b7280 !important;</code>
<code>    }</code>
<code>    .dt-paging-button:hover { background: #f3f4f6 !important; }</code>
<code>    .dt-paging-button.disabled { opacity: 0.3 !important; }</code>
<code>&lt;/style&gt;</code>
<code class="text-orange-300">HTML;</code>

<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>
<code class="text-green-400">&lt;!-- 3. JavaScript (ใส่ใน $this->data['scripts']) --&gt;</code>
<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>

<code class="text-cyan-300">$this->data['scripts']</code> = <code class="text-orange-300">&lt;&lt;&lt;HTML</code>
<code>&lt;script src="https://code.jquery.com/jquery-3.7.1.min.js"&gt;&lt;/script&gt;</code>
<code>&lt;script src="https://cdn.datatables.net/2.0.0/js/dataTables.min.js"&gt;&lt;/script&gt;</code>
<code>&lt;script&gt;</code>
<code>$(document).ready(function() {</code>
<code>    $('#myTable').DataTable({</code>
<code>        </code>
<code>        <span class="text-green-400">// ภาษาไทย</span></code>
<code>        <span class="text-cyan-300">language</span>: {</code>
<code>            search: "",                    <span class="text-green-400">// ไม่แสดงคำว่า Search</span></code>
<code>            searchPlaceholder: "ค้นหา...", <span class="text-green-400">// Placeholder</span></code>
<code>            lengthMenu: "_MENU_",          <span class="text-green-400">// แสดงแค่ dropdown</span></code>
<code>            info: "_START_-_END_ / _TOTAL_",</code>
<code>            infoEmpty: "0",</code>
<code>            infoFiltered: "",</code>
<code>            zeroRecords: "ไม่พบข้อมูล",</code>
<code>            emptyTable: "ไม่มีข้อมูล",</code>
<code>            paginate: {</code>
<code>                first: '&lt;i class="fa-solid fa-angles-left"&gt;&lt;/i&gt;',</code>
<code>                last: '&lt;i class="fa-solid fa-angles-right"&gt;&lt;/i&gt;',</code>
<code>                next: '&lt;i class="fa-solid fa-chevron-right"&gt;&lt;/i&gt;',</code>
<code>                previous: '&lt;i class="fa-solid fa-chevron-left"&gt;&lt;/i&gt;'</code>
<code>            }</code>
<code>        },</code>
<code>        </code>
<code>        <span class="text-cyan-300">pageLength</span>: 10,   <span class="text-green-400">// จำนวนแถวต่อหน้า (default)</span></code>
<code>        <span class="text-cyan-300">order</span>: [],        <span class="text-green-400">// ไม่ sort เริ่มต้น (ใช้ลำดับจาก PHP)</span></code>
<code>        </code>
<code>        <span class="text-green-400">// กำหนดคอลัมน์</span></code>
<code>        <span class="text-cyan-300">columnDefs</span>: [</code>
<code>            { orderable: false, targets: [0, -1] }, <span class="text-green-400">// ปิด sort คอลัมน์แรกและสุดท้าย</span></code>
<code>            { width: "50px", targets: 0 },         <span class="text-green-400">// กำหนดความกว้าง</span></code>
<code>            { width: "100px", targets: -1 }        <span class="text-green-400">// คอลัมน์ Actions</span></code>
<code>        ],</code>
<code>        </code>
<code>        <span class="text-green-400">// Callback หลัง draw</span></code>
<code>        <span class="text-cyan-300">drawCallback</span>: function() {</code>
<code>            <span class="text-green-400">// บังคับสีปุ่ม pagination ที่ active</span></code>
<code>            $('.dt-paging-button.current').css({</code>
<code>                'color': '#fff',</code>
<code>                'background': '#111827'</code>
<code>            });</code>
<code>        },</code>
<code>        </code>
<code>        <span class="text-green-400">// Callback หลัง init เสร็จ</span></code>
<code>        <span class="text-cyan-300">initComplete</span>: function() {</code>
<code>            $('#myTable').addClass('dt-ready'); <span class="text-green-400">// แสดงตาราง</span></code>
<code>        }</code>
<code>    });</code>
<code>});</code>
<code>&lt;/script&gt;</code>
<code class="text-orange-300">HTML;</code>
<code class="text-purple-400">?&gt;</code></pre>
            </div>
        </div>
    </div>

    <!-- Summernote Editor -->
    <div id="summernote" class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Summernote Editor (Live Demo)</h3>
            <button onclick="toggleCode('summernote-code')" class="text-xs px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition">
                <i class="fa-solid fa-code mr-1"></i> ดูโค้ด
            </button>
        </div>
        <div class="p-5">
            <!-- Live Demo -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">รายละเอียดสินค้า</label>
                <textarea id="summernoteDemo"></textarea>
            </div>
            <p class="text-xs text-gray-400"><i class="fa-solid fa-circle-info mr-1"></i> WYSIWYG Editor สำหรับแก้ไขข้อความแบบ Rich Text</p>
        </div>
        <!-- Code Block -->
        <div id="summernote-code" class="hidden">
            <div class="bg-gray-900 text-gray-100 rounded-b-xl">
                <div class="flex items-center justify-between px-4 py-2 border-b border-gray-700">
                    <span class="text-xs text-gray-400">PHP + HTML + JavaScript</span>
                    <div class="flex items-center gap-2">
                        <button onclick="copyCode(this)" class="text-xs px-2 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-copy"></i> Copy
                        </button>
                        <button onclick="closeCode('summernote-code')" class="text-xs px-2 py-1 bg-gray-700 hover:bg-red-600 text-gray-300 rounded transition inline-flex items-center gap-1">
                            <i class="fa-solid fa-xmark"></i> ปิด
                        </button>
                    </div>
                </div>
                <pre class="p-4 text-xs overflow-x-auto whitespace-pre-wrap break-words"><code class="text-green-400">&lt;!-- ============================================ --&gt;</code>
<code class="text-green-400">&lt;!-- 1. เพิ่ม CSS ใน $this->data['styles'] --&gt;</code>
<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>

<code class="text-purple-400">&lt;?php</code>
<code class="text-cyan-300">$this->data['styles']</code> = <code class="text-orange-300">&lt;&lt;&lt;HTML</code>
<code class="text-green-400">&lt;!-- Summernote CSS --&gt;</code>
<code>&lt;link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet"&gt;</code>
<code>&lt;style&gt;</code>
<code>    <span class="text-green-400">/* Minimal Summernote Style */</span></code>
<code>    .note-editor.note-frame {</code>
<code>        border: 1px solid #e5e7eb !important;</code>
<code>        border-radius: 8px !important;</code>
<code>        overflow: hidden;</code>
<code>    }</code>
<code>    .note-editor .note-toolbar {</code>
<code>        background: #f9fafb !important;</code>
<code>        border-bottom: 1px solid #e5e7eb !important;</code>
<code>        padding: 8px !important;</code>
<code>    }</code>
<code>    .note-editor .note-editing-area .note-editable {</code>
<code>        background: #fff;</code>
<code>        padding: 16px !important;</code>
<code>        min-height: 200px;</code>
<code>    }</code>
<code>    .note-btn { border-radius: 4px !important; }</code>
<code>&lt;/style&gt;</code>
<code class="text-orange-300">HTML;</code>
<code class="text-purple-400">?&gt;</code>

<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>
<code class="text-green-400">&lt;!-- 2. HTML Form --&gt;</code>
<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>

<code>&lt;div class="mb-4"&gt;</code>
<code>    &lt;label class="<span class="text-yellow-300">block text-sm font-medium text-gray-700 mb-2</span>"&gt;รายละเอียด&lt;/label&gt;</code>
<code>    &lt;textarea <span class="text-cyan-300">id="myEditor"</span> name="description"&gt;<span class="text-purple-400">&lt;?= htmlspecialchars($item['description'] ?? '') ?&gt;</span>&lt;/textarea&gt;</code>
<code>&lt;/div&gt;</code>

<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>
<code class="text-green-400">&lt;!-- 3. เพิ่ม JavaScript ใน $this->data['scripts'] --&gt;</code>
<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>

<code class="text-purple-400">&lt;?php</code>
<code class="text-cyan-300">$this->data['scripts']</code> = <code class="text-orange-300">&lt;&lt;&lt;HTML</code>
<code class="text-green-400">&lt;!-- ต้องมี jQuery ก่อน --&gt;</code>
<code>&lt;script src="https://code.jquery.com/jquery-3.7.1.min.js"&gt;&lt;/script&gt;</code>
<code>&lt;script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"&gt;&lt;/script&gt;</code>
<code>&lt;script&gt;</code>
<code>$(document).ready(function() {</code>
<code>    $('#myEditor').summernote({</code>
<code>        <span class="text-cyan-300">height</span>: 200,          <span class="text-green-400">// ความสูง</span></code>
<code>        <span class="text-cyan-300">placeholder</span>: 'พิมพ์รายละเอียด...',</code>
<code>        <span class="text-cyan-300">tabsize</span>: 2,</code>
<code>        </code>
<code>        <span class="text-green-400">// Toolbar ที่ต้องการแสดง</span></code>
<code>        <span class="text-cyan-300">toolbar</span>: [</code>
<code>            ['style', ['style']],           <span class="text-green-400">// Paragraph</span></code>
<code>            ['font', ['bold', 'italic', 'underline', 'clear']],</code>
<code>            ['color', ['color']],</code>
<code>            ['para', ['ul', 'ol', 'paragraph']],</code>
<code>            ['table', ['table']],</code>
<code>            ['insert', ['link', 'picture']],</code>
<code>            ['view', ['fullscreen', 'codeview']]</code>
<code>        ],</code>
<code>        </code>
<code>        <span class="text-green-400">// Callbacks</span></code>
<code>        <span class="text-cyan-300">callbacks</span>: {</code>
<code>            onChange: function(contents) {</code>
<code>                console.log('Content changed:', contents.length);</code>
<code>            },</code>
<code>            onImageUpload: function(files) {</code>
<code>                <span class="text-green-400">// Handle image upload here</span></code>
<code>                console.log('Image uploaded:', files);</code>
<code>            }</code>
<code>        }</code>
<code>    });</code>
<code>});</code>
<code>&lt;/script&gt;</code>
<code class="text-orange-300">HTML;</code>
<code class="text-purple-400">?&gt;</code>

<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>
<code class="text-green-400">&lt;!-- 4. อ่านค่าจาก Summernote --&gt;</code>
<code class="text-green-400">&lt;!-- ============================================ --&gt;</code>

<code class="text-green-400">// JavaScript - อ่านค่า</code>
<code>var content = $('#myEditor').summernote('code');</code>
<code></code>
<code class="text-green-400">// JavaScript - เซ็ตค่า</code>
<code>$('#myEditor').summernote('code', '&lt;p&gt;Hello World&lt;/p&gt;');</code>
<code></code>
<code class="text-green-400">// JavaScript - Reset</code>
<code>$('#myEditor').summernote('reset');</code>
<code></code>
<code class="text-green-400">// JavaScript - Disable/Enable</code>
<code>$('#myEditor').summernote('disable');</code>
<code>$('#myEditor').summernote('enable');</code></pre>
            </div>
        </div>
    </div>

</div>

<?php 
$this->data['styles'] = <<<HTML
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.0/css/dataTables.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    /* Hide table before init */
    #demoTable { visibility: hidden; }
    #demoTable.dt-ready { visibility: visible; }
    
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
    
    /* Summernote Editor - Anti-flicker */
    #summernoteDemo { visibility: hidden; height: 0; }
    .note-editor.note-frame {
        border: 1px solid #e5e7eb !important;
        border-radius: 8px !important;
        overflow: hidden;
        opacity: 0;
        transition: opacity 0.2s ease;
    }
    .note-editor.note-frame.sn-ready {
        opacity: 1;
    }
    .note-editor .note-toolbar {
        background: #f9fafb !important;
        border-bottom: 1px solid #e5e7eb !important;
        padding: 8px !important;
    }
    .note-editor .note-editing-area .note-editable {
        background: #fff;
        padding: 16px !important;
        min-height: 200px;
    }
    .note-btn { 
        border-radius: 4px !important; 
        border: 1px solid #e5e7eb !important;
    }
    .note-btn:hover { background: #f3f4f6 !important; }
    .note-btn.active { background: #e5e7eb !important; }
    .note-dropdown-menu { border-radius: 8px !important; }
</style>
HTML;

$this->data['scripts'] = <<<HTML
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.0/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
<script>
// DataTables Demo
$(document).ready(function() {
    if ($('#demoTable').length === 0) return;
    var table = $('#demoTable').DataTable({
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
            { orderable: false, targets: [0, -1] },
            { width: "50px", targets: 0 },
            { width: "100px", targets: -1 }
        ],
        drawCallback: function() {
            $('.dt-paging-button.current').css({'color':'#fff','background':'#111827'});
        },
        initComplete: function() {
            $('#demoTable').addClass('dt-ready');
        }
    });
    
    // Summernote Editor Demo
    if ($('#summernoteDemo').length > 0) {
        $('#summernoteDemo').summernote({
            height: 200,
            placeholder: 'พิมพ์รายละเอียด...',
            tabsize: 2,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'codeview']]
            ],
            callbacks: {
                onInit: function() {
                    $('.note-editor.note-frame').addClass('sn-ready');
                }
            }
        });
    }
});

// Demo upload preview
var demoUploadEl = document.getElementById('demo-upload');
if (demoUploadEl) {
    demoUploadEl.addEventListener('change', function() {
        var file = this.files[0];
        var errorEl = document.getElementById('demo-error');
        var preview = document.getElementById('demo-preview');
        var fileinfo = document.getElementById('demo-fileinfo');
        var maxSize = 2 * 1024 * 1024;
        var allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        errorEl.classList.add('hidden');
        preview.classList.add('hidden');
        
        if (!file) return;
        
        if (file.size > maxSize) {
            errorEl.textContent = 'ไฟล์มีขนาด ' + (file.size / 1048576).toFixed(2) + ' MB เกินขนาดที่กำหนด (สูงสุด 2 MB)';
            errorEl.classList.remove('hidden');
            this.value = '';
            return;
        }
        
        if (!allowedTypes.includes(file.type)) {
            errorEl.textContent = 'รองรับเฉพาะไฟล์รูปภาพ (JPG, PNG, GIF, WEBP)';
            errorEl.classList.remove('hidden');
            this.value = '';
            return;
        }
        
        var reader = new FileReader();
        reader.onload = function(e) {
            preview.querySelector('img').src = e.target.result;
            fileinfo.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });
}

function toggleCode(id) {
    const el = document.getElementById(id);
    const isHidden = el.classList.contains('hidden');
    
    el.classList.toggle('hidden');
    
    // Scroll to code block when opening
    if (isHidden) {
        setTimeout(() => {
            el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 100);
    }
}

function closeCode(id) {
    document.getElementById(id).classList.add('hidden');
}

function copyCode(btn) {
    const pre = btn.closest('.bg-gray-900').querySelector('pre');
    const text = pre.textContent;
    
    navigator.clipboard.writeText(text).then(() => {
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check"></i> Copied!';
        btn.classList.add('bg-green-600');
        btn.classList.remove('bg-gray-700', 'hover:bg-gray-600');
        
        setTimeout(() => {
            btn.innerHTML = originalText;
            btn.classList.remove('bg-green-600');
            btn.classList.add('bg-gray-700', 'hover:bg-gray-600');
        }, 1500);
    });
}
</script>
HTML;
?>
