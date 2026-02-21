<?php
include 'includes/header.php';
include 'includes/sidebar.php';

// Fetch Stats
$total_products_query = "SELECT COUNT(*) as count FROM products";
$total_products = $conn->query($total_products_query)->fetch_assoc()['count'];

$low_stock_query = "SELECT COUNT(*) as count FROM products WHERE quantity < min_quantity";
$low_stock_count = $conn->query($low_stock_query)->fetch_assoc()['count'];

$total_movements_query = "SELECT COUNT(*) as count FROM movements";
$total_movements = $conn->query($total_movements_query)->fetch_assoc()['count'];

// Fetch Recent Movements
$recent_movements_query = "SELECT m.*, p.name as product_name, p.image 
                           FROM movements m 
                           LEFT JOIN products p ON m.product_id = p.id 
                           ORDER BY m.created_at DESC LIMIT 5";
$recent_movements = $conn->query($recent_movements_query);

// Fetch Low Stock Items
$low_stock_items_query = "SELECT * FROM products WHERE quantity < min_quantity ORDER BY quantity ASC LIMIT 5";
$low_stock_items = $conn->query($low_stock_items_query);
?>

<div class="dashboard-header" style="margin-bottom: 30px;">
    <h1 style="color: var(--primary-color);">لوحة التحكم</h1>
    <p class="text-muted">نظرة عامة على مخزون الشركة</p>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3 style="color: var(--primary-color);"><?php echo $total_products; ?></h3>
            <p>إجمالي الأصناف</p>
        </div>
        <div class="stat-icon" style="color: #666; opacity: 1;">
            <i class="fas fa-box-open"></i>
        </div>
    </div>

    <div class="stat-card"
        style="<?php echo $low_stock_count > 0 ? 'border-top: 4px solid var(--primary-color);' : ''; ?>">
        <div class="stat-info">
            <h3 style="color: var(--primary-color);"><?php echo $low_stock_count; ?></h3>
            <p>تنبيهات انخفاض المخزون</p>
        </div>
        <div class="stat-icon" style="color: var(--primary-color); opacity: 0.8;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3 style="color: var(--primary-color);"><?php echo $total_movements; ?></h3>
            <p>إجمالي الحركات</p>
        </div>
        <div class="stat-icon" style="color: #666; opacity: 0.8;">
            <i class="fas fa-clipboard-list"></i>
        </div>
    </div>
</div>

<!-- Low Stock Alerts Section -->
<?php if ($low_stock_items->num_rows > 0): ?>
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
            <h3 style="margin:0; color: var(--danger-color);"><i class="fas fa-bell"></i> أصناف وصلت للحد الأدنى</h3>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>صورة</th>
                        <th>اسم الصنف</th>
                        <th>الكمية الحالية</th>
                        <th>الحد الأدنى</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $low_stock_items->fetch_assoc()): ?>
                        <tr class="row-alert">
                            <td>
                                <?php if ($row['image']): ?>
                                    <img src="uploads/<?php echo $row['image']; ?>" class="product-img-thumb" alt="img">
                                <?php else: ?>
                                    <div
                                        style="width:50px; height:50px; background:#eee; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#ccc;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $row['name']; ?></td>
                            <td style="font-weight:bold; color: var(--danger-color);"><?php echo $row['quantity']; ?></td>
                            <td><?php echo $row['min_quantity']; ?></td>
                            <td><span class="badge badge-danger">منخفض</span></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<!-- Recent Movements Table -->
<div class="card">
    <h3><i class="fas fa-history"></i> آخر الحركات المسجلة</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>الصنف</th>
                    <th>نوع الحركة</th>
                    <th>الكمية</th>
                    <th>ملاحظات</th>
                    <th>التاريخ</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($recent_movements->num_rows > 0): ?>
                    <?php while ($row = $recent_movements->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['product_name']; ?></td>
                            <td>
                                <?php
                                if ($row['movement_type'] == 'add')
                                    echo '<span class="badge badge-success">إضافة <i class="fas fa-plus"></i></span>';
                                elseif ($row['movement_type'] == 'withdraw')
                                    echo '<span class="badge badge-warning">سحب <i class="fas fa-minus"></i></span>';
                                else
                                    echo '<span class="badge">تعديل</span>';
                                ?>
                            </td>
                            <td dir="ltr" style="text-align: right; font-weight: bold;">
                                <?php echo number_format($row['quantity']); ?>
                            </td>
                            <td><?php echo $row['notes']; ?></td>
                            <td dir="ltr" style="text-align: right; color:#888; font-size:0.9rem;">
                                <?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 20px; color:#999;">لا توجد حركات مسجلة بعد</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
