<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filipe Domingos dos Santos | Desenvolvedor Full Stack & Designer Gráfico | Moçambique</title>
    <meta name="description"
        content="Desenvolvimento web profissional, design gráfico, criação de logotipos e sistemas empresariais em Moçambique. Transformando ideias em soluções digitais de alto impacto.">
    <meta name="keywords"
        content="desenvolvedor web, design gráfico, logotipos, flyers, sistemas, Moçambique, Quelimane, Laravel, PHP">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #0a0a0f;
            --bg-secondary: #12121a;
            --bg-card: #1a1a2e;
            --bg-card-hover: #1f1f35;
            --accent-primary: #6c63ff;
            --accent-secondary: #00d4aa;
            --accent-tertiary: #ff6b9d;
            --accent-warm: #f59e0b;
            --text-primary: #e8e8f0;
            --text-secondary: #9ca3af;
            --text-muted: #6b7280;
            --border: rgba(108, 99, 255, 0.15);
            --glass: rgba(26, 26, 46, 0.8);
            --glow: rgba(108, 99, 255, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.7;
            overflow-x: hidden;
        }

        ::selection {
            background: var(--accent-primary);
            color: #fff;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent-primary);
            border-radius: 3px;
        }

        /* Scroll Progress */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary), var(--accent-tertiary));
            z-index: 10000;
            transition: width 0.1s;
        }

        /* Navbar */
        .navbar-custom {
            background: rgba(10, 10, 15, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0.8rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s;
        }

        .navbar-custom.scrolled {
            padding: 0.5rem 0;
            background: rgba(10, 10, 15, 0.95);
        }

        .nav-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--text-primary) !important;
            text-decoration: none;
            font-family: 'JetBrains Mono', monospace;
        }

        .nav-brand span {
            color: var(--accent-primary);
        }

        .nav-link-custom {
            color: var(--text-secondary) !important;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s;
            position: relative;
            text-decoration: none;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            color: var(--accent-primary) !important;
        }

        .nav-link-custom::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--accent-primary);
            transition: all 0.3s;
            transform: translateX(-50%);
        }

        .nav-link-custom:hover::after,
        .nav-link-custom.active::after {
            width: 60%;
        }

        .nav-cta {
            background: var(--accent-primary);
            color: #fff !important;
            padding: 0.5rem 1.5rem !important;
            border-radius: 8px;
            font-weight: 600;
        }

        .nav-cta:hover {
            background: #5a52e0;
            transform: translateY(-1px);
        }

        /* Hero */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding-top: 80px;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(108, 99, 255, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -10%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0, 212, 170, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-30px);
            }
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            font-size: 0.85rem;
            color: var(--accent-secondary);
            margin-bottom: 1.5rem;
        }

        .hero-badge .dot {
            width: 8px;
            height: 8px;
            background: var(--accent-secondary);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.3;
            }
        }

        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        .hero-title .gradient-text {
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.15rem;
            color: var(--text-secondary);
            max-width: 550px;
            margin-bottom: 2rem;
            line-height: 1.8;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2.5rem;
        }

        .btn-glow {
            background: linear-gradient(135deg, var(--accent-primary), #8b7fff);
            color: #fff;
            border: none;
            padding: 0.9rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 20px var(--glow);
        }

        .btn-glow:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px var(--glow);
            color: #fff;
        }

        .btn-outline-custom {
            background: transparent;
            border: 2px solid var(--border);
            color: var(--text-primary);
            padding: 0.9rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline-custom:hover {
            border-color: var(--accent-primary);
            color: var(--accent-primary);
            transform: translateY(-3px);
        }

        .tech-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }

        .tech-pill {
            background: var(--bg-card);
            border: 1px solid var(--border);
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            color: var(--text-secondary);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .tech-pill:hover {
            border-color: var(--accent-primary);
            color: var(--accent-primary);
            transform: translateY(-2px);
        }

        .hero-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-avatar-wrapper {
            width: 320px;
            height: 320px;
            position: relative;
        }

        .hero-avatar-bg {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            border-radius: 30px;
            transform: rotate(-5deg);
            position: absolute;
            opacity: 0.2;
            animation: morphBg 8s ease-in-out infinite;
        }

        @keyframes morphBg {

            0%,
            100% {
                border-radius: 30px;
                transform: rotate(-5deg);
            }

            50% {
                border-radius: 50%;
                transform: rotate(5deg);
            }
        }

        .hero-avatar-inner {
            width: 100%;
            height: 100%;
            background: var(--bg-card);
            border: 2px solid var(--border);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            overflow: hidden;
        }

        .hero-avatar-inner i {
            font-size: 6rem;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .floating-badge {
            position: absolute;
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            padding: 0.6rem 1rem;
            border-radius: 12px;
            font-size: 0.8rem;
            color: var(--text-primary);
            z-index: 3;
            white-space: nowrap;
        }

        .floating-badge.b1 {
            top: 10%;
            right: -10%;
            animation: floatBadge 4s ease-in-out infinite;
        }

        .floating-badge.b2 {
            bottom: 15%;
            left: -10%;
            animation: floatBadge 5s ease-in-out infinite 1s;
        }

        .floating-badge.b3 {
            top: 50%;
            right: -15%;
            animation: floatBadge 6s ease-in-out infinite 0.5s;
        }

        @keyframes floatBadge {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Sections */
        .section {
            padding: 100px 0;
            position: relative;
        }

        .section-dark {
            background: var(--bg-secondary);
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(108, 99, 255, 0.1);
            border: 1px solid var(--border);
            padding: 0.4rem 1.2rem;
            border-radius: 50px;
            font-size: 0.8rem;
            color: var(--accent-primary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: clamp(2rem, 4vw, 2.8rem);
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            color: var(--text-secondary);
            font-size: 1.05rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Services */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .service-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary));
            transform: scaleX(0);
            transition: transform 0.4s;
        }

        .service-card:hover {
            transform: translateY(-8px);
            border-color: rgba(108, 99, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.2rem;
        }

        .service-icon.dev {
            background: rgba(108, 99, 255, 0.15);
            color: var(--accent-primary);
        }

        .service-icon.design {
            background: rgba(255, 107, 157, 0.15);
            color: var(--accent-tertiary);
        }

        .service-icon.mobile {
            background: rgba(0, 212, 170, 0.15);
            color: var(--accent-secondary);
        }

        .service-icon.consult {
            background: rgba(245, 158, 11, 0.15);
            color: var(--accent-warm);
        }

        .service-card h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.8rem;
        }

        .service-card p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            line-height: 1.7;
        }

        .service-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-top: 1rem;
        }

        .service-tag {
            background: rgba(108, 99, 255, 0.08);
            color: var(--text-secondary);
            padding: 0.2rem 0.7rem;
            border-radius: 6px;
            font-size: 0.75rem;
        }

        /* Projects */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .project-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s;
        }

        .project-card:hover {
            transform: translateY(-8px);
            border-color: rgba(108, 99, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .project-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(108, 99, 255, 0.1), rgba(0, 212, 170, 0.05));
            border-bottom: 1px solid var(--border);
        }

        .project-icon-wrap {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .project-body {
            padding: 1.5rem;
        }

        .project-card h3 {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .project-card .desc {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .project-tech {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .project-tech span {
            background: rgba(108, 99, 255, 0.1);
            color: var(--accent-primary);
            padding: 0.2rem 0.7rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .project-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--accent-primary);
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            margin-top: 1rem;
            transition: gap 0.3s;
        }

        .project-link:hover {
            gap: 10px;
            color: var(--accent-secondary);
        }

        /* Process */
        .process-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            position: relative;
        }

        .process-step {
            text-align: center;
            position: relative;
        }

        .step-num {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.2rem;
            font-weight: 800;
            font-size: 1.5rem;
            color: #fff;
            box-shadow: 0 8px 20px var(--glow);
        }

        .process-step h4 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .process-step p {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1.5rem;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem 1.5rem;
            text-align: center;
            transition: all 0.3s;
        }

        .stat-card:hover {
            border-color: var(--accent-primary);
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: block;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.85rem;
            font-weight: 500;
            margin-top: 0.3rem;
            display: block;
        }

        /* Testimonials */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .testimonial-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            position: relative;
        }

        .testimonial-card::before {
            content: '\201C';
            position: absolute;
            top: 1rem;
            right: 1.5rem;
            font-size: 4rem;
            color: rgba(108, 99, 255, 0.15);
            font-family: Georgia, serif;
            line-height: 1;
        }

        .testimonial-text {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.8;
            margin-bottom: 1.2rem;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .author-avatar {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .author-name {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .author-role {
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        /* Contact */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .contact-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s;
        }

        .contact-card:hover {
            border-color: var(--accent-primary);
            transform: translateY(-5px);
        }

        .contact-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            background: rgba(108, 99, 255, 0.15);
            color: var(--accent-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin: 0 auto 1rem;
        }

        .contact-card h4 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .contact-card a {
            color: var(--accent-primary);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .contact-card a:hover {
            color: var(--accent-secondary);
        }

        .cta-box {
            background: linear-gradient(135deg, rgba(108, 99, 255, 0.15), rgba(0, 212, 170, 0.1));
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            margin-top: 3rem;
        }

        .cta-box h3 {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 0.8rem;
        }

        .cta-box p {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
        }

        /* Footer */
        .footer {
            background: var(--bg-secondary);
            border-top: 1px solid var(--border);
            padding: 3rem 0;
            text-align: center;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .social-link {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            transition: all 0.3s;
            text-decoration: none;
        }

        .social-link:hover {
            border-color: var(--accent-primary);
            color: var(--accent-primary);
            transform: translateY(-3px);
        }

        .footer-text {
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        /* Particles */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: var(--accent-primary);
            border-radius: 50%;
            opacity: 0.3;
            animation: rise 10s infinite;
        }

        @keyframes rise {
            0% {
                transform: translateY(100vh) scale(0);
                opacity: 0;
            }

            50% {
                opacity: 0.5;
            }

            100% {
                transform: translateY(-100px) scale(1);
                opacity: 0;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero {
                padding-top: 100px;
                text-align: center;
            }

            .hero-subtitle {
                margin: 0 auto 2rem;
            }

            .hero-buttons {
                justify-content: center;
            }

            .tech-pills {
                justify-content: center;
            }

            .hero-avatar-wrapper {
                width: 200px;
                height: 200px;
                margin: 2rem auto 0;
            }

            .floating-badge {
                display: none;
            }

            .projects-grid {
                grid-template-columns: 1fr;
            }

            .navbar-collapse {
                background: var(--bg-secondary);
                border-radius: 12px;
                padding: 1rem;
                margin-top: 0.5rem;
                border: 1px solid var(--border);
            }
        }
    </style>
</head>

<body>
    <div class="scroll-progress" id="scrollProgress"></div>

    <!-- Navbar -->
    <nav class="navbar-custom">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a href="#" class="nav-brand">&lt;Filipe<span>Dev</span>/&gt;</a>
                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navMenu"
                    style="background:none;border:1px solid var(--border);color:var(--text-secondary);padding:0.4rem 0.8rem;border-radius:8px;">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse d-lg-flex justify-content-end" id="navMenu">
                    <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-1">
                        <a href="#home" class="nav-link-custom active">Início</a>
                        <a href="#services" class="nav-link-custom">Serviços</a>
                        <a href="#projects" class="nav-link-custom">Projetos</a>
                        <a href="#process" class="nav-link-custom">Processo</a>
                        <a href="#stats" class="nav-link-custom">Resultados</a>
                        <a href="#contact" class="nav-link-custom nav-cta"><i class="fab fa-whatsapp"></i> Contacto</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section id="home" class="hero">
        <div class="particles" id="particles"></div>
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="hero-badge"><span class="dot"></span> Disponível para novos projetos</div>
                    <h1 class="hero-title">@if(isset($settings['hero_title']))
                        {!! str_replace('ideias', '<span class=\"gradient-text\">ideias</span>', str_replace('de impacto', '<span class=\"gradient-text\">de impacto</span>', $settings['hero_title'])) !!}
                    @else Transformando <span class="gradient-text">ideias</span> em soluções digitais <span
                        class="gradient-text">de impacto</span> @endif</h1>
                    <p class="hero-subtitle">
                        {{ $settings['hero_subtitle'] ?? 'Full Stack Developer, Designer Gráfico & Especialista em Sistemas Empresariais. Criando experiências digitais que conectam tecnologia, design e eficiência para impulsionar o seu negócio.' }}
                    </p>
                    <div class="hero-buttons">
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '258847240296') }}"
                            class="btn-glow" target="_blank"><i class="fab fa-whatsapp"></i> Iniciar Projeto</a>
                        <a href="#projects" class="btn-outline-custom"><i class="fas fa-eye"></i> Ver Projetos</a>
                    </div>
                    <div class="tech-pills">
                        <span class="tech-pill"><i class="fab fa-laravel"></i> Laravel</span>
                        <span class="tech-pill"><i class="fab fa-php"></i> PHP</span>
                        <span class="tech-pill"><i class="fab fa-vuejs"></i> Vue.js</span>
                        <span class="tech-pill"><i class="fab fa-js-square"></i> JavaScript</span>
                        <span class="tech-pill"><i class="fas fa-database"></i> MySQL</span>
                        <span class="tech-pill"><i class="fas fa-palette"></i> Design</span>
                        <span class="tech-pill"><i class="fas fa-paint-brush"></i> Photoshop</span>
                    </div>
                </div>
                <div class="col-lg-5 hero-visual" data-aos="fade-left" data-aos-delay="200">
                    <div class="hero-avatar-wrapper">
                        <div class="hero-avatar-bg"></div>
                        <div class="hero-avatar-inner"><i class="fas fa-code"></i></div>
                        <div class="floating-badge b1"><i class="fas fa-check-circle"
                                style="color:var(--accent-secondary);margin-right:4px;"></i> 8+ Sistemas</div>
                        <div class="floating-badge b2"><i class="fas fa-star"
                                style="color:var(--accent-warm);margin-right:4px;"></i> Design Gráfico</div>
                        <div class="floating-badge b3"><i class="fas fa-rocket"
                                style="color:var(--accent-tertiary);margin-right:4px;"></i> 99.9% Uptime</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section id="services" class="section section-dark">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <span class="section-label"><i class="fas fa-briefcase"></i> Serviços</span>
                <h2 class="section-title">O que eu faço</h2>
                <p class="section-subtitle">Soluções completas em desenvolvimento, design e consultoria para transformar
                    o seu negócio</p>
            </div>
            <div class="services-grid">
                @foreach($services as $index => $service)
                    <div class="service-card" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div
                            class="service-icon @if($index % 4 == 0) dev @elseif($index % 4 == 1) design @elseif($index % 4 == 2) mobile @else consult @endif">
                            <i class="{{ $service->icon }}"></i></div>
                        <h3>{{ $service->title }}</h3>
                        <p>{{ $service->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Projects -->
    <section id="projects" class="section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <span class="section-label"><i class="fas fa-rocket"></i> Portfólio</span>
                <h2 class="section-title">Projetos em Destaque</h2>
                <p class="section-subtitle">Sistemas reais em produção, a servir empresas e organizações em Moçambique
                </p>
            </div>
            <div class="projects-grid">
                @foreach($projects as $index => $project)
                    <div class="project-card" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
                        <div class="project-header">
                            <div class="project-icon-wrap"
                                style="background:rgba(108,99,255,0.15);color:var(--accent-primary);"><i
                                    class="{{ $project->icon }}"></i></div>
                        </div>
                        <div class="project-body">
                            <h3>{{ $project->title }}</h3>
                            <p class="desc">{{ $project->description }}</p>
                            <div class="project-tech">
                                @foreach(explode(',', $project->technologies) as $tech)
                                    <span>{{ trim($tech) }}</span>
                                @endforeach
                            </div>
                            @if($project->url)
                                <a href="{{ $project->url }}" class="project-link" target="_blank">Ver Projeto <i
                                        class="fas fa-arrow-right"></i></a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Process -->
    <section id="process" class="section section-dark">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <span class="section-label"><i class="fas fa-cogs"></i> Processo</span>
                <h2 class="section-title">Como Trabalho</h2>
                <p class="section-subtitle">Um processo ágil e transparente do conceito à entrega final</p>
            </div>
            <div class="process-grid">
                <div class="process-step" data-aos="fade-up" data-aos-delay="0">
                    <div class="step-num">1</div>
                    <h4>Descoberta</h4>
                    <p>Análise detalhada das necessidades e objetivos do seu negócio.</p>
                </div>
                <div class="process-step" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-num">2</div>
                    <h4>Estratégia & Design</h4>
                    <p>Planejamento da arquitetura, UX/UI design e escolha da stack ideal.</p>
                </div>
                <div class="process-step" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-num">3</div>
                    <h4>Execução</h4>
                    <p>Desenvolvimento ágil com foco em qualidade, segurança e performance.</p>
                </div>
                <div class="process-step" data-aos="fade-up" data-aos-delay="300">
                    <div class="step-num">4</div>
                    <h4>Entrega & Suporte</h4>
                    <p>Deploy, testes finais, formação e suporte contínuo 24/7.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section id="stats" class="section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <span class="section-label"><i class="fas fa-chart-line"></i> Resultados</span>
                <h2 class="section-title">Números que Falam</h2>
                <p class="section-subtitle">Impacto real e mensurável entregue aos meus clientes</p>
            </div>
            <div class="stats-grid">
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="0"><span class="stat-number"
                        data-count="8">0</span><span class="stat-label">Sistemas Desenvolvidos</span></div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="100"><span class="stat-number"
                        data-count="6">0</span><span class="stat-label">Sistemas em Produção</span></div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="200"><span
                        class="stat-number">99.9%</span><span class="stat-label">Uptime Garantido</span></div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="300"><span class="stat-number"
                        data-count="600">0</span><span class="stat-label">Usuários Ativos</span></div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="400"><span class="stat-number"
                        data-count="7">0</span><span class="stat-label">Setores Atendidos</span></div>
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="500"><span
                        class="stat-number">24/7</span><span class="stat-label">Suporte Técnico</span></div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="section section-dark">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <span class="section-label"><i class="fas fa-envelope"></i> Contacto</span>
                <h2 class="section-title">Vamos Trabalhar Juntos</h2>
                <p class="section-subtitle">Pronto para transformar suas ideias em soluções digitais de impacto? Fale
                    comigo!</p>
            </div>
            <div class="contact-grid">
                <div class="contact-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                    <h4>Email</h4>
                    <a href="mailto:{{ $settings['contact_email'] ?? 'filipedomingos198@gmail.com' }}">{{
                        $settings['contact_email'] ?? 'filipedomingos198@gmail.com' }}</a>
                </div>
                <div class="contact-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-icon" style="background:rgba(0,212,170,0.15);color:var(--accent-secondary);"><i
                            class="fab fa-whatsapp"></i></div>
                    <h4>WhatsApp</h4>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '258847240296') }}"
                        target="_blank">{{ $settings['contact_whatsapp'] ?? '+258 84 724 0296' }}</a>
                </div>
                <div class="contact-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="contact-icon" style="background:rgba(255,107,157,0.15);color:var(--accent-tertiary);"><i
                            class="fas fa-phone"></i></div>
                    <h4>Telefone</h4>
                    <a
                        href="tel:{{ preg_replace('/[^0-9]/', '', $settings['contact_phone'] ?? '258862134230') }}">{{ $settings['contact_phone'] ?? '+258 86 213 4230' }}</a>
                </div>
                <div class="contact-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="contact-icon" style="background:rgba(245,158,11,0.15);color:var(--accent-warm);"><i
                            class="fas fa-map-marker-alt"></i></div>
                    <h4>Localização</h4>
                    <p style="color:var(--text-secondary);font-size:0.9rem;margin:0;">
                        {{ $settings['contact_location'] ?? 'Quelimane, Moçambique' }}<br><small
                            style="color:var(--text-muted);">Presencial & Remoto</small></p>
                </div>
            </div>
            <div class="cta-box" data-aos="fade-up">
                <h3>Pronto para começar o seu projeto?</h3>
                <p>Envie-me uma mensagem e vamos discutir como posso ajudar a impulsionar o seu negócio com soluções
                    digitais à medida.</p>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '258847240296') }}"
                    class="btn-glow" target="_blank"><i class="fab fa-whatsapp"></i> Iniciar Conversa no WhatsApp</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="social-links">
                <a href="mailto:{{ $settings['contact_email'] ?? 'filipedomingos198@gmail.com' }}" class="social-link"
                    title="Email"><i class="fas fa-envelope"></i></a>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '258847240296') }}"
                    class="social-link" title="WhatsApp" target="_blank"><i class="fab fa-whatsapp"></i></a>
                <a href="tel:{{ preg_replace('/[^0-9]/', '', $settings['contact_phone'] ?? '258862134230') }}"
                    class="social-link" title="Telefone"><i class="fas fa-phone"></i></a>
                <a href="https://www.linkedin.com/in/filipe-dos-santos-b2147311a/" class="social-link" title="LinkedIn"
                    target="_blank"><i class="fab fa-linkedin"></i></a>
                <a href="https://github.com/filipeive" class="social-link" title="GitHub" target="_blank"><i
                        class="fab fa-github"></i></a>
                <a href="https://facebook.com/filipedomingos.31" class="social-link" title="Facebook" target="_blank"><i
                        class="fab fa-facebook"></i></a>
            </div>
            <p class="footer-text">© 2025 Filipe Domingos dos Santos. Todos os direitos reservados.</p>
            <p class="footer-text" style="margin-top:0.3rem;font-size:0.8rem;">Desenvolvimento Web • Design Gráfico •
                Sistemas Empresariais • Moçambique</p>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Init AOS animations
        AOS.init({ duration: 800, easing: 'ease-out-cubic', once: true, offset: 80 });

        // Scroll progress bar
        window.addEventListener('scroll', () => {
            const scrolled = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
            const sp = document.getElementById('scrollProgress');
            if (sp) sp.style.width = scrolled + '%';
        });

        // Navbar scroll effect
        const navbar = document.querySelector('.navbar-custom');
        window.addEventListener('scroll', () => {
            if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // Active nav link on scroll
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link-custom');
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(s => { if (pageYOffset >= s.offsetTop - 200) current = s.getAttribute('id'); });
            navLinks.forEach(l => {
                l.classList.remove('active');
                if (l.getAttribute('href') === '#' + current) l.classList.add('active');
            });
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) target.scrollIntoView({ behavior: 'smooth' });
                    // Close mobile nav
                    const navCollapse = document.getElementById('navMenu');
                    if (navCollapse && navCollapse.classList.contains('show')) {
                        bootstrap.Collapse.getInstance(navCollapse)?.hide();
                    }
                }
            });
        });

        // Counter animation for stats
        const animateCounters = () => {
            document.querySelectorAll('[data-count]').forEach(el => {
                const target = +el.dataset.count;
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) { el.textContent = target + '+'; clearInterval(timer); }
                    else el.textContent = Math.floor(current) + '+';
                }, 16);
            });
        };
        const statsSection = document.getElementById('stats');
        let statsAnimated = false;
        const statsObserver = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting && !statsAnimated) { statsAnimated = true; animateCounters(); }
        }, { threshold: 0.3 });
        if (statsSection) statsObserver.observe(statsSection);

        // Particles
        const particlesContainer = document.getElementById('particles');
        if (particlesContainer) {
            for (let i = 0; i < 30; i++) {
                const p = document.createElement('div');
                p.className = 'particle';
                p.style.left = Math.random() * 100 + '%';
                p.style.animationDuration = (Math.random() * 10 + 5) + 's';
                p.style.animationDelay = Math.random() * 5 + 's';
                p.style.width = p.style.height = (Math.random() * 3 + 1) + 'px';
                particlesContainer.appendChild(p);
            }
        }
    </script>
</body>

</html>