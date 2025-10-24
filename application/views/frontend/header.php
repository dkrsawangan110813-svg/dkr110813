<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pengaturan) ? $pengaturan->nama_website : 'DKR Sawangan' ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <style>
        /* == PALET WARNA MODERN & ELEGAN (DARK THEME) == */
        :root {
            /* Latar Belakang */
            --bg-primary: #181A1B;       /* Charcoal/Soft Black (Latar belakang utama halaman) */
            --bg-secondary: #242628;    /* Dark Gray (Latar belakang Navbar, Card, Footer) */

            /* Aksen (Muted Gold & Cream) */
            --accent-primary: #C0A062;  /* Muted Gold (Tombol, Link Aktif, Aksen UI) */
            --accent-hover: #D4B47C;    /* Muted Gold (Versi hover) */

            /* Tipografi */
            --text-primary: #EAE0C8;    /* Cream/Soft White (Teks utama, Judul) */
            --text-secondary: #A0A0A0; /* Abu-abu muda (Teks sekunder, link non-aktif) */
            
            /* Lain-lain */
            --border-color: #383B3E;    /* Garis batas/border yang halus */
            --shadow-color: rgba(0, 0, 0, 0.3); /* Bayangan untuk di atas latar gelap */
        }
        
        /* == CSS RESET & BODY == */
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body { 
            font-family: 'Montserrat', sans-serif; /* Font baru */
            line-height: 1.6;
            background-color: var(--bg-primary); /* Latar belakang dark */
            color: var(--text-primary); /* Teks utama cerah */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: 70px; /* Jarak dari fixed navbar */
            -webkit-font-smoothing: antialiased; /* Teks lebih halus di dark mode */
            -moz-osx-font-smoothing: grayscale;
        }

        /* Wrapper untuk konten utama (agar footer menempel di bawah) */
        .main-content {
            flex: 1;
        }
        
        /* == NAVBAR MODERN == */
        .navbar {
            background: var(--bg-secondary);
            /* Bayangan (shadow) yang halus di dark mode */
            box-shadow: 0 4px 12px var(--shadow-color); 
            border-bottom: 1px solid var(--border-color); /* Garis batas halus */
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            height: 70px;
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 100%;
        }
        
        /* == LOGO == */
        .logo { 
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        
        .logo img {
            height: 45px;
            width: auto;
            display: block;
            /* Filter agar logo putih/terang terlihat bagus di dark mode */
            /* filter: brightness(0) invert(1); */ 
            /* Hapus komentar di atas jika logo Anda gelap dan perlu di-invert */
        }
        
        /* == NAVIGASI MENU == */
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }
        
        .nav-link {
            text-decoration: none;
            color: var(--text-secondary); /* Warna teks link non-aktif */
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
            padding: 5px 0;
        }

        /* Efek 'grow underline' saat hover */
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0%;
            height: 2px;
            background: var(--accent-primary); /* Aksen Muted Gold */
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: var(--text-primary); /* Saat di-hover, jadi cerah */
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }
        
        /* Style 'active' yang baru */
        .nav-link.active {
            color: var(--accent-primary); /* Teks aktif pakai warna gold */
            font-weight: 600;
        }

        /* == TOMBOL CTA (Kontak) == */
        .nav-cta {
            background: var(--accent-primary);
            color: var(--bg-secondary); /* Teks gelap di atas tombol gold */
            padding: 10px 24px;
            border-radius: 999px; /* Bentuk "Pill" */
            font-weight: 600;
            transition: all 0.3s ease;
            line-height: 1.5;
            border: 1px solid var(--accent-primary);
        }
        
        .nav-cta:hover {
            background: var(--accent-hover);
            color: var(--bg-secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px var(--shadow-color);
        }

        /* Tombol CTA yang aktif (model outline) */
        .nav-cta.active {
            color: var(--accent-primary);
            background: transparent;
            border: 1px solid var(--accent-primary);
        }
        .nav-cta.active:hover {
            color: var(--bg-secondary);
            background: var(--accent-hover);
            border-color: var(--accent-hover);
        }

        .nav-cta::after {
            display: none; /* Tombol tidak perlu underline */
        }

        /* == STYLE GENERIC (UPDATE) == */
        /* Style ini akan digunakan oleh file-file lain */
        
        .hero {
            /* Gradient dark-to-dark yang subtle */
            background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-primary) 100%);
            color: var(--text-primary);
            padding: 100px 1rem 80px;
            text-align: center;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .section { padding: 60px 0; }
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            font-size: 2.5rem;
            color: var(--text-primary); /* Teks cerah */
        }
        .grid { display: grid; gap: 2rem; }
        .grid-3 { grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); }
        
        .card {
            background: var(--bg-secondary);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 12px var(--shadow-color);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 8px 20px var(--shadow-color);
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: var(--accent-primary);
            color: var(--bg-primary); /* Teks gelap di atas tombol gold */
            text-decoration: none;
            border-radius: 999px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .btn:hover { 
            background: var(--accent-hover); 
            transform: translateY(-2px);
            box-shadow: 0 4px 10px var(--shadow-color);
        }
        
        .footer {
            background: var(--bg-secondary);
            color: var(--text-secondary); /* Teks abu-abu di footer */
            padding: 40px 0;
            margin-top: auto; /* Footer menempel di bawah */
            border-top: 1px solid var(--border-color);
        }
        
        /* == MOBILE MENU == */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-primary); /* Ikon cerah */
        }
        
        @media (max-width: 768px) {
            body {
                padding-top: 60px; /* Navbar mobile lebih pendek */
            }
            .navbar, .nav-container {
                height: 60px;
            }
            .logo img {
                height: 35px; /* Logo lebih kecil di mobile */
            }

            .mobile-menu-btn {
                display: block;
            }
            
            .nav-menu {
                display: none;
                position: absolute;
                top: 60px; /* Tepat di bawah navbar mobile */
                left: 0;
                width: 100%;
                background: var(--bg-secondary);
                flex-direction: column;
                padding: 1rem;
                box-shadow: 0 10px 20px var(--shadow-color);
                border-top: 1px solid var(--border-color);
                gap: 1rem;
                align-items: stretch;
            }

            .nav-menu li {
                width: 100%;
            }

            .nav-link, 
            .nav-cta {
                display: block;
                text-align: center;
                padding: 12px;
            }
            
            /* Di mobile, CTA tidak perlu bentuk pill */
            .nav-cta,
            .nav-cta.active {
                border-radius: 8px; 
            }

            .nav-link:hover::after, .nav-link.active::after {
                width: 50%;
            }

            .nav-cta:hover {
                transform: none; /* Matikan efek hover di mobile */
                box-shadow: none;
            }
            
            .nav-menu.active {
                display: flex;
            }
            
            .section-title { font-size: 2rem; }
            
            .footer > .container > div {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    
    <nav class="navbar">
        <div class="nav-container">
            <a href="<?php echo base_url(); ?>" class="logo">
                <img src="<?php echo base_url('uploads/logo/' . $pengaturan->logo); ?>" alt="Logo <?php echo isset($pengaturan) ? $pengaturan->nama_website : 'DKR Sawangan' ?>">
            </a>

            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fa fa-bars"></i>
            </button>
            
            <?php 
                $segment1 = $this->uri->segment(1); 
            ?>
            
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?php echo base_url(); ?>" class="nav-link <?php echo (empty($segment1)) ? 'active' : ''; ?>">Beranda</a></li>
                
                <li><a href="<?php echo base_url('tentang'); ?>" class="nav-link <?php echo ($segment1 == 'tentang') ? 'active' : ''; ?>">Tentang</a></li>
                
                <li><a href="<?php echo base_url('pengurus'); ?>" class="nav-link <?php echo ($segment1 == 'pengurus') ? 'active' : ''; ?>">Pengurus</a></li>
                <li><a href="<?php echo base_url('galeri'); ?>" class="nav-link <?php echo ($segment1 == 'galeri') ? 'active' : ''; ?>">Galeri</a></li>
                <li><a href="<?php echo base_url('kegiatan'); ?>" class="nav-link <?php echo ($segment1 == 'kegiatan') ? 'active' : ''; ?>">Kegiatan</a></li>
                <li><a href="<?php echo base_url('artikel'); ?>" class="nav-link <?php echo ($segment1 == 'artikel') ? 'active' : ''; ?>">Artikel</a></li>
                
                <li><a href="<?php echo base_url('kontak'); ?>" class="nav-link nav-cta <?php echo ($segment1 == 'kontak') ? 'active' : ''; ?>">Kontak</a></li>
            </ul>
            </div>
    </nav>

    <main class="main-content">
        
        </main>
    
    <script>
        // Ambil elemen tombol dan menu
        const menuBtn = document.getElementById('mobileMenuBtn');
        const navMenu = document.getElementById('navMenu');
        
        // Pastikan elemennya ada sebelum menambahkan event listener
        if (menuBtn && navMenu) {
            menuBtn.addEventListener('click', () => {
                // Toggle class 'active' di menu <ul class="nav-menu">
                navMenu.classList.toggle('active');
                
                // Ganti ikon burger (fa-bars) jadi 'X' (fa-times)
                const icon = menuBtn.querySelector('i');
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-times');
            });
        }
    </script>

</body>
</html>