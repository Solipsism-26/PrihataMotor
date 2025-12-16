# 💬 Chat Feature - Quick Start Guide

## 🚀 Setup (2 Menit)

### 1. Import Database Tables

Buka phpMyAdmin → SQL Tab → Jalankan:

```sql
CREATE TABLE IF NOT EXISTS chats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    buyer_id INT NOT NULL,
    seller_id INT NOT NULL,
    last_message TEXT,
    last_message_at TIMESTAMP NULL,
    buyer_unread INT DEFAULT 0,
    seller_unread INT DEFAULT 0,
    status ENUM('active', 'closed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_chat (product_id, buyer_id, seller_id)
);

CREATE TABLE IF NOT EXISTS chat_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chat_id INT NOT NULL,
    sender_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (chat_id) REFERENCES chats(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_chat_created (chat_id, created_at)
);

CREATE INDEX idx_chats_buyer ON chats(buyer_id);
CREATE INDEX idx_chats_seller ON chats(seller_id);
CREATE INDEX idx_chats_product ON chats(product_id);
```

### 2. Clear Browser Cache

```
Ctrl + Shift + Delete
atau Ctrl + F5
```

---

## 🎯 Quick Test

### Test 1: Start Chat

1. **Login sebagai User A**
2. **Buka product detail** (punya user lain)
3. **Klik "💬 Chat Penjual"** (button biru)
4. **Chat interface terbuka**
5. **Kirim pesan:** "Halo, masih tersedia?"

✅ **Expected:** Message sent, chat created

---

### Test 2: Reply Chat

1. **Login sebagai User B** (seller)
2. **Lihat badge merah** di header: "💬 Pesan (1)"
3. **Klik "Pesan"**
4. **See chat list** dengan unread badge
5. **Klik chat** untuk buka
6. **Reply:** "Ya masih tersedia"

✅ **Expected:** Unread cleared, reply sent

---

### Test 3: Continue Conversation

1. **Switch back ke User A**
2. **Refresh** atau tunggu 5 detik (auto-refresh)
3. **See new message** dari seller
4. **Reply lagi:** "Bisa nego ga?"

✅ **Expected:** Conversation flows smoothly

---

## 📍 URL Endpoints

```
Chat Inbox:     /Capstone2/messages.php
Chat Interface: /Capstone2/chat.php?id={chat_id}
New Chat:       /Capstone2/chat.php?product_id={product_id}
```

---

## 🎨 Features Overview

### ✅ Messages Inbox (`messages.php`)
- List all chats
- Show unread count
- Last message preview
- Product thumbnails
- Sorted by most recent

### ✅ Chat Interface (`chat.php`)
- Bubble chat design
- Auto-refresh every 5 seconds
- Auto-scroll to bottom
- Read receipts (✓✓)
- Enter to send message
- Product info header

### ✅ Header Badge
- Shows total unread count
- Red badge notification
- Updates automatically

### ✅ Product Detail Button
- "💬 Chat Penjual" button
- Creates chat if new
- Opens existing chat if available

---

## 🔑 Key Features

1. **One Chat Per Product+Buyer+Seller**
   - No duplicate chats
   - Organized conversations

2. **Unread Tracking**
   - Separate count for buyer & seller
   - Auto-reset when chat opened
   - Red badge notifications

3. **Read Receipts**
   - Double checkmark (✓✓) for read messages
   - Real-time status updates

4. **Auto-Refresh**
   - New messages appear automatically
   - 5-second interval
   - Seamless experience

5. **Security**
   - Only chat participants can view
   - SQL injection prevention
   - XSS protection
   - Authorization checks

---

## 🎬 Demo Scenario

### Scenario: Buyer Tertarik Produk

**User A (Buyer):**
```
1. Browse products
2. Find Honda Vario 2020 - Rp 18.5jt
3. Click product detail
4. Click "💬 Chat Penjual"
5. Send: "Halo kak, motornya masih ada?"
```

**User B (Seller):**
```
1. See notification: "💬 Pesan (1)"
2. Click to open inbox
3. See chat with [2 baru] badge
4. Open chat
5. Send: "Masih ada kak, mau lihat?"
```

**User A:**
```
1. Auto-refresh shows reply
2. Send: "Bisa COD di Jakarta ga?"
```

**User B:**
```
1. Reply: "Bisa kak, lokasi saya di Jaksel"
```

**User A:**
```
1. Send: "Ok, saya mau beli"
2. Click "🛒 Tambah ke Keranjang"
3. Proceed to checkout
```

✅ **Result:** Successful communication → Transaction!

---

## 📊 Tables Structure

### `chats` Table
- Stores conversation metadata
- One record per product+buyer+seller
- Tracks unread counts
- Stores last message preview

### `chat_messages` Table
- Stores individual messages
- Multiple messages per chat
- Chronological ordering
- Read status tracking

---

## 🔥 Tips & Tricks

### For Users:
- Press **Enter** to send (Shift+Enter for new line)
- Messages auto-refresh every **5 seconds**
- Check **red badge** in header for new messages
- Chat history is **persistent** (not deleted)

### For Sellers:
- **Respond quickly** to increase sales
- Be **friendly** and **informative**
- Provide **additional photos** if requested
- Suggest **payment** and **delivery** methods

### For Buyers:
- Ask **specific questions**
- Request **more details** or **photos**
- Negotiate **price** politely
- Confirm **meeting location**

---

## 🐛 Troubleshooting

### Chat Not Opening?
- Ensure database tables created
- Check browser console for errors
- Verify user is logged in
- Clear browser cache

### Messages Not Sending?
- Check internet connection
- Verify form submission
- Ensure message not empty
- Check database connection

### Unread Count Wrong?
- Refresh page
- Clear browser cache
- Check database: `SELECT * FROM chats;`

### Auto-Refresh Not Working?
- Check JavaScript enabled
- Look for console errors
- Try manual refresh (F5)

---

## 📚 Documentation Files

1. **CHAT_QUICK_START.md** ← You are here
2. **FEATURE_CHAT_MESSAGING.md** - Complete documentation
3. **database/schema_chat.sql** - Database schema

---

## ✅ Checklist

Before Testing:
- [ ] Database tables created
- [ ] Browser cache cleared
- [ ] At least 2 user accounts
- [ ] At least 1 product listed

After Testing:
- [ ] Chat created successfully
- [ ] Messages send & receive
- [ ] Unread count works
- [ ] Read receipts show
- [ ] Auto-refresh works

---

## 🎉 You're Ready!

Fitur chat sudah siap digunakan. Selamat mencoba!

### Quick Links:
- **Messages Inbox:** http://localhost/Capstone2/messages.php
- **Product List:** http://localhost/Capstone2/products.php
- **Admin Dashboard:** http://localhost/Capstone2/admin/dashboard.php

---

**Happy Chatting! 💬✨**
