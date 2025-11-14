<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>CV — <?= esc($biodata['nama'] ?? 'Profil') ?></title>

    <!-- Font Awesome CDN untuk ikon sosial media -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

    <style>
        :root {
            --accent: #4f46e5;
            --accent-soft: rgba(79, 70, 229, 0.12);
            --bg: #020617;
            --card: #020818;
            --card-soft: rgba(15, 23, 42, 0.8);
            --muted: #9ca3af;
            --border-subtle: rgba(148, 163, 184, 0.35);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background:
                radial-gradient(circle at top left, #1d2438 0, transparent 55%),
                radial-gradient(circle at bottom right, #020617 0, #020617 55%),
                #020617;
            color: #e5e7eb;
        }

        .page-bg {
            position: fixed;
            inset: 0;
            pointer-events: none;
            opacity: 0.24;
            background-image:
                radial-gradient(circle at 20% 0%, rgba(56, 189, 248, 0.25), transparent 60%),
                radial-gradient(circle at 80% 100%, rgba(129, 140, 248, 0.28), transparent 55%);
            z-index: -1;
        }

        .container {
            max-width: 1040px;
            margin: 0 auto;
            padding: 20px 20px 56px;
        }

        /* NAVBAR */

        .nav {
            position: sticky;
            top: 0;
            z-index: 20;
            padding: 14px 18px;
            margin: 8px -6px 10px;
            border-radius: 999px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: radial-gradient(circle at top left, rgba(15, 23, 42, 0.92), rgba(15, 23, 42, 0.86));
            border: 1px solid rgba(148, 163, 184, 0.4);
            backdrop-filter: blur(18px);
        }

        .brand {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .logo {
            width: 40px;
            height: 40px;
            border-radius: 14px;
            background: conic-gradient(from 140deg, #4f46e5, #06b6d4, #22c55e, #4f46e5);
            padding: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-inner {
            width: 100%;
            height: 100%;
            border-radius: 12px;
            background: radial-gradient(circle at 30% 0, #1f2937, #020617);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.08em;
            color: #e5e7eb;
        }

        .brand-text-main {
            font-weight: 600;
            font-size: 15px;
        }

        .brand-text-sub {
            font-size: 12px;
            color: var(--muted);
        }

        nav {
            display: flex;
            gap: 14px;
            align-items: center;
        }

        nav a {
            color: var(--muted);
            text-decoration: none;
            font-size: 13px;
            padding: 6px 10px;
            border-radius: 999px;
            border: 1px solid transparent;
            transition: all 0.18s ease-out;
        }

        nav a:hover {
            color: #e5e7eb;
            border-color: rgba(129, 140, 248, 0.7);
            background: rgba(15, 23, 42, 0.9);
        }

        /* HERO */

        header {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
            gap: 28px;
            align-items: center;
            margin-top: 32px;
        }

        .hero-card {
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.96), rgba(15, 23, 42, 0.88));
            padding: 28px 26px 26px;
            border-radius: 20px;
            border: 1px solid rgba(148, 163, 184, 0.45);
            box-shadow:
                0 22px 55px rgba(15, 23, 42, 0.95),
                0 0 0 1px rgba(15, 23, 42, 0.9);
            position: relative;
            overflow: hidden;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.5);
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .cta {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 999px;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            border: none;
            box-shadow: 0 14px 35px rgba(15, 23, 42, 0.9);
            transition: transform 0.14s ease-out, box-shadow 0.14s ease-out, opacity 0.14s;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 45px rgba(15, 23, 42, 1);
            opacity: 0.97;
        }

        .secondary {
            background: transparent;
            border: 1px solid rgba(148, 163, 184, 0.6);
            color: var(--muted);
            padding: 9px 14px;
            border-radius: 999px;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: all 0.16s ease-out;
        }

        .secondary:hover {
            color: #e5e7eb;
            border-color: rgba(129, 140, 248, 0.9);
            background: rgba(15, 23, 42, 0.95);
        }

        /* PROFILE SIDE CARD */

        .profile {
            background: var(--card-soft);
            border-radius: 20px;
            padding: 18px 18px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            border: 1px solid rgba(148, 163, 184, 0.4);
            box-shadow:
                0 18px 45px rgba(15, 23, 42, 0.95),
                0 0 0 1px rgba(15, 23, 42, 0.9);
        }

        .avatar {
            width: 70%;
            height: 220px;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 0 0, #1f2937, #020617);
            margin-bottom: 6px;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .profile-name {
            font-weight: 600;
            font-size: 16px;
        }

        .profile-location {
            color: var(--muted);
            font-size: 13px;
        }

        .meta {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            color: var(--muted);
            font-size: 12px;
            margin-top: 4px;
        }

        .meta span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .meta-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: rgba(148, 163, 184, 0.9);
            margin-top: 8px;
        }

        /* Social Media */
        .social-media {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            justify-content: center;
        }

        .social-media a {
            font-size: 24px;
            color: var(--muted);
            text-decoration: none;
            padding: 10px;
            border-radius: 999px;
            transition: color 0.3s ease;
        }

        .social-media a:hover {
            color: #4f46e5;
        }

        /* SECTIONS */

        section {
            margin-top: 32px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 12px;
        }

        .section-title {
            font-size: 15px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .section-sub {
            font-size: 12px;
            color: var(--muted);
        }

        .card {
            background: var(--card);
            padding: 18px 18px 16px;
            border-radius: 16px;
            border: 1px solid rgba(30, 64, 175, 0.55);
            box-shadow: 0 14px 35px rgba(15, 23, 42, 1);
        }

        .muted {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 18px;
        }

        ul {
            padding-left: 16px;
            margin: 8px 0;
            color: var(--muted);
            font-size: 14px;
        }

        li + li {
            margin-top: 6px;
        }

        .edu-item strong,
        .exp-item strong {
            color: #e5e7eb;
        }

        .edu-meta,
        .exp-meta {
            font-size: 12px;
            color: var(--muted);
        }

        /* SKILLS */

        .skill-chips {
            margin-top: 8px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .skill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.45);
            font-size: 12px;
            color: var(--muted);
            background: rgba(15, 23, 42, 0.95);
        }

        .skill-dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: #4f46e5;
        }

        /* PORTFOLIO */

        #portfolio.grid {
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        }

        .portfolio-card {
            background: radial-gradient(circle at top left, rgba(79, 70, 229, 0.09), rgba(15, 23, 42, 0.98));
            border: 1px solid rgba(79, 70, 229, 0.55);
        }

        .portfolio-card h4 {
            margin-top: 0;
            margin-bottom: 6px;
        }

        .portfolio-card p {
            font-size: 13px;
        }

        .portfolio-card a {
            font-size: 13px;
            text-decoration: none;
        }

        /* CONTACT */

        form input,
        form textarea {
            background: #020617;
            border-radius: 10px;
            border: 1px solid rgba(148, 163, 184, 0.7);
            padding: 9px 10px;
            font-size: 13px;
            color: #e5e7eb;
        }

        form input:focus,
        form textarea:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 1px rgba(79, 70, 229, 0.65);
        }

        form textarea {
            resize: vertical;
            min-height: 90px;
        }

        .contact-note {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 10px;
        }

        /* RESPONSIVE */

        @media(max-width: 860px) {
            .nav {
                border-radius: 16px;
            }

            nav {
                display: none;
            }

            header {
                grid-template-columns: minmax(0, 1fr);
            }

            .hero-card {
                order: -1;
            }

            .grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
</head>

<body>
    <div class="page-bg"></div>

    <div class="container">

        <!-- NAVBAR -->
        <div class="nav">
            <div class="brand">
                <div class="logo">
                    <div class="logo-inner">
                        <?= strtoupper(substr($biodata['nama'] ?? 'CV', 0, 2)) ?>
                    </div>
                </div>

                <div>
                    <div class="brand-text-main">
                        <?= esc($biodata['nama'] ?? 'Nama Tidak Ada') ?>
                    </div>
                    <div class="brand-text-sub">
                        Web Developer • UI/UX Enthusiast
                    </div>
                </div>
            </div>

            <nav>
                <a href="#about">About</a>
                <a href="#education">Education</a>
                <a href="#experience">Experience</a>
                <a href="#skills">Skills</a>
                <a href="#portfolio">Portfolio</a>
                <a href="#contact">Contact</a>
            </nav>
        </div>

        <!-- HERO -->
        <header>
            <div class="hero-card">
                <div class="hero-inner">
                    <h1>Halo — saya
                        <span class="accent-name"><?= esc($biodata['nama']) ?></span>
                    </h1>
                    <div class="role">
                        Frontend Developer & UX-minded
                    </div>
                    <p class="lead">
                        <?= esc($biodata['ringkasan']) ?>
                    </p>
                    <div class="cta">
                        <a class="btn" href="#contact">
                            <span>Hubungi Saya</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>
            </div>

            <aside class="profile">
                <div class="avatar">
                    <img src="<?= base_url('images/kaka.jpeg') ?>" alt="Foto <?= esc($biodata['nama']) ?>">
                </div>

                <div class="profile-name"><?= esc($biodata['nama']) ?></div>
                <div class="profile-location">
                    <?= esc($biodata['alamat']) ?>
                </div>

                <div class="meta-label">Kontak</div>
                <div class="meta">
                    <span>✉️ <span><?= esc($biodata['email']) ?></span></span>
                    <span>📱 <span><?= esc($biodata['telepon']) ?></span></span>
                </div>

                <!-- Social Media Links -->
                <div class="social-media">
                    <a href="https://facebook.com/yourprofile" target="_blank" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.linkedin.com/in/yourprofile" target="_blank" title="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="https://github.com/yourprofile" target="_blank" title="GitHub">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="https://twitter.com/yourprofile" target="_blank" title="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </aside>
        </header>

        <!-- ABOUT -->
        <section id="about">
            <div class="section-header">
                <div class="section-title">About</div>
                <div class="section-sub">Ringkasan singkat tentang profil profesional</div>
            </div>

            <div class="card">
                <p class="muted">
                    <?= esc($biodata['ringkasan']) ?>
                </p>
            </div>
        </section>

        <!-- EDUCATION & EXPERIENCE -->
        <section id="experience">
            <div class="section-header">
                <div class="section-title">Background</div>
                <div class="section-sub">Pendidikan & pengalaman relevan</div>
            </div>

            <div class="grid">
                <div class="card" id="education">
                    <h4 style="margin-top:0;margin-bottom:8px;">Pendidikan</h4>
                    <ul>
                        <?php foreach ($pendidikan as $p): ?>
                            <li class="edu-item">
                                <strong><?= esc($p['jenjang']) ?> — <?= esc($p['nama_institusi']) ?></strong><br>
                                <span class="edu-meta">
                                    (<?= esc($p['tahun_mulai']) ?>–<?= esc($p['tahun_selesai']) ?>)
                                    <?= $p['jurusan'] ? ' • ' . esc($p['jurusan']) : '' ?>
                                </span>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>

                <div class="card">
                    <h4 style="margin-top:0;margin-bottom:8px;">Pengalaman</h4>
                    <ul>
                        <?php foreach ($pengalaman as $exp): ?>
                            <li class="exp-item">
                                <strong><?= esc($exp['posisi']) ?></strong>
                                — <?= esc($exp['organisasi_perusahaan']) ?><br>
                                <span class="exp-meta">
                                    (<?= esc($exp['tanggal_mulai']) ?>–<?= esc($exp['tanggal_selesai']) ?>)
                                </span><br>
                                <span class="muted" style="font-size:13px;">
                                    <?= esc($exp['deskripsi']) ?>
                                </span>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </div>
        </section>

        <!-- SKILLS -->
        <section id="skills">
            <div class="section-header">
                <div class="section-title">Skills</div>
                <div class="section-sub">Teknologi & keahlian yang sering digunakan</div>
            </div>

            <div class="card">
                <div class="skill-chips">
                    <?php foreach ($keahlian as $s): ?>
                        <span class="skill">
                            <span class="skill-dot"></span>
                            <span><?= esc($s['skill']) ?></span>
                        </span>
                    <?php endforeach ?>
                </div>
            </div>
        </section>

        <!-- PORTFOLIO -->
        <section id="portfolio">
            <div class="section-header">
                <div class="section-title">Portfolio</div>
                <div class="section-sub">Beberapa proyek yang pernah saya kerjakan</div>
            </div>

            <div class="grid" id="portfolio-grid">
                <?php foreach ($portofolio as $port): ?>
                    <div class="card portfolio-card">
                        <h4><?= esc($port['judul']) ?></h4>
                        <p class="muted" style="font-size:13px;">
                            <?= esc($port['deskripsi']) ?><br>
                            <?php if ($port['url']): ?>
                                <a href="<?= esc($port['url']) ?>" target="_blank" style="color:var(--accent)">
                                    Lihat Proyek →
                                </a>
                            <?php endif ?>
                        </p>
                    </div>
                <?php endforeach ?>
            </div>
        </section>

        <!-- CONTACT -->
        <section id="contact">
            <div class="section-header">
                <div class="section-title">Contact</div>
                <div class="section-sub">Terbuka untuk kerja sama & diskusi project</div>
            </div>

            <div class="card">
                <p class="contact-note">
                    Kirim pesan singkat jika ingin bekerja sama, berdiskusi mengenai project, atau sekadar terhubung.
                </p>

                <form action="/kontak/kirim" method="POST">
                    <div style="display:flex;flex-direction:column;gap:10px">
                        <input name="nama" placeholder="Nama" required>
                        <input name="email" placeholder="Email" required type="email">
                        <textarea name="pesan" placeholder="Pesan" rows="4"></textarea>
                        <button class="btn" type="submit">Kirim Pesan</button>
                    </div>
                </form>
            </div>
        </section>

    </div>
</body>

</html>
