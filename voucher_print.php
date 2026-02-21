<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id)
    die("رقم السند غير صحيح");

// Fetch Voucher Header
$v_query = "SELECT v.*, u.fullname as user_name, c.name as company_name 
           FROM vouchers v 
           LEFT JOIN users u ON v.user_id = u.id 
           LEFT JOIN companies c ON v.company_id = c.id 
           WHERE v.id = $id";
$v_result = $conn->query($v_query);
$v = $v_result->fetch_assoc();

if (!$v)
    die("السند غير موجود");

// Fetch Items
$items_query = "SELECT vi.*, p.name as item_name, p.barcode, p.unit 
               FROM voucher_items vi 
               LEFT JOIN products p ON vi.product_id = p.id 
               WHERE vi.voucher_id = $id";
$items_result = $conn->query($items_query);

$title = ($v['type'] == 'in') ? 'سند إدخال بضاعة' : 'سند إخراج بضاعة';
$color = ($v['type'] == 'in') ? '#16a34a' : '#dc2626';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>
        <?php echo $v['voucher_no']; ?>
    </title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            margin: 0;
            padding: 20px;
            background: #fff;
            color: #333;
        }

        .voucher-box {
            max-width: 900px;
            margin: auto;
            border: 1px solid #eee;
            padding: 40px;
        }

        .head-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .logo-area h1 {
            margin: 0;
            font-size: 1.8rem;
            color: #333;
        }

        .logo-area p {
            margin: 0;
            opacity: 0.8;
            font-size: 0.9rem;
        }

        .type-badge {
            font-size: 1.4rem;
            font-weight: 700;
            text-decoration: underline;
        }

        .meta-data {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .meta-item {
            border: 1px solid #ddd;
            padding: 10px;
        }

        .print-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .print-table th,
        .print-table td {
            border: 1px solid #333;
            padding: 12px;
            text-align: center;
        }

        .print-table th {
            background: #f4f4f4;
        }

        .footer-sigs {
            display: flex;
            justify-content: space-between;
            margin-top: 60px;
            padding-top: 20px;
            border-top: 1px dashed #ccc;
        }

        .sig-box {
            text-align: center;
            width: 30%;
        }

        .sig-line {
            border-bottom: 1px solid #333;
            height: 40px;
            margin-bottom: 10px;
        }

        .branding {
            text-align: center;
            margin-top: 50px;
            font-size: 0.8rem;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }

        @media print {
            .no-print {
                display: none;
            }

            .voucher-box {
                border: none;
                padding: 0;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>

    <div class="no-print" style="margin-bottom: 30px; text-align: left;">
        <button onclick="window.print()"
            style="padding: 10px 30px; cursor: pointer; background: #333; color: #fff; border: none; border-radius: 5px;">🖨️
            طباعة السند</button>
        <a href="vouchers_view.php" style="margin-right: 15px; text-decoration: none; color: #666;">⬅ المتابعة لعرض
            السندات</a>
    </div>

    <div class="voucher-box" style="border: 2px solid #334155; padding: 50px;">
        <!-- Header Branding -->
        <div
            style="display: flex; justify-content: space-between; align-items: start; border-bottom: 3px solid #334155; padding-bottom: 25px; margin-bottom: 40px;">
            <div style="text-align: right;">
                <img src="assets/img/logo.png" style="height: 75px; margin-bottom: 10px;">
                <h1 style="margin: 0; font-size: 1.8rem; color: #1e293b;">شركة زمزم للصناعات البلاستيكية</h1>
            </div>
            <div style="text-align: center; margin-top: 15px;">
                <h2
                    style="margin: 0; color: <?php echo $color; ?>; font-size: 2.2rem; text-decoration: none; border: 2px solid <?php echo $color; ?>; padding: 5px 25px; border-radius: 10px;">
                    <?php echo $title; ?>
                </h2>
                <div style="margin-top: 15px; font-family: monospace; font-size: 1.2rem; font-weight: 700;">No:
                    <?php echo $v['voucher_no']; ?>
                </div>
            </div>
            <div style="text-align: left;">
                <div style="margin-bottom: 10px;"><?php echo date('Y-m-d H:i'); ?></div>
                <img src="https://barcode.tec-it.com/barcode.ashx?data=<?php echo $v['voucher_no']; ?>&code=Code128&dpi=96"
                    style="height: 50px;">
            </div>
        </div>

        <!-- Document Metadata -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px; font-size: 1.1rem;">
            <div style="border: 1px solid #e2e8f0; padding: 15px; border-radius: 10px; background: #f8fafc;">
                <div style="color: #64748b; font-size: 0.85rem; margin-bottom: 5px;">محرر السند لصالح:</div>
                <div style="font-weight: 700; font-size: 1.2rem;"><?php echo $v['company_name']; ?></div>
            </div>
            <div style="border: 1px solid #e2e8f0; padding: 15px; border-radius: 10px; background: #f8fafc;">
                <div style="color: #64748b; font-size: 0.85rem; margin-bottom: 5px;">تاريخ السند الرسمي:</div>
                <div style="font-weight: 700; font-size: 1.2rem;"><?php echo $v['date']; ?></div>
            </div>
        </div>

        <!-- Items Table -->
        <table class="print-table" style="border: 2px solid #334155; margin-bottom: 30px;">
            <thead style="background: #f1f5f9;">
                <tr>
                    <th style="width: 50px; border: 1px solid #334155;">#</th>
                    <th style="width: 140px; border: 1px solid #334155;">الباركود</th>
                    <th style="border: 1px solid #334155;">اسم الصنف</th>
                    <th style="width: 100px; border: 1px solid #334155;">الوحدة</th>
                    <th style="width: 100px; border: 1px solid #334155;">الكمية</th>
                    <th style="border: 1px solid #334155;">ملاحظات الصنف</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                while ($item = $items_result->fetch_assoc()): ?>
                    <tr style="height: 45px;">
                        <td style="text-align: center; border: 1px solid #334155;"><?php echo $i++; ?></td>
                        <td style="text-align: center; border: 1px solid #334155; font-family: monospace;">
                            <?php echo $item['barcode']; ?>
                        </td>
                        <td style="padding: 0 10px; border: 1px solid #334155; font-weight: 700;">
                            <?php echo $item['item_name']; ?>
                        </td>
                        <td style="text-align: center; border: 1px solid #334155;"><?php echo $item['unit'] ?: 'قطعة'; ?>
                        </td>
                        <td style="text-align: center; border: 1px solid #334155; font-weight: 800; font-size: 1.3rem;">
                            <?php echo number_format($item['quantity']); ?>
                        </td>
                        <td style="padding: 0 10px; border: 1px solid #334155; font-size: 0.9rem;">
                            <?php echo $item['notes']; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr style="background: #f8fafc; font-weight: 800;">
                    <td colspan="4"
                        style="text-align: left; padding: 15px; border: 1px solid #334155; font-size: 1.2rem;">المجموع
                        الإجمالي للكميات:</td>
                    <td
                        style="text-align: center; border: 1px solid #334155; font-size: 1.5rem; color: <?php echo $color; ?>;">
                        <?php echo number_format($v['total_qty']); ?>
                    </td>
                    <td style="border: 1px solid #334155;"></td>
                </tr>
            </tfoot>
        </table>

        <!-- Summary Notes -->
        <div style="margin-bottom: 50px;">
            <div style="font-weight: 700; margin-bottom: 10px; color: #475569;">البيان العام / ملاحظات إضافية:</div>
            <div
                style="border: 1px solid #cbd5e1; padding: 20px; border-radius: 10px; min-height: 80px; font-size: 1rem; line-height: 1.6;">
                <?php echo $v['notes'] ?: 'لا توجد أية ملاحظات إضافية مسجلة على هذا السند.'; ?>
            </div>
        </div>

        <!-- Signature Section -->
        <div class="footer-sigs" style="margin-top: 80px;">
            <div class="sig-box" style="width: 25%;">
                <p style="font-weight: 700; border-top: 2px solid #334155; padding-top: 10px;">إعداد:
                    <?php echo $v['user_name']; ?>
                </p>
            </div>
            <div class="sig-box" style="width: 25%;">
                <p style="font-weight: 700; border-top: 2px solid #334155; padding-top: 10px;">أمين المستودع</p>
            </div>
            <div class="sig-box" style="width: 25%;">
                <p style="font-weight: 700; border-top: 2px solid #334155; padding-top: 10px;">المستلم / المورد</p>
            </div>
        </div>

        <!-- Print Decoration -->
        <div
            style="text-align: center; margin-top: 60px; font-size: 0.75rem; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 20px;">
            نظام زمزم المتطور لإدارة المستودعات - <?php echo date('Y'); ?> © جميع الحقوق محفوظة
        </div>
    </div>

</body>

</html>