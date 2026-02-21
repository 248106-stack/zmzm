<?php
include 'includes/header.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: products.php?err=unauthorized");
    exit;
}
include 'includes/sidebar.php';

// Get filters
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
$company_id = isset($_GET['company_id']) ? intval($_GET['company_id']) : 0;
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';

// Fetch products for dropdown
$products_list = $conn->query("SELECT id, name FROM products ORDER BY name ASC");
$companies_list = $conn->query("SELECT id, name FROM companies ORDER BY name ASC");

// Build query
$where = [];
if ($product_id)
    $where[] = "m.product_id = $product_id";
if ($company_id)
    $where[] = "p.company_id = $company_id";
if ($from_date)
    $where[] = "DATE(m.created_at) >= '$from_date'";
if ($to_date)
    $where[] = "DATE(m.created_at) <= '$to_date'";

$where_clause = $where ? "WHERE " . implode(" AND ", $where) : "";

$query = "SELECT m.*, p.name as product_name, p.barcode, c.name as company_name,
          DATE(m.created_at) as date_only,
          YEAR(m.created_at) as year,
          MONTH(m.created_at) as month,
          DAY(m.created_at) as day
          FROM movements m
          LEFT JOIN products p ON m.product_id = p.id
          LEFT JOIN companies c ON p.company_id = c.id
          $where_clause
          ORDER BY m.created_at ASC";
$result = $conn->query($query);

// Group by year -> month -> day
$ledger = [];
while ($row = $result->fetch_assoc()) {
    $year = $row['year'];
    $month = $row['month'];
    $day = $row['day'];

    if (!isset($ledger[$year]))
        $ledger[$year] = [];
    if (!isset($ledger[$year][$month]))
        $ledger[$year][$month] = [];
    if (!isset($ledger[$year][$month][$day]))
        $ledger[$year][$month][$day] = [];

    $ledger[$year][$month][$day][] = $row;
}

$months_ar = [
    1 => 'يناير',
    2 => 'فبراير',
    3 => 'مارس',
    4 => 'أبريل',
    5 => 'مايو',
    6 => 'يونيو',
    7 => 'يوليو',
    8 => 'أغسطس',
    9 => 'سبتمبر',
    10 => 'أكتوبر',
    11 => 'نوفمبر',
    12 => 'ديسمبر'
];
?>

<style>
    @media print {

        /* Hide navigation elements */
        .no-print,
        .sidebar,
        .header,
        nav,
        .navbar {
            display: none !important;
        }

        /* Force wrapper and main content to be visible and full-width */
        .wrapper,
        .main-content,
        .container,
        .card {
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 10px !important;
            box-shadow: none !important;
            border: none !important;
        }

        /* Ensure all text content is visible */
        body,
        div,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        p,
        span,
        td,
        th,
        table {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            color: #000 !important;
        }

        /* Tables need special handling */
        table {
            display: table !important;
            width: 100% !important;
            border-collapse: collapse !important;
        }

        thead {
            display: table-header-group !important;
        }

        tbody {
            display: table-row-group !important;
        }

        tr {
            display: table-row !important;
            page-break-inside: avoid !important;
        }

        td,
        th {
            display: table-cell !important;
            border: 1px solid #ddd !important;
            padding: 8px !important;
        }

        /* Preserve badge colors */
        .badge-success {
            background: #dcfce7 !important;
            color: #16a34a !important;
            padding: 2px 8px !important;
            border: 1px solid #16a34a !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .badge-warning {
            background: #fee2e2 !important;
            color: #dc2626 !important;
            padding: 2px 8px !important;
            border: 1px solid #dc2626 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
        <h2 style="margin:0;"><i class="fas fa-file-invoice"></i> كشف حساب المنتجات</h2>
        <button onclick="window.print()" class="btn btn-primary no-print" style="padding:10px 25px;">
            <i class="fas fa-print"></i> طباعة الكشف
        </button>
    </div>

    <form method="GET" class="grid no-print"
        style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:15px; margin-bottom:30px; padding:20px; background:#f9fafb; border-radius:10px;">
        <div class="form-group" style="position:relative;">
            <label style="color:#64748b; font-weight:700;">🔍 البحث عن صنف</label>
            <input type="text" id="ledgerSearch" class="form-control" placeholder="اكتب اسم الصنف أو الباركود..."
                style="padding:10px; border-radius:8px; border:1px solid #e2e8f0;">
            <input type="hidden" name="product_id" id="selectedProductId" value="<?php echo $product_id ?: ''; ?>">
            <div id="ledgerSearchResults"
                style="position:absolute; top:100%; left:0; right:0; background:#fff; border:1px solid #e2e8f0; z-index:1000; display:none; max-height:200px; overflow-y:auto; border-radius:0 0 8px 8px; box-shadow:0 5px 15px rgba(0,0,0,0.1);">
            </div>
            <?php if ($product_id):
                $curr = $conn->query("SELECT name FROM products WHERE id = $product_id")->fetch_assoc();
                ?>
                <div style="margin-top:5px; font-size:0.8rem; color:var(--primary-color);">محدد حالياً:
                    <b><?php echo $curr['name']; ?></b>
                </div>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label>الشركة</label>
            <select name="company_id" class="form-control">
                <option value="">جميع الشركات</option>
                <?php while ($c = $companies_list->fetch_assoc()): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo $company_id == $c['id'] ? 'selected' : ''; ?>>
                        <?php echo $c['name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label>من تاريخ</label>
            <input type="text" name="from_date" class="form-control" value="<?php echo $from_date; ?>"
                placeholder="YYYY-MM-DD">
        </div>
        <div class="form-group">
            <label>إلى تاريخ</label>
            <input type="text" name="to_date" class="form-control" value="<?php echo $to_date; ?>"
                placeholder="YYYY-MM-DD">
        </div>
        <div class="form-group" style="display:flex; align-items:end;">
            <button type="submit" class="btn btn-primary" style="width:100%;">
                <i class="fas fa-filter"></i> تطبيق الفلتر
            </button>
        </div>
    </form>

    <?php if (empty($ledger)): ?>
        <div style="text-align:center; padding:60px; color:#999;">
            <i class="fas fa-inbox" style="font-size:4rem; opacity:0.3; display:block; margin-bottom:20px;"></i>
            لا توجد حركات تطابق معايير البحث
        </div>
    <?php else: ?>
        <?php foreach ($ledger as $year => $months): ?>
            <div style="margin-bottom:40px;">
                <h3
                    style="background:var(--primary-color); color:#fff; padding:12px 20px; border-radius:8px; margin-bottom:20px;">
                    <i class="fas fa-calendar"></i> السنة:
                    <?php echo $year; ?>
                </h3>

                <?php foreach ($months as $month => $days): ?>
                    <div style="margin-right:20px; margin-bottom:30px;">
                        <h4
                            style="background:#f3f4f6; padding:10px 15px; border-right:4px solid var(--primary-color); margin-bottom:15px;">
                            <i class="fas fa-calendar-days"></i>
                            <?php echo $months_ar[$month]; ?>
                        </h4>

                        <?php foreach ($days as $day => $movements): ?>
                            <div style="margin-right:40px; margin-bottom:20px;">
                                <div
                                    style="background:#fef3c7; padding:8px 12px; border-radius:6px; font-weight:700; margin-bottom:10px;">
                                    📅 اليوم:
                                    <?php echo $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($day, 2, '0', STR_PAD_LEFT); ?>
                                </div>

                                <div class="table-container">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th style="width:100px;">الوقت</th>
                                                <th>الصنف</th>
                                                <th>الشركة</th>
                                                <th style="width:80px;">النوع</th>
                                                <th style="width:100px;">الكمية</th>
                                                <th style="width:100px;">الرصيد بعد</th>
                                                <th>ملاحظات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($movements as $m): ?>
                                                <tr>
                                                    <td style="font-family:monospace; color:#666;">
                                                        <?php echo date('H:i', strtotime($m['created_at'])); ?>
                                                    </td>
                                                    <td style="font-weight:600;">
                                                        <?php echo $m['product_name']; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $m['company_name']; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($m['movement_type'] == 'add'): ?>
                                                            <span class="badge badge-success">إدخال</span>
                                                        <?php else: ?>
                                                            <span class="badge badge-warning">إخراج</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td style="font-weight:800; font-size:1.1rem;">
                                                        <?php echo $m['movement_type'] == 'add' ? '+' : '-'; ?>
                                                        <?php echo number_format($m['quantity']); ?>
                                                    </td>
                                                    <td style="font-weight:700; color:var(--primary-color);">
                                                        <?php echo number_format($m['new_quantity']); ?>
                                                    </td>
                                                    <td style="font-size:0.9rem; color:#666;">
                                                        <?php echo $m['notes']; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
    const lSearch = document.getElementById('ledgerSearch');
    const lResults = document.getElementById('ledgerSearchResults');
    const lInput = document.getElementById('selectedProductId');

    lSearch.addEventListener('input', async (e) => {
        const val = e.target.value.trim();
        if (val.length < 2) {
            lResults.style.display = 'none';
            return;
        }

        try {
            const response = await fetch(`get_products_list.php?q=${encodeURIComponent(val)}`);
            const products = await response.json();

            if (products.length > 0) {
                lResults.innerHTML = products.map(p => `
                    <div style="padding:10px; cursor:pointer; border-bottom:1px solid #f1f5f9; transition: background 0.2s;" 
                         onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'"
                         onclick="selectForLedger('${p.id}', '${p.name}')">
                        <div style="font-weight:700; color: #1e293b;">${p.name}</div>
                        <div style="font-size:0.75rem; color:#64748b;">باركود: ${p.barcode || 'N/A'}</div>
                    </div>
                `).join('');
                lResults.style.display = 'block';
            } else {
                lResults.style.display = 'none';
            }
        } catch (err) { console.error(err); }
    });

    function selectForLedger(id, name) {
        lInput.value = id;
        lSearch.value = name;
        lResults.style.display = 'none';
    }

    document.addEventListener('click', (e) => {
        if (!lSearch.contains(e.target) && !lResults.contains(e.target)) {
            lResults.style.display = 'none';
        }
    });
</script>

<?php include 'includes/footer.php'; ?>