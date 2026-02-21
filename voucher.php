<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id) {
    die("رقم الحركة غير موجود");
}

// Fetch Movement Data
$query = "SELECT m.*, p.name as product_name, p.barcode as product_barcode, c.name as company_name 
          FROM movements m 
          LEFT JOIN products p ON m.product_id = p.id 
          LEFT JOIN companies c ON p.company_id = c.id 
          WHERE m.id = $id";
$result = $conn->query($query);
$m = $result->fetch_assoc();

if (!$m) {
    die("الحركة غير موجودة");
}

$is_receipt = ($m['movement_type'] == 'add');
$title = $is_receipt ? "سند استلام (Receipt Voucher)" : "سند إخراج (Issue Voucher)";
$barcode_val = !empty($m['product_barcode']) ? $m['product_barcode'] : "729010370" . sprintf('%04d', $m['product_id']);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title . " #" . $id; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            margin: 0;
            padding: 0;
            background: #fff;
            color: #333;
        }

        .voucher-container {
            width: 90%;
            max-width: 800px;
            margin: 40px auto;
            border: 2px solid #eee;
            padding: 40px;
            border-radius: 15px;
            position: relative;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid var(--primary-color, #dc2626);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .brand h2 {
            margin: 0;
            color: #dc2626;
            font-size: 2rem;
        }

        .brand p {
            margin: 5px 0 0 0;
            color: #666;
            font-weight: 600;
        }

        .voucher-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .voucher-title h1 {
            margin: 0;
            font-size: 2.2rem;
            text-decoration: underline;
            color: #333;
        }

        .voucher-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            font-size: 1.1rem;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        .details-table th,
        .details-table td {
            border: 1px solid #ddd;
            padding: 15px;
            text-align: right;
        }

        .details-table th {
            background: #f9f9f9;
            width: 30%;
            font-weight: 700;
            color: #555;
        }

        .details-table td {
            font-size: 1.1rem;
        }

        .notes-box {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 50px;
            min-height: 80px;
        }

        .notes-label {
            font-weight: 700;
            margin-bottom: 10px;
            display: block;
            color: #555;
        }

        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 60px;
            padding-top: 40px;
            border-top: 1px dashed #ddd;
        }

        .sig-entry {
            text-align: center;
            width: 40%;
        }

        .sig-line {
            border-bottom: 2px solid #333;
            height: 40px;
            margin-bottom: 10px;
        }

        .sig-label {
            font-weight: 700;
            font-size: 1rem;
        }

        .footer-info {
            text-align: center;
            margin-top: 50px;
            font-size: 0.9rem;
            color: #999;
        }

        @media print {
            .no-print {
                display: none;
            }

            .voucher-container {
                border: none;
                margin: 0;
                width: 100%;
                padding: 20px;
            }

            body {
                font-size: 12pt;
            }
        }

        .btn-print {
            background: #dc2626;
            color: #fff;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 auto 20px;
        }
    </style>
</head>

<body>

    <div class="no-print" style="text-align:center; padding: 20px; background: #f4f4f4;">
        <button onclick="window.print()" class="btn-print">
            طباعة السند الآن
        </button>
        <a href="movements.php" style="color:#666; text-decoration:none;">العودة للسجلات</a>
    </div>

    <div class="voucher-container">
        <div class="header">
            <div class="brand">
                <h2>شركة زمزم</h2>
                <p>للصناعات البلاستيكية</p>
            </div>
            <div style="text-align: left;">
                <img src="https://barcode.tec-it.com/barcode.ashx?data=<?php echo $id; ?>&code=Code128&dpi=96"
                    alt="Voucher Barcode" style="height: 50px;">
                <p style="margin: 5px 0 0 0; font-family: monospace; font-size: 0.9rem;">Ref:
                    #VZ-<?php echo sprintf('%05d', $id); ?></p>
            </div>
        </div>

        <div class="voucher-title">
            <h1><?php echo $is_receipt ? "سند استلام بضاعة" : "سند إخراج بضاعة"; ?></h1>
        </div>

        <div class="voucher-info">
            <div><strong>رقم السند:</strong> <?php echo $id; ?></div>
            <div><strong>التاريخ:</strong> <?php echo date('Y-m-d H:i', strtotime($m['created_at'])); ?></div>
        </div>

        <table class="details-table">
            <tr>
                <th>اسم الصنف</th>
                <td style="font-weight:bold;"><?php echo $m['product_name']; ?></td>
            </tr>
            <tr>
                <th>الشركة المصنعة</th>
                <td><?php echo $m['company_name']; ?></td>
            </tr>
            <tr>
                <th>الباركود</th>
                <td dir="ltr" style="text-align:right; font-family: monospace;"><?php echo $barcode_val; ?></td>
            </tr>
            <tr>
                <th>الكمية <?php echo $is_receipt ? "المستلمة" : "المخرجة"; ?></th>
                <td style="font-size: 1.5rem; font-weight:800;"><?php echo number_format($m['quantity']); ?></td>
            </tr>
            <tr>
                <th>الرصيد بعد الحركة</th>
                <td style="color:#666;"><?php echo number_format($m['new_quantity']); ?></td>
            </tr>
        </table>

        <div class="notes-box">
            <span class="notes-label">الملاحظات / البيان:</span>
            <?php echo !empty($m['notes']) ? $m['notes'] : "لا يوجد ملاحظات إضافية"; ?>
        </div>

        <div class="signatures">
            <div class="sig-entry">
                <div class="sig-line"></div>
                <span class="sig-label">توقيع المسلّم</span>
            </div>
            <div class="sig-entry">
                <div class="sig-line"></div>
                <span class="sig-label">توقيع المستلم</span>
            </div>
        </div>

        <div class="footer-info">
            نظام إدارة المستودعات الذكي - شركة زمزم للصناعات البلاستيكية
            <br>
            تم استخراج هذا السند بواسطة: <?php echo $_SESSION['fullname']; ?>
        </div>
    </div>

</body>

</html>