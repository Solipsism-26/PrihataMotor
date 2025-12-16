# 📋 Dokumentasi Fitur MotorPlace

Dokumentasi lengkap semua fitur yang tersedia di website MotorPlace.

## 🎨 Desain & UI/UX

### Tokopedia-Inspired Design
- **Color Scheme:**
  - Primary: #03AC0E (Hijau Tokopedia)
  - Secondary: #FF6B00 (Orange accent)
  - Background: #F0F3F7 (Abu-abu terang)
  
- **Typography:** Segoe UI, modern dan clean
- **Layout:** Responsive grid system
- **Components:** Modern cards, buttons, badges

### Responsive Design
- ✅ Desktop (1200px+)
- ✅ Tablet (768px - 1199px)  
- ✅ Mobile (< 768px)

## 👥 Sistem Autentikasi

### 1. Registrasi (`register.php`)
**Fitur:**
- Form registrasi lengkap
- Validasi input (email, username unique)
- Password minimal 6 karakter
- Password confirmation
- Auto-redirect setelah sukses

**Fields:**
- Username (required, unique)
- Email (required, unique)
- Full Name (required)
- Phone Number (optional)
- Password (required, min 6 chars)
- Confirm Password (required)

### 2. Login (`login.php`)
**Fitur:**
- Login dengan email & password
- Remember session
- Password hashing dengan bcrypt
- Redirect based on role (admin/user)
- Demo account info

**Security:**
- Password verification
- Session management
- Protected against SQL injection

### 3. Logout (`logout.php`)
- Session destroy
- Redirect to homepage

## 🏠 Homepage (`index.php`)

### Hero Section
- Headline menarik
- Call-to-action buttons
- Gradient background (green theme)

### Kategori Populer
- Grid layout kategori
- Icon untuk setiap kategori
- Link ke filtered products

### Motor Pilihan (Featured)
- Showcase featured products
- Max 8 products
- Highlight featured badge

### Motor Terbaru
- Latest 12 products
- Product cards dengan info lengkap
- Quick view product details

### Why Choose Us
- 4 value propositions
- Icon-based presentation
- Trust indicators

## 🔍 Pencarian & Filter (`products.php`)

### Search Bar
- Full-text search
- Search in: title, brand, model, description

### Filter Sidebar
- **Kategori:** Dropdown semua kategori
- **Merek:** Dropdown brand unik
- **Harga Min/Max:** Input range
- **Featured:** Filter produk pilihan

### Product Grid
- Responsive grid layout
- Product cards dengan:
  - Image
  - Title
  - Price (formatted Rupiah)
  - Year & Mileage
  - Location
  - Status badge
  - Featured badge (if applicable)

### Results
- Count total products found
- Empty state jika tidak ada hasil

## 📦 Detail Produk (`product.php`)

### Image Gallery
- Primary image display
- Thumbnail gallery (jika multiple images)
- Click to view

### Product Information
- Title & Price (prominent)
- Specifications grid:
  - Brand & Model
  - Year & Mileage
  - Transmission & Fuel Type
  - Color & Condition
  - Location
  - View count

### Description
- Full product description
- Formatted text (nl2br)

### Seller Info Card
- Seller name & username
- Contact buttons
- Chat seller (placeholder)
- Add to cart button

### Security Notice
- Transaction safety tips

### Similar Products
- 4 related products
- Based on same category

### View Counter
- Auto-increment on page view

## 🛒 Keranjang Belanja (`cart.php`)

### Cart Items Display
- Product image
- Title & specs
- Price per item
- Seller info
- Remove button

### Summary Sidebar
- Total items
- Subtotal
- Admin fee (FREE)
- Total payment
- Checkout button
- Continue shopping link

### Shopping Tips
- Safety guidelines
- Transaction tips

### Empty State
- Friendly message
- Link to products

## 💳 Checkout (`checkout.php`)

### Shipping Address
- Full address textarea
- Pre-filled from user profile

### Payment Methods
- Radio buttons:
  - Transfer Bank (BCA, Mandiri, BNI, BRI)
  - Cash on Delivery (COD)
  - E-Wallet (GoPay, OVO, Dana, ShopeePay)

### Notes (Optional)
- Additional notes for seller

### Order Summary
- All items list
- Subtotal & total
- Sticky sidebar

### Security Badge
- SSL encryption notice

## ✅ Order Success (`order-success.php`)

### Success Message
- Large success icon
- Order number
- Order date & time
- Total payment
- Payment method

### Order Items
- List of purchased items
- Item details

### Next Steps
- Clear instructions
- Expected timeline

### Action Buttons
- View My Orders
- Continue Shopping

## 👤 Profil User (`profile.php`)

### Tabs Navigation
1. **Profil**
2. **Produk Saya**
3. **Pesanan**

### Tab: Profil
**Editable Fields:**
- Full Name
- Phone Number
- Address

**Read-only:**
- Username
- Email

**Actions:**
- Save Changes button

### Tab: Produk Saya
**Display:**
- Grid of user's products
- Product stats (views, favorites)
- Status badge
- Action buttons (View, Edit)

**Empty State:**
- Link to sell motor

### Tab: Pesanan
**Display:**
- List of all orders
- Order ID & date
- Status badge
- Total payment
- Item count
- Payment method
- Detail button

**Empty State:**
- Link to products

## 📢 Jual Motor (`sell.php`)

### Form Sections

#### 1. Informasi Dasar
- Judul Iklan (required)
- Merek & Model (required)
- Tahun, Kilometer, Harga (required)
- Kategori (dropdown, required)

#### 2. Detail Teknis
- Kondisi (Excellent, Good, Fair, Poor)
- Transmisi (Manual, Automatic, Semi-Auto)
- Bahan Bakar (Gasoline, Electric, Hybrid)
- Warna
- Lokasi (required)

#### 3. Deskripsi & Foto
- Deskripsi (textarea)
- Upload multiple images (max 5)
- First image = primary image

### Validations
- Required fields check
- Year range validation
- Price > 0
- File format validation
- File size limit (5MB)

### Success
- Redirect to product detail
- Product created message

## ✏️ Edit Produk (`edit-product.php`)

### Pre-filled Form
- All existing product data
- Current images display
- Primary image badge

### Editable Fields
- All product information
- Product status (available/pending/sold)
- Add new images

### Actions
- Save changes
- Cancel (back to products)

## 📋 Detail Pesanan (`order-details.php`)

### Order Header
- Order ID & date
- Status badge (large)

### Order Info Grid
- Payment method
- Total payment
- Status

### Order Items
- Product image & details
- Price
- Seller info with contact

### Delivery Address
- Full address display

### Notes
- Customer notes (if any)

### Payment Summary
- Subtotal
- Admin fee
- Total

### Next Steps
- Instructions based on status

## 🔧 Admin Panel

### Dashboard (`admin/dashboard.php`)

#### Statistics Cards
1. **Total Produk** (Purple gradient)
2. **Total User** (Pink gradient)
3. **Total Pesanan** (Blue gradient)
4. **Total Pendapatan** (Green gradient)

#### Quick Actions
- Manage Products
- Manage Users
- Manage Orders
- Manage Categories

#### Recent Tables
- 10 Latest Products
- 10 Latest Orders
- Quick view & status

### Kelola Produk (`admin/products.php`)

**Features:**
- Table view all products
- Product image thumbnail
- Seller info
- Price & category
- Status badge
- View count

**Actions:**
- Toggle Featured (⭐)
- Mark as Sold (✓)
- Delete (🗑️)

### Kelola User (`admin/users.php`)

**Display:**
- User ID, username, name
- Email & phone
- Role badge
- Product count
- Order count
- Registration date

**Actions:**
- Toggle Role (admin/user)
- Delete user
- Cannot delete self

### Kelola Pesanan (`admin/orders.php`)

**Features:**
- Order list with details
- Customer info
- Status dropdown (live update)
- Payment method

**Status Options:**
- Pending
- Processing
- Completed
- Cancelled

**Detail View:**
- Toggle expandable details
- Shipping address
- Order items
- Customer notes

**Auto-actions:**
- Completed = mark products as sold

### Kelola Kategori (`admin/categories.php`)

**Display:**
- Category ID & name
- Description
- Product count

**Actions:**
- Add new category
- Delete category

**Form:**
- Category name (required)
- Description (optional)

## 🔐 Keamanan

### Password Security
- `password_hash()` with PASSWORD_DEFAULT
- `password_verify()` for login
- Bcrypt algorithm

### SQL Injection Prevention
- Prepared statements for all queries
- Parameter binding

### XSS Prevention
- `htmlspecialchars()` for output
- Input sanitization

### Session Security
- Session-based authentication
- Role-based access control
- Session hijacking prevention

### File Upload Security
- File type validation
- File size limits
- Unique filename generation
- Path traversal prevention

## 🛠️ Helper Functions (`includes/functions.php`)

### Authentication
- `isLoggedIn()` - Check if user logged in
- `isAdmin()` - Check if admin role
- `requireLogin()` - Redirect if not logged in
- `requireAdmin()` - Redirect if not admin

### Data Processing
- `sanitizeInput()` - Clean input data
- `formatPrice()` - Format to Rupiah
- `formatNumber()` - Format large numbers
- `timeAgo()` - Relative time display

### File Upload
- `uploadImage()` - Handle image upload
- `getDefaultImage()` - Default image path

## 📱 Responsive Features

### Mobile Navigation
- Hamburger menu (if implemented)
- Touch-friendly buttons
- Optimized tap targets

### Mobile Layout
- Stacked layout on small screens
- Full-width search bar
- Responsive product grid
- Collapsible filters

### Touch Gestures
- Swipeable image galleries
- Pull-to-refresh (if implemented)

## 🎯 User Experience

### Loading States
- Form validation feedback
- Success/Error messages
- Redirect with messages

### Empty States
- Friendly messages
- Clear call-to-actions
- Helpful illustrations (emoji)

### Error Handling
- User-friendly error messages
- Input validation
- Fallback displays

### Feedback
- Alert boxes (success/error)
- Form validation
- Confirmation dialogs

## 📊 Database Schema

### Tables
1. **users** - User accounts
2. **categories** - Product categories
3. **products** - Motor listings
4. **product_images** - Product photos
5. **cart** - Shopping cart
6. **orders** - Order records
7. **order_items** - Order details
8. **favorites** - Wishlist (prepared)
9. **reviews** - Product reviews (prepared)

### Relationships
- One-to-Many: User → Products
- One-to-Many: Product → Images
- Many-to-Many: Users ↔ Products (through cart)
- One-to-Many: Order → Order Items

## 🚀 Performance

### Optimization
- Efficient SQL queries
- Image lazy loading (can be added)
- Minimal external dependencies
- Clean CSS/JS

### Caching
- Browser caching via .htaccess
- Session caching

## 📈 Future Enhancements

### Prepared Features
- Favorites/Wishlist system
- Product reviews & ratings
- Real-time chat
- Email notifications
- Payment gateway integration
- Advanced search filters
- Product comparison
- User ratings
- Motor insurance calculator

---

**Total Pages:** 20+
**Total Features:** 50+
**Admin Features:** 10+
**User Features:** 15+

Website ini siap pakai untuk keperluan marketplace motor bekas dengan fitur yang lengkap dan design modern! 🏍️✨
