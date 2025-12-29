<?php
session_start();
require_once 'config/settings.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: profile.php?tab=orders');
    exit();
}

$order_id = intval($_GET['id']);
$conn = getDBConnection();

// Get order details with user information
$sql = "SELECT o.*, u.full_name, u.email, u.phone, u.address,
           '' AS city, '' AS province, '' AS postal_code,
               u2.full_name as seller_name, u2.phone as seller_phone, u2.email as seller_email
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        LEFT JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN products p ON oi.product_id = p.id
        LEFT JOIN users u2 ON p.seller_id = u2.id
        WHERE o.id = ? AND (o.user_id = ? OR p.seller_id = ?)
        GROUP BY o.id";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $order_id, $_SESSION['user_id'], $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: profile.php?tab=orders');
    exit();
}

$order = $result->fetch_assoc();
$invoice_number = INVOICE_PREFIX . str_pad($order_id, 6, '0', STR_PAD_LEFT);

// Get order items with product details
$items_sql = "SELECT oi.*, p.title, p.brand, p.model, p.year, p.price, p.condition_status as product_condition,
              (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
              FROM order_items oi
              LEFT JOIN products p ON oi.product_id = p.id
              WHERE oi.order_id = ?";
$stmt_items = $conn->prepare($items_sql);
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items_result = $stmt_items->get_result();
$items = [];
$subtotal = 0;

while ($item = $items_result->fetch_assoc()) {
    $items[] = $item;
    $subtotal += $item['price'];
}

// Calculate tax and total
$tax_rate = INVOICE_TAX_RATE;
$tax = $subtotal * $tax_rate;
$total = $subtotal + $tax;

// Format dates
$order_date = date('d M Y', strtotime($order['created_at']));
$due_date = date('d M Y', strtotime($order['created_at'] . ' + 3 days'));

// Get payment status
$status_class = '';
switch (strtolower($order['status'])) {
    case 'completed':
        $status_class = 'status-completed';
        break;
    case 'pending':
        $status_class = 'status-pending';
        break;
    case 'processing':
        $status_class = 'status-processing';
        break;
    case 'cancelled':
        $status_class = 'status-cancelled';
        break;
    default:
        $status_class = 'status-other';
}

// Get bank accounts
$bank_accounts = BANK_ACCOUNTS;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $invoice_number; ?> - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --border-color: #e5e7eb;
            --bg-light: #f9fafb;
            --white: #ffffff;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --radius-sm: 0.25rem;
            --radius: 0.375rem;
            --radius-lg: 0.5rem;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: var(--text-primary);
            background-color: var(--bg-light);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            margin: 0;
            padding: 0;
        }
        
        /* Print Styles */
        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }
            
            body {
                background: #fff;
                padding: 0;
                font-size: 12px;
            }
            
            .no-print {
                display: none !important;
            }
            
            .container {
                max-width: 100% !important;
                padding: 0 !important;
                box-shadow: none !important;
            }
            
            .page-break {
                page-break-before: always;
            }
        }
        
        /* Layout */
        .container {
            max-width: 1024px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        
        @media (min-width: 768px) {
            .container {
                padding: 3rem 2rem;
            }
        }
        
        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border-color);
            gap: 20px;
        }
        
        .logo-section {
            max-width: 250px;
        }
        
        .logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo img {
            height: 40px;
            width: auto;
        }
        
        .company-info {
            margin-top: 10px;
            font-size: 13px;
            color: var(--gray);
            line-height: 1.6;
        }
        
        .invoice-header {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            text-align: right;
            gap: 6px;
            padding-top: 6px;
            min-width: 220px;
        }
        
        .invoice-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }
        
        .invoice-number {
            font-size: 13px;
            color: var(--text-secondary);
            margin: 0;
            letter-spacing: 0.06em;
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            min-width: 110px;
            text-align: center;
        }
        
        .status-completed { background: #d1fae5; color: #065f46; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-processing { background: #dbeafe; color: #1e40af; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        
        /* Invoice Info */
        .invoice-info {
            max-width: 980px;
            margin: 18px auto 34px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            background: var(--white);
            border: 1px solid var(--border-color);
            padding: 18px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }
        
        .info-box {
            background: transparent;
            border-radius: 6px;
            padding: 6px 8px;
            border: none;
        }
        
        .info-box h3 {
            font-size: 15px;
            color: var(--text-primary);
            margin-bottom: 12px;
            padding-bottom: 6px;
            border-bottom: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-box h3 svg {
            width: 18px;
            height: 18px;
        }
        
        .info-content {
            line-height: 1.8;
        }
        
        .info-label {
            color: var(--gray);
            font-size: 13px;
            display: block;
        }
        
        .info-value {
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 10px;
        }
        
        /* Items Table */
        .table-responsive {
            overflow-x: auto;
            margin-bottom: 30px;
        }
        
        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 1.5rem 0;
            background-color: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        
        .table th, .table td {
            padding: 1rem 1.25rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }
        
        .table th {
            background-color: var(--bg-light);
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            white-space: nowrap;
        }
        
        .table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .table tbody tr:hover {
            background-color: var(--bg-light);
        }
        
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: var(--bg-light);
        }
        
        .table-bordered {
            border: 1px solid var(--border-color);
        }
        
        .table-bordered th,
        .table-bordered td {
            border: 1px solid var(--border-color);
        }
        
        /* Totals */
        .totals-wrapper {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 40px;
        }
        
        .totals {
            width: 100%;
            max-width: 320px;
        }
        
        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid var(--light-gray);
        }
        
        .totals-row:last-child {
            border-bottom: none;
        }
        
        .totals-label {
            color: var(--gray);
        }
        
        .totals-value {
            font-weight: 500;
        }
        
        .totals-row.grand-total {
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid var(--dark);
            font-size: 16px;
            font-weight: 600;
        }
        
        .totals-row.grand-total .totals-value {
            color: var(--primary-color);
            font-size: 18px;
        }
        
        /* Payment Info */
        .card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid var(--border-color);
        }
        
        .card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .card-footer {
            padding: 1.25rem 1.5rem;
            border-top: 1px solid var(--border-color);
            background-color: var(--bg-light);
            border-bottom-left-radius: var(--radius);
            border-bottom-right-radius: var(--radius);
        }
        
        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 1rem;
            font-weight: 500;
            text-align: center;
            text-decoration: none;
            white-space: nowrap;
            border-radius: var(--radius);
            transition: all 0.2s ease-in-out;
            cursor: pointer;
            border: 1px solid transparent;
            font-size: 0.875rem;
            line-height: 1.25rem;
            gap: 0.5rem;
        }
        
        .btn i {
            font-size: 1em;
            line-height: 1;
        }
        
        .btn-sm {
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
            line-height: 1rem;
        }
        
        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            line-height: 1.5rem;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }
        
        .btn-outline {
            background-color: transparent;
            border-color: var(--border-color);
            color: var(--text-primary);
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
        }
        
        .btn-outline:hover {
            background: #f0f7ff;
            transform: translateY(-2px);
        }
        
        .btn-print {
            background: #1e293b;
            color: white;
        }
        
        .btn-print:hover {
            background: #0f172a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .btn svg {
            width: 16px;
            height: 16px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .header {
                flex-direction: column;
                gap: 20px;
            }
            
            .invoice-header {
                align-items: flex-start;
                text-align: left;
            }
            
            .invoice-info {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="action-buttons no-print">
            <a href="profile.php?tab=orders" class="btn btn-outline">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Kembali ke Pesanan
            </a>
            <button onclick="window.print()" class="btn btn-print">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8"></rect>
                </svg>
                Cetak Invoice
            </button>
            <a href="download-invoice.php?id=<?php echo $order_id; ?>" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                Download PDF
            </a>
        </div>
        
        <header class="header">
            <div class="logo-section">
                <div class="logo">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="7.5" cy="15.5" r="5.5"></circle>
                        <path d="M21 2a9 9 0 0 0-9 9"></path>
                        <path d="M17.5 15.5a5 5 0 0 1 5 5v1a2 2 0 0 1-2 2h-7a2 2 0 0 1-2-2v-1a5 5 0 0 1 5-5z"></path>
                    </svg>
                    <?php echo SITE_NAME; ?>
                </div>
                <div class="company-info">
                    <?php echo nl2br(htmlspecialchars(CONTACT_ADDRESS)); ?><br>
                    Telp: <?php echo CONTACT_PHONE; ?><br>
                    Email: <?php echo CONTACT_EMAIL; ?>
                </div>
            </div>
            
            <div class="invoice-header">
                <h1 class="invoice-title">INVOICE</h1>
                    <span class="invoice-number"><?php echo $invoice_number; ?></span>
            </div>
        </header>
        
        <div class="invoice-info">
            <div class="info-box">
                <h3>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    Informasi Pelanggan
                </h3>
                <div class="info-content">
                    <div class="info-value"><?php echo htmlspecialchars($order['full_name']); ?></div>
                    <div class="info-label">Nama</div>
                    
                    <div class="info-value"><?php echo htmlspecialchars($order['email']); ?></div>
                    <div class="info-label">Email</div>
                    
                    <div class="info-value"><?php echo htmlspecialchars($order['phone']); ?></div>
                    <div class="info-label">Telepon</div>
                    
                    <div class="info-value">
                        <?php 
                        $address_parts = [
                            $order['address'],
                            $order['city'] ?? '',
                            $order['province'] ?? '',
                            $order['postal_code'] ?? ''
                        ];
                        echo nl2br(htmlspecialchars(implode("\n", array_filter($address_parts))));
                        ?>
                    </div>
                    <div class="info-label">Alamat</div>
                </div>
            </div>
            
            <div class="info-box">
                <h3>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    Detail Invoice
                </h3>
                <div class="info-content">
                    <div class="info-value">#<?php echo $order_id; ?></div>
                    <div class="info-label">Nomor Pesanan</div>
                    
                    <div class="info-value"><?php echo date('d M Y', strtotime($order['created_at'])); ?></div>
                    <div class="info-label">Tanggal Pemesanan</div>
                    
                    <div class="info-value"><?php echo $due_date; ?></div>
                    <div class="info-label">Jatuh Tempo</div>
                    
                    <div class="info-value"><?php echo ucfirst($order['payment_method']); ?></div>
                    <div class="info-label">Metode Pembayaran</div>
                </div>
            </div>
            
            <?php if (!empty($order['seller_name'])): ?>
            <div class="info-box">
                <h3>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    Informasi Penjual
                </h3>
                <div class="info-content">
                    <div class="info-value"><?php echo htmlspecialchars($order['seller_name']); ?></div>
                    <div class="info-label">Nama Penjual</div>
                    
                    <div class="info-value"><?php echo htmlspecialchars($order['seller_email']); ?></div>
                    <div class="info-label">Email</div>
                    
                    <div class="info-value"><?php echo htmlspecialchars($order['seller_phone']); ?></div>
                    <div class="info-label">Telepon</div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Order Items -->
        <div class="table-responsive">
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 50%;">Produk</th>
                        <th class="text-right">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): 
                        $image_path = !empty($item['image']) ? BASE_URL . '/' . $item['image'] : BASE_URL . '/assets/images/no-image.jpg';
                    ?>
                    <tr>
                        <td>
                            <div class="item-details">
                                <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="item-image">
                                <div>
                                    <div class="item-title"><?php echo htmlspecialchars($item['title']); ?></div>
                                    <div class="item-meta">
                                        <?php echo $item['brand'] . ' ' . $item['model']; ?> • 
                                        Tahun <?php echo $item['year']; ?> • 
                                        Kondisi: <?php echo ucfirst($item['product_condition']); ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-right" style="vertical-align: middle;">
                            <div class="info-value"><?php echo formatPrice($item['price']); ?></div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Order Summary -->
        <div class="totals-wrapper">
            <div class="totals">
                <div class="totals-row">
                    <span class="totals-label">Subtotal</span>
                    <span class="totals-value"><?php echo formatPrice($subtotal); ?></span>
                </div>
                <div class="totals-row">
                    <span class="totals-label">PPN (<?php echo ($tax_rate * 100); ?>%)</span>
                    <span class="totals-value"><?php echo formatPrice($tax); ?></span>
                </div>
                <div class="totals-row grand-total">
                    <span>Total Pembayaran</span>
                    <span class="totals-value"><?php echo formatPrice($total); ?></span>
                </div>
            </div>
        </div>

        <?php if ($order['status'] === 'pending' || $order['status'] === 'processing'): ?>
        <!-- Payment Information -->
        <div class="payment-info">
            <h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                    <line x1="1" y1="10" x2="23" y2="10"></line>
                </svg>
                Informasi Pembayaran
            </h3>
            <p>Silakan lakukan pembayaran ke salah satu rekening berikut:</p>
            
            <div class="bank-accounts">
                <?php foreach ($bank_accounts as $account): ?>
                <div class="bank-account">
                    <div class="bank-logo"><?php echo substr($account['bank'], 0, 1); ?></div>
                    <div class="bank-name"><?php echo $account['bank']; ?></div>
                    <div class="account-number"><?php echo $account['account_number']; ?></div>
                    <div class="account-details">
                        a/n <?php echo $account['account_name']; ?><br>
                        <?php echo $account['branch']; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div style="margin-top: 20px; padding: 15px; background: #fff3cd; border-radius: 6px; border-left: 4px solid #ffc107;">
                <strong>Penting:</strong> Setelah melakukan pembayaran, harap konfirmasi dengan mengirimkan bukti transfer melalui WhatsApp ke <?php echo CONTACT_PHONE; ?> atau email ke <?php echo CONTACT_EMAIL; ?> dengan menyertakan nomor pesanan (#<?php echo $order_id; ?>) dan nama lengkap Anda.
            </div>
        </div>
        <?php endif; ?>

        <!-- Terms & Conditions -->
        <div class="payment-info">
            <h3>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="9" y1="15" x2="15" y2="15"></line>
                </svg>
                Syarat dan Ketentuan
            </h3>
            <ol style="padding-left: 20px; margin: 10px 0; line-height: 1.8;">
                <li>Pembayaran harus dilakukan dalam waktu 1x24 jam setelah pemesanan.</li>
                <li>Barang akan dikirim setelah pembayaran dikonfirmasi oleh admin.</li>
                <li>Pengiriman menggunakan jasa ekspedisi yang telah ditentukan.</li>
                <li>Garansi sesuai dengan ketentuan yang berlaku untuk setiap produk.</li>
                <li>Invoice ini sah dan dapat digunakan sebagai bukti transaksi yang sah.</li>
            </ol>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <div class="company-address">
                <strong><?php echo BUSINESS_OWNER; ?></strong><br>
                <?php echo nl2br(htmlspecialchars(CONTACT_ADDRESS)); ?><br>
                NPWP: <?php echo BUSINESS_NPWP; ?>
            </div>
            
            <div class="social-links no-print">
                <a href="<?php echo SOCIAL_FACEBOOK; ?>" target="_blank" class="social-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                    </svg>
                </a>
                <a href="<?php echo SOCIAL_INSTAGRAM; ?>" target="_blank" class="social-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                </a>
                <a href="<?php echo SOCIAL_TWITTER; ?>" target="_blank" class="social-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                    </svg>
                </a>
            </div>
            
            <p>Terima kasih telah berbelanja di <?php echo SITE_NAME; ?>. Jika Anda memiliki pertanyaan tentang invoice ini, silakan hubungi kami.</p>
            <p>Email: <?php echo CONTACT_EMAIL; ?> | Telp: <?php echo CONTACT_PHONE; ?></p>
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
        </footer>
    </div>

    <script>
        // Auto-print if print parameter is set
        if (window.location.search.includes('print=1')) {
            window.print();
        }
        
        // Add page break for printing
        document.addEventListener('DOMContentLoaded', function() {
            // Add page break before footer if content is too long
            const containerHeight = document.querySelector('.container').offsetHeight;
            const windowHeight = window.innerHeight;
            
            if (containerHeight > windowHeight * 0.8) {
                const footer = document.querySelector('.footer');
                if (footer) {
                    footer.classList.add('page-break-before');
                }
            }
        });
    </script>
</body>
</html>
<?php
$stmt->close();
$stmt_items->close();
$conn->close();
?>
