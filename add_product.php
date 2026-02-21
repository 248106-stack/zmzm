<?php
include 'includes/header.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: products.php?err=unauthorized");
    exit;
}
include 'includes/sidebar.php';

// Fetch Companies
$companies = $conn->query("SELECT * FROM companies ORDER BY name ASC");
?>

<div class="card" style="max-width: 900px; margin: 0 auto;">
    <div
        style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
        <h2 style="margin:0;"><i class="fas fa-plus-circle"></i> إضافة صنف جديد</h2>
        <a href="products.php" class="btn"
            style="background:#fff; color:var(--primary-color); border:2px solid var(--primary-color); padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:600; white-space:nowrap;">
            <i class="fas fa-arrow-right"></i> عودة للأصناف
        </a>
    </div>

    <form action="actions.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add_product">

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">اسم الصنف <span
                    style="color:red">*</span></label>
            <input type="text" name="name" required
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">رقم الباركود (اختياري)</label>
            <input type="text" name="barcode" id="barcodeInput" placeholder="مثال: 7290103707255" maxlength="20"
                oninput="updateBarcodePreview()"
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; font-family:monospace; letter-spacing:1px;">
            <small style="color:#999; font-size:0.85rem; display:block; margin-top:5px;">
                <i class="fas fa-info-circle"></i> اترك فارغاً لتوليد رقم تلقائي
            </small>

            <!-- Barcode Preview -->
            <div id="barcodePreview"
                style="display:none; margin-top:15px; padding:20px; background:#f9f9f9; border:2px dashed #e0e0e0; border-radius:10px; text-align:center;">
                <div style="font-size:0.85rem; color:var(--primary-color); margin-bottom:10px; font-weight:600;"><i
                        class="fas fa-barcode"></i> معاينة الباركود</div>
                <img id="barcodeImage" src="" alt="Barcode" style="max-width:100%; height:70px; margin-bottom:10px;">
                <div id="barcodeNumber"
                    style="font-size:1rem; font-weight:700; color:#333; font-family:monospace; letter-spacing:1px;">
                </div>
            </div>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">الشركة التابعة <span
                    style="color:red">*</span></label>
            <select name="company_id" required
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
                <option value="">اختر الشركة...</option>
                <?php while ($c = $companies->fetch_assoc()): ?>
                    <option value="<?php echo $c['id']; ?>">
                        <?php echo $c['name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:15px;">
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">الكمية الابتدائية</label>
                <input type="number" name="quantity" value="0" min="0"
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">الحد الأدنى للتنبيهات</label>
                <input type="number" name="min_quantity" value="2500" min="0"
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">صورة أو ملف الصنف</label>
            <input type="file" name="image" id="fileInput" accept="image/*,.pdf"
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; background:#fff;">
            <small style="color:#777; display:block; margin-top:5px;">
                <i class="fas fa-info-circle"></i> يمكنك رفع صورة (JPG, PNG) أو ملف PDF (الحد الأقصى: 50 ميجابايت)
            </small>
        </div>

        <button type="submit" class="btn"
            style="width:100%; padding:14px; font-size:1.1rem; background:var(--primary-color); color:#fff; border:none; border-radius:10px; font-weight:700; cursor:pointer; transition:all 0.3s;">
            <i class="fas fa-save"></i> حفظ الصنف
        </button>
    </form>
</div>

<script>
    // File size validation
    document.querySelector('form').addEventListener('submit', function (e) {
        const fileInput = document.getElementById('fileInput');
        if (fileInput.files.length > 0) {
            const fileSize = fileInput.files[0].size / 1024 / 1024; // in MB
            if (fileSize > 50) {
                e.preventDefault();
                alert('حجم الملف كبير جداً! الحد الأقصى المسموح به هو 50 ميجابايت.\n\nحجم الملف الحالي: ' + fileSize.toFixed(2) + ' ميجابايت');
                return false;
            }
        }
    });

    function updateBarcodePreview() {
        const input = document.getElementById('barcodeInput');
        const preview = document.getElementById('barcodePreview');
        const image = document.getElementById('barcodeImage');
        const number = document.getElementById('barcodeNumber');

        const value = input.value.trim();

        if (value.length > 0) {
            // Show preview
            preview.style.display = 'block';

            // Update barcode image
            image.src = 'https://barcode.tec-it.com/barcode.ashx?data=' + encodeURIComponent(value) + '&code=Code128&translate-esc=on&dpi=96&imagetype=Gif';

            // Update number display
            number.textContent = value;
        } else {
            // Hide preview if empty
            preview.style.display = 'none';
        }
    }
</script>

<?php include 'includes/footer.php'; ?>
