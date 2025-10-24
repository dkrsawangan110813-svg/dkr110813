<style>
    /* Hero section khusus halaman (Modernized) */
    .page-hero {
        /* Menggunakan gradient Muted Gold sebagai aksen utama hero */
        background: linear-gradient(135deg, var(--accent-hover) 0%, var(--accent-primary) 100%);
        padding: 60px 1rem;
        color: var(--bg-primary); /* Teks gelap di atas background gold */
        text-align: center;
        border-radius: 0 0 20px 20px;
        margin-bottom: -30px; /* Efek 'overlap' dengan section di bawah */
        position: relative;
        z-index: 1;
    }
    .page-hero h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
        color: var(--bg-primary); /* Teks gelap */
    }
    .page-hero p {
        font-size: 1.1rem;
        opacity: 0.8; /* Opacity sedikit dikurangi agar tidak terlalu kuat */
        margin-top: 5px;
        color: var(--bg-primary); /* Teks gelap */
    }
    
    /* Override section agar punya padding atas */
    .section.article-section {
        padding-top: 110px; /* 60px (default section) + 50px (overlap) */
    }

    /* Tata letak utama (Main Content + Sidebar) */
    .main-layout {
        display: grid;
        grid-template-columns: 2.5fr 1fr; /* Konten utama lebih lebar */
        gap: 40px;
    }
    .main-content {
        /* Kosong */
    }
    .sidebar {
        /* Kosong */
    }

    /* Daftar Artikel (kiri) */
    .article-list {
        display: grid;
        grid-template-columns: 1fr;
        gap: 30px;
    }

    /* Kartu Artikel (Modern, Vertikal) (Modernized) */
    .article-card {
        display: flex;
        flex-direction: column;
        /* .card (dari header) sudah memberi base styles */
    }
    
    .article-thumbnail {
        display: block;
        width: 100%;
        height: 220px;
        overflow: hidden;
    }
    .article-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .article-card:hover .article-thumbnail img {
        transform: scale(1.05);
    }

    /* Fallback jika tidak ada thumbnail (Modernized) */
    .article-thumbnail-fallback {
        width: 100%;
        height: 220px;
        background: var(--bg-primary); /* Background lebih gelap dari card */
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary); /* Ikon abu-abu */
    }
    .article-thumbnail-fallback .fa {
        font-size: 3rem;
        opacity: 0.5;
    }
    
    /* Konten di dalam kartu artikel (Modernized) */
    .article-content {
        padding: 25px;
    }
    
    .article-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 12px;
        font-size: 0.85rem;
        color: var(--text-secondary); /* Teks abu-abu */
    }
    .article-meta span {
        display: flex;
        align-items: center;
        gap: 5px; /* Jarak ikon dan teks */
    }

    .article-title {
        margin: 0 0 10px 0;
        font-size: 1.4rem;
        font-weight: 600;
        line-height: 1.4;
    }
    .article-title a {
        color: var(--text-primary); /* Teks cerah */
        text-decoration: none;
        transition: color 0.3s;
    }
    .article-title a:hover {
        color: var(--accent-primary); /* Aksen gold saat hover */
    }
    
    .article-excerpt {
        color: var(--text-secondary); /* Teks abu-abu */
        line-height: 1.7;
        margin-bottom: 20px;
    }
    
    /* Tombol "Baca Selengkapnya" */
    .article-read-more {
        padding: 10px 24px;
        font-size: 0.9rem;
        /* Menggunakan style .btn dari header (latar gold, teks gelap) */
    }

    /* Status jika artikel kosong (Modernized) */
    .empty-state {
        padding: 60px 20px;
        text-align: center;
        background: var(--bg-secondary); /* Background card */
        border: 1px dashed var(--border-color);
        border-radius: 12px;
    }
    .empty-state h3 {
        color: var(--text-primary); /* Teks cerah */
        margin-bottom: 10px;
        font-size: 1.2rem;
    }
    .empty-state p {
        color: var(--text-secondary); /* Teks abu-abu */
        margin: 0;
    }

    /* Sidebar Widget (Modernized) */
    .sidebar-widget {
        /* Menggunakan .card dari header */
        padding: 25px;
        margin-bottom: 30px;
    }
    .widget-title {
        margin: 0 0 20px 0;
        color: var(--accent-primary); /* Judul widget pakai aksen gold */
        font-size: 1.3rem;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border-color);
    }
    .sidebar-widget p {
        color: var(--text-secondary); /* Teks abu-abu */
        line-height: 1.7;
    }
    .btn-full-width {
        width: 100%;
        text-align: center;
        margin-top: 15px;
    }

    /* Daftar Kegiatan di Sidebar (Modernized) */
    .recent-activity-list {
        list-style: none; /* Hapus bullet points */
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .recent-activity-item {
        display: flex;
        gap: 12px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--border-color);
    }
    .recent-activity-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    
    .activity-date {
        min-width: 60px;
        height: 60px;
        background: var(--accent-primary); /* Latar gold */
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--bg-primary); /* Teks gelap */
        font-size: 0.9rem;
        font-weight: 600;
        text-align: center;
        padding: 5px;
        line-height: 1.2;
    }
    .activity-details {
        /* Kosong */
    }
    .activity-details h4 {
        margin: 0 0 5px 0;
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-primary); /* Teks cerah */
    }
    .activity-details p {
        margin: 0;
        color: var(--text-secondary); /* Teks abu-abu */
        font-size: 0.85rem;
        line-height: 1.4;
    }
    .empty-state-sidebar {
        color: var(--text-secondary); /* Teks abu-abu */
        text-align: center;
        padding: 20px 0;
        font-size: 0.9rem;
    }

    /* -- RESPONSIVE -- */
    @media (max-width: 992px) {
        .main-layout {
            grid-template-columns: 1fr; /* Stack main content dan sidebar */
            gap: 30px;
        }
    }
    
    @media (max-width: 768px) {
        .page-hero {
            padding: 40px 1rem;
            border-radius: 0 0 15px 15px;
        }
        .page-hero h1 {
            font-size: 2rem;
        }
        .page-hero p {
            font-size: 1rem;
        }
        
        .section.article-section {
            padding-top: 90px;
        }

        .article-thumbnail,
        .article-thumbnail-fallback {
            height: 200px; /* Perkecil gambar di mobile */
        }
        .article-content {
            padding: 20px;
        }
    }

</style>

<div class="hero page-hero">
    <div class="container">
        <h1 class="page-title">Artikel & Berita</h1>
        <p class="page-subtitle">Informasi terbaru seputar kegiatan dan perkembangan DKR Sawangan</p>
    </div>
</div>

<div class="section article-section">
    <div class="container">
        <div class="main-layout">
            
            <main class="main-content">
                <?php if(empty($artikel)): ?>
                    <div class="empty-state">
                        <h3>Belum ada artikel yang diterbitkan</h3>
                        <p>Segera hadir artikel menarik untuk Anda!</p>
                    </div>
                <?php else: ?>
                    <div class="article-list">
                        <?php foreach($artikel as $item): ?>
                            <article class="card article-card">
                                <a href="<?php echo base_url('artikel/' . $item->slug); ?>" class="article-thumbnail">
                                    <?php if($item->thumbnail): ?>
                                        <img src="<?php echo base_url('uploads/artikel/' . $item->thumbnail); ?>" alt="<?php echo $item->judul; ?>">
                                    <?php else: ?>
                                        <div class="article-thumbnail-fallback">
                                            <i class="fa fa-newspaper-o"></i>
                                        </div>
                                    <?php endif; ?>
                                </a>
                                
                                <div class="article-content">
                                    <div class="article-meta">
                                        <span><i class="fa fa-user"></i> <?php echo $item->penulis; ?></span>
                                        <span><i class="fa fa-calendar"></i> <?php echo date('d M Y', strtotime($item->created_at)); ?></span>
                                        <span><i class="fa fa-eye"></i> <?php echo $item->views; ?>x dibaca</span>
                                    </div>
                                    
                                    <h3 class="article-title">
                                        <a href="<?php echo base_url('artikel/' . $item->slug); ?>">
                                            <?php echo $item->judul; ?>
                                        </a>
                                    </h3>
                                    
                                    <p class="article-excerpt">
                                        <?php echo character_limiter(strip_tags($item->isi), 150); ?>
                                    </p>
                                    
                                    <a href="<?php echo base_url('artikel/' . $item->slug); ?>" class="btn article-read-more">
                                        Baca Selengkapnya
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </main>
            
            <aside class="sidebar">
                <div class="card sidebar-widget">
                    <h3 class="widget-title">Tentang DKR Sawangan</h3>
                    <p>
                        Dewan Kerja Ranting Sawangan merupakan organisasi kepramukaan yang aktif dalam berbagai kegiatan sosial, pendidikan, dan pembangunan karakter pemuda.
                    </p>
                    <a href="<?php echo base_url('tentang'); ?>" class="btn btn-full-width">
                        Selengkapnya
                    </a>
                </div>
                
                <div class="card sidebar-widget">
                    <h3 class="widget-title">Kegiatan Mendatang</h3>
                    <?php
                    // This PHP logic is unchanged
                    $sample_kegiatan = array_slice($kegiatan ?? [], 0, 3);
                    ?>
                    <?php if(!empty($sample_kegiatan)): ?>
                        <ul class="recent-activity-list">
                            <?php foreach($sample_kegiatan as $keg): ?>
                                <li class="recent-activity-item">
                                    <div class="activity-date">
                                        <?php echo date('d', strtotime($keg->tanggal)); ?>
                                        <br>
                                        <?php echo date('M', strtotime($keg->tanggal)); ?>
                                    </div>
                                    <div class="activity-details">
                                        <h4><?php echo $keg->nama_kegiatan; ?></h4>
                                        <p><?php echo $keg->lokasi; ?></p>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="empty-state-sidebar">Belum ada kegiatan</p>
                    <?php endif; ?>
                </div>
            </aside>
            
        </div>
    </div>
</div>