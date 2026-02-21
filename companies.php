<?php
include 'includes/header.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: products.php?err=unauthorized");
    exit;
}
include 'includes/sidebar.php';

// Handle Add Company
if (isset($_POST['add_company'])) {
    $name = $conn->real_escape_string($_POST['company_name']);
    $conn->query("INSERT INTO companies (name) VALUES ('$name')");
    header("Location: companies.php");
    exit;
}

// Handle Delete Company
if (isset($_POST['delete_company'])) {
    $id = intval($_POST['company_id']);
    $conn->query("DELETE FROM companies WHERE id = $id");
    header("Location: companies.php");
    exit;
}

$companies = $conn->query("SELECT * FROM companies ORDER BY name ASC");
?>

<div class="card" style="max-width: 1000px; margin: 0 auto;">
    <h2 style="margin-bottom:25px;"><i class="fas fa-building"></i> إدارة الشركات / العلامات</h2>

    <p style="color:#666; margin-bottom:25px; font-size:0.95rem;">
        <i class="fas fa-info-circle" style="color:var(--primary-color);"></i>
        يمكنك إضافة الشركات والعلامات التجارية هنا (مثل: Perfect, Golf)
    </p>

    <!-- Add Company Form -->
    <div style="background:#f9f9f9; padding:20px; border-radius:10px; margin-bottom:30px; border:2px solid #e0e0e0;">
        <h3 style="margin:0 0 15px 0; font-size:1.1rem; color:var(--primary-color);">
            <i class="fas fa-plus-circle"></i> إضافة شركة جديدة
        </h3>
        <form method="POST" action="" style="display:flex; gap:10px; align-items:end; flex-wrap:wrap;">
            <div style="flex:1; min-width:250px;">
                <label style="display:block; margin-bottom:8px; font-weight:600; font-size:0.9rem;">اسم الشركة</label>
                <input type="text" name="company_name" required placeholder="بحث"
                    style="width:100%; padding:12px; border:2px solid #ddd; border-radius:8px; font-size:0.95rem;">
            </div>
            <button type="submit" name="add_company"
                style="background:var(--primary-color); color:#fff; border:none; padding:12px 25px; border-radius:8px; font-weight:600; cursor:pointer; white-space:nowrap; height:48px;">
                <i class="fas fa-plus"></i> إضافة
            </button>
        </form>
    </div>

    <!-- Companies List -->
    <div>
        <h3 style="margin:0 0 15px 0; font-size:1.1rem; color:#333;">
            <i class="fas fa-list"></i> الشركات الحالية
        </h3>

        <?php if ($companies->num_rows > 0): ?>
            <div style="display:grid; gap:12px;">
                <?php while ($c = $companies->fetch_assoc()): ?>
                    <div
                        style="display:flex; justify-content:space-between; align-items:center; padding:15px 20px; background:#fff; border:2px solid #e0e0e0; border-radius:10px; transition:all 0.2s;">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div
                                style="width:40px; height:40px; background:var(--primary-color); color:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700;">
                                <?php echo mb_substr($c['name'], 0, 1); ?>
                            </div>
                            <span style="font-size:1.05rem; font-weight:600; color:#333;">
                                <?php echo $c['name']; ?>
                            </span>
                        </div>
                        <form method="POST" action="" style="margin:0;"
                            onsubmit="return confirm('هل أنت متأكد من حذف هذه الشركة؟');">
                            <input type="hidden" name="company_id" value="<?php echo $c['id']; ?>">
                            <button type="submit" name="delete_company"
                                style="background:#fee2e2; color:#dc2626; border:none; padding:8px 16px; border-radius:6px; cursor:pointer; font-weight:600; transition:all 0.2s;"
                                onmouseover="this.style.background='#dc2626'; this.style.color='#fff';"
                                onmouseout="this.style.background='#fee2e2'; this.style.color='#dc2626';">
                                <i class="fas fa-trash-alt"></i> حذف
                            </button>
                        </form>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding:40px; background:#f9f9f9; border-radius:10px; color:#999;">
                <i class="fas fa-inbox" style="font-size:3rem; margin-bottom:15px; opacity:0.3;"></i>
                <p style="margin:0; font-size:1.05rem;">لا توجد شركات حالياً</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>