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

    /* Tombol "Kembali ke Galeri" (Modernized) */
    .gallery-breadcrumb {
        margin-bottom: 30px;
    }
    .gallery-breadcrumb a {
        color: var(--text-secondary); /* Modernized */
        text-decoration: none;
        transition: color 0.3s;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .gallery-breadcrumb a:hover {
        color: var(--accent-primary); /* Modernized */
    }

    /* Deskripsi Galeri (Modernized) */
    .gallery-description {
        margin-bottom: 40px;
        padding: 25px;
        background: var(--bg-secondary); /* Modernized */
        border: 1px solid var(--border-color); /* Modernized */
        border-left: 5px solid var(--accent-primary); /* Modernized */
        border-radius: 8px;
    }
    .gallery-description p {
        margin: 0;
        font-size: 1.1rem;
        line-height: 1.7;
        color: var(--text-primary); /* Modernized */
    }

    /* Kartu Foto (Modernized) */
    .photo-card {
        cursor: pointer;
        /* .card (dari header) sudah memberi shadow & border-radius */
        overflow: hidden; 
    }
    .photo-image-wrapper {
        position: relative;
        overflow: hidden;
    }
    .photo-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
        display: block; 
    }
    
    /* Overlay saat hover (Modernized) */
    .photo-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(24, 26, 27, 0.7); /* Modernized: Dark overlay */
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .photo-overlay-content {
        text-align: center;
        color: var(--text-primary); /* Modernized */
        transform: translateY(10px); /* Efek "muncul" */
        transition: transform 0.3s ease;
    }
    .photo-overlay-content .fa {
        font-size: 2rem;
        margin-bottom: 10px;
        color: var(--accent-primary); /* Modernized */
    }
    .photo-overlay-content p {
        margin: 0;
        font-weight: 500;
    }

    /* Efek Hover */
    .photo-card:hover .photo-image {
        transform: scale(1.05);
    }
    .photo-card:hover .photo-overlay {
        opacity: 1;
    }
    .photo-card:hover .photo-overlay-content {
        transform: translateY(0);
    }

    /* Footer kartu (tanggal) (Modernized) */
    .photo-card-footer {
        padding: 15px;
        text-align: center;
        background: var(--bg-secondary); /* Match card bg */
        border-top: 1px solid var(--border-color);
    }
    .photo-card-date {
        color: var(--text-secondary); /* Modernized */
        font-size: 0.85rem;
    }

    /* Status Kosong (Empty State) (Modernized) */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: var(--bg-secondary); /* Modernized */
        border-radius: 12px;
        border: 1px dashed var(--border-color); /* Modernized */
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .empty-state-icon-wrapper {
        width: 100px;
        height: 100px;
        background: var(--bg-primary); /* Modernized */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    .empty-state-icon {
        font-size: 2.5rem;
        color: var(--accent-primary); /* Modernized */
    }
    .empty-state h3 {
        color: var(--text-primary); /* Modernized */
        margin-bottom: 10px;
    }
    .empty-state p {
        color: var(--text-secondary); /* Modernized */
    }

    /* == LIGHTBOX MODERN (Modernized) == */
    .lightbox {
        display: none; /* Diubah oleh JS */
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(24, 26, 27, 0.9); /* Modernized */
        z-index: 9999;
        display: flex; /* <-- Ubah display di JS ke 'flex' */
        align-items: center;
        justify-content: center;
        opacity: 0; /* For fade-in */
        transition: opacity 0.3s ease;
    }
    
    .lightbox.active {
        opacity: 1;
    }

    .lightbox-content {
        position: relative;
        max-width: 90vw;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transform: scale(0.95); /* For pop-in */
        transition: transform 0.3s ease;
    }
    
    .lightbox.active .lightbox-content {
        transform: scale(1);
    }

    #lightbox-image {
        max-width: 100%;
        max-height: 80vh; /* Sisakan ruang untuk caption */
        object-fit: contain;
        border-radius: 8px; /* Softer edges */
    }
    
    #lightbox-caption {
        color: var(--text-primary); /* Modernized */
        text-align: center;
        margin-top: 15px;
        padding: 0 20px;
    }
    #lightbox-caption p {
        margin: 0;
        color: var(--text-secondary); /* Modernized */
    }

    /* Tombol Lightbox (Modernized) */
    .lightbox-button {
        position: fixed; /* Posisi relatif ke viewport */
        background: rgba(24, 26, 27, 0.5); /* Modernized */
        border: 1px solid var(--border-color);
        color: var(--text-primary); /* Modernized */
        font-size: 1.5rem;
        cursor: pointer;
        border-radius: 50%;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.3s, transform 0.3s;
    }
    .lightbox-button:hover {
        background: rgba(24, 26, 27, 0.8); /* Modernized */
        transform: scale(1.1);
    }

    .lightbox-close {
        top: 20px;
        right: 20px;
        font-size: 2rem; /* Ikon 'X' lebih besar */
    }
    
    .lightbox-prev {
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
    }
    .lightbox-next {
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
    }
    
    /* Responsive Lightbox */
    @media (max-width: 768px) {
        .lightbox-close {
            top: 10px;
            right: 10px;
            width: 40px;
            height: 40px;
        }
        .lightbox-prev, .lightbox-next {
            font-size: 1.2rem;
            width: 40px;
            height: 40px;
        }
        .lightbox-prev { left: 10px; }
        .lightbox-next { right: 10px; }
    }

</style>

<div class="hero page-hero">
    <div class="container">
        <h1><?php echo $galeri->judul; ?></h1>
        <p>Detail galeri foto kegiatan</p>
    </div>
</div>

<div class="section">
    <div class="container">
        <nav class="gallery-breadcrumb">
            <a href="<?php echo base_url('galeri'); ?>">
                <i class="fa fa-arrow-left"></i> Kembali ke Galeri
            </a>
        </nav>

        <?php if($galeri->deskripsi): ?>
        <div class="gallery-description">
            <p><?php echo $galeri->deskripsi; ?></p>
        </div>
        <?php endif; ?>

        <?php if(!empty($fotos)): ?>
            <div class="grid grid-3" id="photo-grid">
                <?php foreach($fotos as $index => $foto): ?>
                    <div class="card photo-card" onclick="openLightbox(<?php echo $index; ?>)">
                        <div class="photo-image-wrapper">
                            <img src="<?php echo base_url('uploads/gallery/' . $foto->file_name); ?>" 
                                 alt="<?php echo $galeri->judul; ?>" 
                                 class="photo-image"
                                 onerror="this.src='<?php echo base_url('assets/img/no-image.jpg'); ?>'">
                            
                            <div class="photo-overlay">
                                <div class="photo-overlay-content">
                                    <i class="fa fa-search-plus"></i>
                                    <p>Klik untuk memperbesar</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="photo-card-footer">
                            <small class="photo-card-date">
                                <i class="fa fa-calendar"></i> 
                                <?php echo date('d M Y', strtotime($foto->created_at)); ?>
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon-wrapper">
                    <i class="fa fa-image empty-state-icon"></i>
                </div>
                <h3>Belum Ada Foto</h3>
                <p>Belum ada foto dalam galeri ini.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div id="lightbox" class="lightbox" style="display: none; opacity: 0;"> <div class="lightbox-content">
        <button id="close-lightbox" class="lightbox-button lightbox-close">
            <i class="fa fa-times"></i>
        </button>
        
        <button id="prev-btn" class="lightbox-button lightbox-prev">
            <i class="fa fa-chevron-left"></i>
        </button>
        
        <img id="lightbox-image" src="" alt="">
        
        <button id="next-btn" class="lightbox-button lightbox-next">
            <i class="fa fa-chevron-right"></i>
        </button>
        
        <div id="lightbox-caption">
            <p>
                Foto <?php echo $galeri->judul; ?> - 
                <span id="lightbox-counter"></span>
            </p>
        </div>
    </div>
</div>

<script>
// Data foto dari PHP, pastikan ini ada
const photoData = <?php echo json_encode($fotos); ?>;
let currentIndex = 0;

const lightbox = document.getElementById('lightbox');
const lightboxImage = document.getElementById('lightbox-image');
const lightboxCounter = document.getElementById('lightbox-counter');
const closeBtn = document.getElementById('close-lightbox');
const nextBtn = document.getElementById('next-btn');
const prevBtn = document.getElementById('prev-btn');

function openLightbox(index) {
    if (!photoData || photoData.length === 0) return;
    currentIndex = index;
    updateLightbox();
    lightbox.style.display = 'flex';
    setTimeout(() => lightbox.classList.add('active'), 10); // Trigger fade-in
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    lightbox.classList.remove('active');
    setTimeout(() => {
        lightbox.style.display = 'none';
        document.body.style.overflow = 'auto';
    }, 300); // Match CSS transition time
}

function nextImage() {
    if (!photoData || photoData.length === 0) return;
    currentIndex = (currentIndex + 1) % photoData.length;
    updateLightbox();
}

function prevImage() {
    if (!photoData || photoData.length === 0) return;
    currentIndex = (currentIndex - 1 + photoData.length) % photoData.length;
    updateLightbox();
}

function updateLightbox() {
    if (!photoData || photoData.length === 0) return;
    const foto = photoData[currentIndex];
    lightboxImage.src = '<?php echo base_url('uploads/gallery/'); ?>' + foto.file_name;
    lightboxCounter.textContent = (currentIndex + 1) + ' dari ' + photoData.length;
}

// Event Listeners
if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
if (nextBtn) nextBtn.addEventListener('click', nextImage);
if (prevBtn) prevBtn.addEventListener('click', prevImage);

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    if (lightbox.style.display !== 'flex' || !lightbox.classList.contains('active')) return;
    
    switch(e.key) {
        case 'Escape':
            closeLightbox();
            break;
        case 'ArrowRight':
            nextImage();
            break;
        case 'ArrowLeft':
            prevImage();
            break;
    }
});

// Close lightbox when clicking on backdrop
if (lightbox) {
    lightbox.addEventListener('click', function(e) {
        // Pastikan klik adalah pada backdrop (.lightbox) dan bukan pada .lightbox-content atau isinya
        if (e.target === this) {
            closeLightbox();
        }
    });
}
</script>