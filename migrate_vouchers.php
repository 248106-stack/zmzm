<?php
include 'config.php';

$sql = "
CREATE TABLE IF NOT EXISTS vouchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voucher_no VARCHAR(50) UNIQUE NOT NULL,
    type ENUM('in', 'out') NOT NULL,
    date DATE NOT NULL,
    user_id INT,
    company_id INT,
    notes TEXT,
    total_qty INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS voucher_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voucher_id INT,
    product_id INT,
    quantity INT NOT NULL,
    notes TEXT,
    FOREIGN KEY (voucher_id) REFERENCES vouchers(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add unit column to products if not exists
SET @dropdown_id = (SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'products' AND COLUMN_NAME = 'unit' AND TABLE_SCHEMA = 'zamzam_inventory');
IF @dropdown_id IS NULL THEN
    ALTER TABLE products ADD COLUMN unit VARCHAR(50) DEFAULT 'قطعة' AFTER name;
END IF;
";

// Using multi_query for multiple statements
if ($conn->multi_query($sql)) {
    do {
        // Store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->next_result());
    echo "Database tables created/updated successfully! ✅";
} else {
    echo "Error creating tables: " . $conn->error;
}
?>