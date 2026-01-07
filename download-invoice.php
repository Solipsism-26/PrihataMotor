<?php
session_start();
require_once 'config/settings.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check composer autoload (TCPDF dependency)
$vendorAutoload = __DIR__ . '/vendor/autoload.php';
if (!file_exists($vendorAutoload)) {
    http_response_code(500);
    echo '<h2>Dependencies belum terinstal</h2>';
    echo '<p>Library pihak ketiga (mis. TCPDF) belum ditemukan. Jalankan <code>composer install</code> di folder proyek untuk menginstal dependencies.</p>';
    echo '<p>Jika belum memiliki Composer di Windows, ikuti: <a href="https://getcomposer.org/download/">https://getcomposer.org/download/</a></p>';
    exit();
}

require_once $vendorAutoload;

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit();
}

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
$sql = "SELECT o.*, u.full_name, u.email, u.phone, u.address, u.city, u.province, u.postal_code,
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
$items_sql = "SELECT oi.*, p.title, p.brand, p.model, p.year, p.price, p.condition_status as product_condition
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

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(SITE_NAME);
$pdf->SetAuthor(SITE_NAME);
$pdf->SetTitle('Invoice ' . $invoice_number);
$pdf->SetSubject('Invoice ' . $invoice_number);
$pdf->SetKeywords('Invoice, ' . SITE_NAME . ', ' . $invoice_number);

// Set default header data
$pdf->SetHeaderData('', 0, 'INVOICE ' . $invoice_number, 'Tanggal: ' . $order_date . '\nJatuh Tempo: ' . $due_date);

// Set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// Set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// Set margins
$pdf->SetMargins(15, 30, 15);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(15);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 25);

// Set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 10);

// Company and customer information
$html = '<table cellspacing="0" cellpadding="5" border="0">
    <tr>
        <td width="50%">
            <strong>' . SITE_NAME . '</strong><br>
            ' . nl2br(htmlspecialchars(CONTACT_ADDRESS)) . '<br>
            Telp: ' . CONTACT_PHONE . '<br>
            Email: ' . CONTACT_EMAIL . '
        </td>
        <td width="50%" style="text-align: right;">
            <strong>Kepada:</strong><br>
            ' . htmlspecialchars($order['full_name']) . '<br>
            ' . nl2br(htmlspecialchars($order['address'])) . '<br>
            ' . htmlspecialchars($order['city']) . ', ' . htmlspecialchars($order['province']) . ' ' . htmlspecialchars($order['postal_code']) . '<br>
            Telp: ' . htmlspecialchars($order['phone']) . '
        </td>
    </tr>
</table>

<br><br>

';

// Order items table
$html .= '<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr style="background-color:#f5f5f5; text-align:center; font-weight:bold;">
            <th width="60%">Produk</th>
            <th width="20%">Harga</th>
            <th width="20%">Subtotal</th>
        </tr>
    </thead>
    <tbody>';

foreach ($items as $item) {
    $html .= '<tr>
        <td>
            <strong>' . htmlspecialchars($item['title']) . '</strong><br>
            <small>' . htmlspecialchars($item['brand'] . ' ' . $item['model'] . ' - ' . $item['year']) . '</small>
        </td>
        <td style="text-align:right;">' . formatPrice($item['price']) . '</td>
        <td style="text-align:right;">' . formatPrice($item['price']) . '</td>
    </tr>';
}

// Order totals
$html .= '<tr>
    <td colspan="2" style="text-align:right; border-left:0; border-right:0;">
        <strong>Subtotal</strong>
    </td>
    <td style="text-align:right;">' . formatPrice($subtotal) . '</td>
</tr>
<tr>
    <td colspan="2" style="text-align:right; border-left:0; border-right:0;">
        <strong>PPN (' . ($tax_rate * 100) . '%)</strong>
    </td>
    <td style="text-align:right;">' . formatPrice($tax) . '</td>
</tr>
<tr style="font-weight:bold; font-size:1.1em;">
    <td colspan="2" style="text-align:right; border-left:0; border-right:0;">
        <strong>Total</strong>
    </td>
    <td style="text-align:right;">' . formatPrice($total) . '</td>
</tr>
</tbody>
</table>

<br><br>

';

// Payment information
if ($order['status'] === 'pending' || $order['status'] === 'processing') {
    $html .= '<h3>Informasi Pembayaran</h3>
    <p>Silakan lakukan pembayaran ke salah satu rekening berikut:</p>
    <table cellspacing="10" cellpadding="0" border="0">';
    
    foreach (BANK_ACCOUNTS as $account) {
        $html .= '<tr>
            <td width="30%"><strong>' . $account['bank'] . '</strong></td>
            <td width="70%">' . $account['account_number'] . ' a/n ' . $account['account_name'] . '</td>
        </tr>';
    }
    
    $html .= '</table>
    <p><strong>Catatan:</strong> Setelah melakukan pembayaran, harap konfirmasi dengan mengirimkan bukti transfer melalui WhatsApp ke ' . CONTACT_PHONE . ' atau email ke ' . CONTACT_EMAIL . ' dengan menyertakan nomor pesanan dan nama lengkap Anda.</p>';
}

// Footer
$html .= '<div style="text-align:center; margin-top:50px; font-size:0.8em; color:#666;">
    <hr>
    <p>' . SITE_NAME . ' - ' . SITE_URL . '</p>
    <p>NPWP: ' . BUSINESS_NPWP . '</p>
</div>';

// Output the HTML content
$pdf->writeHTML($html, true, false, true, false, '');

// Close and output PDF document
$pdf->Output('invoice_' . $invoice_number . '.pdf', 'D');

// Close database connections
$stmt->close();
$stmt_items->close();
$conn->close();
?>
