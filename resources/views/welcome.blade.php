<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arsip Surat - Sistem Manajemen Dokumen</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }
        
        /* Background gradient */
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            position: relative;
        }
        
        .gradient-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }
        
        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            transition: all 0.3s ease;
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            font-size: 1.5rem;
            color: #667eea;
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        
        .nav-link {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .nav-link:hover {
            color: #667eea;
            transform: translateY(-2px);
        }
        
        .nav-link.btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: 2px solid transparent;
        }
        
        .nav-link.btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            color: white;
        }
        
        /* Hero Section */
        .hero {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }
        
        .hero-container {
            max-width: 1200px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }
        
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }
        
        .hero-content p {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
            line-height: 1.8;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 3rem;
        }
        
        .btn {
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            cursor: pointer;
        }
        
        .btn-white {
            background: white;
            color: #667eea;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .btn-white:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }
        
        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
            transform: translateY(-3px);
        }
        
        /* Features */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .feature {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .feature:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: #ffd700;
            margin-bottom: 1rem;
        }
        
        .feature h3 {
            color: white;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .feature p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
        }
        
        /* Hero Illustration */
        .hero-illustration {
            position: relative;
        }
        
        .document-stack {
            position: relative;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .document {
            width: 280px;
            height: 200px;
            background: white;
            border-radius: 15px;
            position: absolute;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            padding: 2rem;
            animation: float 6s ease-in-out infinite;
        }
        
        .document:nth-child(1) {
            top: 0;
            left: 0;
            z-index: 3;
            background: linear-gradient(135deg, #fff 0%, #f8f9ff 100%);
            animation-delay: 0s;
        }
        
        .document:nth-child(2) {
            top: 20px;
            left: 20px;
            z-index: 2;
            background: linear-gradient(135deg, #fff 0%, #fff8f0 100%);
            animation-delay: 2s;
        }
        
        .document:nth-child(3) {
            top: 40px;
            left: 40px;
            z-index: 1;
            background: linear-gradient(135deg, #fff 0%, #f0fff4 100%);
            animation-delay: 4s;
        }
        
        .doc-header {
            height: 8px;
            background: #667eea;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
        
        .doc-line {
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            margin-bottom: 0.5rem;
        }
        
        .doc-line:nth-child(2) { width: 80%; }
        .doc-line:nth-child(3) { width: 60%; }
        .doc-line:nth-child(4) { width: 90%; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(1deg); }
        }
        
        /* Floating Elements */
        .floating-element {
            position: absolute;
            animation: floatElement 8s ease-in-out infinite;
        }
        
        .floating-element:nth-child(1) {
            top: 10%;
            right: 10%;
            animation-delay: 0s;
        }
        
        .floating-element:nth-child(2) {
            top: 60%;
            right: 5%;
            animation-delay: 3s;
        }
        
        .floating-element:nth-child(3) {
            top: 30%;
            left: 5%;
            animation-delay: 6s;
        }
        
        @keyframes floatElement {
            0%, 100% { transform: translateY(0px) scale(1); opacity: 0.7; }
            50% { transform: translateY(-20px) scale(1.1); opacity: 1; }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 2rem;
            }
            
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .cta-buttons {
                justify-content: center;
            }
            
            .nav-links {
                gap: 1rem;
            }
            
            .btn {
                padding: 0.8rem 1.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <i class="fas fa-archive"></i>
                <span>Arsip Surat</span>
            </div>
            
            @if (Route::has('login'))
                <div class="nav-links">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="nav-link btn-primary">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">
                            <i class="fas fa-sign-in-alt"></i>
                            Masuk
                        </a>
                        
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="nav-link btn-primary">
                                <i class="fas fa-user-plus"></i>
                                Daftar
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="gradient-bg">
        <!-- Floating Elements -->
        <div class="floating-element">
            <i class="fas fa-file-alt" style="font-size: 2rem; color: rgba(255,255,255,0.3);"></i>
        </div>
        <div class="floating-element">
            <i class="fas fa-folder" style="font-size: 1.5rem; color: rgba(255,255,255,0.2);"></i>
        </div>
        <div class="floating-element">
            <i class="fas fa-search" style="font-size: 1.8rem; color: rgba(255,255,255,0.25);"></i>
        </div>
        
        <div class="hero">
            <div class="hero-container">
                <div class="hero-content">
                    <h1>Sistem Arsip Surat Digital</h1>
                    <p>Kelola, simpan, dan temukan dokumen surat dengan mudah. Sistem manajemen arsip yang modern, aman, dan efisien untuk organisasi Anda.</p>
                    
                    <div class="cta-buttons">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-white">
                                <i class="fas fa-rocket"></i>
                                Mulai Sekarang
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-white">
                                <i class="fas fa-rocket"></i>
                                Mulai Gratis
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline">
                                <i class="fas fa-sign-in-alt"></i>
                                Masuk
                            </a>
                        @endauth
                    </div>
                    
                    <div class="features">
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3>Keamanan Terjamin</h3>
                            <p>Data arsip Anda dilindungi dengan enkripsi tingkat enterprise</p>
                        </div>
                        
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-search-plus"></i>
                            </div>
                            <h3>Pencarian Cerdas</h3>
                            <p>Temukan dokumen dengan cepat menggunakan fitur pencarian canggih</p>
                        </div>
                        
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <h3>Akses Dimana Saja</h3>
                            <p>Akses arsip Anda kapan saja, dimana saja melalui perangkat apapun</p>
                        </div>
                    </div>
                </div>
                
                <div class="hero-illustration">
                    <div class="document-stack">
                        <div class="document">
                            <div class="doc-header"></div>
                            <div class="doc-line"></div>
                            <div class="doc-line"></div>
                            <div class="doc-line"></div>
                            <div class="doc-line"></div>
                        </div>
                        <div class="document">
                            <div class="doc-header"></div>
                            <div class="doc-line"></div>
                            <div class="doc-line"></div>
                            <div class="doc-line"></div>
                            <div class="doc-line"></div>
                        </div>
                        <div class="document">
                            <div class="doc-header"></div>
                            <div class="doc-line"></div>
                            <div class="doc-line"></div>
                            <div class="doc-line"></div>
                            <div class="doc-line"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>