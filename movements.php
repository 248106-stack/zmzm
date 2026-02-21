<?php
include 'includes/header.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: products.php?err=unauthorized");
    exit;
}
include 'includes/sidebar.php';

$limit = 50;
$query = "SELECT m.*, p.name as product_name 
          FROM movements m 
          LEFT JOIN products p ON m.product_id = p.id 
          ORDER BY m.created_at DESC LIMIT $limit";
$result = $conn->query($query);
?>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 style="margin:0;"><i class="fas fa-clock-rotate-left"></i> سجل الحركات (آخر <?php echo $limit; ?>)</h2>
        <button onclick="clearAllHistory()" class="btn"
            style="background:#fee2e2; color:#dc2626; border:1px solid #fecaca; padding:10px 20px; border-radius:10px; font-weight:700; cursor:pointer; transition:all 0.2s;"
            onmouseover="this.style.background='#dc2626'; this.style.color='#fff';"
            onmouseout="this.style.background='#fee2e2'; this.style.color='#dc2626';">
            <i class="fas fa-trash-can"></i> مسح كافة السجلات
        </button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>اسم الصنف</th>
                    <th>الحركة</th>
                    <th>الكمية</th>
                    <th>الرصيد بعد</th>
                    <th>ملاحظات</th>
                    <th>التاريخ</th>
                    <th style="width:80px;">إجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <a href="product_details.php?id=<?php echo $row['product_id']; ?>"
                                style="text-decoration:none; color:var(--text-color); font-weight:600;">
                                <?php echo $row['product_name']; ?>
                            </a>
                        </td>
                        <td>
                            <?php
                            if ($row['movement_type'] == 'add')
                                echo '<span class="badge badge-success">إضافة </span>';
                            elseif ($row['movement_type'] == 'withdraw')
                                echo '<span class="badge badge-warning">سحب </span>';
                            else
                                echo '<span class="badge">تعديل</span>';
                            ?>
                        </td>
                        <td dir="ltr" style="text-align:right; font-weight:bold;">
                            <?php echo number_format($row['quantity']); ?>
                        </td>
                        <td dir="ltr" style="text-align:right;">
                            <?php echo number_format($row['new_quantity']); ?>
                        </td>
                        <td>
                            <?php echo $row['notes']; ?>
                        </td>
                        <td dir="ltr" style="text-align:right; color:#888;">
                            <?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?>
                        </td>
                        <td style="text-align:center; display:flex; gap:5px; justify-content:center;">
                            <a href="voucher.php?id=<?php echo $row['id']; ?>" target="_blank"
                                style="background:#dcfce7; color:#16a34a; padding:8px 12px; border-radius:6px; cursor:pointer; transition:all 0.2s; font-weight:600; text-decoration:none;"
                                onmouseover="this.style.background='#16a34a'; this.style.color='#fff';"
                                onmouseout="this.style.background='#dcfce7'; this.style.color='#16a34a';">
                                <i class="fas fa-print"></i>
                            </a>
                            <button onclick="deleteMovement(<?php echo $row['id']; ?>)"
                                style="background:#fee2e2; color:#dc2626; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; transition:all 0.2s; font-weight:600;"
                                onmouseover="this.style.background='#dc2626'; this.style.color='#fff';"
                                onmouseout="this.style.background='#fee2e2'; this.style.color='#dc2626';">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function deleteMovement(movementId) {
        if (confirm('هل أنت متأكد من حذف هذا السجل؟\n\nملاحظة: هذا لن يؤثر على الكمية الحالية للصنف.')) {
            window.location.href = 'delete_movement.php?id=' + movementId;
        }
    }

    function clearAllHistory() {
        if (confirm('⚠️ تحذير: هل أنت متأكد من حذف "كافة" سجلات الحركات للنظام؟\n\nلا يمكن التراجع عن هذه الخطوة!')) {
            window.location.href = 'delete_history.php';
        }
    }
</script>

<?php include 'includes/footer.php'; ?>