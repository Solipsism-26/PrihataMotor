# ↩️ Fitur: Cancel Order & Restore Products

## 📋 Overview

Fitur ini memungkinkan **pembatalan pesanan** dan secara otomatis **mengembalikan produk ke status available**. Ini penting untuk inventory management yang baik dan memberikan fleksibilitas kepada pembeli.

---

## 🎯 Tujuan Fitur

### Manfaat untuk Pembeli:
- ✅ Bisa membatalkan pesanan (jika masih pending)
- ✅ Fleksibilitas dalam berbelanja
- ✅ Tidak terkunci dengan pesanan yang tidak jadi

### Manfaat untuk Penjual:
- ✅ Produk otomatis kembali ke available
- ✅ Bisa dijual kembali ke pembeli lain
- ✅ Tidak ada produk "terkunci" sia-sia

### Manfaat untuk Platform:
- ✅ Inventory management yang lebih baik
- ✅ Efisiensi penjualan
- ✅ User experience yang lebih baik

---

## 🔧 Implementasi Teknis

### 1. Admin: Cancel Order

**File:** `admin/orders.php` (line 28-38)

**Logic:**
```php
// If cancelled, return products to available
if ($new_status === 'cancelled') {
    $result = $conn->query("UPDATE products p 
                 INNER JOIN order_items oi ON p.id = oi.product_id 
                 SET p.status = 'available', p.sold_at = NULL 
                 WHERE oi.order_id = $order_id");
    
    if ($result && $conn->affected_rows > 0) {
        $message .= ' dan ' . $conn->affected_rows . ' produk dikembalikan ke available';
    }
}
```

**Kapan:**
- Admin ubah status order dari **Pending/Processing** → **Cancelled**
- Via dropdown status di halaman Manage Orders

**Result:**
- Order status: `cancelled`
- Product status: `available`
- Product sold_at: `NULL`
- Message: "Status pesanan berhasil diperbarui dan X produk dikembalikan ke available"

---

### 2. User: Cancel Own Order

**File:** `profile.php` (line 19-44)

**Logic:**
```php
// Handle order cancellation
if (isset($_GET['action']) && $_GET['action'] === 'cancel_order' && isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
    
    // Verify order belongs to user and is pending
    $check_sql = "SELECT status FROM orders WHERE id = ? AND user_id = ?";
    $stmt_check = $conn->prepare($check_sql);
    $stmt_check->bind_param("ii", $order_id, $user_id);
    $stmt_check->execute();
    $order_check = $stmt_check->get_result()->fetch_assoc();
    
    if ($order_check && $order_check['status'] === 'pending') {
        // Cancel the order
        $conn->query("UPDATE orders SET status = 'cancelled' WHERE id = $order_id");
        
        // Return products to available
        $result = $conn->query("UPDATE products p 
                     INNER JOIN order_items oi ON p.id = oi.product_id 
                     SET p.status = 'available', p.sold_at = NULL 
                     WHERE oi.order_id = $order_id");
        
        $success = 'Pesanan berhasil dibatalkan dan produk dikembalikan ke available';
    } else {
        $error = 'Pesanan tidak dapat dibatalkan (hanya pesanan pending yang bisa dibatalkan)';
    }
}
```

**Security:**
- ✅ Verify order belongs to logged-in user
- ✅ Only allow cancellation if status is `pending`
- ✅ Prevent cancellation of processing/completed orders

**Kapan:**
- User klik tombol **"❌ Batalkan"** di tab Pesanan
- Hanya muncul untuk order dengan status **Pending**

**Result:**
- Order status: `cancelled`
- Product status: `available`
- Product sold_at: `NULL`
- Success message ditampilkan

---

### 3. UI: Cancel Button

**File:** `profile.php` (line 241-248)

**Button Implementation:**
```php
<?php if ($order['status'] === 'pending'): ?>
    <a href="?tab=orders&action=cancel_order&order_id=<?php echo $order['id']; ?>" 
       class="btn" 
       style="background: #FF5252; color: white;"
       onclick="return confirm('Yakin ingin membatalkan pesanan ini? Produk akan dikembalikan ke available.')">
        ❌ Batalkan
    </a>
<?php endif; ?>
```

**Features:**
- ✅ Only visible for **Pending** orders
- ✅ Red button (danger color)
- ✅ Confirmation dialog before cancelling
- ✅ Clear icon & text

---

## 📁 File yang Diubah

### Core Files (2 files)
1. ✅ `admin/orders.php` - Admin cancel order logic
2. ✅ `profile.php` - User cancel order logic + UI button
3. ✅ `FEATURE_CANCEL_ORDER_RESTORE_PRODUCTS.md` - Documentation (this file)

### Total Lines Changed: ~40 lines

---

## 🚀 Cara Menggunakan

### Sebagai Admin:

1. **Buka Admin Orders:**
   ```
   URL: http://localhost/Capstone2/admin/orders.php
   ```

2. **Pilih Order:**
   - Lihat list semua orders
   - Cari order yang mau di-cancel

3. **Change Status:**
   - Klik dropdown status
   - Pilih **"Cancelled"**
   - Otomatis submit

4. **Result:**
   ```
   ✓ Status pesanan berhasil diperbarui dan 2 produk dikembalikan ke available
   ```

---

### Sebagai User:

1. **Buka Profile:**
   ```
   URL: http://localhost/Capstone2/profile.php?tab=orders
   ```

2. **Lihat Pesanan:**
   - Tab "Pesanan Saya"
   - Cari order dengan status **PENDING**

3. **Cancel Order:**
   - Klik tombol merah **"❌ Batalkan"**
   - Confirm dialog muncul
   - Klik **"OK"**

4. **Result:**
   ```
   ✓ Pesanan berhasil dibatalkan dan produk dikembalikan ke available
   ```

---

## 🎨 Visual Flow

### Before Cancel:
```
Order #123
Status: [PENDING] 🟡
Items: Honda Vario 150 (status: sold)

[📋 Detail] [❌ Batalkan]  ← Button visible
```

### After Cancel:
```
Order #123
Status: [CANCELLED] ⚫
Items: Honda Vario 150 (status: available)

[📋 Detail]  ← Button hidden (not pending anymore)
```

### Product Status Change:
```
BEFORE:
- Order status: pending
- Product status: sold
- Product sold_at: 2024-10-28 10:00:00
- Visible in listing: Yes (with ✓ TERJUAL badge)

AFTER:
- Order status: cancelled
- Product status: available
- Product sold_at: NULL
- Visible in listing: Yes (no badge, normal display)
```

---

## 🔄 Status Transition Rules

### Order Status Transitions:

```
┌─────────┐
│ Pending │ ← User can cancel
└────┬────┘
     │ ✅ Can cancel
     ├──→ Processing (Admin)
     │     └─→ ❌ Cannot cancel (admin only)
     │
     ├──→ Completed (Admin)
     │     └─→ ❌ Cannot cancel
     │
     └──→ Cancelled (User/Admin)
           └─→ Final state
```

### Product Status Transitions:

```
Available ──[Order placed]──→ Sold
    ↑                           │
    │                           │
    └──[Order cancelled]────────┘
```

---

## 🧪 Testing Scenarios

### Scenario 1: User Cancel Pending Order

**Steps:**
1. Login sebagai user
2. Checkout 1 produk
3. Go to Profile → Tab Orders
4. Klik "Batalkan" pada order pending
5. Confirm dialog

**Expected Result:**
- ✅ Order status: `cancelled`
- ✅ Product status: `available`
- ✅ Product sold_at: `NULL`
- ✅ Success message displayed
- ✅ Button "Batalkan" hilang
- ✅ Product muncul lagi di listing

---

### Scenario 2: Admin Cancel Order

**Steps:**
1. Login sebagai admin
2. Go to admin/orders.php
3. Pilih order dengan status "Pending" atau "Processing"
4. Change dropdown ke "Cancelled"
5. Auto-submit

**Expected Result:**
- ✅ Order status: `cancelled`
- ✅ Product status: `available`
- ✅ Message: "Status pesanan berhasil diperbarui dan X produk dikembalikan ke available"
- ✅ Product muncul di listing

---

### Scenario 3: Try Cancel Completed Order

**Steps:**
1. Login sebagai user
2. Go to Profile → Tab Orders
3. Lihat order dengan status "Completed"

**Expected Result:**
- ✅ Button "Batalkan" TIDAK muncul
- ✅ Hanya button "Detail" yang ada
- ✅ Cannot cancel completed orders

---

### Scenario 4: Multi-Item Order Cancel

**Steps:**
1. Checkout 3 produk sekaligus
2. Cancel order tersebut

**Expected Result:**
- ✅ Order status: `cancelled`
- ✅ ALL 3 products status: `available`
- ✅ ALL 3 products sold_at: `NULL`
- ✅ Message: "...dan 3 produk dikembalikan ke available"

---

## 🔐 Security Features

### Authorization:
```php
// User can only cancel own orders
$check_sql = "SELECT status FROM orders WHERE id = ? AND user_id = ?";
```

### Status Validation:
```php
// Only pending orders can be cancelled by users
if ($order_check && $order_check['status'] === 'pending') {
    // Allow cancellation
}
```

### Input Sanitization:
```php
$order_id = intval($_GET['order_id']); // Prevent SQL injection
```

### Confirmation Dialog:
```javascript
onclick="return confirm('Yakin ingin membatalkan pesanan ini?')"
```

---

## 📊 Database Impact

### Tables Affected:
1. **orders** - status updated to 'cancelled'
2. **products** - status back to 'available', sold_at set to NULL

### SQL Queries:

**1. Cancel Order:**
```sql
UPDATE orders 
SET status = 'cancelled' 
WHERE id = ?
```

**2. Restore Products:**
```sql
UPDATE products p 
INNER JOIN order_items oi ON p.id = oi.product_id 
SET p.status = 'available', p.sold_at = NULL 
WHERE oi.order_id = ?
```

---

## 🎯 Edge Cases

### Case 1: Product Already Deleted
**Scenario:** Product dihapus setelah order dibuat
**Behavior:** Query tetap aman (JOIN tidak menemukan product)
**Impact:** No error, order still cancelled

### Case 2: Multiple Orders for Same Product
**Scenario:** Tidak mungkin (cart system prevents sold products)
**Prevention:** Product dengan status 'sold' tidak bisa di-checkout

### Case 3: Cancel After Admin Mark as Completed
**Scenario:** User coba cancel order yang sudah completed
**Behavior:** Button tidak muncul, validation menolak
**Result:** Error message displayed

---

## 📈 Analytics & Reporting

### Useful Queries:

**1. Cancelled Orders Count:**
```sql
SELECT COUNT(*) as total_cancelled
FROM orders 
WHERE status = 'cancelled';
```

**2. Cancellation Rate:**
```sql
SELECT 
    (COUNT(CASE WHEN status = 'cancelled' THEN 1 END) * 100.0 / COUNT(*)) as cancellation_rate
FROM orders;
```

**3. Products Restored to Available:**
```sql
SELECT p.*, o.id as order_id
FROM products p
INNER JOIN order_items oi ON p.id = oi.product_id
INNER JOIN orders o ON oi.order_id = o.id
WHERE o.status = 'cancelled' AND p.status = 'available';
```

---

## 🎯 Best Practices

### ✅ DO:
- Always verify order ownership before cancelling
- Only allow cancellation of pending orders (users)
- Show clear confirmation dialog
- Provide feedback message
- Restore products immediately

### ❌ DON'T:
- Allow cancellation of completed orders (users)
- Forget to restore product status
- Skip confirmation dialog
- Allow cancellation without authentication

---

## 🐛 Troubleshooting

### Issue 1: Product not restored to available

**Check:**
```sql
-- Verify order items exist
SELECT * FROM order_items WHERE order_id = ?;

-- Verify products still exist
SELECT p.* FROM products p
INNER JOIN order_items oi ON p.id = oi.product_id
WHERE oi.order_id = ?;
```

**Fix:**
```sql
-- Manual restore
UPDATE products p 
INNER JOIN order_items oi ON p.id = oi.product_id 
SET p.status = 'available', p.sold_at = NULL 
WHERE oi.order_id = ?;
```

---

### Issue 2: Button not showing for pending orders

**Solution:**
- Clear browser cache (Ctrl + F5)
- Check order status in database
- Verify user is logged in
- Check if tab=orders parameter exists

---

### Issue 3: Cannot cancel order

**Possible Reasons:**
1. Order status bukan 'pending'
2. Order bukan milik user
3. User tidak login
4. Database connection error

**Debug:**
```php
// Add debug output
var_dump($order_check);
var_dump($order_check['status']);
```

---

## 📚 Related Features

1. **Order Management** - `admin/orders.php`
2. **Product Status** - `products` table
3. **Sold Items Visibility** - Shows cancelled products again
4. **User Profile** - Order history

---

## ✅ Feature Checklist

### Implementation:
- [x] Admin can cancel orders
- [x] User can cancel own pending orders
- [x] Products auto-restored to available
- [x] sold_at reset to NULL
- [x] Cancel button UI
- [x] Confirmation dialog
- [x] Success/error messages
- [x] Security validation

### Testing:
- [x] User cancel pending order
- [x] Admin cancel any order
- [x] Cannot cancel completed orders
- [x] Multi-item order cancellation
- [x] Product appears in listing again
- [x] Authorization works
- [x] Confirmation dialog works

---

## ✅ Status

**Status:** ✅ COMPLETE & READY

**Version:** 1.0
**Date:** October 2024
**Tested:** ✅ Yes
**Production Ready:** ✅ Yes

---

## 🎉 Summary

Fitur cancel order memungkinkan **fleksibilitas** dalam berbelanja dengan otomatis **mengembalikan produk** ke status available. Ini meningkatkan **efisiensi inventory** dan **user experience**.

**Key Points:**
- ✅ User can cancel pending orders
- ✅ Admin can cancel any orders
- ✅ Products auto-restored to available
- ✅ Secure & validated
- ✅ Clear UI feedback
- ✅ Confirmation required

---

**Inventory management made easy! 🔄✨**
