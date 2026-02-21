<?php
include 'includes/header.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: products.php?err=unauthorized");
    exit;
}
include 'includes/sidebar.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = "SELECT p.*, c.name as company_name 
          FROM products p 
          LEFT JOIN companies c ON p.company_id = c.id 
          WHERE p.id = $id";
$product = $conn->query($query)->fetch_assoc();

if (!$product) {
    echo "<h2 style='text-align:center;'>الصنف غير موجود</h2>";
    include 'includes/footer.php';
    exit;
}

// Fetch Movements
$movements = $conn->query("SELECT * FROM movements WHERE product_id = $id ORDER BY created_at DESC");
?>

<div style="margin-bottom: 20px;">
    <a href="products.php" style="color: #777; text-decoration: none;"><i class="fas fa-arrow-right"></i> عودة
        للأصناف</a>
</div>

<div class="card">
    <div style="display:flex; flex-wrap:wrap; gap:30px;">
        <div style="flex:0 0 300px;">
            <?php if ($product['image']): ?>
                <img src="uploads/<?php echo $product['image']; ?>"
                    style="width:100%; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1);" alt="img">
            <?php else: ?>
                <div
                    style="width:100%; height:300px; background:#f9f9f9; display:flex; align-items:center; justify-content:center; border-radius:12px;">
                    <i class="fas fa-image" style="font-size:50px; color:#ddd;"></i>
                </div>
            <?php endif; ?>
        </div>

        <div style="flex:1;">
            <h1 style="margin-top:0; color:var(--primary-color);">
                <?php echo $product['name']; ?>
            </h1>
            <p style="font-size:1.1rem; color:#666;"><strong>الشركة:</strong>
                <?php echo $product['company_name']; ?>
            </p>
            <p style="font-size:1.1rem; color:#666;"><strong>الحد الأدنى:</strong>
                <?php echo $product['min_quantity']; ?>
            </p>

            <div
                style="margin: 20px 0; padding: 20px; background: #f8f9fa; border-radius:12px; border-right: 5px solid var(--secondary-color);">
                <h3 style="margin:0;">الكمية الحالية</h3>
                <p style="font-size:3rem; font-weight:bold; margin:10px 0; color:#000;">
                    <?php echo number_format($product['quantity']); ?>
                </p>
                <?php if ($product['quantity'] < $product['min_quantity']): ?>
                    <span class="badge badge-danger" style="font-size:1rem;">تحت الحد الأدنى (
                        <?php echo $product['min_quantity']; ?>)
                    </span>
                <?php endif; ?>
            </div>

            <!-- Action Buttons -->
            <div style="display:flex; gap:10px;">
                <button onclick="document.getElementById('addStockModal').style.display='block'" class="btn btn-success"
                    style="flex:1;"><i class="fas fa-plus"></i> إضافة كمية</button>
                <button onclick="document.getElementById('withdrawStockModal').style.display='block'"
                    class="btn btn-danger" style="flex:1;"><i class="fas fa-minus"></i> سحب كمية</button>
                <a href="edit_product.php?id=<?php echo $id; ?>" class="btn btn-primary" style="background:#555;"><i
                        class="fas fa-edit"></i> تعديل بيانات</a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
        <h3 style="margin:0;"><i class="fas fa-history"></i> سجل حركات الصنف</h3>
        <button onclick="clearHistory(<?php echo $id; ?>)" class="btn"
            style="background:#fee2e2; color:#dc2626; border:1px solid #fecaca; padding:8px 15px; border-radius:8px; font-weight:600; cursor:pointer; transition:all 0.2s;"
            onmouseover="this.style.background='#dc2626'; this.style.color='#fff';"
            onmouseout="this.style.background='#fee2e2'; this.style.color='#dc2626';">
            <i class="fas fa-trash-can"></i> حذف السجل بالكامل
        </button>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>النوع</th>
                    <th>الكمية</th>
                    <th>الرصيد السابق</th>
                    <th>الرصيد الجديد</th>
                    <th>ملاحظات</th>
                    <th>التاريخ</th>
                    <th style="width:50px;">إجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($mv = $movements->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php
                            if ($mv['movement_type'] == 'add')
                                echo '<span class="badge badge-success">إضافة</span>';
                            elseif ($mv['movement_type'] == 'withdraw')
                                echo '<span class="badge badge-warning">سحب</span>';
                            else
                                echo '<span class="badge">تعديل</span>';
                            ?>
                        </td>
                        <td dir="ltr" style="font-weight:bold; text-align:right;">
                            <?php echo number_format($mv['quantity']); ?>
                        </td>
                        <td dir="ltr" style="text-align:right; color:#888;">
                            <?php echo number_format($mv['previous_quantity']); ?>
                        </td>
                        <td dir="ltr" style="text-align:right; font-weight:bold;">
                            <?php echo number_format($mv['new_quantity']); ?>
                        </td>
                        <td>
                            <?php echo $mv['notes']; ?>
                        </td>
                        <td dir="ltr" style="text-align:right; color:#888;">
                            <?php echo date('Y-m-d H:i', strtotime($mv['created_at'])); ?>
                        </td>
                        <td style="text-align:center;">
                            <a href="voucher.php?id=<?php echo $mv['id']; ?>" target="_blank"
                                style="background:#dcfce7; color:#16a34a; padding:6px 10px; border-radius:6px; display:inline-block; transition:0.2s;"
                                onmouseover="this.style.background='#16a34a'; this.style.color='#fff';"
                                onmouseout="this.style.background='#dcfce7'; this.style.color='#16a34a';">
                                <i class="fas fa-print"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modals for Stock Actions -->
<div id="addStockModal" class="modal"
    style="display:none; position:fixed; z-index:1001; left:0; top:0; width:100%; height:100%; overflow:auto; background-color:rgba(0,0,0,0.5);">
    <div class="modal-content"
        style="background:#fff; margin:10% auto; padding:20px; border:1px solid #888; width:90%; max-width:500px; border-radius:12px;">
        <h3 style="margin-top:0;">إضافة كمية للمخزون</h3>
        <form action="actions.php" method="POST">
            <input type="hidden" name="action" value="update_stock">
            <input type="hidden" name="movement_type" value="add">
            <input type="hidden" name="product_id" value="<?php echo $id; ?>">

            <div style="margin-bottom:15px;">
                <label>الكمية المضافة</label>
                <input type="number" name="amount" required min="1"
                    style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;">
            </div>
            <div style="margin-bottom:15px;">
                <label>ملاحظات (رقم الفاتورة، المصدر...)</label>
                <textarea name="notes"
                    style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;"></textarea>
            </div>
            <button type="submit" class="btn btn-success" style="width:100%;">تأكيد الإضافة</button>
            <button type="button" onclick="document.getElementById('addStockModal').style.display='none'" class="btn"
                style="background:#eee; color:#333; width:100%; margin-top:10px;">إلغاء</button>
        </form>
    </div>
</div>

<div id="withdrawStockModal" class="modal"
    style="display:none; position:fixed; z-index:1001; left:0; top:0; width:100%; height:100%; overflow:auto; background-color:rgba(0,0,0,0.5);">
    <div class="modal-content"
        style="background:#fff; margin:10% auto; padding:20px; border:1px solid #888; width:90%; max-width:500px; border-radius:12px;">
        <h3 style="margin-top:0;">سحب كمية من المخزون</h3>
        <form action="actions.php" method="POST">
            <input type="hidden" name="action" value="update_stock">
            <input type="hidden" name="movement_type" value="withdraw">
            <input type="hidden" name="product_id" value="<?php echo $id; ?>">

            <div style="margin-bottom:15px;">
                <label>الكمية المسحوبة</label>
                <input type="number" name="amount" required min="1"
                    style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;">
            </div>
            <div style="margin-bottom:15px;">
                <label>ملاحظات (الجهة المستلمة، السبب...)</label>
                <textarea name="notes"
                    style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;"></textarea>
            </div>
            <button type="submit" class="btn btn-danger" style="width:100%;">تأكيد السحب</button>
            <button type="button" onclick="document.getElementById('withdrawStockModal').style.display='none'"
                class="btn" style="background:#eee; color:#333; width:100%; margin-top:10px;">إلغاء</button>
        </form>
    </div>
</div>

<script>
    function clearHistory(productId) {
        if (confirm('هل أنت متأكد من حذف سجل الحركات لهذا الصنف بالكامل؟')) {
            window.location.href = 'delete_history.php?id=' + productId;
        }
    }
</script>

<?php include 'includes/footer.php'; ?>