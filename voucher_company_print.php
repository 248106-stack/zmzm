<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$company_id = isset($_GET['company_id']) ? intval($_GET['company_id']) : 0;
if (!$company_id) die("يرجى تحديد الشركة");

// Fetch Company
$c_res = $conn->query("SELECT * FROM companies WHERE id = $company_id");
$company = $c_res->fetch_assoc();
if (!$company) die("الشركة غير موجودة");

// Fetch Vouchers
$query = "SELECT v.*, u.fullname as user_name 
          FROM vouchers v 
          LEFT JOIN users u ON v.user_id = u.id 
          WHERE v.company_id = $company_id 
          ORDER BY v.date DESC, v.id DESC";
$vouchers = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير سندات: <?php echo $company['name']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; padding: 40px; background: #fff; color: #333; }
        .report-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #1e293b; padding-bottom: 20px; margin-bottom: 40px; }
        .logo-box img { height: 70px; }
        .title-box { text-align: center; }
        .title-box h1 { margin: 0; font-size: 1.8rem; }
        .title-box p { margin: 5px 0 0; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #1e293b; padding: 12px; text-align: center; }
        th { background: #f1f5f9; font-weight: 700; }
        .badge { padding: 4px 10px; border-radius: 15px; font-size: 0.85rem; font-weight: 700; }
        .badge-in { background: #dcfce7; color: #16a34a; }
        .badge-out { background: #fee2e2; color: #dc2626; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 30px;">
        <button onclick="window.print()" style="padding: 10px 30px; cursor: pointer; background: #1e293b; color: #fff; border: none; border-radius: 8px;">🖨️ طباعة التقرير</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 8px; margin-right: 10px;">إغلاق</button>
    </div>

    <div class="report-header">
        <div class="logo-box"><img src="assets/img/logo.png"></div>
        <div class="title-box">
            <h1>تقرير جميع السندات (إدخال وإخراج)</h1>
            <p>الجهة / الشركة: <b><?php echo $company['name']; ?></b></p>
        </div>
        <div style="text-align: left; color: #64748b; font-size: 0.9rem;">
            تاريخ الطباعة: <?php echo date('Y-m-d H:i'); ?>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">#</th>
                <th>رقم السند</th>
                <th>نوع السند</th>
                <th>التاريخ</th>
                <th>المسؤول</th>
                <th>إجمالي الكمية</th>
                <th>البيان / الملاحظات</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; while ($v = $vouchers->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td style="font-weight: 700; font-family: monospace;"><?php echo $v['voucher_no']; ?></td>
                    <td>
                        <span class="badge <?php echo $v['type'] == 'in' ? 'badge-in' : 'badge-out'; ?>">
                            <?php echo $v['type'] == 'in' ? 'إدخال بضاعة' : 'إخراج بضاعة'; ?>
                        </span>
                    </td>
                    <td><?php echo $v['date']; ?></td>
                    <td><?php echo $v['user_name']; ?></td>
                    <td style="font-weight: 700; font-size: 1.1rem;"><?php echo number_format($v['total_qty']); ?></td>
                    <td style="text-align: right; font-size: 0.9rem;"><?php echo $v['notes']; ?></td>
                </tr>
            <?php endwhile; if ($vouchers->num_rows == 0): ?>
                <tr><td colspan="7" style="padding: 50px; color: #94a3b8;">لا توجد سندات مسجلة لهذه الشركة.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top: 50px; display: flex; justify-content: space-between; font-weight: 700;">
        <div>توقيع المحاسب: ..........................</div>
        <div>توقيع المدير: ..........................</div>
    </div>
</body>
</html>
