<?php include 'header.php'; ?>

<section class="packages">
  <h2>Paket Liburan Populer</h2>
  <div class="package-container">
    <?php
    $packages = [
      ["Bali Getaway", "Nikmati pantai dan budaya Bali", "assets/images/bali.jpeg", "Rp 5.000.000"],
      ["Japan Future Tour", "Jelajahi Tokyo futuristik & Kyoto klasik", "assets/images/japan.jpeg", "Rp 15.000.000"],
      ["Paris Dream", "Romantisnya kota cahaya Paris", "assets/images/paris.jpeg", "Rp 20.000.000"],
    ];

    foreach ($packages as $pkg):
      // sanitize output
      $img     = htmlspecialchars($pkg[2], ENT_QUOTES, 'UTF-8');
      $title   = htmlspecialchars($pkg[0], ENT_QUOTES, 'UTF-8');
      $desc    = htmlspecialchars($pkg[1], ENT_QUOTES, 'UTF-8');
      $price   = htmlspecialchars($pkg[3], ENT_QUOTES, 'UTF-8');
      $pkg_url = urlencode($pkg[0]); // untuk URL
    ?>
      <div class="package-card">
        <img src="<?php echo $img; ?>" alt="<?php echo $title; ?>">
        <h3><?php echo $title; ?></h3>
        <p><?php echo $desc; ?></p>
        <span class="price"><?php echo $price; ?></span>
        <!-- pakai <a> agar lebih sederhana dan aman -->
        <a class="btn" href="booking.php?package=<?php echo $pkg_url; ?>">Pesan Sekarang</a>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include 'footer.php'; ?>
