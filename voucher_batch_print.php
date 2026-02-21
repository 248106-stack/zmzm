<?php
include 'config.php';

$ids = isset($_GET['ids']) ? explode(',', $_GET['ids']) : [];

if (empty($ids)) {
    die("يرجى اختيار سندات للطباعة!");
}

$id_list = implode(',', array_map('intval', $ids));
$vouchers = $conn->query("SELECT v.*, c.name as company_name 
                          FROM vouchers v 
                          LEFT JOIN companies c ON v.company_id = c.id
                          WHERE v.id IN ($id_list) 
                          ORDER BY v.id DESC");

if (!$vouchers) {
    die("خطأ في جلب السندات: " . $conn->error);
}

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>طباعة مجموعة سندات</title>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            margin: 0;
            padding: 0;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .voucher-sheet {
                page-break-after: always;
            }

            .voucher-item:nth-child(3n) {
                page-break-after: always;
            }
        }

        .voucher-item {
            height: 33.3vh;
            /* Roughly 3 per A4 */
            border-bottom: 2px dashed #ddd;
            padding: 20px;
            box-sizing: border-box;
            position: relative;
        }

        .voucher-item:last-child {
            border-bottom: none;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }

        .logo img {
            height: 40px;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8rem;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 5px;
            text-align: center;
        }

        th {
            background: #f8fafc;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            font-size: 0.85rem;
            font-weight: 700;
        }
    </style>
</head>

<body>
    <div class="no-print" style="padding: 20px; text-align: center; background: #f1f5f9;">
        <button onclick="window.print()"
            style="padding: 10px 30px; background: #dc2626; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 700;">
            🖨️ طباعة الآن (3 سندات في الصفحة)
        </button>
        <p style="font-size: 0.9rem; color: #64748b; margin-top: 10px;">نصيحة: تأكد من اختيار "3 سندات" كحد أقصى للحصول
            على أفضل نتيجة في الصفحة الواحدة.</p>
    </div>

    <div class="vouchers-container">
        <?php while ($v = $vouchers->fetch_assoc()): ?>
            <div class="voucher-item">
                <div class="header">
                    <div class="logo"><img src="assets/img/logo.png" alt="زمزم"></div>
                    <div style="text-align: center;">
                        <h3 style="margin: 0; color: #dc2626;">سند <?php echo $v['type'] == 'in' ? 'إدخال' : 'إخراج'; ?>
                        </h3>
                        <div style="font-size: 0.8rem;"><?php echo $v['voucher_no']; ?></div>
                    </div>
                    <div style="text-align: left; font-size: 0.8rem;">التاريخ: <?php echo $v['date']; ?></div>
                </div>

                <div class="details">
                    <div>الشركة: <?php echo $v['company_name']; ?></div>
                </div>

                <?php
                $v_id = $v['id'];
                $items = $conn->query("SELECT vi.*, p.name, p.barcode 
                                      FROM voucher_items vi 
                                      LEFT JOIN products p ON vi.product_id = p.id 
                                      WHERE vi.voucher_id = $v_id");
                ?>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الباركود</th>
                            <th>الصنف</th>
                            <th>الكمية</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        while ($item = $items->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $item['barcode']; ?></td>
                                <td><?php echo $item['name']; ?></td>
                                <td style="font-weight:700;"><?php echo $item['quantity']; ?></td>
                                <td><?php echo $item['notes']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <div class="footer">
                    <div>إجمالي الكمية: <?php echo $v['total_qty']; ?></div>
                    <div>توقيع المستلم: ....................</div>
                    <div style="font-size: 0.7rem; color: #94a3b8;">تم النشر بواسطة: <?php echo $v['user_id']; ?> (نظام
                        زمزم)</div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</body>

</html>