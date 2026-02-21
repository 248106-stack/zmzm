-- Add barcode column to products table
ALTER TABLE products ADD COLUMN barcode VARCHAR(50) NULL AFTER name;اع