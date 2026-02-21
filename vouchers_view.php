<?php
include 'includes/header.php';
include 'includes/sidebar.php';

$type_filter = isset($_GET['type']) ? $_GET['type'] : '';
$where = $type_filter ? "WHERE v.type = '$type_filter'" : "";

$query = "SELECT v.*, u.fullname as user_name, c.name as company_name 
          FROM vouchers v 
          LEFT JOIN users u ON v.user_id = u.id 
          LEFT JOIN companies c ON v.company_id = c.id 
          $where 
          ORDER BY v.date DESC, v.id DESC";
$result = $conn->query($query);
?>

<div class="card">
    <div
        style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; background:#f8fafc; padding:20px; border-radius:15px; border:1px solid #e2e8f0;">
        <div style="display:flex; gap:10px; align-items:center;">
            <h2 style="margin:0; color:#1e293b;"><i class="fas fa-file-invoice"></i> سجل السندات</h2>
            <div style="display:flex; gap:5px; margin-right:20px;">
                <a href="vouchers_view.php" class="btn <?php echo !$type_filter ? 'btn-primary' : ''; ?>"
                    style="padding:5px 15px; border-radius:20px;">الكل</a>
                <a href="vouchers_view.php?type=in" class="btn"
                    style="padding:5px 15px; border-radius:20px; background:#dcfce7; color:#16a34a; border:none; <?php echo $type_filter == 'in' ? 'box-shadow: 0 0 0 2px #16a34a;' : ''; ?>">إدخال</a>
                <a href="vouchers_view.php?type=out" class="btn"
                    style="padding:5px 15px; border-radius:20px; background:#fee2e2; color:#dc2626; border:none; <?php echo $type_filter == 'out' ? 'box-shadow: 0 0 0 2px #dc2626;' : ''; ?>">إخراج</a>
            </div>
        </div>

        <div style="display:flex; gap:15px;">
            <button id="batchPrintBtn" class="btn btn-success" style="padding:10px 25px; border-radius:10px;">
                <i class="fas fa-print"></i> طباعة المحدد
            </button>
            <button onclick="printByCompany()" class="btn"
                style="padding:10px 25px; border-radius:10px; background:#fff; color:#1e293b; border:1px solid #cbd5e1;">
                <i class="fas fa-building"></i> طباعة حسب الشركة
            </button>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width:40px;"><input type="checkbox" id="selectAll"></th>
                    <th>رقم السند</th>
                    <th>النوع</th>
                    <th>التاريخ</th>
                    <th>الشركة</th>
                    <th>المسؤول</th>
                    <th>إجمالي الكمية</th>
                    <th style="width:120px;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><input type="checkbox" class="v-checkbox" value="<?php echo $row['id']; ?>"></td>
                            <td style="font-weight:700; color:var(--primary-color);">
                                <?php echo $row['voucher_no']; ?>
                            </td>
                            <td>
                                <span
                                    style="background:<?php echo $row['type'] == 'in' ? '#dcfce7' : '#fee2e2'; ?>; color:<?php echo $row['type'] == 'in' ? '#16a34a' : '#dc2626'; ?>; padding:4px 10px; border-radius:15px; font-size:0.85rem; font-weight:700;">
                                    <?php echo $row['type'] == 'in' ? 'إدخال' : 'إخراج'; ?>
                                </span>
                            </td>
                            <td>
                                <?php echo $row['date']; ?>
                            </td>
                            <td style="font-weight:600;">
                                <?php echo $row['company_name']; ?>
                            </td>
                            <td style="color:#666;">
                                <?php echo $row['user_name']; ?>
                            </td>
                            <td style="font-weight:700;">
                                <?php echo number_format($row['total_qty']); ?>
                            </td>
                            <td>
                                <a href="voucher_print.php?id=<?php echo $row['id']; ?>" class="btn"
                                    style="background:#f3f4f6; color:#374151; padding:5px 12px; border-radius:6px;">
                                    <i class="fas fa-print"></i> عرض/طباعة
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:50px; color:#999;">لا توجد سندات مسجلة حالياً.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('selectAll').addEventListener('change', function () {
        document.querySelectorAll('.v-checkbox').forEach(cb => cb.checked = this.checked);
    });

    document.getElementById('batchPrintBtn').addEventListener('click', function () {
        const selected = Array.from(document.querySelectorAll('.v-checkbox:checked')).map(cb => cb.value);
        if (selected.length === 0) {
            alert('يرجى اختيار سند واحد على الأقل للطباعة!');
            return;
        }
        window.open('voucher_batch_print.php?ids=' + selected.join(','), '_blank');
    });

    function printByCompany() {
        const companyId = prompt("يرجى إدخال رقم الشركة لطباعة تقرير شامل بكافة سنداتها:");
        if (companyId) {
            window.open('voucher_company_print.php?company_id=' + companyId, '_blank');
        }
    }
</script>
<?php include 'includes/footer.php'; ?>