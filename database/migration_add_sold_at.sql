-- Migration: Add sold_at column to products table
-- Run this if you already have the database created
-- This allows tracking when products were sold

ALTER TABLE products 
ADD COLUMN sold_at TIMESTAMP NULL DEFAULT NULL 
AFTER status;

-- Optional: Update existing sold products to have sold_at timestamp
UPDATE products 
SET sold_at = updated_at 
WHERE status = 'sold' AND sold_at IS NULL;

-- Verify the change
DESCRIBE products;
