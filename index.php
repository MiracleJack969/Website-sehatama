<?php
/**
 * Sehatama - Website Kesehatan
 * Entry Point - index.php
 */

// Konfigurasi dasar
define('APP_NAME', 'Sehatama');
define('APP_VERSION', '1.0.0');
define('BASE_URL', '');

// Routing sederhana
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$allowed_pages = ['home', 'about', 'konten', 'contact'];

if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// Data untuk API endpoint
if (isset($_GET['api'])) {
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    
    $endpoint = $_GET['api'];
    
    if ($endpoint === 'articles') {
        $articles = [
            [
                'id' => 1,
                'title' => 'Tips Menjaga Kesehatan Jantung',
                'category' => 'Kardiovaskular',
                'excerpt' => 'Jantung adalah organ vital yang perlu dijaga dengan baik. Berikut tips menjaga kesehatan jantung Anda setiap hari.',
                'content' => 'Menjaga kesehatan jantung sangat penting untuk kualitas hidup yang baik. Olahraga teratur, pola makan sehat, dan manajemen stres adalah kunci utama.',
                'icon' => '❤️',
                'color' => 'red',
                'date' => '2026-03-15',
                'readTime' => '5 menit'
            ],
            [
                'id' => 2,
                'title' => 'Nutrisi Seimbang untuk Imunitas',
                'category' => 'Nutrisi',
                'excerpt' => 'Sistem imun yang kuat dimulai dari asupan nutrisi yang tepat. Pelajari makanan yang meningkatkan daya tahan tubuh.',
                'content' => 'Vitamin C, D, zinc, dan probiotik adalah nutrisi kunci untuk memperkuat sistem imun. Konsumsi buah dan sayuran beragam setiap hari.',
                'icon' => '🥗',
                'color' => 'green',
                'date' => '2026-03-12',
                'readTime' => '4 menit'
            ],
            [
                'id' => 3,
                'title' => 'Pentingnya Tidur Berkualitas',
                'category' => 'Kesehatan Mental',
                'excerpt' => 'Tidur bukan sekedar istirahat, tapi proses pemulihan vital bagi tubuh dan pikiran. Temukan rahasia tidur berkualitas.',
                'content' => 'Tidur 7-9 jam per malam adalah kebutuhan dasar manusia dewasa. Konsistensi jadwal tidur dan lingkungan yang nyaman sangat mempengaruhi kualitas tidur.',
                'icon' => '😴',
                'color' => 'blue',
                'date' => '2026-03-10',
                'readTime' => '6 menit'
            ],
            [
                'id' => 4,
                'title' => 'Olahraga Ringan di Rumah',
                'category' => 'Kebugaran',
                'excerpt' => 'Tidak perlu gym mahal untuk tetap bugar. Berikut rutinitas olahraga efektif yang bisa dilakukan di rumah.',
                'content' => 'Push-up, squat, dan plank adalah latihan dasar yang efektif. Lakukan 30 menit sehari untuk hasil optimal.',
                'icon' => '🏃',
                'color' => 'orange',
                'date' => '2026-03-08',
                'readTime' => '7 menit'
            ],
            [
                'id' => 5,
                'title' => 'Meditasi untuk Mengurangi Stres',
                'category' => 'Kesehatan Mental',
                'excerpt' => 'Stres kronis berdampak buruk pada kesehatan fisik. Meditasi terbukti ilmiah mengurangi kortisol dan meningkatkan kesejahteraan.',
                'content' => 'Mulai dengan 5-10 menit meditasi setiap pagi. Fokus pada pernapasan dan biarkan pikiran mengalir tanpa penilaian.',
                'icon' => '🧘',
                'color' => 'purple',
                'date' => '2026-03-05',
                'readTime' => '5 menit'
            ],
            [
                'id' => 6,
                'title' => 'Hidrasi Optimal Sepanjang Hari',
                'category' => 'Nutrisi',
                'excerpt' => 'Air adalah komponen terbesar tubuh manusia. Ketahui cara memastikan hidrasi optimal untuk fungsi tubuh terbaik.',
                'content' => 'Minum 8 gelas air per hari adalah panduan umum, namun kebutuhan bervariasi tergantung aktivitas dan kondisi tubuh.',
                'icon' => '💧',
                'color' => 'cyan',
                'date' => '2026-03-01',
                'readTime' => '3 menit'
            ]
        ];
        echo json_encode(['success' => true, 'data' => $articles]);
        exit;
    }
    
    if ($endpoint === 'contact' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $nama = htmlspecialchars($input['nama'] ?? '');
        $email = htmlspecialchars($input['email'] ?? '');
        $pesan = htmlspecialchars($input['pesan'] ?? '');
        
        if (!empty($nama) && !empty($email) && !empty($pesan)) {
            echo json_encode(['success' => true, 'message' => 'Pesan Anda berhasil dikirim! Kami akan merespons dalam 1x24 jam.']);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi.']);
        }
        exit;
    }
    
    if ($endpoint === 'stats') {
        $stats = [
            ['label' => 'Artikel Kesehatan', 'value' => '500+', 'icon' => '📚'],
            ['label' => 'Dokter Terdaftar', 'value' => '120+', 'icon' => '👨‍⚕️'],
            ['label' => 'Pengguna Aktif', 'value' => '50K+', 'icon' => '👥'],
            ['label' => 'Tahun Pengalaman', 'value' => '10+', 'icon' => '🏆'],
        ];
        echo json_encode(['success' => true, 'data' => $stats]);
        exit;
    }
    
    echo json_encode(['success' => false, 'message' => 'Endpoint tidak ditemukan']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Hidup Sehat, Hidup Berkualitas</title>
    <meta name="description" content="Sehatama - Platform kesehatan terpercaya untuk informasi medis, tips hidup sehat, dan konsultasi kesehatan online.">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        :root {
            --primary: #0a7c4f;
            --primary-light: #12a368;
            --primary-dark: #065c39;
            --accent: #f0b429;
            --accent-warm: #e8834a;
            --bg-cream: #f8f5f0;
            --bg-sage: #e8f0eb;
            --text-dark: #1a2e22;
            --text-muted: #5a7a65;
        }

        * { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--bg-cream);
            color: var(--text-dark);
        }

        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
        }

        /* NAVBAR */
        .navbar-sehat {
            background: rgba(248, 245, 240, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(10, 124, 79, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-sehat.scrolled {
            box-shadow: 0 4px 30px rgba(10, 124, 79, 0.15);
        }

        .navbar-brand-text {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: 1.6rem;
            color: var(--primary) !important;
            letter-spacing: -0.5px;
        }

        .nav-link-custom {
            color: var(--text-dark) !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-link-custom::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .nav-link-custom:hover::after,
        .nav-link-custom.active::after {
            width: 60%;
        }

        .nav-link-custom:hover {
            color: var(--primary) !important;
            background: rgba(10, 124, 79, 0.06);
        }

        .nav-link-custom.active {
            color: var(--primary) !important;
            background: rgba(10, 124, 79, 0.08);
        }

        /* BTN */
        .btn-sehat {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0.6rem 1.6rem;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(10, 124, 79, 0.3);
        }

        .btn-sehat:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(10, 124, 79, 0.4);
            color: white;
        }

        .btn-outline-sehat {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-outline-sehat:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        /* PAGES */
        .page-section { display: none; }
        .page-section.active { display: block; }

        /* HERO */
        .hero-section {
            background: linear-gradient(135deg, #0a7c4f 0%, #065c39 50%, #044028 100%);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .hero-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.3;
        }

        .hero-orb-1 {
            width: 600px; height: 600px;
            background: #f0b429;
            top: -200px; right: -200px;
        }

        .hero-orb-2 {
            width: 400px; height: 400px;
            background: #12a368;
            bottom: -100px; left: -100px;
        }

        .hero-content {
            position: relative;
            z-index: 10;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 50px;
            padding: 8px 20px;
            color: white;
            font-size: 0.85rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
            margin-bottom: 1.5rem;
        }

        .hero-title {
            font-size: clamp(2.5rem, 6vw, 5rem);
            font-weight: 900;
            color: white;
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        .hero-title .accent {
            color: var(--accent);
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.8);
            line-height: 1.7;
            max-width: 520px;
            margin-bottom: 2.5rem;
        }

        .hero-stats {
            display: flex;
            gap: 2rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .hero-stat .number {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 900;
            color: var(--accent);
        }

        .hero-stat .label {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.7);
        }

        .hero-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 24px;
            padding: 2rem;
            color: white;
        }

        /* SECTION TITLES */
        .section-label {
            display: inline-block;
            background: rgba(10, 124, 79, 0.1);
            color: var(--primary);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 900;
            color: var(--text-dark);
            line-height: 1.2;
        }

        /* CARDS */
        .health-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(10, 124, 79, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .health-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(10, 124, 79, 0.15);
            border-color: var(--primary);
        }

        .card-icon-wrap {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 1rem;
        }

        /* FEATURE CARDS */
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            border: 1px solid rgba(10, 124, 79, 0.08);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            box-shadow: 0 10px 40px rgba(10, 124, 79, 0.12);
            transform: translateY(-4px);
        }

        /* TEAM CARDS */
        .team-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            border: 1px solid rgba(10, 124, 79, 0.08);
            transition: all 0.3s ease;
        }

        .team-card:hover {
            box-shadow: 0 15px 50px rgba(10, 124, 79, 0.15);
            transform: translateY(-6px);
        }

        .team-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1rem;
            border: 3px solid var(--bg-sage);
        }

        /* CONTACT FORM */
        .contact-input {
            border: 2px solid rgba(10, 124, 79, 0.15);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.3s ease;
            background: white;
        }

        .contact-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(10, 124, 79, 0.1);
            outline: none;
        }

        /* FOOTER */
        .footer-main {
            background: var(--text-dark);
            color: rgba(255,255,255,0.8);
        }

        /* ARTICLE CARD */
        .article-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(10, 124, 79, 0.08);
            transition: all 0.3s ease;
        }

        .article-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 60px rgba(10, 124, 79, 0.15);
        }

        .article-header {
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            position: relative;
            overflow: hidden;
        }

        /* LOADING SPINNER */
        .loading-ring {
            width: 40px; height: 40px;
            border: 3px solid rgba(10, 124, 79, 0.2);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        /* FADE IN */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in { animation: fadeInUp 0.6s ease forwards; }
        .fade-in-delay-1 { animation: fadeInUp 0.6s ease 0.1s forwards; opacity: 0; }
        .fade-in-delay-2 { animation: fadeInUp 0.6s ease 0.2s forwards; opacity: 0; }
        .fade-in-delay-3 { animation: fadeInUp 0.6s ease 0.3s forwards; opacity: 0; }

        /* PROGRESS BAR */
        .health-progress {
            height: 8px;
            border-radius: 10px;
            background: rgba(10, 124, 79, 0.1);
            overflow: hidden;
        }

        .health-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            border-radius: 10px;
            transition: width 1s ease;
        }

        /* PULSE DOT */
        .pulse-dot {
            width: 10px; height: 10px;
            background: #22c55e;
            border-radius: 50%;
            display: inline-block;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.4); }
            50% { box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-cream); }
        ::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-stats { flex-wrap: wrap; gap: 1rem; }
            .hero-stat .number { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-sehat fixed-top py-3">
    <div class="container d-flex justify-content-between align-items-center">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="#" onclick="showPage('home')">
            <div style="width:40px;height:40px;background:var(--primary)" class="rounded-circle d-flex align-items-center justify-content-center">
                <img src="logo sehatama@4x.png" alt="Logo Sehatama" style="width: 100%; height: 100%; object-fit: contain;"
                >
            </div>
            <span class="navbar-brand-text">Sehatama</span>
        </a>

        <!-- Menu Horizontal -->
        <ul class="d-flex list-unstyled mb-0 gap-3 align-items-center">
            <li>
                <a class="nav-link-custom active" href="#" id="nav-home" onclick="showPage('home')">Beranda</a>
            </li>
            <li>
                <a class="nav-link-custom" href="#" id="nav-about" onclick="showPage('about')">Tentang</a>
            </li>
            <li>
                <a class="nav-link-custom" href="#" id="nav-konten" onclick="showPage('konten')">Konten</a>
            </li>
            <li>
                <a class="nav-link-custom" href="#" id="nav-contact" onclick="showPage('contact')">Kontak</a>
            </li>
        </ul>

        <!-- Right Button -->
        <div class="d-flex gap-2 align-items-center">
            <span class="pulse-dot"></span>
            <span class="text-muted small">Online</span>
            <a href="konsultasi.php" class="btn btn-success">Konsultasi</a>
        </div>
    </div>
</nav>

<!-- ROOT untuk React -->
<div id="app-root" style="margin-top: 0px;"></div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- React & ReactDOM -->
<script src="https://unpkg.com/react@18/umd/react.production.min.js" crossorigin></script>
<script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js" crossorigin></script>
<!-- Babel for JSX -->
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<!-- Pass PHP data to JS -->
<script>
    const PHP_CONFIG = {
        appName: '<?php echo APP_NAME; ?>',
        baseUrl: '<?php echo BASE_URL; ?>',
        initialPage: '<?php echo $page; ?>'
    };
</script>

<script type="text/babel">
const { useState, useEffect, useRef } = React;

// ==================== NAVBAR SCROLL ====================
window.addEventListener('scroll', () => {
    const nav = document.getElementById('mainNav');
    if (window.scrollY > 50) nav.classList.add('scrolled');
    else nav.classList.remove('scrolled');
});

// ==================== PAGE ROUTER ====================
window.showPage = function(page) {
    document.querySelectorAll('.nav-link-custom').forEach(l => l.classList.remove('active'));
    const navEl = document.getElementById('nav-' + page);
    if (navEl) navEl.classList.add('active');
    window._setPage(page);
    window.scrollTo({ top: 0, behavior: 'smooth' });
    // Close mobile menu
    const collapse = document.getElementById('navContent');
    if (collapse.classList.contains('show')) {
        new bootstrap.Collapse(collapse).hide();
    }
};

// ==================== HOME PAGE ====================
function HomePage() {
    const [stats, setStats] = useState([]);
    const [articles, setArticles] = useState([]);

    useEffect(() => {
        fetch('?api=stats').then(r => r.json()).then(d => setStats(d.data || []));
        fetch('?api=articles').then(r => r.json()).then(d => setArticles((d.data || []).slice(0, 3)));
    }, []);

    const features = [
        { icon: '🩺', title: 'Konsultasi Dokter', desc: 'Chat langsung dengan dokter spesialis terpercaya kapan saja.' },
        { icon: '📋', title: 'Rekam Medis Digital', desc: 'Simpan dan akses riwayat kesehatan Anda dengan aman.' },
        { icon: '💊', title: 'Pengingat Obat', desc: 'Notifikasi cerdas agar Anda tidak lupa minum obat.' },
        { icon: '📊', title: 'Pantau Kesehatan', desc: 'Lacak tekanan darah, BMI, dan kadar gula secara real-time.' },
        { icon: '🏥', title: 'Cari Rumah Sakit', desc: 'Temukan fasilitas kesehatan terdekat dengan mudah.' },
        { icon: '📰', title: 'Edukasi Kesehatan', desc: 'Ratusan artikel dan video kesehatan terverifikasi medis.' },
    ];

    const colorMap = {
        red: { bg: '#fff5f5', text: '#e03131' },
        green: { bg: '#f0fff4', text: '#2f9e44' },
        blue: { bg: '#f0f4ff', text: '#3b5bdb' },
        orange: { bg: '#fff8f0', text: '#e8834a' },
        purple: { bg: '#f8f0ff', text: '#7c3aed' },
        cyan: { bg: '#f0fbff', text: '#0ea5e9' },
    };

    return (
        <div>
            {/* HERO */}
            <section className="hero-section d-flex align-items-center pt-5">
                <div className="hero-orb hero-orb-1"></div>
                <div className="hero-orb hero-orb-2"></div>
                <div className="container py-5">
                    <div className="row align-items-center g-5 hero-content">
                        <div className="col-lg-6">
                            <div className="hero-badge fade-in">
                                <span className="pulse-dot"></span>
                                Platform Kesehatan #1 Indonesia
                            </div>
                            <h1 className="hero-title fade-in-delay-1">
                                Jaga <span className="accent">Kesehatanmu</span>,<br/>Raih Hidupmu
                            </h1>
                            <p className="hero-subtitle fade-in-delay-2">
                                Sehatama hadir sebagai teman kesehatan digitalmu — informasi medis terpercaya, 
                                konsultasi dokter, dan pantau kesehatan sehari-hari dalam genggaman.
                            </p>
                            <div className="d-flex gap-3 flex-wrap fade-in-delay-3">
                                <button className="btn btn-sehat btn-lg" onClick={() => showPage('konten')}>
                                    <i className="bi bi-book-heart me-2"></i>Baca Artikel
                                </button>
                                <button className="btn btn-outline-sehat btn-lg text-white" style={{borderColor:'rgba(255,255,255,0.5)'}} onClick={() => showPage('about')}>
                                    Tentang Kami <i className="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                            <div className="hero-stats fade-in-delay-3">
                                {stats.map((s, i) => (
                                    <div key={i} className="hero-stat">
                                        <div className="number">{s.value}</div>
                                        <div className="label">{s.label}</div>
                                    </div>
                                ))}
                            </div>
                        </div>
                        <div className="col-lg-6">
                            <div className="hero-card fade-in-delay-2">
                                <div className="d-flex align-items-center gap-3 mb-4">
                                    <div style={{width:48,height:48,background:'rgba(255,255,255,0.2)',borderRadius:14,display:'flex',alignItems:'center',justifyContent:'center',fontSize:'1.5rem'}}>
                                        📊
                                    </div>
                                    <div>
                                        <div className="fw-bold" style={{fontSize:'1rem'}}>Pantau Kesehatan Harian</div>
                                        <div style={{fontSize:'0.8rem',opacity:0.7}}>Update terakhir: Hari ini</div>
                                    </div>
                                    <span className="ms-auto badge" style={{background:'rgba(34,197,94,0.2)',color:'#4ade80',borderRadius:20,padding:'6px 14px'}}>
                                        ✓ Sehat
                                    </span>
                                </div>
                                {[
                                    {label:'Tekanan Darah', value:'120/80', pct:75, color:'#4ade80'},
                                    {label:'Detak Jantung', value:'72 bpm', pct:60, color:'#f0b429'},
                                    {label:'Kadar Gula', value:'95 mg/dL', pct:50, color:'#60a5fa'},
                                    {label:'BMI', value:'22.5', pct:70, color:'#a78bfa'},
                                ].map((item, i) => (
                                    <div key={i} className="mb-3">
                                        <div className="d-flex justify-content-between mb-1" style={{fontSize:'0.85rem'}}>
                                            <span style={{opacity:0.8}}>{item.label}</span>
                                            <span className="fw-bold">{item.value}</span>
                                        </div>
                                        <div className="health-progress">
                                            <div className="health-progress-bar" style={{width:`${item.pct}%`,background:item.color}}></div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* FITUR */}
            <section className="py-5" style={{background:'white'}}>
                <div className="container py-4">
                    <div className="text-center mb-5">
                        <span className="section-label">Layanan Kami</span>
                        <h2 className="section-title">Semua yang Kamu Butuhkan<br/>Ada di Seh</h2>
                    </div>
                    <div className="row g-4">
                        {features.map((f, i) => (
                            <div key={i} className="col-md-6 col-lg-4">
                                <div className="feature-card h-100">
                                    <div style={{fontSize:'2.5rem',marginBottom:'1rem'}}>{f.icon}</div>
                                    <h5 className="fw-bold mb-2">{f.title}</h5>
                                    <p className="text-muted mb-0" style={{fontSize:'0.9rem',lineHeight:1.7}}>{f.desc}</p>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* ARTIKEL TERBARU */}
            <section className="py-5" style={{background:'var(--bg-cream)'}}>
                <div className="container py-4">
                    <div className="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3">
                        <div>
                            <span className="section-label">Artikel Terbaru</span>
                            <h2 className="section-title mb-0">Tips Kesehatan Pilihan</h2>
                        </div>
                        <button className="btn btn-outline-sehat" onClick={() => showPage('konten')}>
                            Lihat Semua <i className="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                    <div className="row g-4">
                        {articles.map((a, i) => {
                            const c = colorMap[a.color] || colorMap.green;
                            return (
                                <div key={i} className="col-md-4">
                                    <div className="article-card h-100" onClick={() => showPage('konten')}>
                                        <div className="article-header" style={{background: `linear-gradient(135deg, ${c.bg}, white)`}}>
                                            <span style={{fontSize:'4.5rem'}}>{a.icon}</span>
                                        </div>
                                        <div className="p-4">
                                            <div className="d-flex justify-content-between align-items-center mb-3">
                                                <span className="badge" style={{background:c.bg,color:c.text,borderRadius:20,padding:'6px 14px',fontSize:'0.75rem'}}>
                                                    {a.category}
                                                </span>
                                                <span className="text-muted" style={{fontSize:'0.78rem'}}>
                                                    <i className="bi bi-clock me-1"></i>{a.readTime}
                                                </span>
                                            </div>
                                            <h6 className="fw-bold mb-2" style={{fontSize:'1rem'}}>{a.title}</h6>
                                            <p className="text-muted mb-0" style={{fontSize:'0.85rem',lineHeight:1.6}}>
                                                {a.excerpt.substring(0, 80)}...
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                </div>
            </section>

            {/* CTA */}
            <section style={{background:'linear-gradient(135deg, var(--primary), var(--primary-dark))'}}>
                <div className="container py-5 text-center">
                    <h2 className="text-white mb-3" style={{fontFamily:'Playfair Display',fontWeight:900,fontSize:'2.2rem'}}>
                        Mulai Perjalanan Hidup Sehatmu Sekarang
                    </h2>
                    <p className="text-white mb-4" style={{opacity:0.8,maxWidth:500,margin:'0 auto 2rem'}}>
                        Bergabunglah dengan 50.000+ pengguna yang telah mempercayakan kesehatan mereka kepada Seh.
                    </p>
                    <button className="btn btn-lg" onClick={() => showPage('contact')}
                            style={{background:'white',color:'var(--primary)',borderRadius:50,fontWeight:700,padding:'14px 40px',boxShadow:'0 10px 30px rgba(0,0,0,0.2)'}}>
                        <i className="bi bi-heart-fill me-2" style={{color:'#e03131'}}></i>
                        Mulai Gratis Sekarang
                    </button>
                </div>
            </section>
        </div>
    );
}

// ==================== ABOUT PAGE ====================
function AboutPage() {
    const values = [
        { icon: '🎯', title: 'Misi Kami', desc: 'Memberikan akses informasi kesehatan yang akurat, terpercaya, dan mudah dipahami oleh seluruh lapisan masyarakat Indonesia.' },
        { icon: '👁️', title: 'Visi Kami', desc: 'Menjadi platform kesehatan digital terdepan yang memberdayakan masyarakat Indonesia untuk hidup lebih sehat dan berkualitas.' },
        { icon: '💎', title: 'Nilai Kami', desc: 'Integritas, inovasi, dan inklusivitas adalah fondasi kami dalam setiap langkah membangun ekosistem kesehatan digital.' },
    ];

    const team = [
        { name: 'Dr. Andi Saputra', role: 'Dokter Umum', emoji: '👨‍⚕️', exp: '10 tahun pengalaman' },
        { name: 'Dr. Siti Rahma', role: 'Dokter Umum', emoji: '👩‍💼', exp: '7 tahun pengalaman' },
        { name: 'Dr. Budi Santoso', role: 'Anak', emoji: '👩‍⚕️', exp: '15 tahun pengalaman' },
        { name: 'Dr. Clara Putri', role: 'Kulit', emoji: '👩‍💼', exp: '8 tahun pengalaman' },
        { name: 'Dr. Yoga Pratama', role: 'Jantung', emoji: '👩‍⚕️', exp: '15 tahun pengalaman' },
        { name: 'Dr. Rina Melati', role: 'Gizi', emoji: '👩‍💼', exp: '6 tahun pengalaman' },
        { name: 'Dr. Dimas Ardiansyah', role: 'Psikolog', emoji: '👩‍⚕️', exp: '9 tahun pengalaman' },
    ];

    const milestones = [
        { year: '2014', title: 'Didirikan', desc: 'Seh lahir dari semangat membuat informasi kesehatan lebih mudah diakses.' },
        { year: '2016', title: 'Platform Online', desc: 'Meluncurkan platform web pertama dengan 100+ artikel kesehatan.' },
        { year: '2019', title: 'Konsultasi Online', desc: 'Menambahkan fitur konsultasi dokter online pertama kali.' },
        { year: '2022', title: '50K Pengguna', desc: 'Mencapai milestone 50.000 pengguna aktif di seluruh Indonesia.' },
        { year: '2024', title: 'AI Kesehatan', desc: 'Mengintegrasikan kecerdasan buatan untuk analisis kesehatan personal.' },
    ];

    return (
        <div style={{paddingTop:'80px'}}>
        
            {/* HERO ABOUT */}
            <section style={{background:'var(--bg-sage)'}} className="py-5">
                <div className="container py-4">
                    <div className="row align-items-center g-5">
                        <div className="col-lg-6">
                            <span className="section-label">Tentang Kami</span>
                            <h1 className="section-title mb-4">Dipercaya Jutaan Orang untuk Hidup Lebih Sehat</h1>
                            <p style={{color:'var(--text-muted)',lineHeight:1.8,fontSize:'1.05rem'}}>
                                Seh adalah platform kesehatan digital yang telah melayani masyarakat Indonesia 
                                selama lebih dari satu dekade. Kami percaya bahwa setiap orang berhak mendapatkan 
                                informasi kesehatan yang akurat dan mudah dipahami.
                            </p>
                            <p style={{color:'var(--text-muted)',lineHeight:1.8,fontSize:'1.05rem'}}>
                                Dengan tim dokter dan ahli kesehatan berpengalaman, kami berkomitmen menjadi 
                                mitra terpercaya dalam perjalanan hidup sehat Anda.
                            </p>
                            <div className="d-flex gap-3 mt-4">
                                <div className="text-center p-3 rounded-3" style={{background:'white',minWidth:100}}>
                                    <div style={{fontFamily:'Playfair Display',fontSize:'1.8rem',fontWeight:900,color:'var(--primary)'}}>10+</div>
                                    <div style={{fontSize:'0.8rem',color:'var(--text-muted)'}}>Tahun Berpengalaman</div>
                                </div>
                                <div className="text-center p-3 rounded-3" style={{background:'white',minWidth:100}}>
                                    <div style={{fontFamily:'Playfair Display',fontSize:'1.8rem',fontWeight:900,color:'var(--primary)'}}>120+</div>
                                    <div style={{fontSize:'0.8rem',color:'var(--text-muted)'}}>Dokter Terdaftar</div>
                                </div>
                                <div className="text-center p-3 rounded-3" style={{background:'white',minWidth:100}}>
                                    <div style={{fontFamily:'Playfair Display',fontSize:'1.8rem',fontWeight:900,color:'var(--primary)'}}>500+</div>
                                    <div style={{fontSize:'0.8rem',color:'var(--text-muted)'}}>Artikel Kesehatan</div>
                                </div>
                            </div>
                        </div>
                        <div className="col-lg-6">
                            <div className="row g-3">
                                {values.map((v, i) => (
                                    <div key={i} className="col-12">
                                        <div className="feature-card d-flex gap-3">
                                            <div style={{fontSize:'2rem',flexShrink:0}}>{v.icon}</div>
                                            <div>
                                                <h6 className="fw-bold mb-1">{v.title}</h6>
                                                <p className="text-muted mb-0" style={{fontSize:'0.88rem',lineHeight:1.6}}>{v.desc}</p>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* TIMELINE */}
            <section className="py-5" style={{background:'white'}}>
                <div className="container py-4">
                    <div className="text-center mb-5">
                        <span className="section-label">Perjalanan Kami</span>
                        <h2 className="section-title">Milestone Sehatama</h2>
                    </div>
                    <div className="position-relative">
                        <div className="d-flex flex-column gap-4">
                            {milestones.map((m, i) => (
                                <div key={i} className="d-flex gap-4 align-items-start">
                                    <div className="flex-shrink-0 text-center" style={{width:80}}>
                                        <div className="rounded-3 py-2 px-2 fw-bold text-white" 
                                             style={{background:'var(--primary)',fontSize:'0.85rem'}}>
                                            {m.year}
                                        </div>
                                    </div>
                                    <div className="flex-shrink-0 d-flex flex-column align-items-center" style={{width:24}}>
                                        <div className="rounded-circle" style={{width:16,height:16,background:'var(--primary)',border:'3px solid var(--bg-sage)',marginTop:6}}></div>
                                        {i < milestones.length - 1 && (
                                            <div style={{width:2,height:'100%',background:'var(--bg-sage)',flexGrow:1,marginTop:4}}></div>
                                        )}
                                    </div>
                                    <div className="pb-4">
                                        <h6 className="fw-bold mb-1">{m.title}</h6>
                                        <p className="text-muted mb-0" style={{fontSize:'0.88rem'}}>{m.desc}</p>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </section>

            {/* TIM */}
            <section className="py-5" style={{background:'var(--bg-cream)'}}>
                <div className="container py-4">
                    <div className="text-center mb-5">
                        <span className="section-label">Tim Ahli</span>
                        <h2 className="section-title">Dokter & Pakar Terpercaya</h2>
                    </div>
                    <div className="row g-4 justify-content-center">
                        {team.map((t, i) => (
                            <div key={i} className="col-sm-6 col-lg-3">
                                <div className="team-card">
                                    <div className="team-avatar">{t.emoji}</div>
                                    <h6 className="fw-bold mb-1">{t.name}</h6>
                                    <div style={{color:'var(--primary)',fontSize:'0.85rem',fontWeight:600,marginBottom:'0.25rem'}}>{t.role}</div>
                                    <div className="text-muted" style={{fontSize:'0.8rem'}}>{t.exp}</div>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        </div>
    );
}

// ==================== KONTEN PAGE ====================
function KontenPage() {
    const [articles, setArticles] = useState([]);
    const [loading, setLoading] = useState(true);
    const [filter, setFilter] = useState('Semua');
    const [search, setSearch] = useState('');
    const [selected, setSelected] = useState(null);

    const categories = ['Semua', 'Kardiovaskular', 'Nutrisi', 'Kesehatan Mental', 'Kebugaran'];

    const colorMap = {
        red: { bg: '#fff5f5', text: '#e03131', grad: 'linear-gradient(135deg, #fff5f5, #ffe0e0)' },
        green: { bg: '#f0fff4', text: '#2f9e44', grad: 'linear-gradient(135deg, #f0fff4, #d3f9d8)' },
        blue: { bg: '#f0f4ff', text: '#3b5bdb', grad: 'linear-gradient(135deg, #f0f4ff, #dbe4ff)' },
        orange: { bg: '#fff8f0', text: '#e8834a', grad: 'linear-gradient(135deg, #fff8f0, #ffe0cc)' },
        purple: { bg: '#f8f0ff', text: '#7c3aed', grad: 'linear-gradient(135deg, #f8f0ff, #ede9fe)' },
        cyan: { bg: '#f0fbff', text: '#0ea5e9', grad: 'linear-gradient(135deg, #f0fbff, #bae6fd)' },
    };

    useEffect(() => {
        fetch('?api=articles')
            .then(r => r.json())
            .then(d => { setArticles(d.data || []); setLoading(false); });
    }, []);

    const filtered = articles.filter(a => {
        const matchCat = filter === 'Semua' || a.category === filter;
        const matchSearch = a.title.toLowerCase().includes(search.toLowerCase()) ||
                           a.category.toLowerCase().includes(search.toLowerCase());
        return matchCat && matchSearch;
    });

    if (selected) {
        const c = colorMap[selected.color] || colorMap.green;
        return (
            <div style={{paddingTop:'80px'}}>
                <div className="container py-5">
                    <button className="btn btn-outline-sehat mb-4" onClick={() => setSelected(null)}>
                        <i className="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                    </button>
                    <div className="row justify-content-center">
                        <div className="col-lg-8">
                            <div style={{background:c.grad,borderRadius:24,padding:'3rem',textAlign:'center',marginBottom:'2rem'}}>
                                <div style={{fontSize:'5rem',marginBottom:'1rem'}}>{selected.icon}</div>
                                <span className="badge" style={{background:c.bg,color:c.text,borderRadius:20,padding:'8px 20px',fontSize:'0.85rem',fontWeight:600}}>
                                    {selected.category}
                                </span>
                            </div>
                            <div style={{background:'white',borderRadius:20,padding:'2.5rem',border:'1px solid rgba(10,124,79,0.08)'}}>
                                <div className="d-flex gap-3 mb-4 text-muted" style={{fontSize:'0.85rem'}}>
                                    <span><i className="bi bi-calendar3 me-1"></i>{selected.date}</span>
                                    <span><i className="bi bi-clock me-1"></i>{selected.readTime}</span>
                                    <span><i className="bi bi-tag me-1"></i>{selected.category}</span>
                                </div>
                                <h2 style={{fontFamily:'Playfair Display',fontWeight:900,marginBottom:'1.5rem'}}>{selected.title}</h2>
                                <p style={{color:'var(--text-muted)',lineHeight:1.9,fontSize:'1.05rem'}}>{selected.excerpt}</p>
                                <hr style={{borderColor:'rgba(10,124,79,0.1)',margin:'1.5rem 0'}}/>
                                <p style={{color:'var(--text-muted)',lineHeight:1.9,fontSize:'1.05rem'}}>{selected.content}</p>
                                <div style={{background:'var(--bg-sage)',borderRadius:16,padding:'1.5rem',marginTop:'2rem'}}>
                                    <strong style={{color:'var(--primary)'}}>💡 Tips Penting:</strong>
                                    <p className="mb-0 mt-2" style={{fontSize:'0.9rem',color:'var(--text-muted)'}}>
                                        Konsultasikan selalu kondisi kesehatan Anda dengan dokter atau tenaga medis profesional 
                                        sebelum mengambil keputusan terkait kesehatan. Artikel ini bersifat informatif dan 
                                        tidak menggantikan saran medis.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        );
    }

    return (
        <div style={{paddingTop:'80px'}}>
            {/* HEADER */}
            <section style={{background:'var(--bg-sage)'}} className="py-5">
                <div className="container py-3 text-center">
                    <span className="section-label">Artikel & Tips</span>
                    <h1 className="section-title mb-3">Konten Kesehatan Terpercaya</h1>
                    <p style={{color:'var(--text-muted)',maxWidth:500,margin:'0 auto'}}>
                        Ribuan artikel kesehatan terverifikasi oleh dokter dan ahli medis profesional.
                    </p>
                </div>
            </section>

            {/* FILTER & SEARCH */}
            <section style={{background:'white',borderBottom:'1px solid rgba(10,124,79,0.08)'}} className="py-3 sticky-top" style={{top:70,zIndex:100,background:'white',borderBottom:'1px solid rgba(10,124,79,0.08)'}}>
                <div className="container">
                    <div className="d-flex gap-3 align-items-center flex-wrap">
                        <div className="position-relative flex-grow-1" style={{maxWidth:300}}>
                            <i className="bi bi-search position-absolute" style={{left:14,top:'50%',transform:'translateY(-50%)',color:'var(--text-muted)'}}></i>
                            <input type="text" className="contact-input w-100" placeholder="Cari artikel..."
                                style={{paddingLeft:'2.5rem',padding:'0.5rem 0.75rem 0.5rem 2.5rem'}}
                                value={search} onChange={e => setSearch(e.target.value)} />
                        </div>
                        <div className="d-flex gap-2 flex-wrap">
                            {categories.map(c => (
                                <button key={c} onClick={() => setFilter(c)}
                                    className="btn btn-sm"
                                    style={{borderRadius:50,padding:'6px 16px',fontWeight:600,fontSize:'0.82rem',
                                           background: filter===c ? 'var(--primary)' : 'transparent',
                                           color: filter===c ? 'white' : 'var(--text-muted)',
                                           border: `2px solid ${filter===c ? 'var(--primary)' : 'rgba(10,124,79,0.2)'}`}}>
                                    {c}
                                </button>
                            ))}
                        </div>
                    </div>
                </div>
            </section>

            {/* ARTICLES GRID */}
            <section className="py-5" style={{background:'var(--bg-cream)'}}>
                <div className="container">
                    {loading ? (
                        <div className="text-center py-5">
                            <div className="loading-ring mx-auto mb-3"></div>
                            <p className="text-muted">Memuat artikel...</p>
                        </div>
                    ) : filtered.length === 0 ? (
                        <div className="text-center py-5">
                            <div style={{fontSize:'3rem',marginBottom:'1rem'}}>🔍</div>
                            <h5>Artikel tidak ditemukan</h5>
                            <p className="text-muted">Coba kata kunci lain atau pilih kategori berbeda</p>
                        </div>
                    ) : (
                        <div className="row g-4">
                            {filtered.map((a, i) => {
                                const c = colorMap[a.color] || colorMap.green;
                                return (
                                    <div key={i} className="col-md-6 col-lg-4">
                                        <div className="article-card h-100" onClick={() => setSelected(a)}>
                                            <div className="article-header" style={{background:c.grad}}>
                                                <span style={{fontSize:'4.5rem'}}>{a.icon}</span>
                                            </div>
                                            <div className="p-4">
                                                <div className="d-flex justify-content-between align-items-center mb-3">
                                                    <span className="badge" style={{background:c.bg,color:c.text,borderRadius:20,padding:'6px 14px',fontSize:'0.75rem'}}>
                                                        {a.category}
                                                    </span>
                                                    <span className="text-muted" style={{fontSize:'0.78rem'}}>
                                                        <i className="bi bi-clock me-1"></i>{a.readTime}
                                                    </span>
                                                </div>
                                                <h6 className="fw-bold mb-2">{a.title}</h6>
                                                <p className="text-muted mb-3" style={{fontSize:'0.85rem',lineHeight:1.6}}>{a.excerpt}</p>
                                                <div className="d-flex justify-content-between align-items-center">
                                                    <span className="text-muted" style={{fontSize:'0.78rem'}}>
                                                        <i className="bi bi-calendar3 me-1"></i>{a.date}
                                                    </span>
                                                    <span style={{color:'var(--primary)',fontWeight:600,fontSize:'0.82rem'}}>
                                                        Baca →
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    )}
                </div>
            </section>
        </div>
    );
}

// ==================== CONTACT PAGE ====================
function ContactPage() {
    const [form, setForm] = useState({ nama: '', email: '', subjek: '', pesan: '' });
    const [status, setStatus] = useState(null);
    const [sending, setSending] = useState(false);

    const contacts = [
        { icon: '📍', label: 'Alamat', value: 'Jl. Kesehatan No. 88, Jakarta Selatan, 12345' },
        { icon: '📞', label: 'Telepon', value: '+62 21 1234 5678' },
        { icon: '📧', label: 'Email', value: 'halo@Seh.id' },
        { icon: '🕐', label: 'Jam Operasional', value: 'Senin-Jumat: 08.00-17.00 WIB' },
    ];

    const handleSubmit = async () => {
        if (!form.nama || !form.email || !form.pesan) {
            setStatus({ type: 'error', msg: '⚠️ Nama, email, dan pesan wajib diisi.' });
            return;
        }
        setSending(true);
        const res = await fetch('?api=contact', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(form)
        });
        const data = await res.json();
        setSending(false);
        if (data.success) {
            setStatus({ type: 'success', msg: '✅ ' + data.message });
            setForm({ nama: '', email: '', subjek: '', pesan: '' });
        } else {
            setStatus({ type: 'error', msg: '❌ ' + data.message });
        }
    };

    return (
        <div style={{paddingTop:'80px'}}>
            {/* HEADER */}
            <section style={{background:'var(--bg-sage)'}} className="py-5">
                <div className="container py-3 text-center">
                    <span className="section-label">Hubungi Kami</span>
                    <h1 className="section-title mb-3">Ada Pertanyaan? Kami Siap Membantu</h1>
                    <p style={{color:'var(--text-muted)',maxWidth:500,margin:'0 auto'}}>
                        Tim kami siap menjawab pertanyaan dan memberikan informasi yang Anda butuhkan.
                    </p>
                </div>
            </section>

            <section className="py-5" style={{background:'var(--bg-cream)'}}>
                <div className="container py-3">
                    <div className="row g-5">
                        {/* INFO */}
                        <div className="col-lg-4">
                            <h4 className="fw-bold mb-4" style={{fontFamily:'Playfair Display'}}>Informasi Kontak</h4>
                            <div className="d-flex flex-column gap-3 mb-4">
                                {contacts.map((c, i) => (
                                    <div key={i} className="d-flex gap-3 p-3 bg-white rounded-3 align-items-start"
                                         style={{border:'1px solid rgba(10,124,79,0.08)'}}>
                                        <span style={{fontSize:'1.5rem',flexShrink:0}}>{c.icon}</span>
                                        <div>
                                            <div style={{fontSize:'0.78rem',color:'var(--text-muted)',marginBottom:'0.1rem',fontWeight:600,textTransform:'uppercase',letterSpacing:'0.5px'}}>
                                                {c.label}
                                            </div>
                                            <div style={{fontSize:'0.9rem',fontWeight:500}}>{c.value}</div>
                                        </div>
                                    </div>
                                ))}
                            </div>

                            {/* SOCIAL */}
                            <h6 className="fw-bold mb-3">Ikuti Kami</h6>
                            <div className="d-flex gap-2">
                                {[
                                    {icon:'bi-instagram', color:'#e4405f', label:'Instagram'},
                                    {icon:'bi-facebook', color:'#1877f2', label:'Facebook'},
                                    {icon:'bi-twitter-x', color:'#000', label:'Twitter'},
                                    {icon:'bi-youtube', color:'#ff0000', label:'YouTube'},
                                ].map((s, i) => (
                                    <a key={i} href="#"
                                       className="d-flex align-items-center justify-content-center rounded-3 text-decoration-none"
                                       style={{width:44,height:44,background:s.color,color:'white',fontSize:'1.1rem'}}
                                       title={s.label}>
                                        <i className={`bi ${s.icon}`}></i>
                                    </a>
                                ))}
                            </div>
                        </div>

                        {/* FORM */}
                        <div className="col-lg-8">
                            <div style={{background:'white',borderRadius:24,padding:'2.5rem',border:'1px solid rgba(10,124,79,0.08)'}}>
                                <h4 className="fw-bold mb-1" style={{fontFamily:'Playfair Display'}}>Kirim Pesan</h4>
                                <p className="text-muted mb-4" style={{fontSize:'0.9rem'}}>
                                    Isi formulir di bawah ini dan kami akan merespons dalam 1x24 jam.
                                </p>

                                {status && (
                                    <div className={`alert mb-4 rounded-3 ${status.type === 'success' ? 'alert-success' : 'alert-danger'}`}
                                         style={{border:'none',fontSize:'0.9rem'}}>
                                        {status.msg}
                                    </div>
                                )}

                                <div className="row g-3">
                                    <div className="col-md-6">
                                        <label className="form-label fw-semibold" style={{fontSize:'0.85rem'}}>
                                            Nama Lengkap *
                                        </label>
                                        <input type="text" className="contact-input form-control"
                                            placeholder="Masukkan nama Anda"
                                            value={form.nama}
                                            onChange={e => setForm({...form, nama: e.target.value})} />
                                    </div>
                                    <div className="col-md-6">
                                        <label className="form-label fw-semibold" style={{fontSize:'0.85rem'}}>
                                            Alamat Email *
                                        </label>
                                        <input type="email" className="contact-input form-control"
                                            placeholder="email@contoh.com"
                                            value={form.email}
                                            onChange={e => setForm({...form, email: e.target.value})} />
                                    </div>
                                    <div className="col-12">
                                        <label className="form-label fw-semibold" style={{fontSize:'0.85rem'}}>
                                            Subjek
                                        </label>
                                        <input type="text" className="contact-input form-control"
                                            placeholder="Topik yang ingin ditanyakan"
                                            value={form.subjek}
                                            onChange={e => setForm({...form, subjek: e.target.value})} />
                                    </div>
                                    <div className="col-12">
                                        <label className="form-label fw-semibold" style={{fontSize:'0.85rem'}}>
                                            Pesan *
                                        </label>
                                        <textarea className="contact-input form-control" rows={5}
                                            placeholder="Tuliskan pesan atau pertanyaan Anda di sini..."
                                            value={form.pesan}
                                            onChange={e => setForm({...form, pesan: e.target.value})}></textarea>
                                    </div>
                                    <div className="col-12">
                                        <button className="btn btn-sehat btn-lg w-100" onClick={handleSubmit} disabled={sending}>
                                            {sending ? (
                                                <><span className="spinner-border spinner-border-sm me-2"></span>Mengirim...</>
                                            ) : (
                                                <><i className="bi bi-send-fill me-2"></i>Kirim Pesan</>
                                            )}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* FAQ */}
            <section className="py-5" style={{background:'white'}}>
                <div className="container py-3">
                    <div className="text-center mb-5">
                        <span className="section-label">FAQ</span>
                        <h2 className="section-title">Pertanyaan yang Sering Diajukan</h2>
                    </div>
                    <div className="row justify-content-center">
                        <div className="col-lg-8">
                            <div className="accordion" id="faqAccordion">
                                {[
                                    {q:'Apakah konsultasi di Seh gratis?', a:'Seh menyediakan layanan konsultasi dasar secara gratis. Untuk konsultasi mendalam dengan dokter spesialis, tersedia paket berbayar yang sangat terjangkau.'},
                                    {q:'Apakah informasi kesehatan di Seh terpercaya?', a:'Semua konten di Seh ditinjau dan diverifikasi oleh tim dokter dan ahli medis berpengalaman sebelum dipublikasikan.'},
                                    {q:'Bagaimana cara membuat akun Seh?', a:'Klik tombol "Mulai Gratis" di halaman beranda, isi data diri Anda, dan akun akan langsung aktif. Prosesnya hanya butuh 2 menit!'},
                                    {q:'Apakah data kesehatan saya aman?', a:'Keamanan data pengguna adalah prioritas utama kami. Semua data dienkripsi dengan standar keamanan tertinggi dan tidak akan dibagikan kepada pihak ketiga.'},
                                ].map((faq, i) => (
                                    <div key={i} className="accordion-item border-0 mb-3 rounded-3 overflow-hidden"
                                         style={{border:'1px solid rgba(10,124,79,0.1) !important'}}>
                                        <h2 className="accordion-header">
                                            <button className={`accordion-button fw-semibold ${i > 0 ? 'collapsed' : ''}`}
                                                    type="button" data-bs-toggle="collapse"
                                                    data-bs-target={`#faq${i}`}
                                                    style={{background:'var(--bg-cream)',color:'var(--text-dark)',fontSize:'0.95rem',borderRadius:12}}>
                                                {faq.q}
                                            </button>
                                        </h2>
                                        <div id={`faq${i}`} className={`accordion-collapse collapse ${i === 0 ? 'show' : ''}`}
                                             data-bs-parent="#faqAccordion">
                                            <div className="accordion-body" style={{background:'white',fontSize:'0.9rem',lineHeight:1.7,color:'var(--text-muted)'}}>
                                                {faq.a}
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    );
}

// ==================== FOOTER ====================
function Footer() {
    return (
        <footer className="footer-main pt-5 pb-4">
            <div className="container">
                <div className="row g-4 mb-5">
                    <div className="col-lg-4">
                        <div className="d-flex align-items-center gap-2 mb-3">
                            <div className="d-flex align-items-center justify-content-center rounded-circle"
                                 style={{width:36,height:36,background:'var(--primary)'}}>
                                <img src="logo sehatama@4x.png" alt="Logo Sehatama" style={{width:'100%',height:'100%',objectFit:'cover'}} />
                            </div>
                            <span style={{fontFamily:'Playfair Display',fontSize:'1.4rem',fontWeight:900,color:'white'}}>Sehatama</span>
                        </div>
                        <p style={{fontSize:'0.88rem',lineHeight:1.7,color:'rgba(255,255,255,0.6)'}}>
                            Platform kesehatan digital terpercaya untuk informasi medis, 
                            tips hidup sehat, dan konsultasi dokter online.
                        </p>
                    </div>
                    <div className="col-sm-4 col-lg-2 offset-lg-1">
                        <h6 className="fw-bold text-white mb-3">Menu</h6>
                        {['Beranda','Tentang','Konten','Kontak'].map((m,i) => (
                            <div key={i} className="mb-2">
                                <a href="#" className="text-decoration-none" 
                                   style={{color:'rgba(255,255,255,0.6)',fontSize:'0.88rem'}}
                                   onClick={() => showPage(['home','about','konten','contact'][i])}>
                                    {m}
                                </a>
                            </div>
                        ))}
                    </div>
                    <div className="col-sm-4 col-lg-2">
                        <h6 className="fw-bold text-white mb-3">Layanan</h6>
                        {['Konsultasi Online','Artikel Kesehatan','Cari Dokter','Rekam Medis'].map((s,i) => (
                            <div key={i} className="mb-2">
                                <span style={{color:'rgba(255,255,255,0.6)',fontSize:'0.88rem',cursor:'pointer'}}>{s}</span>
                            </div>
                        ))}
                    </div>
                    <div className="col-sm-4 col-lg-3">
                        <h6 className="fw-bold text-white mb-3">Newsletter</h6>
                        <p style={{color:'rgba(255,255,255,0.6)',fontSize:'0.85rem',marginBottom:'0.75rem'}}>
                            Dapatkan tips kesehatan terbaru langsung di inbox Anda.
                        </p>
                        <div className="d-flex gap-2">
                            <input type="email" placeholder="Email Anda" className="form-control"
                                   style={{background:'rgba(255,255,255,0.1)',border:'1px solid rgba(255,255,255,0.2)',color:'white',borderRadius:10,fontSize:'0.85rem'}} />
                            <button className="btn btn-sehat btn-sm px-3" style={{borderRadius:10,flexShrink:0}}>
                                <i className="bi bi-send"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <hr style={{borderColor:'rgba(255,255,255,0.1)'}} />
                <div className="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <p className="mb-0" style={{color:'rgba(255,255,255,0.4)',fontSize:'0.82rem'}}>
                        © 2026 Seh. Dibuat dengan untuk Indonesia Sehat.
                    </p>
                    <div className="d-flex gap-3">
                        {['Kebijakan Privasi','Syarat & Ketentuan'].map((t,i) => (
                            <a key={i} href="#" className="text-decoration-none" 
                               style={{color:'rgba(255,255,255,0.4)',fontSize:'0.82rem'}}>{t}</a>
                        ))}
                    </div>
                </div>
            </div>
        </footer>
    );
}

// ==================== APP ROOT ====================
function App() {
    const [page, setPage] = useState(PHP_CONFIG.initialPage || 'home');
    window._setPage = setPage;

    return (
        <div>
            {page === 'home' && <HomePage />}
            {page === 'about' && <AboutPage />}
            {page === 'konten' && <KontenPage />}
            {page === 'contact' && <ContactPage />}
            <Footer />
        </div>
    );
}

const root = ReactDOM.createRoot(document.getElementById('app-root'));
root.render(<App />);
</script>

</body>
</html>
