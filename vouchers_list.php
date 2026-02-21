<?php
include 'includes/header.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: products.php?err=unauthorized");
    exit;
}
include 'includes/sidebar.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'receipt';
$movement_type = ($type == 'receipt') ? 'add' : 'withdraw';
$title = ($type == 'receipt') ? 'سندات الاستلام (Receipts)' : 'سندات الإخراج (Issues)';
$icon = ($type == 'receipt') ? 'fa-file-import' : 'fa-file-export';

$query = "SELECT m.*, p.name as product_name, p.barcode as product_barcode 
          FROM movements m 
          LEFT JOIN products p ON m.product_id = p.id 
          WHERE m.movement_type = '$movement_type' 
          ORDER BY m.created_at DESC";
$result = $conn->query($query);
?>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <h2 style="margin:0;"><i class="fas <?php echo $icon; ?>"></i>
            <?php echo $title; ?>
        </h2>
        <div style="font-size: 0.9rem; color: #666;">إجمالي السندات:
            <?php echo $result->num_rows; ?>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width:80px;">رقم السند</th>
                    <th>اسم الصنف</th>
                    <th>الباركود</th>
                    <th>الكمية</th>
                    <th>البيان / الملاحظات</th>
                    <th>التاريخ</th>
                    <th style="width:100px; text-align:center;">إجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td style="font-weight:700; color:var(--primary-color);">#
                                <?php echo sprintf('%05d', $row['id']); ?>
                            </td>
                            <td style="font-weight:600;">
                                <?php echo $row['product_name']; ?>
                            </td>
                            <td dir="ltr" style="text-align:right; font-family:monospace; color:#666;">
                                <?php echo $row['product_barcode'] ?: '-'; ?>
                            </td>
                            <td style="font-weight:800; font-size:1.1rem;">
                                <?php echo number_format($row['quantity']); ?>
                            </td>
                            <td style="color:#666; font-size:0.9rem;">
                                <?php echo $row['notes'] ?: 'لا يوجد بيان'; ?>
                            </td>
                            <td dir="ltr" style="text-align:right; color:#888;">
                                <?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?>
                            </td>
                            <td style="text-align:center;">
                                <a href="voucher.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn"
                                    style="background:#dcfce7; color:#16a34a; padding:8px 15px; border-radius:8px; font-weight:700; text-decoration:none;"
                                    onmouseover="this.style.background='#16a34a'; this.style.color='#fff';"
                                    onmouseout="this.style.background='#dcfce7'; this.style.color='#16a34a';">
                                    <i class="fas fa-print"></i> طباعة السند
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:50px; color:#999;">
                            <i class="fas fa-folder-open"
                                style="font-size:3rem; margin-bottom:15px; display:block; opacity:0.3;"></i>
                            لا توجد سندات في هذا القسم حالياً
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>