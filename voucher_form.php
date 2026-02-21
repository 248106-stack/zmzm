<?php
include 'includes/header.php';
include 'includes/sidebar.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'in';
$title = ($type == 'in') ? 'سند إدخال بضاعة' : 'سند إخراج بضاعة';
$color = ($type == 'in') ? '#16a34a' : '#dc2626';

// Get next voucher number
$v_query = "SELECT MAX(id) as max_id FROM vouchers";
$v_result = $conn->query($v_query);
$next_id = ($v_result->fetch_assoc()['max_id'] ?? 0) + 1;
$voucher_no = ($type == 'in' ? 'IN-' : 'OUT-') . str_pad($next_id, 4, '0', STR_PAD_LEFT);

// Fetch Companies
$companies = $conn->query("SELECT * FROM companies ORDER BY name ASC");
?>

<div class="card" style="padding: 0; overflow: hidden; border: none; box-shadow: var(--box-shadow);">
    <div
        style="background: <?php echo $color; ?>; padding: 25px 35px; color: #fff; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="margin: 0; font-size: 1.6rem;"><i class="fas fa-file-invoice"></i> <?php echo $title; ?></h2>
            <p style="margin: 5px 0 0; opacity: 0.8; font-size: 0.9rem;">إدارة المخزون - شركة زمزم للصناعات البلاستيكية
            </p>
        </div>
        <div style="text-align: left;">
            <div style="font-size: 0.8rem; opacity: 0.9;">رقم السند الرقمي</div>
            <div style="font-size: 1.4rem; font-weight: 700; font-family: monospace;"><?php echo $voucher_no; ?></div>
        </div>
    </div>

    <form id="voucherForm" action="actions_voucher.php" method="POST" style="padding: 35px;">
        <input type="hidden" name="action" value="create">
        <input type="hidden" name="type" value="<?php echo $type; ?>">
        <input type="hidden" name="voucher_no" value="<?php echo $voucher_no; ?>">

        <div class="grid"
            style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 40px;">
            <div class="form-group">
                <label style="color: #64748b; font-weight: 700; margin-bottom: 8px; display: block;">📅 تاريخ
                    السند</label>
                <input type="text" name="date" class="form-control" value="" required placeholder="YYYY-MM-DD"
                    style="border: 2px solid #e2e8f0; padding: 12px; border-radius: 10px; font-weight: 600;">
                <small style="color:#64748b;">تنسيق التاريخ: سنة-شهر-يوم (مثال: 2024-02-20)</small>
            </div>
            <div class="form-group">
                <label style="color: #64748b; font-weight: 700; margin-bottom: 8px; display: block;">🏢 المورد /
                    الشركة</label>
                <select name="company_id" class="form-control" required
                    style="border: 2px solid #e2e8f0; padding: 12px; border-radius: 10px; font-weight: 600;">
                    <option value="">-- اختر الجهة المستهدفة --</option>
                    <?php while ($c = $companies->fetch_assoc()): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label style="color: #64748b; font-weight: 700; margin-bottom: 8px; display: block;">👤 الموظف
                    المسؤول</label>
                <input type="text" class="form-control" value="<?php echo $_SESSION['fullname']; ?>" readonly
                    style="background: #f8fafc; border: 2px solid #e2e8f0; padding: 12px; border-radius: 10px; color: #64748b;">
            </div>
        </div>

        <!-- Professional Search & Auto-Add -->
        <div
            style="background: #f1f5f9; padding: 25px; border-radius: 15px; margin-bottom: 35px; border: 2px dashed #cbd5e1; position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <label style="font-weight: 700; color: #334155; font-size: 1.1rem;">🔍 تحكم في المخزون (إضافة
                    أصناف)</label>
                <span style="font-size: 0.8rem; color: #64748b;">يمكنك استخدام قارئ الباركود أو البحث اليدوي</span>
            </div>
            <div style="display: flex; gap: 15px;">
                <div style="flex: 1; position: relative;">
                    <i class="fas fa-barcode"
                        style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: var(--primary-color);"></i>
                    <input type="text" id="productSearch" class="form-control"
                        placeholder="ابحث بالاسم أو امسح الباركود لإضافة الصنف تلقائياً..."
                        style="padding: 15px 45px 15px 15px; border: 2px solid var(--primary-color); border-radius: 12px; font-size: 1rem; width: 100%;">
                </div>
                <button type="button" class="btn btn-primary"
                    style="padding: 0 30px; border-radius: 12px; font-weight: 700;" onclick="focusSearch()">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <div id="searchResults"
                style="position: absolute; top: 100%; left: 25px; right: 25px; background: #fff; border: 1px solid #e2e8f0; z-index: 1000; border-radius: 0 0 12px 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); display: none; max-height: 250px; overflow-y: auto;">
            </div>
        </div>

        <div class="table-container"
            style="border: 2px solid #e2e8f0; border-radius: 15px; overflow: hidden; margin-bottom: 30px;">
            <table id="itemsTable" style="margin: 0;">
                <thead style="background: #f8fafc;">
                    <tr>
                        <th style="width: 50px; padding: 15px;">#</th>
                        <th style="width: 140px; padding: 15px;">الباركود / الكود</th>
                        <th style="padding: 15px;">وصف الصنف / المنتج</th>
                        <th style="width: 100px; padding: 15px;">الوحدة</th>
                        <th style="width: 130px; padding: 15px;">الكمية</th>
                        <th style="padding: 15px;">أية ملاحظات</th>
                        <th style="width: 60px; padding: 15px;">لحذف</th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                    <!-- Dynamic rows here -->
                </tbody>
                <tfoot style="background: #f1f5f9;">
                    <tr>
                        <td colspan="4" style="text-align: left; font-weight: 700; padding: 20px; font-size: 1.1rem;">
                            إجمالي كميات السند:</td>
                        <td colspan="1"
                            style="font-size: 1.4rem; font-weight: 800; color: <?php echo $color; ?>; padding: 20px;">
                            <span id="grandTotal">0</span>
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="form-group" style="margin-bottom: 40px;">
            <label style="color: #64748b; font-weight: 700; margin-bottom: 10px; display: block;">📝 البيان العام
                للسند</label>
            <textarea name="notes" class="form-control" rows="3"
                placeholder="اكتب هنا أية تفاصيل إضافية حول هذا السند..."
                style="border: 2px solid #e2e8f0; border-radius: 12px; padding: 15px;"></textarea>
        </div>

        <div
            style="display: flex; justify-content: flex-end; gap: 15px; border-top: 1px solid #e2e8f0; padding-top: 30px;">
            <button type="button" class="btn" onclick="location.href='index.php'"
                style="background: #f1f5f9; color: #475569; padding: 12px 30px; border-radius: 10px;">إلغاء
                العملية</button>
            <button type="submit" class="btn btn-primary"
                style="padding: 12px 50px; border-radius: 10px; font-weight: 700; font-size: 1.1rem; box-shadow: 0 5px 15px rgba(22, 163, 74, 0.2);">
                <i class="fas fa-check-circle"></i> اعتماد السند وطباعته
            </button>
        </div>
    </form>
</div>

<script>
    let rowCount = 0;
    const searchInput = document.getElementById('productSearch');
    const searchResults = document.getElementById('searchResults');

    // Focus search on load
    window.onload = () => searchInput.focus();
    function focusSearch() { searchInput.focus(); }

    // Handle search input
    searchInput.addEventListener('input', async (e) => {
        const val = e.target.value.trim();
        if (val.length < 2) {
            searchResults.style.display = 'none';
            return;
        }

        try {
            const response = await fetch(`get_products_list.php?q=${encodeURIComponent(val)}`);
            const products = await response.json();

            if (products.length > 0) {
                // AUTO-ADD for exact barcode match
                const exactMatch = products.find(p => p.barcode === val);
                if (exactMatch) {
                    addProductToTable(exactMatch);
                    return;
                }

                searchResults.innerHTML = products.map((p, idx) => `
                    <div class="search-item" onclick='addProductToTable(${JSON.stringify(p)})' 
                         style="padding: 12px 20px; cursor: pointer; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; transition: background 0.2s;">
                        <div style="display: flex; flex-direction: column;">
                            <span style="font-weight: 700; color: #1e293b;">${p.name}</span>
                            <span style="color: #64748b; font-size: 0.8rem;">📦 ${p.unit || 'وحدة'}</span>
                        </div>
                        <div style="text-align: left;">
                            <span style="background: #e2e8f0; color: #475569; padding: 3px 10px; border-radius: 5px; font-family: monospace; font-size: 0.85rem;">${p.barcode || 'N/A'}</span>
                            <div style="font-size: 0.75rem; color: #334155; margin-top: 3px;">مخزون: <b>${p.quantity}</b></div>
                        </div>
                    </div>
                `).join('');
                searchResults.style.display = 'block';
            } else {
                searchResults.style.display = 'none';
            }
        } catch (err) {
            console.error(err);
        }
    });

    // Handle Keyboard Navigation for Search
    searchInput.addEventListener('keydown', (e) => {
        const items = searchResults.querySelectorAll('.search-item');
        if (items.length === 0) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            // Implement simple focus logic if needed
        }
    });

    // Close search results when clicking outside
    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target)) {
            searchResults.style.display = 'none';
        }
    });

    function addProductToTable(p) {
        searchResults.style.display = 'none';
        searchInput.value = '';
        searchInput.focus();

        // Already in table? Increment Qty.
        const existingRow = Array.from(document.querySelectorAll('input[name="product_ids[]"]'))
            .find(input => input.value == p.id);

        if (existingRow) {
            const qtyInput = existingRow.closest('tr').querySelector('.q-input');
            qtyInput.value = parseInt(qtyInput.value || 0) + 1;
            calculateTotal();
            qtyInput.select();
            qtyInput.focus();
            return;
        }

        addRow(p);
    }

    function addRow(product = null) {
        rowCount++;
        const tbody = document.getElementById('itemsBody');
        const row = document.createElement('tr');
        row.id = `row_${rowCount}`;
        row.style.animation = 'fadeIn 0.3s ease';
        row.innerHTML = `
            <td style="padding: 12px; color: #64748b;">${rowCount}</td>
            <td style="padding: 12px;">
                <input type="hidden" name="product_ids[]" value="${product ? product.id : ''}">
                <input type="text" class="form-control" value="${product ? (product.barcode || '') : ''}" readonly style="background: #f8fafc; border: none; font-family: monospace;">
            </td>
            <td style="padding: 12px;">
                <input type="text" class="form-control" value="${product ? product.name : ''}" readonly style="background: #f8fafc; border: none; font-weight: 700; color: #1e293b;">
            </td>
            <td style="padding: 12px;">
                <input type="text" class="form-control" value="${product ? (product.unit || 'قطع') : ''}" readonly style="background: #f8fafc; border: none; text-align: center;">
            </td>
            <td style="padding: 12px;">
                <input type="number" name="quantities[]" class="form-control q-input" min="1" step="1" required oninput="calculateTotal()" placeholder="0" value="1" 
                       style="border: 2px solid #cbd5e1; font-weight: 800; font-size: 1.1rem; text-align: center;">
                ${'<?php echo $type; ?>' === 'out' ? `<div style="font-size: 0.7rem; color: #dc2626; margin-top: 5px; text-align: center;">المتوفر: ${product ? product.quantity : 0}</div>` : ''}
            </td>
            <td style="padding: 12px;">
                <input type="text" name="item_notes[]" class="form-control" placeholder="..." style="border: 1px solid #e2e8f0; font-size: 0.9rem;">
            </td>
            <td style="padding: 12px; text-align: center;">
                <button type="button" class="btn" onclick="removeRow(${rowCount})" style="color: #ef4444; width: 35px; height: 35px; border-radius: 50%; padding: 0; display: flex; align-items: center; justify-content: center; background: #fee2e2;">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
        calculateTotal();

        // Focus the quantity input of the new row
        const newQtyInput = row.querySelector('.q-input');
        newQtyInput.focus();
        newQtyInput.select();
    }

    function removeRow(id) {
        const row = document.getElementById(`row_${id}`);
        row.style.opacity = '0';
        setTimeout(() => {
            row.remove();
            calculateTotal();
            reIndex();
        }, 200);
    }

    function reIndex() {
        const rows = document.querySelectorAll('#itemsBody tr');
        rows.forEach((row, index) => {
            row.cells[0].innerText = index + 1;
        });
    }

    function calculateTotal() {
        let total = 0;
        const inputs = document.querySelectorAll('.q-input');
        inputs.forEach(input => {
            total += parseInt(input.value || 0);
        });
        document.getElementById('grandTotal').innerText = total.toLocaleString();
    }

    // Barcode Enter Handler
    searchInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const firstItem = searchResults.querySelector('.search-item');
            if (firstItem) firstItem.click();
        }
    });

    // Final Validation
    document.getElementById('voucherForm').onsubmit = function (e) {
        const rows = document.querySelectorAll('#itemsBody tr');
        if (rows.length === 0) {
            alert('❌ لا يمكن حفظ سند فارغ! يرجى إضافة صنف واحد على الأقل.');
            e.preventDefault();
            return false;
        }

        if ('<?php echo $type; ?>' === 'out') {
            for (let row of rows) {
                const qtyInput = row.querySelector('.q-input');
                const qty = parseInt(qtyInput.value);
                const stockMsg = row.cells[4].innerText || '0';
                const stockMatch = stockMsg.match(/\d+/);
                const stock = stockMatch ? parseInt(stockMatch[0]) : 0;

                if (qty > stock) {
                    alert(`⚠️ عذراً! الكمية المطلوبة للصنف (${row.cells[2].querySelector('input').value}) تتجاوز المخزون المتاح (${stock}).`);
                    qtyInput.focus();
                    e.preventDefault();
                    return false;
                }
            }
        }
    };
</script>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .search-item:hover {
        background: #f8fafc !important;
    }

    #itemsBody tr:nth-child(even) {
        background-color: #f8fafc;
    }

    #itemsBody tr:hover {
        background-color: #f1f5f9;
    }
</style>

<?php include 'includes/footer.php'; ?>