<style>
    /* == HOMEPAGE SPECIFIC STYLES == */

    /* Hero */
    .hero-btn {
        margin-top: 20px;
    }

    /* Section: Pengurus (Team) */
    .team-card-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }
    .team-card-fallback {
        width: 100%;
        height: 250px;
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }
    .team-card-fallback .fa {
        font-size: 4rem;
    }
    .team-card-content {
        padding: 25px;
        text-align: center;
    }
    .team-card-name {
        margin: 0 0 5px 0;
        color: var(--primary-color);
        font-size: 1.3rem;
        font-weight: 600;
    }
    .team-card-role {
        color: var(--text-light);
        margin: 0 0 10px 0;
        font-size: 0.9rem;
    }
    .team-card-badge {
        background: var(--primary-color);
        color: white;
        padding: 4px 12px;
        border-radius: 999px; /* Pill shape */
        font-size: 0.8rem;
    }

    /* Section: Galeri */
    .section-light {
        background: var(--bg-light);
    }
    .gallery-card {
        /* .card styles apply */
        overflow: hidden; /* For hover effect */
    }
    .gallery-card-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .gallery-card:hover .gallery-card-image {
        transform: scale(1.05);
    }
    .gallery-card-content {
        padding: 20px;
    }
    .gallery-card-title {
        margin: 0 0 10px 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-dark);
        /* Truncate long titles */
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .gallery-card-description {
        color: var(--text-light);
        font-size: 0.9rem;
        margin: 0;
        /* Clamp to 2 lines */
        line-height: 1.5;
        height: 3em; /* 1.5 * 2 lines */
        overflow: hidden;
    }
    
    /* Section: Artikel Terbaru (List) */
    .article-list-card {
        display: grid;
        grid-template-columns: 200px 1fr;
        gap: 20px;
        margin-bottom: 20px;
        /* .card styles apply */
    }
    .article-list-thumbnail {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
    }
    .article-list-fallback {
        width: 100%;
        height: 150px;
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }
    .article-list-fallback .fa {
        font-size: 2rem;
    }
    .article-list-content {
        padding: 10px 10px 10px 0;
    }
    .article-list-title {
        margin: 0 0 10px 0;
        font-size: 1.3rem;
        font-weight: 600;
    }
    .article-list-title a {
        color: var(--text-dark);
        text-decoration: none;
        transition: color 0.3s;
    }
    .article-list-title a:hover {
        color: var(--primary-color);
    }
    .article-list-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 10px;
        font-size: 0.85rem;
        color: var(--text-light);
    }
    .article-list-excerpt {
        color: var(--text-dark);
        line-height: 1.5;
        margin-bottom: 15px;
    }
    .article-list-button {
        padding: 8px 20px;
        font-size: 0.9rem;
        margin-top: 10px;
    }

    /* Shared Utility Classes */
    .section-footer-action {
        text-align: center;
        margin-top: 30px;
    }
    .empty-state-simple {
        text-align: center;
        padding: 40px;
        color: var(--text-light);
    }

    /* Responsive for Article List */
    @media (max-width: 768px) {
        .article-list-card {
            grid-template-columns: 1fr;
            gap: 0; /* Let image and content stack */
        }
        .article-list-thumbnail, 
        .article-list-fallback {
            height: 200px;
            border-radius: 8px 8px 0 0; /* Only round top corners */
        }
        .article-list-content {
            padding: 20px;
        }
    }
</style>

<div class="hero">
    <div class="container">
        <h1><?= $pengaturan->nama_website; ?></h1>
        <p><?= $pengaturan->deskripsi; ?></p>
        <a href="<?php echo base_url('tentang'); ?>" class="btn hero-btn">Tentang Kami</a>
    </div>
</div>

<div class="section">
    <div class="container">
        <h2 class="section-title">Pengurus Kami</h2>
        <?php if(!empty($pengurus)): ?>
            <div class="grid grid-3">
                <?php foreach(array_slice($pengurus, 0, 3) as $item): ?>
                    <div class="card">
                        <?php if($item->foto): ?>
                            <img src="<?php echo base_url('uploads/pengurus/' . $item->foto); ?>" alt="<?php echo $item->nama; ?>" class="team-card-image">
                        <?php else: ?>
                            <div class="team-card-fallback">
                                <i class="fa fa-user"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="team-card-content">
                            <h3 class="team-card-name"><?php echo $item->nama; ?></h3>
                            <p class="team-card-role"><?php echo $item->jabatan; ?></p>
                            <span class="team-card-badge">
                                <?php echo $item->bidang; ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if(count($pengurus) > 3): ?>
                <div class="section-footer-action">
                    <a href="<?php echo base_url('pengurus'); ?>" class="btn">Lihat Semua Pengurus</a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state-simple">
                <p>Data pengurus sedang tidak tersedia.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="section section-light">
    <div class="container">
        <h2 class="section-title">Galeri Kegiatan</h2>
        <?php if(!empty($galeri)): ?>
            <div class="grid grid-3">
                <?php foreach($galeri as $item): ?>
                    <div class="card gallery-card" onclick="window.location.href='<?php echo base_url('galeri/detail/' . $item->id); ?>'">
                        <img src="<?php echo base_url('uploads/gallery/' . $item->thumbnail); ?>" 
                             alt="<?php echo $item->judul; ?>" 
                             class="gallery-card-image"
                             onerror="this.src='<?php echo base_url('assets/img/no-image.jpg'); ?>'">
                        <div class="gallery-card-content">
                            <h4 class="gallery-card-title"><?php echo $item->judul; ?></h4>
                            <p class="gallery-card-description">
                            <?php 
                            if (function_exists('character_limiter')) {
                                echo character_limiter(strip_tags($item->deskripsi), 80);
                            } else {
                                $desc = strip_tags($item->deskripsi);
                                echo strlen($desc) > 80 ? substr($desc, 0, 80) . '...' : $desc;
                            }
                            ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="section-footer-action">
                <a href="<?php echo base_url('galeri'); ?>" class="btn">Lihat Galeri Lengkap</a>
            </div>
        <?php else: ?>
            <div class="empty-state-simple">
                <p>Belum ada foto di galeri.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="section">
    <div class="container">
        <h2 class="section-title">Artikel Terbaru</h2>
        <?php if(!empty($artikel)): ?>
            <div class="grid">
                <?php foreach($artikel as $item): ?>
                    <div class="card article-list-card">
                        <div>
                            <?php if($item->thumbnail): ?>
                                <img src="<?php echo base_url('uploads/artikel/' . $item->thumbnail); ?>" alt="<?php echo $item->judul; ?>" class="article-list-thumbnail">
                            <?php else: ?>
                                <div class="article-list-fallback">
                                    <i class="fa fa-newspaper-o"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="article-list-content">
                            <h3 class="article-list-title">
                                <a href="<?php echo base_url('artikel/' . $item->slug); ?>">
                                    <?php echo $item->judul; ?>
                                </a>
                            </h3>
                            
                            <div class="article-list-meta">
                                <span><i class="fa fa-user"></i> <?php echo $item->penulis; ?></span>
                                <span><i class="fa fa-calendar"></i> <?php echo date('d M Y', strtotime($item->created_at)); ?></span>
                            </div>
                            
                            <p class="article-list-excerpt">
                            <?php 
                            $clean_content = strip_tags($item->isi);
                            if (function_exists('character_limiter')) {
                                echo character_limiter($clean_content, 120);
                            } else {
                                echo strlen($clean_content) > 120 ? substr($clean_content, 0, 120) . '...' : $clean_content;
                            }
                            ?>
                            </p>
                            
                            <a href="<?php echo base_url('artikel/' . $item->slug); ?>" class="btn article-list-button">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="section-footer-action">
                <a href="<?php echo base_url('artikel'); ?>" class="btn">Lihat Semua Artikel</a>
            </div>
        <?php else: ?>
            <div class="empty-state-simple">
                <p>Belum ada artikel yang diterbitkan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>