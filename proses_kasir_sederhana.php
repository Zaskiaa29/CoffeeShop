<?php
// Fungsi bantu format rupiah sederhana (tanpa CSS/JS)
function rupiah($n) {
    return "Rp " . number_format((float)$n, 0, ",", ".");
}

// Daftar harga di server (lebih aman)
$priceList = [
  'americano'  => ['label' => 'Americano',    'price' => 20000],
  'cappuccino' => ['label' => 'Cappuccino',   'price' => 23000],
  'latte'      => ['label' => 'Caffè Latte',  'price' => 25000],
  'matcha'     => ['label' => 'Matcha Latte', 'price' => 28000],
  'croissant'  => ['label' => 'Croissant',    'price' => 15000],
  'donut'      => ['label' => 'Donut',        'price' => 12000],
  'extrashot'  => ['label' => 'Extra Shot',   'price' =>  5000],
  'mineral'    => ['label' => 'Mineral',      'price' =>  3000],
];

// Ambil input
$qty      = isset($_POST['qty']) ? $_POST['qty'] : [];
$voucher  = isset($_POST['voucher']) ? trim($_POST['voucher']) : '';
$payment  = isset($_POST['payment']) ? $_POST['payment'] : 'cash';
$paid     = isset($_POST['paid']) ? (int)$_POST['paid'] : 0;
$customer = isset($_POST['customer']) ? trim($_POST['customer']) : '';

// Hitung item dan subtotal
$items = [];
$subtotal = 0;
foreach ($priceList as $key => $row) {
    $q = isset($qty[$key]) ? (int)$qty[$key] : 0;
    if ($q > 0) {
        $line = $q * $row['price'];
        $items[] = [
            'name'  => $row['label'],
            'price' => $row['price'],
            'qty'   => $q,
            'total' => $line
        ];
        $subtotal += $line;
    }
}

// Jika tidak ada item
if ($subtotal === 0) {
    echo "<p>Tidak ada item yang dipilih.</p>";
    echo '<p><a href="form_kasir_sederhana.html">Kembali ke Kasir</a></p>';
    exit;
}

// Diskon via kode (opsional)
$discRate = 0.0;
$voucherUpper = strtoupper($voucher);
if ($voucherUpper === 'HEMAT10') {
    $discRate = 0.10;
} elseif ($voucherUpper === 'MAHASISWA5') {
    $discRate = 0.05;
}
$discount = $subtotal * $discRate;

// Pajak 11% dari (subtotal - discount)
$taxBase = max(0, $subtotal - $discount);
$tax = $taxBase * 0.11;

// Total akhir
$total = $taxBase + $tax;

// Kembalian / kurang bayar
$kembalian = $paid - $total;
$kurangBayar = $kembalian < 0 ? abs($kembalian) : 0;

// Label metode bayar
$paymentLabel = [
  'cash'  => 'Cash',
  'qris'  => 'QRIS',
  'debit' => 'Debit'
];
$paymentTxt = isset($paymentLabel[$payment]) ? $paymentLabel[$payment] : 'Cash';

// Tampilkan struk sederhana (plain HTML)
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Struk CoffeeShop (Sederhana)</title>
   <link rel="stylesheet" href="Style.css">
</head>
<body>
  <h2>Struk CoffeeShop</h2>

  <?php if ($customer !== ''): ?>
    <p>Pelanggan: <b><?php echo htmlspecialchars($customer); ?></b></p>
  <?php endif; ?>
  <p>Metode Bayar: <?php echo htmlspecialchars($paymentTxt); ?></p>
  <p>Tanggal: <?php echo date("Y-m-d H:i:s"); ?></p>

  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>Item</th>
      <th>Harga</th>
      <th>Qty</th>
      <th>Jumlah</th>
    </tr>
    <?php foreach ($items as $it): ?>
      <tr>
        <td><?php echo htmlspecialchars($it['name']); ?></td>
        <td><?php echo rupiah($it['price']); ?></td>
        <td><?php echo (int)$it['qty']; ?></td>
        <td><?php echo rupiah($it['total']); ?></td>
      </tr>
    <?php endforeach; ?>
    <tr>
      <td colspan="3"><b>Subtotal</b></td>
      <td><b><?php echo rupiah($subtotal); ?></b></td>
    </tr>
    <tr>
      <td colspan="3">Diskon <?php echo $discRate > 0 ? "(".htmlspecialchars($voucherUpper).")" : ""; ?></td>
      <td>-<?php echo rupiah($discount); ?></td>
    </tr>
    <tr>
      <td colspan="3">DPP (Subtotal - Diskon)</td>
      <td><?php echo rupiah($taxBase); ?></td>
    </tr>
    <tr>
      <td colspan="3">PPN 11%</td>
      <td><?php echo rupiah($tax); ?></td>
    </tr>
    <tr>
      <td colspan="3"><b>Total</b></td>
      <td><b><?php echo rupiah($total); ?></b></td>
    </tr>
    <tr>
      <td colspan="3">Uang Diterima</td>
      <td><?php echo rupiah($paid); ?></td>
    </tr>
    <tr>
      <td colspan="3"><b><?php echo $kembalian >= 0 ? "Kembalian" : "Kurang Bayar"; ?></b></td>
      <td><b><?php echo $kembalian >= 0 ? rupiah($kembalian) : rupiah($kurangBayar); ?></b></td>
    </tr>
  </table>

  <?php if ($discRate === 0.0 && $voucher !== ''): ?>
    <p>Kode voucher <b><?php echo htmlspecialchars($voucher); ?></b> tidak dikenal. (Contoh: HEMAT10 atau MAHASISWA5)</p>
  <?php endif; ?>

  <p>
    <a href="form_kasir_sederhana.html">Kembali ke Kasir</a>
  </p>
</body>
</html>
