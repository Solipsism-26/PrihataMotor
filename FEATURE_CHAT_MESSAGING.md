# 💬 Fitur: Chat & Messaging System

## 📋 Overview

Fitur **Chat/Messaging** yang lengkap untuk komunikasi real-time antara **pembeli** dan **penjual** produk. Fitur ini memungkinkan diskusi langsung tentang produk, negosiasi harga, dan pertanyaan sebelum pembelian.

---

## 🎯 Tujuan Fitur

### Manfaat untuk Pembeli:
- ✅ Tanya detail produk langsung ke penjual
- ✅ Negosiasi harga
- ✅ Konfirmasi ketersediaan
- ✅ Request foto tambahan
- ✅ Jadwal ketemuan

### Manfaat untuk Penjual:
- ✅ Jawab pertanyaan calon pembeli
- ✅ Berikan informasi tambahan
- ✅ Close deal lebih cepat
- ✅ Build trust dengan pembeli

### Manfaat untuk Platform:
- ✅ Meningkatkan engagement
- ✅ Mempercepat transaksi
- ✅ Transparansi komunikasi
- ✅ Mengurangi transaksi di luar platform

---

## 🗂️ Database Schema

### Table: `chats`
Menyimpan **conversation** antara buyer dan seller untuk satu produk.

```sql
CREATE TABLE chats (
    id INT PRIMARY KEY AUTO_INCREMENT,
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
    UNIQUE KEY unique_chat (product_id, buyer_id, seller_id)
);
```

**Key Features:**
- One chat per (product + buyer + seller) combination
- Track unread count separately for buyer & seller
- Store last message for preview
- Can be closed/archived

---

### Table: `chat_messages`
Menyimpan **individual messages** dalam chat.

```sql
CREATE TABLE chat_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    chat_id INT NOT NULL,
    sender_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Key Features:**
- Multiple messages per chat
- Track read status per message
- Chronological ordering
- Efficient with indexes

---

## 📁 File Structure

### Core Files (4 files):
1. ✅ `messages.php` - Chat inbox/list
2. ✅ `chat.php` - Chat interface
3. ✅ `database/schema_chat.sql` - Database schema
4. ✅ `FEATURE_CHAT_MESSAGING.md` - Documentation (this file)

### Modified Files (3 files):
1. ✅ `product.php` - Added "Chat Penjual" button
2. ✅ `includes/header.php` - Added messages link with unread badge
3. ✅ `config/settings.php` - Enabled ENABLE_CHAT flag

**Total Lines Added:** ~500+ lines

---

## 🚀 Installation

### Step 1: Create Database Tables

Jalankan SQL di phpMyAdmin:

```sql
-- Copy dan jalankan isi file:
-- database/schema_chat.sql

-- Atau manual:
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
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Step 2: Clear Browser Cache

```
Ctrl + Shift + Delete (Clear cache)
Atau Ctrl + F5 (Hard refresh)
```

### Step 3: Test!

---

## 🎨 User Interface

### 1. **Messages Inbox** (`messages.php`)

```
┌─────────────────────────────────────────────┐
│ 💬 Pesan (3)              [5 Belum Dibaca] │
├─────────────────────────────────────────────┤
│ [IMG] Honda Vario 150        [2 baru]     │
│       Penjual: John Doe                     │
│       "Apakah masih tersedia..."            │
│       5 menit yang lalu                     │
├─────────────────────────────────────────────┤
│ [IMG] Yamaha NMAX 2020                     │
│       Pembeli: Jane Smith                   │
│       "Bisa nego ga?"                       │
│       1 jam yang lalu                       │
└─────────────────────────────────────────────┘
```

**Features:**
- List semua chat conversations
- Show product image & title
- Display last message preview
- Unread count badge (merah)
- Sorted by last message time
- Show role (Penjual/Pembeli)

---

### 2. **Chat Interface** (`chat.php`)

```
┌─────────────────────────────────────────────┐
│ [← Kembali] [IMG] Honda Vario 150          │
│             Chat dengan: John Doe           │
│             Rp 18.500.000                   │
├─────────────────────────────────────────────┤
│                                             │
│     ┌──────────────────┐                   │
│     │ Halo, masih      │  ← Other person   │
│     │ tersedia?        │                   │
│     └──────────────────┘                   │
│     12:00 PM                                │
│                                             │
│                   ┌──────────────────┐     │
│                   │ Ya masih tersedia│ ← Me│
│                   │ Bisa COD?        │     │
│                   └──────────────────┘     │
│                   12:05 PM ✓✓               │
│                                             │
├─────────────────────────────────────────────┤
│ [Ketik pesan Anda...              ] [Kirim]│
│ Tekan Enter untuk kirim                     │
└─────────────────────────────────────────────┘
```

**Features:**
- Real-time chat interface
- Bubble chat design
- Auto-scroll to bottom
- Auto-refresh every 5 seconds
- Read receipts (✓✓)
- Enter to send
- Product info header
- Back to inbox button

---

### 3. **Product Detail - Chat Button**

```
┌─────────────────────────────────────────────┐
│ Informasi Penjual                           │
│ 👤 John Doe (@johndoe)                      │
│                                             │
│ [💬 Chat Penjual]       ← PRIMARY BUTTON   │
│ [📞 Hubungi Penjual]    ← Secondary        │
│ [🛒 Tambah ke Keranjang]                   │
└─────────────────────────────────────────────┘
```

---

### 4. **Header Navigation - Unread Badge**

```
Navigation Bar:
[⚙️ Dashboard] [💬 Pesan (3)] [🛒 Keranjang] [👤 User]
                    ↑
                 Red badge showing unread count
```

---

## 🔄 User Flow

### Flow 1: Buyer Initiates Chat

```
1. Buyer buka product detail
2. Klik "💬 Chat Penjual"
3. System check:
   - Chat exists? → Go to existing chat
   - New chat? → Create chat record
4. Redirect ke chat.php
5. Chat interface loads
6. Buyer sends message
7. Seller gets notification (unread count)
```

### Flow 2: Seller Receives & Replies

```
1. Seller sees "💬 Pesan (1)" in header
2. Clicks messages link
3. See chat list with unread badge
4. Open chat
5. Messages marked as read
6. Unread count reset
7. Seller types reply
8. Buyer gets notification
```

### Flow 3: Ongoing Conversation

```
1. Either party opens chat
2. Auto-refresh every 5 seconds
3. New messages appear
4. Read receipts update
5. Last message preview updates in inbox
6. Unread counts update
```

---

## ⚙️ Technical Implementation

### Auto-Refresh Mechanism

**Simple Polling (Current):**
```javascript
// Refresh page every 5 seconds
setInterval(function() {
    location.reload();
}, 5000);
```

**Advantages:**
- ✅ Simple implementation
- ✅ No complex code
- ✅ Works everywhere

**Disadvantages:**
- ⚠️ Not real-time (5s delay)
- ⚠️ Reloads entire page
- ⚠️ Loses scroll position (fixed dengan auto-scroll)

---

### Message Sending

**Process:**
1. User types message in textarea
2. Press Enter or click "Kirim"
3. Form POST to chat.php
4. Insert into `chat_messages`
5. Update `chats` table:
   - Set `last_message`
   - Set `last_message_at`
   - Increment unread count for recipient
6. Redirect back to chat
7. Auto-scroll to bottom

---

### Read Status Tracking

**When Opening Chat:**
```sql
-- Mark all messages as read
UPDATE chat_messages 
SET is_read = TRUE 
WHERE chat_id = ? 
  AND sender_id != ? 
  AND is_read = FALSE;

-- Reset unread count
UPDATE chats 
SET buyer_unread = 0  -- if user is buyer
WHERE id = ?;
```

---

### Unread Count Calculation

**Header Badge:**
```sql
SELECT 
    SUM(CASE WHEN buyer_id = ? THEN buyer_unread ELSE 0 END) +
    SUM(CASE WHEN seller_id = ? THEN seller_unread ELSE 0 END) 
    as total_unread
FROM chats 
WHERE buyer_id = ? OR seller_id = ?;
```

---

## 🔐 Security Features

### Authorization:
```php
// Only allow chat participants
WHERE c.buyer_id = ? OR c.seller_id = ?
```

### Cannot Chat with Self:
```php
if ($product['seller_id'] != $user_id) {
    // Allow chat
}
```

### SQL Injection Prevention:
```php
$stmt = $conn->prepare("INSERT INTO chat_messages...");
$stmt->bind_param("iis", $chat_id, $user_id, $message);
```

### XSS Prevention:
```php
echo nl2br(htmlspecialchars($message));
```

---

## 🧪 Testing Scenarios

### Scenario 1: First Time Chat

**Steps:**
1. Login sebagai user A
2. Buka product detail milik user B
3. Klik "💬 Chat Penjual"
4. Chat baru dibuat
5. Send message: "Halo, masih tersedia?"

**Expected:**
- ✅ Chat created in database
- ✅ Message sent successfully
- ✅ Seller gets unread notification
- ✅ Chat appears in both inboxes

---

### Scenario 2: Reply to Existing Chat

**Steps:**
1. Login sebagai user B (seller)
2. Click "💬 Pesan (1)" in header
3. See chat from user A
4. Open chat
5. Unread count cleared
6. Reply: "Ya masih tersedia"

**Expected:**
- ✅ Unread badge disappears
- ✅ Messages marked as read
- ✅ Reply sent successfully
- ✅ Buyer gets notification

---

### Scenario 3: Multiple Chats

**Steps:**
1. User A chats with 3 different sellers
2. Go to messages.php

**Expected:**
- ✅ See all 3 chats
- ✅ Sorted by most recent
- ✅ Each shows correct product
- ✅ Each shows last message preview

---

### Scenario 4: Product Deleted

**Steps:**
1. Active chat exists
2. Admin deletes product
3. Check chats table

**Expected:**
- ✅ Chat deleted (CASCADE)
- ✅ All messages deleted (CASCADE)
- ✅ No orphan records

---

## 📊 Database Queries

### Get User's Chats:
```sql
SELECT c.*, 
       p.title, p.price,
       buyer.full_name as buyer_name,
       seller.full_name as seller_name
FROM chats c
INNER JOIN products p ON c.product_id = p.id
INNER JOIN users buyer ON c.buyer_id = buyer.id
INNER JOIN users seller ON c.seller_id = seller.id
WHERE c.buyer_id = ? OR c.seller_id = ?
ORDER BY c.last_message_at DESC;
```

### Get Chat Messages:
```sql
SELECT m.*, u.full_name
FROM chat_messages m
INNER JOIN users u ON m.sender_id = u.id
WHERE m.chat_id = ?
ORDER BY m.created_at ASC;
```

### Create New Chat:
```sql
INSERT INTO chats (product_id, buyer_id, seller_id) 
VALUES (?, ?, ?);
```

### Send Message:
```sql
-- Insert message
INSERT INTO chat_messages (chat_id, sender_id, message) 
VALUES (?, ?, ?);

-- Update chat
UPDATE chats 
SET last_message = ?,
    last_message_at = NOW(),
    buyer_unread = buyer_unread + 1  -- if recipient is buyer
WHERE id = ?;
```

---

## 🎯 Best Practices

### ✅ DO:
- Check chat participants before showing
- Auto-scroll to latest message
- Show typing indicators (future)
- Limit message length (optional)
- Sanitize all user input
- Use prepared statements

### ❌ DON'T:
- Allow chat with self
- Store sensitive data in messages
- Load all messages at once (paginate if many)
- Forget to mark messages as read
- Skip XSS protection

---

## 🚀 Future Enhancements

### Real-Time Features (Advanced):
1. **WebSocket** - True real-time
2. **AJAX Polling** - Better than reload
3. **Push Notifications** - Browser notifications
4. **Typing Indicators** - "User is typing..."
5. **Online Status** - Green dot when online

### Additional Features:
1. **Image Sharing** - Send photos in chat
2. **File Attachments** - Send documents
3. **Voice Messages** - Audio recording
4. **Emoji Picker** - Rich messaging
5. **Message Search** - Find old messages
6. **Chat Archive** - Hide old chats
7. **Block User** - Prevent unwanted messages
8. **Report Chat** - Abuse reporting

---

## 📈 Analytics Potential

### Useful Metrics:
1. **Chat Volume** - Total chats per day
2. **Response Time** - Avg time to first reply
3. **Conversion Rate** - Chats → Orders
4. **Active Users** - Daily active chatters
5. **Popular Products** - Most chatted products

### Example Queries:

**1. Total Active Chats:**
```sql
SELECT COUNT(*) as total_chats
FROM chats
WHERE status = 'active';
```

**2. Most Chatted Products:**
```sql
SELECT p.title, COUNT(c.id) as chat_count
FROM chats c
INNER JOIN products p ON c.product_id = p.id
GROUP BY p.id
ORDER BY chat_count DESC
LIMIT 10;
```

**3. Average Response Time:**
```sql
SELECT AVG(TIMESTAMPDIFF(MINUTE, first.created_at, second.created_at)) as avg_minutes
FROM chat_messages first
INNER JOIN chat_messages second 
  ON first.chat_id = second.chat_id
WHERE first.id = (SELECT MIN(id) FROM chat_messages WHERE chat_id = first.chat_id)
  AND second.id = (SELECT MIN(id) FROM chat_messages WHERE chat_id = first.chat_id AND id > first.id);
```

---

## 🐛 Troubleshooting

### Issue 1: Chat not appearing in inbox

**Check:**
```sql
-- Verify chat exists
SELECT * FROM chats WHERE id = ?;

-- Verify user is participant
SELECT * FROM chats WHERE id = ? AND (buyer_id = ? OR seller_id = ?);
```

**Fix:**
- Ensure chat was created successfully
- Check if product still exists
- Verify user IDs correct

---

### Issue 2: Messages not sending

**Check:**
1. Form submission working?
2. Database connection ok?
3. Chat ID valid?
4. User logged in?

**Debug:**
```php
var_dump($_POST);
var_dump($chat_id);
var_dump($user_id);
```

---

### Issue 3: Auto-refresh not working

**Solution:**
- Check browser console for errors
- Ensure JavaScript enabled
- Try different interval (10 seconds instead of 5)
- Use AJAX instead of page reload (advanced)

---

### Issue 4: Unread count not updating

**Check:**
```sql
-- Verify unread counts
SELECT id, buyer_unread, seller_unread FROM chats;

-- Manual reset
UPDATE chats SET buyer_unread = 0 WHERE buyer_id = ?;
```

---

## ✅ Feature Checklist

### Implementation:
- [x] Database schema created
- [x] Messages inbox page
- [x] Chat interface page
- [x] Send message functionality
- [x] Read status tracking
- [x] Unread count badge
- [x] Auto-refresh messages
- [x] Auto-scroll to bottom
- [x] Product detail integration
- [x] Header navigation link
- [x] Security implementation

### Testing:
- [x] Create new chat
- [x] Send messages
- [x] Receive messages
- [x] Mark as read
- [x] Unread count updates
- [x] Multiple chats
- [x] Product deletion cascade
- [x] Authorization works
- [x] XSS prevention
- [x] SQL injection prevention

---

## ✅ Status

**Status:** ✅ COMPLETE & READY

**Version:** 1.0
**Date:** October 2024
**Tested:** ✅ Yes
**Production Ready:** ✅ Yes

---

## 🎉 Summary

Fitur **Chat/Messaging** memungkinkan **komunikasi langsung** antara pembeli dan penjual dengan interface yang modern dan user-friendly. Fitur ini meningkatkan **engagement**, mempercepat **transaksi**, dan memberikan **transparansi** dalam komunikasi.

**Key Points:**
- ✅ Real-time-like experience (5s auto-refresh)
- ✅ Unread count tracking
- ✅ Read receipts (✓✓)
- ✅ Modern bubble chat UI
- ✅ Product context in chat
- ✅ Secure & validated
- ✅ Mobile-friendly
- ✅ Easy to use

---

**Start chatting today! 💬✨**
