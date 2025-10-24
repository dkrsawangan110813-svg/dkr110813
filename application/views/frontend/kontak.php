<style>
    /* Hero header untuk judul halaman (Modernized) */
    .page-hero {
        background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-primary) 100%); /* Modernized */
        padding: 60px 1rem 40px;
        text-align: center;
        border-bottom: 1px solid var(--border-color);
    }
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

    /* Wrapper untuk konten utama (max-width) */
    .contact-wrapper {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .contact-intro {
        text-align: center;
        margin-bottom: 50px;
    }
    .contact-intro h2 {
        color: var(--accent-primary); /* Modernized */
        margin-bottom: 20px;
        font-size: 2rem;
    }
    .contact-intro p {
        font-size: 1.1rem;
        color: var(--text-secondary); /* Modernized */
        line-height: 1.6;
    }

    /* Grid untuk info kontak (Email, Alamat) (Modernized) */
    .contact-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }
    
    .contact-card {
        /* .card (dari header) sudah memberi shadow/border */
        text-align: center;
        padding: 30px;
        /* transition and hover effects are inherited from .card */
    }
    
    .contact-icon-circle {
        width: 60px;
        height: 60px;
        background: var(--accent-primary); /* Modernized */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    .contact-icon-circle .fa {
        color: var(--bg-secondary); /* Modernized */
        font-size: 1.5rem;
    }
    
    .contact-card-title {
        margin-bottom: 10px;
        font-size: 1.3rem;
        color: var(--text-primary); /* Modernized */
    }
    .contact-card-link {
        color: var(--text-secondary); /* Modernized */
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }
    .contact-card-link:hover {
        color: var(--accent-primary); /* Modernized */
    }
    .contact-card-text {
        color: var(--text-secondary); /* Modernized */
        margin: 0;
    }

    /* Bagian Sosial Media (Modernized) */
    .contact-socials {
        text-align: center;
        margin-bottom: 50px;
    }
    .contact-socials-title {
        margin-bottom: 20px;
        font-size: 1.3rem;
        color: var(--text-primary); /* Modernized */
    }
    .contact-social-links {
        display: flex;
        justify-content: center;
        gap: 20px;
    }
    .contact-social-link {
        width: 50px;
        height: 50px;
        background: var(--accent-primary); /* Modernized */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--bg-secondary); /* Modernized */
        text-decoration: none;
        transition: all 0.3s ease;
    }
    .contact-social-link .fa {
        font-size: 1.5rem;
    }
    .contact-social-link:hover {
        background: var(--accent-hover); /* Modernized */
        transform: scale(1.1);
    }

    /* Google Maps (Modernized) */
    .contact-map-wrapper {
        margin-bottom: 50px;
        overflow: hidden; 
        border-radius: 10px;
        border: 1px solid var(--border-color); /* Modernized */
    }
    .contact-map-iframe {
        border: 0;
        width: 100%;
        height: 400px;
        display: block; 
        /* Filter dihapus untuk warna asli */
    }

    /* Formulir Kontak (Modernized) */
    .contact-form-card {
        /* .card (dari header) sudah memberi shadow/border */
        padding: 30px;
    }
    .form-title {
        text-align: center;
        margin-bottom: 30px;
        font-size: 1.5rem;
        color: var(--text-primary); /* Modernized */
    }
    
    .form-grid-2col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .form-input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid var(--border-color); /* Modernized */
        border-radius: 8px;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.95rem;
        transition: border-color 0.3s, box-shadow 0.3s;
        background-color: var(--bg-primary); /* Modernized */
        color: var(--text-primary); /* Modernized */
    }
    .form-input::placeholder {
        color: var(--text-secondary); /* Modernized */
        opacity: 0.7;
    }
    .form-input:focus {
        outline: none;
        border-color: var(--accent-primary); /* Modernized */
        box-shadow: 0 0 0 3px rgba(192, 160, 98, 0.2); /* Modernized - Accent color shadow */
    }
    
    textarea.form-input {
        resize: vertical;
        margin-bottom: 20px;
    }
    
    .form-submit-wrapper {
        text-align: center;
    }
    /* .btn and .btn-full-width are styled from header */
    .btn-full-width .fa {
        margin-right: 8px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-grid-2col {
            grid-template-columns: 1fr; /* Stack di mobile */
            gap: 15px;
            margin-bottom: 15px;
        }
        .contact-form-card {
            padding: 20px;
        }
    }

</style>

<div class="hero page-hero">
    <div class="container">
        <h1>Kontak Kami</h1>
        <p>Hubungi DKR Sawangan untuk informasi lebih lanjut</p>
    </div>
</div>

<div class="section">
    <div class="container">
        <div class="contact-wrapper">
            <div class="contact-intro">
                <h2>Get in Touch</h2>
                <p>
                    Silakan hubungi kami melalui informasi kontak di bawah ini atau kirim pesan langsung melalui formulir.
                </p>
            </div>
            
            <div class="contact-info-grid">
                
                <div class="card contact-card">
                    <div class="contact-icon-circle">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <h3 class="contact-card-title">Email</h3>
                    <a href="mailto:<?= $pengaturan->email; ?>" class="contact-card-link">
                        <?= $pengaturan->email; ?>
                    </a>
                </div>

                <div class="card contact-card">
                    <div class="contact-icon-circle">
                        <i class="fa fa-map-marker"></i>
                    </div>
                    <h3 class="contact-card-title">Alamat</h3>
                    <p class="contact-card-text">Kecamatan Sawangan, Kabupaten Magelang</p>
                </div>
            </div>
            
            <div class="contact-socials">
                <h3 class="contact-socials-title">Follow Kami di Media Sosial</h3>
                <div class="contact-social-links">
                    <a href="<?= $pengaturan->wa; ?>" target="_blank" class="contact-social-link" title="WhatsApp">
                        <i class="fa fa-whatsapp"></i>
                    </a>
                    <a href="<?= $pengaturan->instagram; ?>" target="_blank" class="contact-social-link" title="Instagram">
                        <i class="fa fa-instagram"></i>
                    </a>
                </div>
            </div>

            <div class="contact-map-wrapper">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31652.83989912061!2d110.33939384779607!3d-7.398937070118501!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a01a3ea306161%3A0x4027a76e3528b30!2sSawangan%2C%20Magelang%20Regency%2C%20Central%20Java!5e0!3m2!1sen!2sid!4v1729424888257!5m2!1sen!2sid"
                    class="contact-map-iframe" 
                    allowfullscreen="" loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</div>