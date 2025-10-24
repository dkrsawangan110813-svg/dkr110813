<style>
    /* Hero header untuk judul galeri (Modernized) */
    .page-hero h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0 0 10px 0;
        color: var(--text-primary); /* Modernized */
    }
    .page-hero p {
        font-size: 1.1rem;
        color: var(--text-secondary); /* Modernized */
        margin: 0;
    }

    /* Teks Intro di bawah Judul Section (Modernized) */
    .gallery-intro-header {
        text-align: center;
        margin-bottom: 50px;
    }
    .gallery-intro-text {
        font-size: 1.1rem;
        color: var(--text-secondary); /* Modernized */
        max-width: 600px;
        margin: -1.5rem auto 0; /* Tarik ke atas sedikit */
    }

    /* Teks "Menampilkan X galeri..." (Modernized) */
    .gallery-stats {
        text-align: center;
        color: var(--text-secondary); /* Modernized */
        margin-bottom: 20px;
    }

    /* Kartu Galeri (Modernized) */
    .gallery-card {
        /* .card (dari header) sudah memberi shadow & border-radius */
        cursor: pointer;
        overflow: hidden;
        /* Properti untuk animasi (diterapkan oleh JS) */
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }
    
    .gallery-image-wrapper {
        position: relative;
        overflow: hidden;
    }

    .gallery-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
        display: block;
    }

    /* Fallback jika tidak ada thumbnail (Modernized) */
    .gallery-thumbnail-fallback {
        width: 100%;
        height: 250px;
        background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-primary) 100%); /* Modernized */
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-primary); /* Modernized */
    }
    .gallery-thumbnail-fallback-content {
        text-align: center;
    }
    .gallery-thumbnail-fallback-content .fa {
        font-size: 3rem;
        margin-bottom: 10px;
        opacity: 0.7;
        color: var(--accent-primary); /* Modernized */
    }
    .gallery-thumbnail-fallback-content p {
        margin: 0;
        font-size: 0.9rem;
    }

    /* Overlay saat hover (Modernized) */
    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(24, 26, 27, 0.7); /* Modernized: Darker overlay */
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .gallery-overlay-content {
        text-align: center;
        color: var(--text-primary); /* Modernized */
        transform: translateY(10px);
        transition: transform 0.3s ease;
    }
    .gallery-overlay-content .fa {
        font-size: 2rem;
        margin-bottom: 10px;
        color: var(--accent-primary); /* Modernized */
    }
    .gallery-overlay-content p {
        margin: 0;
        font-weight: 500;
        font-size: 0.9rem;
    }
    
    /* Efek Hover */
    .gallery-card:hover .gallery-image {
        transform: scale(1.05);
    }
    .gallery-card:hover .gallery-overlay {
        opacity: 1;
    }
    .gallery-card:hover .gallery-overlay-content {
        transform: translateY(0);
    }

    /* Badge "X Foto" (Modernized) */
    .gallery-photo-count {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(24, 26, 27, 0.8); /* Modernized: Darker badge */
        color: var(--text-primary); /* Modernized */
        padding: 5px 12px;
        border-radius: 999px; /* Bentuk Pill */
        font-size: 0.75rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 5px;
        border: 1px solid var(--border-color);
    }

    /* Konten di dalam kartu (Modernized) */
    .gallery-card-content {
        padding: 20px;
    }
    .gallery-card-title {
        margin: 0 0 12px 0;
        color: var(--text-primary); /* Modernized */
        font-size: 1.1rem;
        font-weight: 600;
        line-height: 1.4;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .gallery-card-description {
        color: var(--text-secondary); /* Modernized */
        margin: 0 0 15px 0;
        line-height: 1.5;
        font-size: 0.9rem;
        height: 2.7em; /* 1.5 * 0.9 * 2 baris */
        overflow: hidden;
    }

    /* Footer Kartu (Tanggal & Tombol) (Modernized) */
    .gallery-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 10px;
        border-top: 1px solid var(--border-color);
    }
    .gallery-card-date {
        color: var(--text-secondary); /* Modernized */
        font-size: 0.8rem;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .gallery-card-action {
        background: var(--accent-primary); /* Modernized */
        color: var(--bg-secondary); /* Modernized */
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600; /* Bolder text */
        transition: background 0.3s;
    }
    .gallery-card:hover .gallery-card-action {
        background: var(--accent-hover); /* Modernized */
    }
    .gallery-card-action .fa {
        margin-left: 5px;
        font-size: 0.7rem;
    }

    /* Status Kosong (Empty State) (Modernized) */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: var(--bg-secondary); /* Modernized */
        border-radius: 12px;
        border: 1px dashed var(--border-color);
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .empty-state-icon-wrapper {
        width: 120px;
        height: 120px;
        background: var(--bg-primary); /* Modernized */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
    }
    .empty-state-icon {
        font-size: 3rem;
        color: var(--accent-primary); /* Modernized */
    }
    .empty-state h3 {
        color: var(--text-primary); /* Modernized */
        margin-bottom: 15px;
    }
    .empty-state p {
        color: var(--text-secondary); /* Modernized */
        max-width: 400px;
        margin: 0 auto 25px;
        line-height: 1.6;
    }

</style>

<div class="hero page-hero">
    <div class="container">
        <h1>Galeri Kegiatan</h1>
        <p>Dokumentasi momen berharga dan kegiatan DKR Sawangan</p>
    </div>
</div>

<div class="section">
    <div class="container">
        <?php 
        // Debug sementara
        echo "";
        foreach($galeri as $index => $item) {
            echo "";
        }
        ?>
        
        <div class="gallery-intro-header">
            <h2 class="section-title">Koleksi Foto Kegiatan</h2>
            <p class="gallery-intro-text">
                Jelajahi momen-momen spesial dari berbagai kegiatan yang telah kami selenggarakan.
            </p>
        </div>

        <?php 
        // Filter hanya galeri yang punya foto
        $galeri_with_photos = array();
        $total_photos = 0;
        
        foreach($galeri as $item) {
            $foto_count = isset($item->foto_count) ? $item->foto_count : 0;
            if ($foto_count > 0) {
                $galeri_with_photos[] = $item;
                $total_photos += $foto_count;
            }
        }
        ?>
        
        <?php if(!empty($galeri_with_photos)): ?>
            <p class="gallery-stats">
                Menampilkan <?php echo count($galeri_with_photos); ?> galeri dengan total <?php echo $total_photos; ?> foto
            </p>
            
            <div class="grid grid-3" id="gallery-grid">
                <?php foreach($galeri_with_photos as $item): ?>
                    <?php 
                    $foto_count = $item->foto_count;
                    $thumbnail = $item->thumbnail;
                    
                    // Jika tidak ada thumbnail, cari foto pertama
                    if (empty($thumbnail)) {
                        $first_foto = $this->Galeri_model->get_first_foto($item->id);
                        $thumbnail = $first_foto ? $first_foto->file_name : '';
                    }
                    ?>
                    
                    <div class="card gallery-card"
                         onclick="window.location.href='<?php echo base_url('galeri/detail/' . $item->id); ?>'">
                        
                        <div class="gallery-image-wrapper">
                            <?php if(!empty($thumbnail)): ?>
                                <img src="<?php echo base_url('uploads/gallery/' . $thumbnail); ?>" 
                                     alt="<?php echo htmlspecialchars($item->judul); ?>" 
                                     class="gallery-image"
                                     onerror="this.onerror=null; this.src='<?php echo base_url('assets/img/no-image.jpg'); ?>'">
                            <?php else: ?>
                                <div class="gallery-thumbnail-fallback">
                                    <div class="gallery-thumbnail-fallback-content">
                                        <i class="fa fa-images"></i>
                                        <p><?php echo $foto_count; ?> Foto</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="gallery-overlay">
                                <div class="gallery-overlay-content">
                                    <i class="fa fa-eye"></i>
                                    <p>Lihat <?php echo $foto_count; ?> Foto</p>
                                </div>
                            </div>
                            
                            <div class="gallery-photo-count">
                                <i class="fa fa-image"></i> <?php echo $foto_count; ?> Foto
                            </div>
                        </div>
                        
                        <div class="gallery-card-content">
                            <h4 class="gallery-card-title">
                                <?php echo htmlspecialchars($item->judul); ?>
                            </h4>
                            
                            <?php if(!empty($item->deskripsi)): ?>
                                <p class="gallery-card-description">
                                    <?php 
                                    $desc = strip_tags($item->deskripsi);
                                    // Menggunakan helper 'character_limiter' dari CodeIgniter jika tersedia
                                    // echo character_limiter($desc, 100); 
                                    echo strlen($desc) > 100 ? substr($desc, 0, 100) . '...' : $desc;
                                    ?>
                                </p>
                            <?php else: ?>
                                <p class="gallery-card-description">&nbsp;</p>
                            <?php endif; ?>
                            
                            <div class="gallery-card-footer">
                                <small class="gallery-card-date">
                                    <i class="fa fa-calendar"></i>
                                    <?php echo date('d M Y', strtotime($item->created_at)); ?>
                                </small>
                                
                                <span class="gallery-card-action">
                                    Buka <i class="fa fa-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon-wrapper">
                    <i class="fa fa-camera empty-state-icon"></i>
                </div>
                <h3>Belum Ada Galeri Foto</h3>
                <p>
                    Saat ini belum ada galeri foto yang tersedia. 
                    Galeri kegiatan akan segera diisi dengan dokumentasi terbaru.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Galeri frontend loaded successfully');
    
    const galleryItems = document.querySelectorAll('.gallery-card');
    console.log('Found', galleryItems.length, 'gallery items');
    
    // Animation on scroll
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Saat terlihat, ubah style untuk memicu transisi
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                // Hentikan observasi setelah animasi berjalan
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1 // Triger saat 10% item terlihat
    });
    
    galleryItems.forEach(item => {
        // Status awal (tersembunyi) diatur oleh CSS (.gallery-card)
        // Kita only perlu mengobservasi item
        observer.observe(item);
    });
});
</script>