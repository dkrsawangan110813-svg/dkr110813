<style>
    /* Header Halaman Detail Artikel (Judul & Meta) (Modernized) */
    .article-detail-header {
        /* Menggunakan gradient dark consistent */
        background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-primary) 100%); /* Modernized */
        padding: 60px 1rem 40px;
        text-align: center;
        border-bottom: 1px solid var(--border-color); /* Modernized */
    }

    /* Kontainer "Reader Mode" yang membatasi lebar */
    .article-detail-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .article-title {
        font-size: 2.8rem;
        margin-bottom: 20px;
        font-weight: 700;
        color: var(--text-primary); /* Modernized */
        line-height: 1.3;
    }

    .article-meta-info {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
        font-size: 0.95rem;
        color: var(--text-secondary); /* Modernized */
        justify-content: center; /* Pusatkan meta info */
    }
    .article-meta-info span {
        display: flex;
        align-items: center;
        gap: 6px; /* Jarak ikon dan teks */
    }

    /* Latar belakang utama untuk section */
    .article-detail-section {
        padding: 40px 0;
        /* Background --bg-primary dari body */
    }
    
    /* "Kartu" dark yang membungkus konten artikel (Modernized) */
    .article-content-wrapper {
         background: var(--bg-secondary); /* Modernized */
         padding: 40px;
         border-radius: 12px;
         border: 1px solid var(--border-color); /* Modernized */
         /* Bayangan halus */
         box-shadow: 0 4px 12px var(--shadow-color); /* Modernized */
    }

    .article-thumbnail-full {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 30px;
    }

    /* Styling untuk isi konten artikel (Modernized) */
    .article-body {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--text-primary); /* Modernized */
    }
    
    /* Styling dasar untuk tag HTML di dalam artikel (Modernized) */
    .article-body p {
        margin-bottom: 1.5em;
    }
    .article-body h2, 
    .article-body h3, 
    .article-body h4 {
        margin-top: 2em;
        margin-bottom: 1em;
        font-weight: 600;
        line-height: 1.4;
        color: var(--text-primary); /* Pastikan heading juga cerah */
    }
    .article-body a {
        color: var(--accent-primary); /* Modernized */
        text-decoration: underline;
    }
    .article-body img {
         max-width: 100%;
         height: auto;
         border-radius: 8px;
         margin: 1.5em 0;
    }
    .article-body ul,
    .article-body ol {
         margin: 1.5em 0 1.5em 1.5em;
    }

    /* Footer artikel (Tombol Kembali & Share) (Modernized) */
    .article-footer {
        margin-top: 50px;
        padding-top: 30px;
        border-top: 1px solid var(--border-color); /* Modernized */
        display: flex;
        justify-content: space-between; 
        align-items: center;
        flex-wrap: wrap; /* Rapi di mobile */
        gap: 20px;
    }
    
    /* Tombol .btn sudah di-style dari header */

    .article-share {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .article-share span {
        color: var(--text-secondary); /* Modernized */
        font-size: 0.9rem;
    }
    .share-link {
        color: var(--text-secondary); /* Modernized */
        font-size: 1.2rem;
        margin-left: 10px;
        transition: color 0.3s, transform 0.3s;
    }
    .share-link:hover {
        color: var(--accent-primary); /* Modernized */
        transform: scale(1.1);
    }

    /* -- RESPONSIVE -- */
    @media (max-width: 768px) {
        .article-title {
            font-size: 2rem;
        }
        .article-thumbnail-full {
            height: 250px; /* Lebih pendek di mobile */
        }
        .article-detail-header {
            padding: 40px 1rem 30px;
        }
        .article-content-wrapper {
            padding: 20px;
        }
        .article-footer {
            flex-direction: column; /* Stack tombol kembali dan share */
            align-items: flex-start; /* Ratakan ke kiri */
        }
    }
</style>

<div class="article-detail-header">
    <div class="article-detail-container">
        <h1 class="article-title"><?php echo $artikel->judul; ?></h1>
        <div class="article-meta-info">
            <span><i class="fa fa-user"></i> <?php echo $artikel->penulis; ?></span>
            <span><i class="fa fa-calendar"></i> <?php echo date('d F Y', strtotime($artikel->created_at)); ?></span>
            <span><i class="fa fa-eye"></i> <?php echo $artikel->views + 1; ?>x dibaca</span>
        </div>
    </div>
</div>

<div class="section article-detail-section">
    <div class="container">
        <div class="article-detail-container">
            <div class="article-content-wrapper">
                
                <?php if($artikel->thumbnail): ?>
                    <img src="<?php echo base_url('uploads/artikel/' . $artikel->thumbnail); ?>" alt="<?php echo $artikel->judul; ?>" class="article-thumbnail-full">
                <?php endif; ?>
                
                <div class="article-body">
                    <?php echo nl2br($artikel->isi); ?>
                </div>
                
                <div class="article-footer">
                    <a href="<?php echo base_url('artikel'); ?>" class="btn">
                        <i class="fa fa-arrow-left"></i> Kembali ke Daftar Artikel
                    </a>
                    
                    <div class="article-share">
                        <span>Bagikan: </span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo current_url(); ?>" target="_blank" class="share-link">
                            <i class="fa fa-facebook"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo current_url(); ?>&text=<?php echo urlencode($artikel->judul); ?>" target="_blank" class="share-link">
                            <i class="fa fa-twitter"></i>
                        </a>
                        <a href="https://wa.me/?text=<?php echo urlencode($artikel->judul . ' - ' . current_url()); ?>" target="_blank" class="share-link">
                            <i class="fa fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>