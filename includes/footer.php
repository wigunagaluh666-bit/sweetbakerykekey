</main>
<footer class="site-footer">
    <div class="footer-main">
        <div>
            <a class="brand brand-light" href="<?= e(url()) ?>"><span class="brand-mark">S</span><span><strong>Sweety</strong><small>BAKERY & PATISSERIE</small></span></a>
            <p>Roti dan pastry rumahan yang dibuat segar setiap hari, dengan bahan pilihan dan sepenuh hati.</p>
        </div>
        <div><h3>Jelajahi</h3><a href="<?= e(url('index.php#koleksi')) ?>">Semua produk</a><a href="<?= e(url('cart.php')) ?>">Keranjang belanja</a><a href="<?= e(url('orders.php')) ?>">Pesanan saya</a></div>
        <div><h3>Jam toko</h3><p>Senin – Sabtu<br>08.00 – 18.00 WIB</p><p>Purwasari, Sukabumi</p></div>
    </div>
    <div class="footer-bottom">© <?= date('Y') ?> Sweety Bakery. Dibuat dengan sepenuh hati.</div>
</footer>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
