<style>
    /* Hero header untuk judul halaman (Modernized) */
    /* .hero styling comes from header */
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
    .page-intro-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .page-intro-text {
        font-size: 1.1rem;
        color: var(--text-secondary); /* Modernized */
        max-width: 600px;
        margin: -1.5rem auto 0; /* Tarik ke atas sedikit */
        line-height: 1.6;
    }

    /* Kontrol Filter (Modernized) */
    .filter-controls {
        text-align: center;
        margin-bottom: 30px;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
    }
    .filter-btn {
        padding: 8px 16px;
        background: transparent;
        border: 1px solid var(--border-color); /* Modernized */
        color: var(--text-secondary); /* Modernized */
        border-radius: 999px; /* Pill shape */
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s;
        font-size: 0.9rem;
    }
    .filter-btn.active,
    .filter-btn:hover {
        background: var(--accent-primary); /* Modernized */
        border-color: var(--accent-primary); /* Modernized */
        color: var(--bg-secondary); /* Modernized */
    }

    /* Kartu Pengurus (Modernized) */
    .pengurus-item {
        /* .card (from header) provides base styles */
        /* Styles for filter/scroll animation are in <script> */
    }
    
    .team-card-image-wrapper {
        position: relative;
    }
    .team-card-image {
        width: 100%;
        height: 300px;
        object-fit: cover;
    }
    .team-card-fallback {
        width: 100%;
        height: 300px;
        /* Subtle dark gradient, matches hero */
        background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-primary) 100%); /* Modernized */
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--accent-primary); /* Modernized */
    }
    .team-card-fallback .fa {
        font-size: 4rem;
        opacity: 0.7;
    }
    .team-card-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--accent-primary); /* Modernized */
        color: var(--bg-secondary); /* Modernized */
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    
    .team-card-content {
        padding: 25px;
        text-align: center;
    }
    .team-card-name {
        margin: 0 0 8px 0;
        color: var(--text-primary); /* Modernized */
        font-size: 1.3rem;
        font-weight: 600;
    }
    .team-card-role {
        color: var(--accent-primary); /* Modernized */
        font-weight: 600;
        margin: 0 0 15px 0;
        font-size: 1.1rem;
    }
    .team-card-bio {
        color: var(--text-secondary); /* Modernized */
        line-height: 1.6;
        margin-bottom: 20px;
        font-size: 0.95rem;
    }
    .team-social-links {
        display: flex;
        justify-content: center;
        gap: 20px;
    }
    .team-social-link {
        color: var(--text-secondary); /* Modernized */
        text-decoration: none;
        transition: color 0.3s, transform 0.3s;
    }
    .team-social-link .fa {
        font-size: 1.3rem;
    }
    .team-social-link:hover {
        color: var(--accent-primary); /* Modernized */
        transform: scale(1.1);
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

    /* Blok Statistik (Modernized) */
    .stats-block {
        margin-top: 60px;
        padding: 40px;
        background: var(--bg-secondary); /* Modernized */
        border-radius: 15px;
        border: 1px solid var(--border-color);
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
        text-align: center;
    }
    .stat-item {
        /* Pembungkus statistik */
    }
    .stat-number {
        font-size: 2.5rem;
        color: var(--accent-primary); /* Modernized */
        margin: 0;
        font-weight: 700;
    }
    .stat-label {
        color: var(--text-secondary); /* Modernized */
        margin: 10px 0 0 0;
        font-size: 1rem;
    }

    /* Style dari <script> Anda */
    .pengurus-item.hidden {
        /* We use JS to hide, but let's add a smooth transition */
        transition: opacity 0.4s ease, transform 0.4s ease;
        opacity: 0;
        transform: scale(0.95);
        display: none; /* Fallback */
    }
    
    /* Modify JS animation slightly for better exit */
    .pengurus-item.animate-in {
        opacity: 1;
        transform: translateY(0);
    }
    .pengurus-item.animate-out {
        opacity: 0;
        transform: translateY(20px);
    }

</style>

<div class="hero page-hero">
    <div class="container">
        <h1>Struktur Pengurus</h1>
        <p>Kenali tim pengurus DKR Sawangan periode 2024-2026</p>
    </div>
</div>

<div class="section">
    <div class="container">
        <div class="page-intro-header">
            <h2 class="section-title">Tim Pengurus DKR Sawangan</h2>
            <p class="page-intro-text">
                Berikut adalah susunan pengurus Dewan Kerja Ranting Sawangan yang siap melayani dan membina generasi muda.
            </p>
        </div>

        <?php if(!empty($pengurus)): ?>
        
            <div class="filter-controls">
                <button class="filter-btn active" data-filter="all">Semua Bidang</button>
                <?php 
                // Logika untuk mengambil bidang unik dari blok statistik Anda
                $bidang_unique = [];
                foreach($pengurus as $p) {
                    if (!in_array($p->bidang, $bidang_unique)) {
                        $bidang_unique[] = $p->bidang;
                    }
                }
                sort($bidang_unique); // Urutkan A-Z
                
                foreach($bidang_unique as $bidang): 
                    if(!empty($bidang)): // Pastikan bidang tidak kosong
                ?>
                    <button class="filter-btn" data-filter="<?php echo strtolower($bidang); ?>">
                        <?php echo htmlspecialchars($bidang); ?>
                    </button>
                <?php 
                    endif;
                endforeach; 
                ?>
            </div>

            <div class="grid grid-3" id="pengurus-container">
                <?php foreach($pengurus as $item): ?>
                    <div class="card pengurus-item" data-bidang="<?php echo strtolower($item->bidang); ?>">
                        <div class="team-card-image-wrapper">
                            <?php if($item->foto): ?>
                                <img src="<?php echo base_url('uploads/pengurus/' . $item->foto); ?>" 
                                     alt="<?php echo $item->nama; ?>" 
                                     class="team-card-image">
                            <?php else: ?>
                                <div class="team-card-fallback">
                                    <i class="fa fa-user"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="team-card-badge">
                                <?php echo $item->bidang; ?>
                            </div>
                        </div>
                        
                        <div class="team-card-content">
                            <h3 class="team-card-name">
                                <?php echo $item->nama; ?>
                            </h3>
                            
                            <p class="team-card-role">
                                <?php echo $item->jabatan; ?>
                            </p>
                            
                            <?php if($item->bio): ?>
                                <p class="team-card-bio">
                                    <?php 
                                    // Manual character limiter fallback
                                    if (strlen($item->bio) > 100) {
                                        echo substr($item->bio, 0, 100) . '...';
                                    } else {
                                        echo $item->bio;
                                    }
                                    ?>
                                </p>
                            <?php endif; ?>
                            
                            <div class="team-social-links">
                                <?php if($item->telepon): ?>
                                    <a href="https://wa.me/<?php echo $item->telepon; ?>" 
                                       target="_blank" 
                                       class="team-social-link"
                                       title="Hubungi via WhatsApp">
                                        <i class="fa fa-whatsapp"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <?php if($item->email): ?>
                                    <a href="mailto:<?php echo $item->email; ?>" 
                                       class="team-social-link"
                                       title="Kirim Email">
                                        <i class="fa fa-envelope"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="stats-block">
                <div class="stats-grid">
                    <div class="stat-item">
                        <h3 class="stat-number"><?php echo count($pengurus); ?></h3>
                        <p class="stat-label">Total Pengurus</p>
                    </div>
                    <div class="stat-item">
                        <h3 class="stat-number">
                            <?php echo count($bidang_unique); // Menggunakan variabel dari atas ?>
                        </h3>
                        <p class="stat-label">Bidang</p>
                    </div>
                    <div class="stat-item">
                        <h3 class="stat-number">2024-2026</h3>
                        <p class="stat-label">Periode</p>
                    </div>
                </div>
            </div>
            
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon-wrapper">
                    <i class="fa fa-users empty-state-icon"></i>
                </div>
                <h3>Data Pengurus Belum Tersedia</h3>
                <p>Informasi struktur pengurus sedang dalam proses pembaruan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const pengurusItems = document.querySelectorAll('.pengurus-item');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            pengurusItems.forEach(item => {
                // We use 'display: none' for filtering as it's more reliable
                // The IntersectionObserver handles the entry animation
                if (filter === 'all') {
                    item.style.display = '';
                } else {
                    if (item.getAttribute('data-bidang').includes(filter)) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                }
            });
        });
    });
    
    // Add animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target); // Hentikan observasi setelah animasi
            }
        });
    }, observerOptions);
    
    pengurusItems.forEach(item => {
        // Set style awal untuk animasi
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(item);
    });
});
</script>