<?php
include 'includes/header.php';
include 'includes/sidebar.php';

$company_id = isset($_GET['company_id']) ? $_GET['company_id'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$where_clause = "WHERE 1=1";
if ($search) {
    $search = $conn->real_escape_string($search);
    $where_clause .= " AND (p.name LIKE '%$search%' OR p.id LIKE '%$search%' OR p.barcode LIKE '%$search%')";
}
if ($company_id) {
    $company_id = intval($company_id);
    $where_clause .= " AND p.company_id = $company_id";
}

$query = "SELECT p.*, c.name as company_name 
          FROM products p 
          LEFT JOIN companies c ON p.company_id = c.id 
          $where_clause 
          ORDER BY c.name ASC, p.id DESC";
$result = $conn->query($query);

// Get companies for dropdown
$companies_res = $conn->query("SELECT * FROM companies ORDER BY name ASC");
?>

<div class="screen-only">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <div>
            <h2 style="margin:0; font-weight:700; color: var(--primary-color);">إدارة الأصناف</h2>
            <p style="color:#777; margin:5px 0 0;">عرض وتتبع مخزون شركة زمزم</p>
        </div>
        <div style="display:flex; gap:15px; margin-left: 15px;">
            <button onclick="window.print()" class="btn"
                style="background:#fff; color:var(--primary-color); border:2px solid var(--primary-color); display:flex; align-items:center; gap:12px; font-weight:700; padding: 14px 30px; border-radius: 12px; white-space: nowrap; flex-shrink: 0; font-size: 1.2rem; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <i class="fas fa-print" style="font-size: 1.3rem;"></i> طباعة التقرير الحالي
            </button>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="add_product.php" class="btn btn-danger"
                    style="display:flex; align-items:center; gap:12px; background-color: var(--primary-color); padding: 14px 30px; font-weight: 700; font-size: 1.2rem; box-shadow: 0 4px 15px rgba(220, 38, 38, 0.4); border-radius: 12px; transition: all 0.3s; white-space: nowrap; flex-shrink: 0;">
                    <i class="fas fa-circle-plus" style="font-size: 1.5rem;"></i> إضافة صنف جديد
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filters -->
    <div class="card"
        style="padding:25px; margin-bottom:30px; border-radius:15px; box-shadow:0 2px 10px rgba(202,38,38,0.08);">
        <form method="GET" action=""
            style="display:grid; grid-template-columns: 2fr 2fr 1fr; gap:20px; align-items:end;">
            <div>
                <label style="display:block; margin-bottom:10px; font-size:0.95rem; font-weight:600; color:#333;">
                    <i class="fas fa-magnifying-glass" style="color:var(--primary-color); margin-left:5px;"></i>
                    بحث عن صنف
                </label>
                <input type="text" name="search" placeholder="ابحث بالاسم أو الرقم..."
                    value="<?php echo htmlspecialchars($search); ?>"
                    style="width:100%; padding:12px 15px; border:2px solid #e0e0e0; border-radius:10px; font-size:0.95rem; transition:all 0.3s;"
                    onfocus="this.style.borderColor='var(--primary-color)';" onblur="this.style.borderColor='#e0e0e0';">
            </div>
            <div>
                <label style="display:block; margin-bottom:10px; font-size:0.95rem; font-weight:600; color:#333;">
                    <i class="fas fa-filter" style="color:var(--primary-color); margin-left:5px;"></i>
                    تصفية حسب الشركة
                </label>
                <select name="company_id"
                    style="width:100%; padding:12px 15px; border:2px solid #e0e0e0; border-radius:10px; font-size:0.95rem; background:#fff; cursor:pointer;">
                    <option value="">جميع الشركات</option>
                    <?php while ($c = $companies_res->fetch_assoc()): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo $company_id == $c['id'] ? 'selected' : ''; ?>>
                            <?php echo $c['name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn"
                style="background:var(--primary-color); color:#fff; padding:12px 20px; border:none; border-radius:10px; font-weight:600; cursor:pointer; transition:all 0.3s; height:48px;"
                onmouseover="this.style.background='#a51d1d';"
                onmouseout="this.style.background='var(--primary-color)';">
                <i class="fas fa-arrows-rotate" style="margin-left:5px;"></i>
                تحديث
            </button>
        </form>
    </div>

    <!-- Product Grid -->
    <div class="products-grid">
        <?php
        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
                $is_low = $row['quantity'] < $row['min_quantity'];
                // Use custom barcode if exists, otherwise generate one
                $barcode = !empty($row['barcode']) ? $row['barcode'] : "729010370" . sprintf('%04d', $row['id']);
                ?>
                <!-- Product Card -->
                <div class="product-card">
                    <div style="position:relative;">
                        <?php if ($row['image']): ?>
                            <div
                                style="height: 180px; overflow: hidden; background: #fff; display: flex; align-items: center; justify-content: center;">
                                <img src="uploads/<?php echo $row['image']; ?>"
                                    style="max-height: 100%; max-width: 100%; object-fit: contain;" alt="img">
                            </div>
                        <?php else: ?>
                            <div class="product-card-img"
                                style="display:flex; align-items:center; justify-content:center; color:#ddd; height: 180px;"><i
                                    class="fas fa-image fa-3x"></i></div>
                        <?php endif; ?>

                        <span
                            style="position:absolute; top:15px; left:15px; background:<?php echo $is_low ? '#fee2e2' : '#d1fae5'; ?>; color:<?php echo $is_low ? '#991b1b' : '#065f46'; ?>; padding:5px 12px; border-radius:20px; font-size:0.8rem; font-weight:600;">
                            <?php echo $is_low ? 'منخفض' : 'متوفر'; ?>
                        </span>

                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <div style="position:relative;" class="product-menu-container">
                                <button onclick="toggleMenu(<?php echo $row['id']; ?>)"
                                    style="position:absolute; top:10px; left:10px; background:rgba(255,255,255,0.9); border:none; color:var(--primary-color); cursor:pointer; width:30px; height:30px; border-radius:50%; box-shadow:0 2px 8px rgba(0,0,0,0.2); display:flex; align-items:center; justify-content:center; transition:all 0.3s;"
                                    onmouseover="this.style.background='var(--primary-color)'; this.style.color='#fff';"
                                    onmouseout="this.style.background='rgba(255,255,255,0.9)'; this.style.color='var(--primary-color)';">
                                    <i class="fas fa-ellipsis-vertical"></i>
                                </button>
                                <div id="menu-<?php echo $row['id']; ?>" class="dropdown-menu"
                                    style="display:none; position:absolute; top:45px; left:10px; background:#fff; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.2); min-width:180px; z-index:100; overflow:hidden;">
                                    <a href="edit_product.php?id=<?php echo $row['id']; ?>"
                                        style="display:flex; align-items:center; padding:12px 15px; color:#333; text-decoration:none; border-bottom:1px solid #f0f0f0; transition:all 0.2s;"
                                        onmouseover="this.style.background='#f8f8f8';" onmouseout="this.style.background='#fff';">
                                        <i class="fas fa-pen-to-square"
                                            style="color:var(--primary-color); margin-left:10px; width:20px;"></i>
                                        <span style="font-size:0.9rem; font-weight:600;">تعديل الصنف</span>
                                    </a>
                                    <a href="product_details.php?id=<?php echo $row['id']; ?>"
                                        style="display:flex; align-items:center; padding:12px 15px; color:#333; text-decoration:none; border-bottom:1px solid #f0f0f0; transition:all 0.2s;"
                                        onmouseover="this.style.background='#f8f8f8';" onmouseout="this.style.background='#fff';">
                                        <i class="fas fa-clock-rotate-left"
                                            style="color:var(--primary-color); margin-left:10px; width:20px;"></i>
                                        <span style="font-size:0.9rem; font-weight:600;">سجل الحركات</span>
                                    </a>
                                    <a href="#"
                                        onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>'); return false;"
                                        style="display:flex; align-items:center; padding:12px 15px; color:#dc2626; text-decoration:none; transition:all 0.2s;"
                                        onmouseover="this.style.background='#fee2e2';" onmouseout="this.style.background='#fff';">
                                        <i class="fas fa-trash-can" style="margin-left:10px; width:20px;"></i>
                                        <span style="font-size:0.9rem; font-weight:600;">حذف الصنف</span>
                                    </a>
                                </div>
                            </div>
                        <?php else: ?>
                            <span
                                style="position:absolute; top:15px; right:15px; background:#e0e0e0; color:#999; width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-lock"></i>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="product-card-body">
                        <h3 style="font-size:1.05rem; font-weight:700; margin-bottom:8px; color:#333;">
                            <?php echo $row['name']; ?>
                        </h3>

                        <div
                            style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; padding-bottom:10px; border-bottom:1px solid #f0f0f0;">
                            <div>
                                <div style="font-size:0.75rem; color:#999; margin-bottom:3px;">الشركة</div>
                                <div style="font-size:0.9rem; font-weight:600; color:var(--primary-color);">
                                    <?php echo $row['company_name'] ? $row['company_name'] : 'عام'; ?>
                                </div>
                            </div>
                            <div style="text-align:left;">
                                <div style="font-size:0.75rem; color:#999; margin-bottom:3px;">الكمية</div>
                                <div
                                    style="font-size:1.1rem; font-weight:700; color:<?php echo $is_low ? 'var(--primary-color)' : '#27ae60'; ?>;">
                                    <?php echo number_format($row['quantity']); ?>
                                </div>
                            </div>
                        </div>

                        <!-- Barcode Section -->
                        <div
                            style="text-align:center; padding:20px 10px; background:#fff; border:2px dashed #e0e0e0; border-radius:10px; margin-bottom:15px;">
                            <div style="font-size:0.75rem; color:#999; margin-bottom:8px; font-weight:600;">رمز الصنف</div>
                            <img src="https://barcode.tec-it.com/barcode.ashx?data=<?php echo $barcode; ?>&code=Code128&translate-esc=on&dpi=96&imagetype=Gif"
                                alt="Barcode" style="max-width:100%; height:60px; display:block; margin:0 auto 10px;">
                            <div
                                style="font-size:0.9rem; font-weight:700; color:#333; font-family:monospace; letter-spacing:1px;">
                                <?php echo $barcode; ?>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <div style="margin-top:auto;">
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <a href="product_details.php?id=<?php echo $row['id']; ?>" class="btn"
                                    style="display:block; text-align:center; border:2px solid var(--primary-color); background:#fff; color:var(--primary-color); padding:12px; border-radius:10px; font-size:0.95rem; font-weight:700; text-decoration:none; transition:all 0.3s;"
                                    onmouseover="this.style.background='var(--primary-color)'; this.style.color='#fff';"
                                    onmouseout="this.style.background='#fff'; this.style.color='var(--primary-color)';">
                                    <i class="fas fa-edit" style="margin-left: 5px;"></i> تحديث البيانات
                                </a>
                            <?php else: ?>
                                <div
                                    style="text-align:center; font-size:0.9rem; color:#999; padding:12px; background:#f8f8f8; border-radius:10px; border:2px solid #e0e0e0;">
                                    <i class="fas fa-eye" style="margin-left:5px;"></i> عرض فقط
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
            endwhile;
        else:
            ?>
            <div style="grid-column: 1/-1; text-align:center; padding:50px; color:#777;">
                لا توجد منتجات مطابقة للبحث.
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- PRINT ONLY VIEW -->
<div class="print-only">
    <div class="print-header">
        <div class="print-logo">
            <img src="assets/img/logo.png" alt="ZAMZAM">
        </div>
        <div class="print-title">
            <h1>شركة زمزم للصناعات البلاستيكية</h1>
            <div class="print-date">
                التقرير:
                <?php
                if ($company_id) {
                    $c_res = $conn->query("SELECT name FROM companies WHERE id = $company_id");
                    $c_data = $c_res->fetch_assoc();
                    echo $c_data['name'];
                } else {
                    echo "كافة الشركات";
                }
                ?>
            </div>
        </div>
    </div>

    <table class="print-table">
        <thead>
            <tr>
                <th style="width:10%;">الصورة</th>
                <th style="width:40%;">اسم الصنف</th>
                <th style="width:15%;">الماركة</th>
                <th style="width:15%;">الكمية</th>
                <th style="width:15%;">رمز QR</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result->data_seek(0);
            while ($row = $result->fetch_assoc()):
                $barcode = !empty($row['barcode']) ? $row['barcode'] : "729010370" . sprintf('%04d', $row['id']);
                ?>
                <tr>
                    <td>
                        <?php if ($row['image']): ?>
                            <img src="uploads/<?php echo $row['image']; ?>" style="width:60px; height:60px; object-fit:contain;"
                                alt="img">
                        <?php endif; ?>
                    </td>
                    <td style="text-align:right;">
                        <div style="font-weight:bold; font-size:11pt;"><?php echo $row['name']; ?></div>
                        <div style="font-size:10pt; color:#666; margin-top:5px; font-family:Arial;"><?php echo $barcode; ?>
                        </div>
                    </td>
                    <td><?php echo $row['company_name'] ? $row['company_name'] : 'General'; ?></td>
                    <td style="font-weight:bold; font-size:14pt;"><?php echo $row['quantity']; ?></td>
                    <td>
                        <div class="qr-container" style="text-align:center;">
                            <img src="https://barcode.tec-it.com/barcode.ashx?data=<?php echo $barcode; ?>&code=Code128&translate-esc=on&dpi=96&imagetype=Gif"
                                alt="Barcode" style="height:50px; max-width:100%;">
                            <div class="qr-label" style="font-size:9pt; color:#666; margin-top:3px; font-family:monospace;">
                                <?php echo $barcode; ?>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="print-footer" style="direction: ltr;">
        <div class="signature-box" style="text-align: right;">
            <strong style="font-size: 1.2rem;">المسؤول: ابراهيم مسوده</strong>
            <div style="margin-top:10px; color:#777;">Printed on: <?php echo date('n/j/Y, g:i:s A'); ?></div>
            <div style="margin-top:5px; color:#777;">طبع بواسطة:
                <?php echo isset($_SESSION['fullname']) ? $_SESSION['fullname'] : 'إبراهيم'; ?>
            </div>
        </div>
    </div>
</div>


<script>
    // Toggle dropdown menu
    function toggleMenu(productId) {
        const menu = document.getElementById('menu-' + productId);
        const allMenus = document.querySelectorAll('.dropdown-menu');

        // Close all other menus
        allMenus.forEach(m => {
            if (m.id !== 'menu-' + productId) {
                m.style.display = 'none';
            }
        });

        // Toggle current menu
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    }

    // Close menus when clicking outside
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.product-menu-container')) {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.style.display = 'none';
            });
        }
    });

    // Confirm delete product
    function confirmDelete(productId, productName) {
        if (confirm('هل أنت متأكد من حذف الصنف: ' + productName + '؟\n\nسيتم حذف جميع الحركات المرتبطة بهذا الصنف.')) {
            window.location.href = 'delete_product.php?id=' + productId;
        }
    }
</script>

<?php include 'includes/footer.php'; ?>