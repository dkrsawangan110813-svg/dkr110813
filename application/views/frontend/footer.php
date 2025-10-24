<style>
    /* Styling .footer (background & color) 
       sudah ada di file header Anda. 
    */
    
    .footer-grid {
        display: grid;
        /* Kolom 1 (Logo) lebih lebar, 2 & 3 lebih kecil */
        grid-template-columns: 2fr 1fr 1fr; 
        gap: 40px;
        margin-bottom: 30px;
    }
    
    .footer-column {
        /* Tidak perlu style khusus, hanya sebagai pembungkus */
    }

    .footer-logo-title {
        color: var(--text-primary); /* Modernized */
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 15px;
    }

    /* Styling Ikon Sosial Media (Modernized) */
    .social-links {
        margin-top: 20px;
        display: flex;
        gap: 15px;
    }
    .social-link {
        color: var(--text-secondary); /* Modernized */
        font-size: 1.5rem;
        text-decoration: none;
        transition: color 0.3s, transform 0.3s;
    }
    .social-link:hover {
        color: var(--accent-primary); /* Modernized */
        transform: scale(1.1);
    }
    
    /* Judul untuk kolom link (Modernized) */
    .footer-title {
        color: var(--accent-primary); /* Modernized - Use accent for titles */
        margin-bottom: 20px;
        font-size: 1.1rem;
        font-weight: 600;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border-color);
    }

    /* Daftar link di footer (Modernized) */
    .footer-links {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .footer-link-item,
    .footer-link-item a {
        color: var(--text-secondary); /* Modernized */
        text-decoration: none;
        transition: color 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .footer-link-item a:hover {
        color: var(--text-primary); /* Modernized */
    }
    
    /* Garis Copyright di bawah (Modernized) */
    .footer-bottom-bar {
        text-align: center;
        padding-top: 20px;
        margin-top: 30px;
        border-top: 1px solid var(--border-color);
        color: var(--text-secondary); /* Explicitly set color */
        opacity: 0.7; /* Soften the copyright */
        font-size: 0.9rem;
    }

    /* -- RESPONSIVE -- */
    @media (max-width: 768px) {
        .footer-grid {
            /* Stack semua kolom di mobile */
            grid-template-columns: 1fr; 
            gap: 30px;
        }
        .footer-logo-title,
        .footer-title {
            /* Pastikan judul tidak terlalu besar di mobile */
            margin-bottom: 15px;
        }
    }

</style>

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      
      <div class="footer-column">
        <h3 class="footer-logo-title"><?= $pengaturan->nama_website; ?></h3>
        <div class="social-links">
          <?php if (!empty($pengaturan->wa)): ?>
            <a href="<?= $pengaturan->wa; ?>" target="_blank" class="social-link" title="WhatsApp">
              <i class="fa fa-whatsapp"></i>
            </a>
          <?php endif; ?>
          <?php if (!empty($pengaturan->instagram)): ?>
            <a href="<?= $pengaturan->instagram; ?>" target="_blank" class="social-link" title="Instagram">
              <i class="fa fa-instagram"></i>
            </a>
          <?php endif; ?>
          <?php if (!empty($pengaturan->facebook)): ?>
            <a href="<?= $pengaturan->facebook; ?>" target="_blank" class="social-link" title="Facebook">
              <i class="fa fa-facebook"></i>
            </a>
          <?php endif; ?>
        </div>
      </div>

      <div class="footer-column">
          <h4 class="footer-title">Tautan Cepat</h4>
          <ul class="footer-links">
              <li class="footer-link-item">
                  <a href="<?php echo base_url('tentang'); ?>">Tentang Kami</a>
              </li>
              <li class="footer-link-item">
                  <a href="<?php echo base_url('kegiatan'); ?>">Kegiatan</a>
              </li>
              <li class="footer-link-item">
                  <a href="<?php echo base_url('galeri'); ?>">Galeri</a>
              </li>
              <li class="footer-link-item">
                  <a href="<?php echo base_url('artikel'); ?>">Artikel</a>
              </li>
          </ul>
      </div>

      <div class="footer-column">
        <h4 class="footer-title">Kontak</h4>
        <ul class="footer-links">
          <?php if (!empty($pengaturan->email)): ?>
            <li class="footer-link-item">
              <i class="fa fa-envelope"></i> 
              <a href="mailto:<?= $pengaturan->email; ?>">
                <?= $pengaturan->email; ?>
              </a>
            </li>
          <?php endif; ?>
          </ul>
      </div>

    </div>

    <div class="footer-bottom-bar">
        © <?php echo date('Y'); ?> <?= $pengaturan->nama_website; ?>. All rights reserved.
    </div>

  </div>
</footer>