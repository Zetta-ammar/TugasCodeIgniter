<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Baca - Space Baru</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Plus Jakarta Sans & Space Grotesk (Font Khas Gen Z) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <style>
        /* Define Theme Variables */
        :root {
            --bg-color: #05070f;
            --text-color: #f8fafc;
            --card-bg: rgba(255, 255, 255, 0.02);
            --card-border: rgba(255, 255, 255, 0.06);
            --input-bg: rgba(255, 255, 255, 0.03);
            --input-border: rgba(255, 255, 255, 0.1);
            --text-muted: #94a3b8;
            --modal-bg: #0b0f19;
            --modal-border: rgba(255, 255, 255, 0.1);
            --navbar-bg: rgba(5, 7, 15, 0.8);
            --border-line: rgba(255, 255, 255, 0.05);
            --glow-opacity: 0.15;
            --btn-secondary-border: rgba(255, 255, 255, 0.2);
            --btn-secondary-text: #ffffff;
        }

        /* Light Mode Variables Override */
        [data-theme="light"] {
            --bg-color: #f8fafc;
            --text-color: #0f172a;
            --card-bg: #ffffff;
            --card-border: rgba(15, 23, 42, 0.08);
            --input-bg: #f1f5f9;
            --input-border: rgba(15, 23, 42, 0.1);
            --text-muted: #64748b;
            --modal-bg: #ffffff;
            --modal-border: rgba(0, 0, 0, 0.1);
            --navbar-bg: rgba(248, 250, 252, 0.8);
            --border-line: rgba(15, 23, 42, 0.08);
            --glow-opacity: 0.05;
            --btn-secondary-border: rgba(15, 23, 42, 0.2);
            --btn-secondary-text: #0f172a;
        }

        /* Base Styling */
        body { 
            background-color: var(--bg-color); 
            color: var(--text-color); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        h1, h2, h3, h4, .brand-font {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
        }

        /* Glow Ornaments */
        .glow-bg {
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(168, 85, 247, var(--glow-opacity)) 0%, rgba(0,0,0,0) 70%);
            border-radius: 50%;
            z-index: -1;
            filter: blur(40px);
            transition: background 0.3s ease;
        }

        /* Navbar: Clean Minimalist */
        .navbar-genz {
            background-color: var(--navbar-bg) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-line);
            padding: 20px 0;
            transition: background-color 0.3s ease, border-bottom 0.3s ease;
        }
        .logo-text {
            font-size: 1.5rem;
            letter-spacing: -1px;
            background: linear-gradient(to right, #a855f7, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Toggle Button Theme Style */
        .theme-toggle-btn {
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            color: var(--text-color);
            padding: 8px 16px;
            border-radius: 100px;
            font-weight: 600;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .theme-toggle-btn:hover {
            border-color: #a855f7;
            box-shadow: 0 0 10px rgba(168, 85, 247, 0.2);
        }

        /* Bento Grid Layout */
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        /* Bento Card - Glassmorphism */
        .bento-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 32px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .bento-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            border-radius: 24px;
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.08), rgba(236, 72, 153, 0.08));
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 0;
        }
        .bento-card:hover {
            transform: scale(1.02) translateY(-4px);
            border-color: rgba(168, 85, 247, 0.4);
            box-shadow: 0 20px 40px rgba(168, 85, 247, 0.08);
        }
        .bento-card:hover::before {
            opacity: 1;
        }
        .bento-card > * {
            position: relative;
            z-index: 1;
        }

        /* Khusus Artikel Pertama (Hero Bento) agar Menjadi Spotlight */
        .hero-bento {
            grid-column: span 2;
            border: 1px solid rgba(168, 85, 247, 0.2);
        }

        /* Bento Card untuk Form Input */
        .feedback-bento {
            grid-column: span 1;
            border: 1px solid rgba(236, 72, 153, 0.2);
        }

        /* Badge Estetik */
        .badge-tag {
            background: rgba(168, 85, 247, 0.12);
            color: #d8b4fe;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 100px;
            border: 1px solid rgba(168, 85, 247, 0.25);
            width: fit-content;
        }
        [data-theme="light"] .badge-tag {
            color: #7c3aed;
            background: rgba(124, 58, 237, 0.08);
            border-color: rgba(124, 58, 237, 0.2);
        }

        /* Judul Artikel */
        .title-article {
            font-size: 1.6rem;
            line-height: 1.3;
            letter-spacing: -0.5px;
            color: var(--text-color);
            margin-top: 15px;
        }

        /* Form Controls Gen Z Style */
        .input-genz {
            background: var(--input-bg) !important;
            border: 1px solid var(--input-border) !important;
            color: var(--text-color) !important;
            border-radius: 16px !important;
            padding: 12px 18px !important;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        .input-genz::placeholder {
            color: var(--text-muted);
            opacity: 0.6;
        }
        .input-genz:focus {
            border-color: #ec4899 !important;
            box-shadow: 0 0 15px rgba(236, 72, 153, 0.15) !important;
            background: var(--card-bg) !important;
        }

        /* Button Neon Glow */
        .btn-neon {
            background: linear-gradient(135deg, #a855f7 0%, #ec4899 100%);
            color: #ffffff !important;
            font-weight: 700;
            border: none;
            border-radius: 16px;
            padding: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(168, 85, 247, 0.25);
        }
        .btn-neon:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(236, 72, 153, 0.4);
        }

        /* Tombol Baca Selengkapnya */
        .btn-slide-link {
            color: var(--text-color);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: gap 0.2s ease, color 0.2s ease;
        }
        .btn-slide-link:hover {
            color: #ec4899;
            gap: 14px;
        }

        /* Modal Aesthetic */
        .modal-genz .modal-content {
            background-color: var(--modal-bg);
            border: 1px solid var(--modal-border);
            border-radius: 28px;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }
        .modal-genz .modal-header {
            border-bottom: 1px solid var(--border-line);
            padding: 30px;
        }
        .modal-genz .modal-body {
            padding: 30px;
            color: var(--text-muted);
            font-size: 1.1rem;
            line-height: 1.8;
        }

        /* Footer */
        .footer-genz {
            border-top: 1px solid var(--border-line);
            padding: 50px 0;
            margin-top: 100px;
            text-align: center;
            transition: border-top 0.3s ease;
        }

        /* Responsive Grid */
        @media (max-width: 992px) {
            .bento-grid {
                grid-template-columns: 1fr;
            }
            .hero-bento {
                grid-column: span 1;
            }
        }
    </style>
</head>
<body>

    <!-- Glow Backdrops (Hanya dekorasi visual) -->
    <div class="glow-bg" style="top: 10%; left: -100px;"></div>
    <div class="glow-bg" style="top: 50%; right: -100px; background: radial-gradient(circle, rgba(236, 72, 153, var(--glow-opacity)) 0%, rgba(0,0,0,0) 70%);"></div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-genz sticky-top">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand brand-font logo-text m-0" href="<?= base_url('blog') ?>">RUANG.BACA</a>
            
            <!-- Tombol Toggle Mode -->
            <button id="themeToggleBtn" class="theme-toggle-btn" aria-label="Toggle Theme">
                <span id="themeToggleIcon">🌙</span> <span id="themeToggleText">Dark</span>
            </button>
        </div>
    </nav>

    <!-- Header Section -->
    <header class="container py-5 text-center mt-4">
        <span class="badge-tag mb-3" style="background: rgba(236, 72, 153, 0.12); color: #f472b6; border-color: rgba(236, 72, 153, 0.2);">🔥 Temukan Inspirasi</span>
        <h1 class="display-4 fw-extrabold mb-3" style="letter-spacing: -1.5px; color: var(--text-color);">Wawasan Teknologi Informasi</h1>
        <p class="fs-5 mx-auto" style="max-width: 550px; color: var(--text-muted);">Eksplorasi ide, edukasi santai, dan bacaan yang bikin kamu selangkah lebih di depan.</p>
    </header>

    <!-- Konten Bento Grid -->
    <main class="container my-5">
        <div class="bento-grid">

            <?php if (empty($articles)): ?>
                <!-- Keadaan Kosong (Mencakup 2 Kolom Grid) -->
                <div class="bento-card hero-bento text-center justify-content-center py-5">
                    <p class="fs-5" style="color: var(--text-muted);">Belum ada artikel nih. Stay tuned!</p>
                </div>
            <?php else: ?>
                <?php 
                $count = 0;
                foreach ($articles as $art): 
                    $count++;
                    // Artikel ke-1 dijadikan Hero Bento yang lebar
                    $card_class = ($count === 1) ? 'bento-card hero-bento' : 'bento-card';
                ?>
                    <article class="<?= $card_class ?>">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <span class="badge-tag">Edukasi</span>
                                <small class="fw-semibold" style="color: var(--text-muted);"><?= date('d M Y', strtotime($art['created_at'])) ?></small>
                            </div>
                            <h2 class="title-article"><?= esc($art['title']) ?></h2>
                            <p class="mt-3 line-clamp-3" style="font-size: 0.95rem; color: var(--text-muted);"><?= nl2br(esc($art['content'])) ?></p>
                        </div>
                        <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center" style="border-color: var(--border-line) !important;">
                            <span class="small" style="color: var(--text-muted);">By <strong style="color: var(--text-color);">Admin</strong></span>
                            <button type="button" class="btn btn-link p-0 btn-slide-link" data-bs-toggle="modal" data-bs-target="#modalArtikel<?= $art['id'] ?>">
                                Baca Selengkapnya <span>→</span>
                            </button>
                        </div>
                    </article>

                    <!-- Modal Aesthetic -->
                    <div class="modal fade modal-genz" id="modalArtikel<?= $art['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <div class="w-100">
                                        <h5 class="modal-title fw-bold h3 mb-2" id="labelModal<?= $art['id'] ?>" style="color: var(--text-color);"><?= esc($art['title']) ?></h5>
                                        <small class="d-block mt-1" style="color: var(--text-muted);">Selesai diulas pada: <?= date('d M Y', strtotime($art['created_at'])) ?> oleh Admin</small>
                                    </div>
                                    <button type="button" class="btn-close" :class="document.documentElement.getAttribute('data-theme') !== 'light' ? 'btn-close-white' : ''" data-bs-dismiss="modal" aria-label="Close" id="btnCloseModal<?= $art['id'] ?>"></button>
                                </div>
                                <div class="modal-body" style="white-space: pre-line;">
                                    <?= esc($art['content']) ?>
                                </div>
                                <div class="modal-footer border-0 p-4">
                                    <button type="button" class="btn px-4 py-2" data-bs-dismiss="modal" style="border-radius: 14px; border: 1px solid var(--btn-secondary-border); color: var(--btn-secondary-text);">Kembali</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Bento Card: Form Feedback Pembaca -->
            <div class="bento-card feedback-bento">
                <div>
                    <h3 class="h4 mb-2" style="color: var(--text-color);">Beri Feedback-mu</h3>
                    <p class="small mb-4" style="color: var(--text-muted);">Jangan ragu kirim kritik, saran, atau sekadar sapa.</p>
                    
                    <?php if (isset($validation)): ?>
                        <div class="alert alert-danger small border-0 bg-danger-subtle text-danger" style="border-radius: 12px;"><?= $validation->listErrors() ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('blog') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <input type="text" class="form-control input-genz" name="name" value="<?= old('name') ?>" placeholder="Nama panggilan...">
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control input-genz" name="email" value="<?= old('email') ?>" placeholder="Surel / Email...">
                        </div>
                        <div class="mb-4">
                            <textarea class="form-control input-genz" name="message" rows="4" placeholder="Ketik ide/pesan kamu di sini..."><?= old('message') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-neon w-100">Kirim Feedback</button>
                    </form>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-genz">
        <div class="container">
            <h4 class="logo-text mb-2">RUANG.BACA</h4>
            <p class="mb-0" style="font-size: 0.85rem; color: var(--text-muted);">&copy; 2026 Ruang Baca. Nurstya Zetta Ammar Zamany, IF405.</p>
        </div>
    </footer>

    <!-- JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Script Light/Dark Theme Controller -->
    <script>
        const themeToggleBtn = document.getElementById('themeToggleBtn');
        const themeToggleIcon = document.getElementById('themeToggleIcon');
        const themeToggleText = document.getElementById('themeToggleText');
        const htmlElement = document.documentElement;

        // Cek preferensi user yang tersimpan di localStorage sebelumnya
        const savedTheme = localStorage.getItem('theme');
        
        // Atur tema awal
        if (savedTheme) {
            htmlElement.setAttribute('data-theme', savedTheme);
            updateToggleButton(savedTheme);
        } else {
            // Default bawaan sistem atau gelap
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const defaultTheme = systemPrefersDark ? 'dark' : 'light';
            htmlElement.setAttribute('data-theme', 'dark'); // Default manual ke dark mode estetik
            updateToggleButton('dark');
        }

        // Event listener saat tombol diklik
        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = htmlElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            htmlElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateToggleButton(newTheme);
            
            // Atur kesesuaian tombol silang (close) modal secara manual
            document.querySelectorAll('.btn-close').forEach(btn => {
                if (newTheme === 'dark') {
                    btn.classList.add('btn-close-white');
                } else {
                    btn.classList.remove('btn-close-white');
                }
            });
        });

        function updateToggleButton(theme) {
            if (theme === 'light') {
                themeToggleIcon.textContent = '☀️';
                themeToggleText.textContent = 'Light';
                themeToggleBtn.style.borderColor = 'rgba(15, 23, 42, 0.1)';
            } else {
                themeToggleIcon.textContent = '🌙';
                themeToggleText.textContent = 'Dark';
                themeToggleBtn.style.borderColor = 'rgba(255, 255, 255, 0.1)';
            }
        }

        // Sinkronisasi warna silang modal saat halaman dimuat awal
        window.addEventListener('DOMContentLoaded', () => {
            const currentTheme = htmlElement.getAttribute('data-theme');
            document.querySelectorAll('.btn-close').forEach(btn => {
                if (currentTheme === 'dark' || !currentTheme) {
                    btn.classList.add('btn-close-white');
                } else {
                    btn.classList.remove('btn-close-white');
                }
            });
        });
    </script>

    <!-- Alert Sukses -->
    <?php if (session()->getFlashdata('success')) : ?>
        <script>
            const isDark = document.documentElement.getAttribute('data-theme') !== 'light';
            Swal.fire({
                icon: 'success',
                title: 'Mantap!',
                text: '<?= session()->getFlashdata('success') ?>',
                timer: 2500,
                showConfirmButton: false,
                background: isDark ? '#0b0f19' : '#ffffff',
                color: isDark ? '#ffffff' : '#0f172a',
                customClass: {
                    popup: 'border-radius-28'
                }
            });
        </script>
    <?php endif; ?>
</body>
</html>