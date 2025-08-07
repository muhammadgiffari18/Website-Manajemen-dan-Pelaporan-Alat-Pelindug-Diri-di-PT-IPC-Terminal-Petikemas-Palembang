<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen APD - PT IPC Terminal Petikemas Palembang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #125d72;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, #125d72 0%, #14a2ba 100%);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(18, 93, 114, 0.3);
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ffa500;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            padding: 0.5rem 1rem;
            border-radius: 25px;
        }

        .nav-links a:hover {
            background: rgba(255, 165, 0, 0.2);
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #e7f6f9 0%, #ffffff 100%);
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="%23125d72" stroke-width="0.5" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(1deg); }
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero-text h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #125d72, #14a2ba);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: slideInLeft 1s ease;
        }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .hero-text p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: #125d72;
            animation: slideInLeft 1s ease 0.2s both;
        }

        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #ffa500, #ff8c00);
            color: white;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(255, 165, 0, 0.3);
            animation: slideInLeft 1s ease 0.4s both;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(255, 165, 0, 0.4);
        }

        .hero-visual {
            position: relative;
            animation: slideInRight 1s ease;
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .safety-icon {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, #14a2ba, #125d72);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(18, 93, 114, 0.2);
        }

        .safety-icon::before {
            content: '🦺';
            font-size: 8rem;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Features Section */
        .features {
            padding: 80px 0;
            background: white;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #125d72;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(135deg, #ffa500, #14a2ba);
            border-radius: 2px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
        }

        .feature-card {
            background: #e7f6f9;
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 2px solid transparent;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 165, 0, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(18, 93, 114, 0.15);
            border-color: #ffa500;
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #14a2ba;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #125d72;
        }

        /* Stats Section */
        .stats {
            background: linear-gradient(135deg, #125d72, #14a2ba);
            color: white;
            padding: 80px 0;
            position: relative;
        }

        .stats::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="white" opacity="0.1"><animate attributeName="opacity" values="0.1;0.3;0.1" dur="3s" repeatCount="indefinite"/></circle></svg>');
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            position: relative;
            z-index: 2;
        }

        .stat-item {
            text-align: center;
            padding: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: #ffa500;
            margin-bottom: 0.5rem;
            counter-reset: number;
            animation: countUp 2s ease-out;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Contact Section */
        .contact {
            padding: 80px 0;
            background: #e7f6f9;
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .contact-form {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(18, 93, 114, 0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #125d72;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e7f6f9;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #14a2ba;
            box-shadow: 0 0 10px rgba(20, 162, 186, 0.2);
        }

        .submit-btn {
            background: linear-gradient(135deg, #14a2ba, #125d72);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(20, 162, 186, 0.3);
        }

        /* Footer */
        footer {
            background: #125d72;
            color: white;
            padding: 2rem 0;
            text-align: center;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            color: #ffa500;
            margin-bottom: 1rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-text h1 {
                font-size: 2.5rem;
            }

            .contact-content {
                grid-template-columns: 1fr;
            }
        }

        /* Floating Elements */
        .floating-element {
            position: fixed;
            pointer-events: none;
            z-index: -1;
        }

        .floating-1 {
            top: 20%;
            left: 10%;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #ffa500, #ff8c00);
            border-radius: 50%;
            opacity: 0.1;
            animation: float 15s ease-in-out infinite;
        }

        .floating-2 {
            top: 60%;
            right: 15%;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #14a2ba, #125d72);
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s ease-in-out infinite reverse;
        }

        /* Scroll Animations */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .animate-on-scroll.animated {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <!-- Floating Elements -->
    <div class="floating-element floating-1"></div>
    <div class="floating-element floating-2"></div>

    <!-- Header -->
    <header>
        <nav class="container">
            <div class="logo">APD Manager</div>
            <ul class="nav-links">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#features">Fitur</a></li>
                <li><a href="#stats">Statistik</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Manajemen & Pelaporan APD</h1>
                    <p>Sistem terintegrasi untuk mengelola dan melaporkan penggunaan Alat Pelindung Diri di PT IPC Terminal Petikemas Palembang. Keselamatan kerja adalah prioritas utama kami.</p>
                    <a href="login.php" class="cta-button">Mulai Sekarang</a>
                </div>
                <div class="hero-visual">
                    <div class="safety-icon"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Fitur Unggulan</h2>
            <div class="features-grid">
                <div class="feature-card animate-on-scroll">
                    <div class="feature-icon">📊</div>
                    <h3>Monitoring Real-time</h3>
                    <p>Pantau penggunaan APD secara real-time dengan dashboard yang informatif dan mudah dipahami.</p>
                </div>
                <div class="feature-card animate-on-scroll">
                    <div class="feature-icon">📋</div>
                    <h3>Pelaporan Otomatis</h3>
                    <p>Generate laporan komprehensif secara otomatis dengan berbagai format dan periode waktu.</p>
                </div>
                <div class="feature-card animate-on-scroll">
                    <div class="feature-icon">🔔</div>
                    <h3>Notifikasi Cerdas</h3>
                    <p>Terima notifikasi untuk penggantian APD, maintenance, dan reminder keselamatan kerja.</p>
                </div>
                <div class="feature-card animate-on-scroll">
                    <div class="feature-icon">📱</div>
                    <h3>Mobile Friendly</h3>
                    <p>Akses sistem dari mana saja menggunakan smartphone atau tablet dengan interface yang responsif.</p>
                </div>
                <div class="feature-card animate-on-scroll">
                    <div class="feature-icon">🛡️</div>
                    <h3>Keamanan Data</h3>
                    <p>Sistem keamanan berlapis untuk melindungi data sensitif perusahaan dan karyawan.</p>
                </div>
                <div class="feature-card animate-on-scroll">
                    <div class="feature-icon">⚡</div>
                    <h3>Performa Tinggi</h3>
                    <p>Sistem yang cepat dan reliabel untuk mendukung operasional harian terminal petikemas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="stats">
        <div class="container">
            <h2 class="section-title" style="color: white; margin-bottom: 3rem;">Statistik Keselamatan</h2>
            <div class="stats-grid">
                <div class="stat-item animate-on-scroll">
                    <div class="stat-number" data-target="500">0</div>
                    <div class="stat-label">Karyawan Terlindungi</div>
                </div>
                <div class="stat-item animate-on-scroll">
                    <div class="stat-number" data-target="1200">0</div>
                    <div class="stat-label">APD Terpantau</div>
                </div>
                <div class="stat-item animate-on-scroll">
                    <div class="stat-number" data-target="99">0</div>
                    <div class="stat-label">% Kepatuhan Keselamatan</div>
                </div>
                <div class="stat-item animate-on-scroll">
                    <div class="stat-number" data-target="24">0</div>
                    <div class="stat-label">Jam Monitoring</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title animate-on-scroll">Hubungi Kami</h2>
            <div class="contact-content">
                <div class="contact-info animate-on-scroll">
                    <h3>PT IPC Terminal Petikemas Palembang</h3>
                    <p>Jl. Mayor Zen, Palembang, Sumatera Selatan</p>
                    <p>📞 (0711) 123-4567</p>
                    <p>📧 safety@ipc-palembang.co.id</p>
                    <p>🌐 www.ipc-palembang.co.id</p>
                </div>
                <form class="contact-form animate-on-scroll">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="department">Departemen</label>
                        <input type="text" id="department" name="department">
                    </div>
                    <div class="form-group">
                        <label for="message">Pesan</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>APD Manager</h3>
                    <p>Sistem manajemen APD terdepan untuk keselamatan kerja di lingkungan terminal petikemas.</p>
                </div>
                <div class="footer-section">
                    <h3>Kontak</h3>
                    <p>PT IPC Terminal Petikemas Palembang</p>
                    <p>Jl. Mayor Zen, Palembang</p>
                </div>
                <div class="footer-section">
                    <h3>Layanan</h3>
                    <p>Monitoring APD</p>
                    <p>Pelaporan Keselamatan</p>
                    <p>Training Keselamatan</p>
                </div>
            </div>
            <div style="border-top: 1px solid #14a2ba; padding-top: 2rem; margin-top: 2rem;">
                <p>&copy; 2025 PT IPC Terminal Petikemas Palembang. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                }
            });
        }, observerOptions);

        // Observe all elements with animate-on-scroll class
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });

        // Counter animation for stats
        function animateCounter(element, target, duration = 2000) {
            let start = 0;
            const increment = target / (duration / 16);
            const timer = setInterval(() => {
                start += increment;
                if (start >= target) {
                    element.textContent = target;
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(start);
                }
            }, 16);
        }

        // Animate counters when stats section is visible
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counters = entry.target.querySelectorAll('.stat-number');
                    counters.forEach(counter => {
                        const target = parseInt(counter.getAttribute('data-target'));
                        animateCounter(counter, target);
                    });
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        const statsSection = document.querySelector('.stats');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }

        // Form submission
        document.querySelector('.contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simple form validation
            const formData = new FormData(this);
            const name = formData.get('name');
            const email = formData.get('email');
            const message = formData.get('message');
            
            if (name && email && message) {
                alert('Terima kasih! Pesan Anda telah terkirim. Tim kami akan segera menghubungi Anda.');
                this.reset();
            } else {
                alert('Mohon lengkapi semua field yang wajib diisi.');
            }
        });

        // Header background on scroll
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.background = 'linear-gradient(135deg, rgba(18, 93, 114, 0.95) 0%, rgba(20, 162, 186, 0.95) 100%)';
            } else {
                header.style.background = 'linear-gradient(135deg, #125d72 0%, #14a2ba 100%)';
            }
        });

        // Add subtle parallax effect to hero section
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero');
            if (hero) {
                hero.style.transform = `translateY(${scrolled * 0.5}px)`;
            }
        });
    </script>
</body>
</html>