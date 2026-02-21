<?php
include 'includes/header.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: products.php?err=unauthorized");
    exit;
}
include 'includes/sidebar.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if (!$product) {
    echo "Product not found";
    include 'includes/footer.php';
    exit;
}

$companies = $conn->query("SELECT * FROM companies ORDER BY name ASC");
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <h2><i class="fas fa-edit"></i> تعديل بيانات الصنف</h2>
        <a href="product_details.php?id=<?php echo $id; ?>" style="color: #777; text-decoration: none;"><i
                class="fas fa-arrow-right"></i> إلغاء وعودة</a>
    </div>

    <form action="actions.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="update_product">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">اسم الصنف <span
                    style="color:red">*</span></label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">رقم الباركود (اختياري)</label>
            <input type="text" name="barcode" id="barcodeInput"
                value="<?php echo htmlspecialchars($product['barcode'] ?? ''); ?>" placeholder="مثال: 7290103707255"
                maxlength="20" oninput="updateBarcodePreview()"
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; font-family:monospace; letter-spacing:1px;">
            <small style="color:#999; font-size:0.85rem; display:block; margin-top:5px;">
                <i class="fas fa-info-circle"></i> اترك فارغاً لتوليد رقم تلقائي
            </small>

            <!-- Barcode Preview -->
            <div id="barcodePreview"
                style="display:<?php echo !empty($product['barcode']) ? 'block' : 'none'; ?>; margin-top:15px; padding:20px; background:#f9f9f9; border:2px dashed #e0e0e0; border-radius:10px; text-align:center;">
                <div style="font-size:0.85rem; color:var(--primary-color); margin-bottom:10px; font-weight:600;"><i
                        class="fas fa-barcode"></i> معاينة الباركود</div>
                <img id="barcodeImage"
                    src="<?php echo !empty($product['barcode']) ? 'https://barcode.tec-it.com/barcode.ashx?data=' . urlencode($product['barcode']) . '&code=Code128&translate-esc=on&dpi=96&imagetype=Gif' : ''; ?>"
                    alt="Barcode" style="max-width:100%; height:70px; margin-bottom:10px;">
                <div id="barcodeNumber"
                    style="font-size:1rem; font-weight:700; color:#333; font-family:monospace; letter-spacing:1px;">
                    <?php echo htmlspecialchars($product['barcode'] ?? ''); ?>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">الشركة التابعة <span
                    style="color:red">*</span></label>
            <select name="company_id" required
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
                <?php while ($c = $companies->fetch_assoc()): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo ($c['id'] == $product['company_id']) ? 'selected' : ''; ?>>
                        <?php echo $c['name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:15px;">
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">الكمية الحالية</label>
                <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" min="0"
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">الحد الأدنى للتنبيهات</label>
                <input type="number" name="min_quantity" value="<?php echo $product['min_quantity']; ?>" min="0"
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">تغيير الصورة (اختياري)</label>
            <?php if ($product['image']): ?>
                <div style="margin-bottom:10px;">
                    <img src="uploads/<?php echo $product['image']; ?>"
                        style="width:80px; height:80px; object-fit:cover; border-radius:6px;">
                </div>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*"
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; background:#fff;">
        </div>

        <button type="submit" class="btn btn-success" style="width:100%; padding:12px; font-size:1.1rem;">حفظ
            التعديلات</button>
    </form>
</div>

<script>
    function updateBarcodePreview() {
        const input = document.getElementById('barcodeInput');
        const preview = document.getElementById('barcodePreview');
        const image = document.getElementById('barcodeImage');
        const number = document.getElementById('barcodeNumber');

        const value = input.value.trim();

        if (value.length > 0) {
            preview.style.display = 'block';
            image.src = 'https://barcode.tec-it.com/barcode.ashx?data=' + encodeURIComponent(value) + '&code=Code128&translate-esc=on&dpi=96&imagetype=Gif';
            number.textContent = value;
        } else {
            preview.style.display = 'none';
        }
    }
</script>

<?php include 'includes/footer.php'; ?>
