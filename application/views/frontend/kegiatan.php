<style>
    /* Hero header untuk judul halaman (Modernized) */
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

    /* Kartu Kegiatan (Modernized) */
    .kegiatan-card-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    /* Efek hover pada gambar */
    .card:hover .kegiatan-card-image {
        transform: scale(1.05);
    }
    
    .kegiatan-card-fallback {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-primary) 100%); /* Modernized */
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--accent-primary); /* Modernized */
    }
    .kegiatan-card-fallback .fa {
        font-size: 3rem;
        opacity: 0.7;
    }
    
    .kegiatan-card-content {
        padding: 20px;
    }
    
    .kegiatan-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start; /* 'start' agar badge tidak loncat jika judul 2 baris */
        margin-bottom: 10px;
        gap: 15px; /* Jarak antara judul dan badge */
    }
    
    .kegiatan-card-title {
        margin: 0;
        font-size: 1.2rem;
        color: var(--text-primary); /* Modernized - Made primary text color */
        font-weight: 600;
        line-height: 1.4;
        transition: color 0.3s;
    }

    /* Judul berubah warna saat hover card */
    .card:hover .kegiatan-card-title {
        color: var(--accent-primary); /* Modernized */
    }
    
    .kegiatan-card-date-badge {
        background: var(--accent-primary); /* Modernized */
        color: var(--bg-secondary); /* Modernized */
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 600;
        flex-shrink: 0; /* Mencegah badge mengecil */
        text-align: center;
    }
    
    .kegiatan-card-location {
        margin-bottom: 15px;
        color: var(--text-secondary); /* Modernized */
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .kegiatan-card-description {
        color: var(--text-secondary); /* Modernized - Softer text for description */
        font-size: 0.95rem;
        line-height: 1.6;
    }
    
    .kegiatan-card-footer {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid var(--border-color); /* Modernized */
    }
    
    .kegiatan-card-status {
        font-size: 0.85rem;
        font-weight: 500;
    }
    /* Pewarnaan status dinamis (Modernized) */
    .status-upcoming {
        color: var(--accent-primary); /* Modernized */
    }
    .status-past {
        color: var(--text-secondary); /* Modernized */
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

</style>

<div class="hero page-hero">
    <div class="container">
        <h1>Kegiatan & Agenda</h1>
        <p>Jadwal dan informasi kegiatan terbaru DKR Sawangan</p>
    </div>
</div>

<div class="section">
    <div class="container">
        <h2 class="section-title">Kegiatan Mendatang</h2>
        
        <?php if(empty($mendatang)): ?>
            <div class="empty-state">
                <div class="empty-state-icon-wrapper">
                    <i class="fa fa-calendar-times-o empty-state-icon"></i>
                </div>
                <h3>Belum ada kegiatan yang dijadwalkan</h3>
                <p>Stay tuned untuk informasi kegiatan terbaru!</p>
            </div>
        <?php else: ?>
            <div class="grid grid-3">
                <?php foreach($mendatang as $item): ?>
                    <div class="card">
                        <?php if($item->foto): ?>
                            <img src="<?php echo base_url('uploads/kegiatan/' . $item->foto); ?>" alt="<?php echo $item->nama_kegiatan; ?>" class="kegiatan-card-image">
                        <?php else: ?>
                            <div class="kegiatan-card-fallback">
                                <i class="fa fa-calendar"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="kegiatan-card-content">
                            <div class="kegiatan-card-header">
                                <h3 class="kegiatan-card-title"><?php echo $item->nama_kegiatan; ?></h3>
                                <span class="kegiatan-card-date-badge">
                                    <?php echo date('d', strtotime($item->tanggal)); ?>
                                    <br>
                                    <?php echo date('M', strtotime($item->tanggal)); ?>
                                </span>
                            </div>
                            
                            <div class="kegiatan-card-location">
                                <i class="fa fa-map-marker"></i> <span><?php echo $item->lokasi ?: 'Lokasi akan diumumkan'; ?></span>
                            </div>
                            
                            <p class="kegiatan-card-description">
                                <?php echo character_limiter($item->deskripsi, 120); ?>
                            </p>
                            
                            <div class="kegiatan-card-footer">
                                <small class="kegiatan-card-status status-upcoming">
                                    <i class="fa fa-clock-o"></i> Akan dilaksanakan
                                </small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>


<div class="section">
    <div class="container">
        <h2 class="section-title">Riwayat Kegiatan</h2>
        
        <?php if(empty($terlaksana)): ?>
            <div class="empty-state">
                <div class="empty-state-icon-wrapper">
                    <i class="fa fa-history empty-state-icon"></i> 
                </div>
                <h3>Belum ada riwayat kegiatan</h3>
                <p>Kegiatan yang telah selesai akan tampil di sini.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-3">
                <?php foreach($terlaksana as $item): ?>
                    <div class="card" style="opacity: 0.75;">
                        <?php if($item->foto): ?>
                            <img src="<?php echo base_url('uploads/kegiatan/' . $item->foto); ?>" alt="<?php echo $item->nama_kegiatan; ?>" class="kegiatan-card-image">
                        <?php else: ?>
                            <div class="kegiatan-card-fallback">
                                <i class="fa fa-calendar-check-o"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="kegiatan-card-content">
                            <div class="kegiatan-card-header">
                                <h3 class="kegiatan-card-title"><?php echo $item->nama_kegiatan; ?></h3>
                                <span class="kegiatan-card-date-badge" style="opacity: 0.8;">
                                    <?php echo date('d', strtotime($item->tanggal)); ?>
                                    <br>
                                    <?php echo date('M', strtotime($item->tanggal)); ?>
                                </span>
                            </div>
                            
                            <div class="kegiatan-card-location">
                                <i class="fa fa-map-marker"></i> <span><?php echo $item->lokasi ?: 'Lokasi akan diumumkan'; ?></span>
                            </div>
                            
                            <p class="kegiatan-card-description">
                                <?php echo character_limiter($item->deskripsi, 120); ?>
                            </p>
                            
                            <div class="kegiatan-card-footer">
                                <small class="kegiatan-card-status status-past">
                                    <i class="fa fa-check-circle"></i> Telah dilaksanakan
                                </small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>