<style>
    /* Hero header untuk judul halaman (Modernized) */
    /* Styling utama untuk .hero sudah ada di file header */
    /* Kita hanya perlu menimpa warna teks di sini */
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

    /* Wrapper untuk konten (format esai/prosa) (Modernized) */
    .prose-wrapper {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .prose-title {
        color: var(--accent-primary); /* Modernized */
        margin-bottom: 20px;
        font-size: 2rem;
        font-weight: 600;
    }
    
    .prose-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--text-primary); /* Modernized */
        margin-bottom: 30px;
    }
    
    /* Grid Visi & Misi (Modernized) */
    .vision-mission-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        margin: 50px 0;
    }
    
    /* Mengubah Visi & Misi menjadi "Card" */
    .vision-block,
    .mission-block {
        background: var(--bg-secondary);
        border-radius: 12px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 12px var(--shadow-color);
        padding: 2rem; /* Menambahkan padding internal */
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .vision-block:hover,
    .mission-block:hover {
        transform: translateY(-5px); 
        box-shadow: 0 8px 20px var(--shadow-color);
    }
    
    .block-title {
        color: var(--accent-primary); /* Modernized */
        margin-bottom: 15px;
        font-size: 1.5rem;
        font-weight: 600;
    }
    
    .block-text {
        line-height: 1.7;
        color: var(--text-secondary); /* Modernized */
    }

    /* Styling khusus untuk 'misi' yang menggunakan nl2br */
    .mission-list {
        /* Memastikan line break (br) dihormati dengan baik */
        line-height: 1.8;
    }

    /* Responsive untuk Visi/Misi */
    @media (max-width: 768px) {
        .vision-mission-grid {
            grid-template-columns: 1fr; /* Stack di mobile */
            gap: 30px;
        }
        .prose-title {
            font-size: 1.8rem;
        }
    }

</style>

<div class="hero page-hero">
    <div class="container">
        <h1>Tentang DKR Sawangan</h1>
        <p>Profil, Visi, dan Misi Organisasi Kami</p>
    </div>
</div> 

<div class="section">
    <div class="container">
        <div class="prose-wrapper">
            <h2 class="prose-title">Profil DKR Sawangan</h2>
            <p class="prose-text">DKR Sawangan adalah singkatan dari Dewan Kerja Ranting Sawangan, yaitu badan kelengkapan Kwartir Ranting Gerakan Pramuka Kecamatan Sawangan. Badan ini beranggotakan Pramuka Penegak dan Pandega yang bertugas sebagai wadah pembinaan kepemimpinan serta pengelola kegiatan untuk rekan-rekan seusianya di wilayah Sawangan.</p>
            
            <div class="vision-mission-grid">
                <div class="vision-block">
                    <h3 class="block-title">Visi</h3>
                    <p class="block-text"><?= $pengaturan->visi; ?></p>
                </div>
                
                <div class="mission-block">
                    <h3 class="block-title">Misi</h3>
                    <div class="block-text mission-list">
                        <?= nl2br($pengaturan->misi); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>