<?php
include 'includes/header.php';
include 'includes/sidebar.php';

$q = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

// Search Products
$products = $conn->query("SELECT * FROM products WHERE name LIKE '%$q%' OR barcode LIKE '%$q%' LIMIT 5");

// Search Vouchers
$vouchers = $conn->query("SELECT v.*, c.name as company_name 
                          FROM vouchers v 
                          LEFT JOIN companies c ON v.company_id = c.id
                          WHERE v.voucher_no LIKE '%$q%' OR v.notes LIKE '%$q%' 
                          LIMIT 5");

// Search Companies
$companies_res = $conn->query("SELECT * FROM companies WHERE name LIKE '%$q%' OR phone LIKE '%$q%' LIMIT 5");
?>

<div class="card">
    <div style="margin-bottom: 30px;">
        <h2><i class="fas fa-search"></i> نتائج البحث عن: "
            <?php echo htmlspecialchars($q); ?>"
        </h2>
    </div>

    <?php if ($products->num_rows > 0): ?>
        <section style="margin-bottom: 40px;">
            <h3 style="color:var(--primary-color); border-bottom:2px solid #eee; padding-bottom:10px; margin-bottom:20px;">
                📦 الأصناف</h3>
            <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap:20px;">
                <?php while ($p = $products->fetch_assoc()): ?>
                    <a href="products.php?search=<?php echo urlencode($p['name']); ?>"
                        style="text-decoration:none; color:inherit;">
                        <div class="card" style="margin:0; padding:15px; border:1px solid #e2e8f0; transition:0.3s;"
                            onmouseover="this.style.borderColor='var(--primary-color)'"
                            onmouseout="this.style.borderColor='#e2e8f0'">
                            <div style="font-weight:700; margin-bottom:5px;">
                                <?php echo $p['name']; ?>
                            </div>
                            <div style="color:#64748b; font-size:0.85rem;">الباركود:
                                <?php echo $p['barcode']; ?>
                            </div>
                            <div style="margin-top:10px; font-weight:700; color:var(--primary-color);">المتوفر:
                                <?php echo $p['quantity']; ?>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($vouchers->num_rows > 0): ?>
        <section style="margin-bottom: 40px;">
            <h3 style="color:var(--primary-color); border-bottom:2px solid #eee; padding-bottom:10px; margin-bottom:20px;">
                📑 السندات</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>رقم السند</th>
                            <th>النوع</th>
                            <th>الشركة</th>
                            <th>التاريخ</th>
                            <th>الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($v = $vouchers->fetch_assoc()): ?>
                            <tr>
                                <td style="font-weight:700;">
                                    <?php echo $v['voucher_no']; ?>
                                </td>
                                <td>
                                    <?php echo $v['type'] == 'in' ? '<span class="badge badge-success">إدخال</span>' : '<span class="badge badge-warning">إخراج</span>'; ?>
                                </td>
                                <td>
                                    <?php echo $v['company_name']; ?>
                                </td>
                                <td>
                                    <?php echo $v['date']; ?>
                                </td>
                                <td><a href="voucher_print.php?id=<?php echo $v['id']; ?>" class="btn btn-primary btn-icon"><i
                                            class="fas fa-eye"></i></a></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($companies_res->num_rows > 0): ?>
        <section>
            <h3 style="color:var(--primary-color); border-bottom:2px solid #eee; padding-bottom:10px; margin-bottom:20px;">
                🏢 الشركات</h3>
            <div class="grid" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap:20px;">
                <?php while ($c = $companies_res->fetch_assoc()): ?>
                    <a href="companies.php" style="text-decoration:none; color:inherit;">
                        <div class="card" style="margin:0; padding:15px; border:1px solid #e2e8f0; transition:0.3s;"
                            onmouseover="this.style.borderColor='var(--primary-color)'"
                            onmouseout="this.style.borderColor='#e2e8f0'">
                            <div style="font-weight:700;">
                                <?php echo $c['name']; ?>
                            </div>
                            <div style="color:#64748b; font-size:0.85rem;">
                                <?php echo $c['phone']; ?>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($products->num_rows == 0 && $vouchers->num_rows == 0 && $companies_res->num_rows == 0): ?>
        <div style="text-align:center; padding:100px 0;">
            <i class="fas fa-search" style="font-size:4rem; color:#e2e8f0; margin-bottom:20px;"></i>
            <h3 style="color:#64748b;">لا توجد نتائج مطابقة لبحثك</h3>
            <p style="color:#94a3b8;">جرب البحث بكلمات أخرى</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>