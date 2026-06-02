<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Kasiye Taye - Professional ICT Specialist offering Software Development, Network Engineering, CCTV Installation, and Graphics Design services in Ethiopia')">
    <meta name="keywords" content="@yield('meta_keywords', 'Kasiye Taye, Software Developer, Network Engineer, CCTV Installation, Graphics Design, Laravel, Ethiopia')">
    <meta name="author" content="Kasiye Taye">
    
    <title>@yield('title', 'Kasiye Taye - Professional ICT Specialist | Software Developer | Network Engineer')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Preload Critical Assets -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" as="style">
    
    <!-- CSS Dependencies -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <!-- Custom CSS -->
    <style>
        /* Modern CSS Variables */
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --primary-light: #3b82f6;
            --secondary: #8b5cf6;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #0f172a;
            --darker: #020617;
            --light: #f8fafc;
            --gray: #64748b;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --glow: 0 0 20px rgba(37, 99, 235, 0.4);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            background: var(--dark);
            color: var(--light);
        }
        
        /* Custom Cursor */
        .custom-cursor {
            width: 20px;
            height: 20px;
            background: var(--primary);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            transition: transform 0.1s ease;
            mix-blend-mode: difference;
        }
        
        .cursor-dot {
            width: 5px;
            height: 5px;
            background: white;
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 9999;
        }
        
        /* Loading Animation */
        .loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--darker);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            transition: opacity 0.5s ease;
        }
        
        .loader-hidden {
            opacity: 0;
            pointer-events: none;
        }
        
        .loader-content {
            text-align: center;
        }
        
        .loader-circle {
            width: 60px;
            height: 60px;
            border: 3px solid var(--primary);
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Animated Gradient Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            background: linear-gradient(135deg, var(--dark) 0%, var(--darker) 100%);
        }
        
        .animated-bg::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(37,99,235,0.1) 0%, transparent 50%);
            animation: pulse 10s ease infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: translate(-25%, -25%) scale(1); opacity: 0.5; }
            50% { transform: translate(-25%, -25%) scale(1.5); opacity: 0.8; }
        }
        
        /* Navbar */
        .navbar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            padding: 1rem 0;
            transition: var(--transition);
            z-index: 1000;
        }
        
        .navbar.scrolled {
            padding: 0.5rem 0;
            background: rgba(15, 23, 42, 0.98);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff 0%, var(--primary) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
            position: relative;
        }
        
        .navbar-brand::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: var(--transition);
        }
        
        .navbar-brand:hover::after {
            width: 100%;
        }
        
        .nav-link {
            color: var(--light) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            position: relative;
            transition: var(--transition);
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: var(--transition);
        }
        
        .nav-link:hover::before,
        .nav-link.active::before {
            width: 80%;
        }
        
        /* Dropdown Menu */
        .dropdown-menu {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
        }
        
        .dropdown-item {
            color: var(--light);
            transition: var(--transition);
        }
        
        .dropdown-item:hover {
            background: var(--primary);
            color: white;
        }
        
        /* Hero Section */
        .hero {
            min-height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }
        
        #heroCanvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .glitch-text {
            font-size: 5rem;
            font-weight: 800;
            position: relative;
            text-shadow: 0.05em 0 0 rgba(255,0,0,0.75), -0.05em -0.05em 0 rgba(0,255,0,0.75);
            animation: glitch 0.3s infinite;
        }
        
        @keyframes glitch {
            0% { transform: skew(0deg, 0deg); }
            20% { transform: skew(2deg, 1deg); }
            40% { transform: skew(-2deg, -1deg); }
            60% { transform: skew(1deg, 2deg); }
            80% { transform: skew(-1deg, -2deg); }
            100% { transform: skew(0deg, 0deg); }
        }
        
        .rotating-text {
            font-size: 2rem;
            color: var(--primary);
            font-weight: 600;
            min-height: 80px;
        }
        
        /* Profile Image Styles */
        .profile-wrapper {
            position: relative;
            display: inline-block;
        }
        
        .profile-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120%;
            height: 120%;
            background: radial-gradient(circle, rgba(37,99,235,0.3) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulseGlow 3s ease infinite;
        }
        
        @keyframes pulseGlow {
            0% { transform: translate(-50%, -50%) scale(1); opacity: 0.5; }
            50% { transform: translate(-50%, -50%) scale(1.1); opacity: 0.8; }
            100% { transform: translate(-50%, -50%) scale(1); opacity: 0.5; }
        }
        
        .profile-image {
            position: relative;
            z-index: 1;
            width: 350px;
            height: 350px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid var(--primary);
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }
        
        .profile-image:hover {
            transform: scale(1.02);
            box-shadow: 0 25px 50px rgba(37,99,235,0.3);
        }
        
        .profile-placeholder {
            width: 350px;
            height: 350px;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            font-weight: bold;
            color: white;
            border: 5px solid var(--primary);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            margin: 0 auto;
        }
        
        .social-icons {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            z-index: 2;
            background: rgba(0,0,0,0.7);
            padding: 8px 20px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
        }
        
        .social-icon {
            width: 35px;
            height: 35px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: var(--transition);
            text-decoration: none;
        }
        
        .social-icon:hover {
            transform: translateY(-3px);
            background: var(--primary-dark);
            color: white;
        }
        
        /* Stats Box */
        .stat-box {
            text-align: center;
            padding: 15px;
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }
        
        .stat-box h3 {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary);
            margin: 0;
        }
        
        .stat-box p {
            margin: 0;
            font-size: 0.9rem;
        }
        
        /* Animated Buttons */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 600;
            border: none;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
            z-index: 1;
            display: inline-block;
            text-decoration: none;
        }
        
        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
            z-index: -1;
        }
        
        .btn-primary-custom:hover::before {
            left: 100%;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: var(--glow);
            color: white;
        }
        
        .btn-outline-light {
            border: 2px solid white;
            color: white;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 600;
            background: transparent;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-outline-light:hover {
            background: white;
            color: var(--dark);
            transform: translateY(-3px);
        }
        
        /* Section Styles */
        .section {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
            font-size: 2.5rem;
            font-weight: bold;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }
        
        .bg-light {
            background-color: rgba(255,255,255,0.03) !important;
        }
        
        /* Skill Cards */
        .skill-card-flip {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .skill-card-flip::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(37,99,235,0.2), transparent);
            transition: left 0.5s;
        }
        
        .skill-card-flip:hover::before {
            left: 100%;
        }
        
        .skill-card-flip:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--box-shadow);
        }
        
        .skill-progress {
            height: 8px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 20px;
        }
        
        .skill-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 10px;
            width: 0;
            transition: width 1.5s ease;
            position: relative;
            overflow: hidden;
        }
        
        .skill-progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 200%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        /* Service Cards */
        .service-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: var(--transition);
            margin-bottom: 30px;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--box-shadow);
        }
        
        .service-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        /* Project Cards */
        .project-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            transition: var(--transition);
            position: relative;
            margin-bottom: 30px;
        }
        
        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--box-shadow);
        }
        
        .project-image {
            position: relative;
            overflow: hidden;
            height: 250px;
        }
        
        .project-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .project-card:hover .project-image img {
            transform: scale(1.1);
        }
        
        .project-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(37, 99, 235, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: var(--transition);
        }
        
        .project-card:hover .project-overlay {
            opacity: 1;
        }
        
        .project-content {
            padding: 20px;
        }
        
        .tech-tag {
            display: inline-block;
            padding: 4px 12px;
            background: rgba(37,99,235,0.2);
            border-radius: 20px;
            font-size: 12px;
            margin: 2px;
        }
        
        /* Timeline */
        .timeline {
            position: relative;
            padding: 20px 0;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 100%;
            background: linear-gradient(180deg, transparent, var(--primary), transparent);
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 50px;
        }
        
        .timeline-dot {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 20px;
            background: var(--primary);
            border-radius: 50%;
            border: 3px solid var(--dark);
            box-shadow: 0 0 0 3px var(--primary);
            z-index: 1;
        }
        
        .timeline-content {
            width: calc(50% - 50px);
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            position: relative;
        }
        
        .timeline-item:nth-child(odd) .timeline-content {
            margin-left: auto;
        }
        
        /* Contact Form */
        .contact-form {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 40px;
        }
        
        .form-group {
            position: relative;
            margin-bottom: 30px;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            color: white;
            transition: var(--transition);
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        /* Footer */
        .footer {
            background: var(--darker);
            padding: 60px 0 30px;
            margin-top: 60px;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin: 20px 0;
        }
        
        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: var(--transition);
        }
        
        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        /* Chat Widget */
        .chat-widget {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }
        
        .chat-toggle {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--glow);
            transition: var(--transition);
        }
        
        .chat-toggle:hover {
            transform: scale(1.1);
        }
        
        .chat-container {
            position: absolute;
            bottom: 80px;
            right: 0;
            width: 380px;
            background: rgba(15, 23, 42, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            overflow: hidden;
            display: none;
            box-shadow: var(--box-shadow);
        }
        
        .chat-container.active {
            display: block;
            animation: slideUp 0.3s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .chat-messages {
            background: #f8fafc;
            max-height: 400px;
            overflow-y: auto;
        }
        
        .chat-messages::-webkit-scrollbar {
            width: 5px;
        }
        
        .chat-messages::-webkit-scrollbar-track {
            background: #e2e8f0;
        }
        
        .chat-messages::-webkit-scrollbar-thumb {
            background: #2563eb;
            border-radius: 5px;
        }
        
        .suggestion-btn {
            font-size: 11px;
            padding: 4px 12px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        
        .suggestion-btn:hover {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }
        
        /* Theme Toggle */
        .theme-toggle {
            position: fixed;
            bottom: 30px;
            left: 30px;
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1000;
            transition: var(--transition);
        }
        
        .theme-toggle:hover {
            transform: rotate(180deg);
        }
        
        /* Scroll Progress */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            z-index: 10000;
            transition: width 0.1s ease;
        }
        
        /* Typing Animation */
        .typing-indicator .dot {
            display: inline-block;
            animation: wave 1.5s infinite;
            font-size: 20px;
        }
        .typing-indicator .dot:nth-child(1) { animation-delay: 0s; }
        .typing-indicator .dot:nth-child(2) { animation-delay: 0.3s; }
        .typing-indicator .dot:nth-child(3) { animation-delay: 0.6s; }
        @keyframes wave {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-5px); }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .glitch-text {
                font-size: 2.5rem;
            }
            
            .rotating-text {
                font-size: 1.2rem;
            }
            
            .timeline::before {
                left: 30px;
            }
            
            .timeline-dot {
                left: 30px;
            }
            
            .timeline-content {
                width: calc(100% - 80px);
                margin-left: 80px !important;
            }
            
            .profile-image, .profile-placeholder {
                width: 250px;
                height: 250px;
                font-size: 50px;
            }
            
            .section {
                padding: 50px 0;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .chat-container {
                width: 320px;
                right: -10px;
            }
        }
        
        /* Dark Mode */
        body.dark-mode {
            --dark: #f8fafc;
            --darker: #ffffff;
            --light: #0f172a;
        }
        
        body.dark-mode .service-card,
        body.dark-mode .project-card,
        body.dark-mode .timeline-content,
        body.dark-mode .contact-form {
            background: rgba(0,0,0,0.05);
        }
        
        body.dark-mode .chat-container {
            background: #1a1a2e;
        }
        
        body.dark-mode .chat-messages {
            background: #16213e;
        }
        
        body.dark-mode .message-content.bot {
            background: #2d2d4a !important;
            color: white !important;
        }
        
        body.dark-mode .chat-input {
            border-top-color: #2d2d4a !important;
        }
        
        body.dark-mode .suggestion-btn {
            color: white;
            border-color: #4a5568;
        }
        
        body.dark-mode .suggestion-btn:hover {
            background: #2563eb;
            border-color: #2563eb;
        }
        
        body.dark-mode .stat-box {
            background: rgba(0,0,0,0.05);
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Loading Screen -->
<div class="loader" id="loader">
    <div class="loader-content">
        <div class="loader-circle"></div>
        <p>Loading Experience...</p>
    </div>
</div>

<!-- Custom Cursor -->
<div class="custom-cursor"></div>
<div class="cursor-dot"></div>

<!-- Scroll Progress -->
<div class="scroll-progress" id="scrollProgress"></div>

<!-- Theme Toggle -->
<div class="theme-toggle" id="themeToggle">
    <i class="fas fa-moon"></i>
</div>

<!-- Chat Widget -->
<div class="chat-widget">
    <div class="chat-toggle" id="chatToggle">
        <i class="fas fa-robot fa-2x"></i>
    </div>
    <div class="chat-container" id="chatContainer">
        <div class="chat-header" style="padding: 15px; background: linear-gradient(135deg, #2563eb, #1e40af);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-robot me-2"></i>
                    <strong>KasiBot Assistant</strong>
                    <div><small>Online | Ready to help</small></div>
                </div>
                <button id="closeChat" style="background: none; border: none; color: white; font-size: 20px; cursor: pointer;">✕</button>
            </div>
        </div>
        <div class="chat-messages" id="chatMessages">
            <div class="chat-message bot mb-2">
                <div class="message-content" style="background: #e5e7eb; color: #1f2937; padding: 10px 15px; border-radius: 18px; display: inline-block; max-width: 85%;">
                    👋 Hi! I'm <strong>KasiBot</strong>, your virtual assistant.<br>
                    I can help you with information about services, experience, skills, projects, and more.<br><br>
                    Try asking:<br>
                    • What services do you offer?<br>
                    • Tell me about your experience<br>
                    • What are your skills?<br>
                    • How can I contact you?
                </div>
            </div>
        </div>
        <div class="chat-input" style="padding: 15px; border-top: 1px solid rgba(0,0,0,0.1);">
            <div class="input-group">
                <input type="text" id="chatInput" class="form-control" placeholder="Type your message..." style="border-radius: 25px 0 0 25px;">
                <button class="btn btn-primary" id="chatSend" style="border-radius: 0 25px 25px 0;">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
            <div class="suggestions mt-2" style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button class="suggestion-btn btn btn-sm btn-outline-secondary">Services</button>
                <button class="suggestion-btn btn btn-sm btn-outline-secondary">Experience</button>
                <button class="suggestion-btn btn btn-sm btn-outline-secondary">Skills</button>
                <button class="suggestion-btn btn btn-sm btn-outline-secondary">Projects</button>
                <button class="suggestion-btn btn btn-sm btn-outline-secondary">Contact</button>
                <button class="suggestion-btn btn btn-sm btn-outline-secondary">Pricing</button>
                <button class="suggestion-btn btn btn-sm btn-outline-secondary">CCTV</button>
            </div>
        </div>
    </div>
</div>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg fixed-top" id="navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            Kasiye <span style="color: var(--primary);">Taye</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
                <li class="nav-item"><a class="nav-link" href="#certifications">Certifications</a></li>
                <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="#blog">Blog</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('profile.index') }}">
                            <i class="fas fa-id-card"></i> My Profile
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h4>Kasiye Taye</h4>
                <p>Software Developer | Graphics Designer | Network Engineer | CCTV Specialist | System Administrator</p>
                <div class="social-links">
                    <a href="https://www.linkedin.com/in/kasiye16/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://github.com/kasiye12" target="_blank"><i class="fab fa-github"></i></a>
                    <a href="https://t.me/Kasiye33" target="_blank"><i class="fab fa-telegram"></i></a>
                    <a href="https://www.youtube.com/@KasuTechTips" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <h4>Quick Links</h4>
                <ul class="list-unstyled">
                    <li><a href="#home" class="text-white-50 text-decoration-none">Home</a></li>
                    <li><a href="#about" class="text-white-50 text-decoration-none">About</a></li>
                    <li><a href="#services" class="text-white-50 text-decoration-none">Services</a></li>
                    <li><a href="#projects" class="text-white-50 text-decoration-none">Projects</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h4>Contact Info</h4>
                <p><i class="fas fa-envelope me-2"></i> kasiye620@gmail.com</p>
                <p><i class="fas fa-phone me-2"></i> +251 945393580</p>
                <p><i class="fas fa-map-marker-alt me-2"></i> Addis Ababa, Ethiopia</p>
            </div>
        </div>
        <hr class="bg-white-50">
        <div class="text-center">
            <p>&copy; {{ date('Y') }} Kasiye Taye. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/build/three.min.js"></script>

<script>
    (function() {
        // ============================================
        // 1. LOADING SCREEN - FIXED (Immediate hide)
        // ============================================
        var loader = document.getElementById('loader');
        if (loader) {
            loader.style.opacity = '0';
            setTimeout(function() {
                loader.style.display = 'none';
                if (loader.parentNode) {
                    loader.parentNode.removeChild(loader);
                }
            }, 500);
        }
        
        // Fallback: hide after 2 seconds
        setTimeout(function() {
            var loaderEl = document.getElementById('loader');
            if (loaderEl && loaderEl.style.display !== 'none') {
                loaderEl.style.opacity = '0';
                setTimeout(function() {
                    if (loaderEl.parentNode) loaderEl.parentNode.removeChild(loaderEl);
                }, 500);
            }
        }, 2000);
        
        // ============================================
        // 2. AOS INITIALIZATION
        // ============================================
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
        
        // ============================================
        // 3. CUSTOM CURSOR
        // ============================================
        const cursor = document.querySelector('.custom-cursor');
        const cursorDot = document.querySelector('.cursor-dot');
        
        if (cursor && cursorDot) {
            document.addEventListener('mousemove', (e) => {
                cursor.style.transform = `translate(${e.clientX - 10}px, ${e.clientY - 10}px)`;
                cursorDot.style.transform = `translate(${e.clientX - 2.5}px, ${e.clientY - 2.5}px)`;
            });
        }
        
        // ============================================
        // 4. SCROLL PROGRESS & NAVBAR
        // ============================================
        window.addEventListener('scroll', () => {
            const winScroll = document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            const scrollProgress = document.getElementById('scrollProgress');
            if (scrollProgress) {
                scrollProgress.style.width = scrolled + '%';
            }
            
            const navbar = document.getElementById('navbar');
            if (navbar) {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }
        });
        
        // ============================================
        // 5. NAVBAR ACTIVE LINK
        // ============================================
        const sections = document.querySelectorAll('section[id]');
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 100;
                const sectionHeight = section.clientHeight;
                if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
                    current = section.getAttribute('id');
                }
            });
            
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('active');
                }
            });
        });
        
        // ============================================
        // 6. SMOOTH SCROLL
        // ============================================
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
        
        // ============================================
        // 7. THEME TOGGLE
        // ============================================
        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                document.body.classList.toggle('dark-mode');
                const icon = themeToggle.querySelector('i');
                if (document.body.classList.contains('dark-mode')) {
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                    localStorage.setItem('darkMode', 'enabled');
                } else {
                    icon.classList.remove('fa-sun');
                    icon.classList.add('fa-moon');
                    localStorage.setItem('darkMode', 'disabled');
                }
            });
            
            if (localStorage.getItem('darkMode') === 'enabled') {
                document.body.classList.add('dark-mode');
                const icon = themeToggle.querySelector('i');
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            }
        }
        
        // ============================================
        // 8. CHAT WIDGET
        // ============================================
        const chatToggle = document.getElementById('chatToggle');
        const chatContainer = document.getElementById('chatContainer');
        const chatInput = document.getElementById('chatInput');
        const chatSend = document.getElementById('chatSend');
        const chatMessages = document.getElementById('chatMessages');
        const closeChat = document.getElementById('closeChat');
        
        if (chatToggle && chatContainer) {
            chatToggle.addEventListener('click', () => {
                chatContainer.classList.toggle('active');
            });
        }
        
        if (closeChat && chatContainer) {
            closeChat.addEventListener('click', () => {
                chatContainer.classList.remove('active');
            });
        }
        
        function showTypingIndicator() {
            const typingDiv = document.createElement('div');
            typingDiv.className = 'chat-message bot mb-2 typing-indicator';
            typingDiv.id = 'typingIndicator';
            typingDiv.innerHTML = `
                <div class="message-content" style="background: #e5e7eb; padding: 10px 15px; border-radius: 18px; display: inline-block;">
                    <span class="dot">.</span><span class="dot">.</span><span class="dot">.</span>
                </div>
            `;
            if (chatMessages) {
                chatMessages.appendChild(typingDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        }
        
        function removeTypingIndicator() {
            const typing = document.getElementById('typingIndicator');
            if (typing) typing.remove();
        }
        
        function addMessage(message, isUser) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `chat-message ${isUser ? 'user' : 'bot'} mb-2`;
            messageDiv.style.textAlign = isUser ? 'right' : 'left';
            messageDiv.innerHTML = `
                <div class="message-content" style="background: ${isUser ? '#2563eb' : '#e5e7eb'}; 
                    color: ${isUser ? 'white' : '#1f2937'}; 
                    padding: 10px 15px; 
                    border-radius: 18px; 
                    display: inline-block; 
                    max-width: 85%;
                    word-wrap: break-word;">
                    ${message}
                </div>
            `;
            if (chatMessages) {
                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        }
        
        function sendMessage() {
            const message = chatInput ? chatInput.value.trim() : '';
            if (!message) return;
            
            addMessage(message, true);
            if (chatInput) chatInput.value = '';
            
            showTypingIndicator();
            
            fetch('/chatbot/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ message: message })
            })
            .then(response => response.json())
            .then(data => {
                removeTypingIndicator();
                addMessage(data.response, false);
            })
            .catch(error => {
                console.error('Error:', error);
                removeTypingIndicator();
                addMessage('Sorry, I encountered an error. Please try again.', false);
            });
        }
        
        if (chatSend) {
            chatSend.addEventListener('click', sendMessage);
        }
        
        if (chatInput) {
            chatInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') sendMessage();
            });
        }
        
        document.querySelectorAll('.suggestion-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                if (chatInput) {
                    chatInput.value = btn.textContent;
                    sendMessage();
                }
            });
        });
        
        // ============================================
        // 9. GSAP ANIMATIONS
        // ============================================
        gsap.registerPlugin(ScrollTrigger);
        
        gsap.from('.service-card', {
            scrollTrigger: { trigger: '#services', start: 'top 80%' },
            duration: 1,
            y: 50,
            opacity: 0,
            stagger: 0.2
        });
        
        gsap.from('.project-card', {
            scrollTrigger: { trigger: '#projects', start: 'top 80%' },
            duration: 1,
            y: 50,
            opacity: 0,
            stagger: 0.2
        });
        
        // ============================================
        // 10. 3D BACKGROUND
        // ============================================
        const heroSection = document.querySelector('.hero');
        if (heroSection && typeof THREE !== 'undefined') {
            const scene = new THREE.Scene();
            const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
            const renderer = new THREE.WebGLRenderer({ alpha: true });
            renderer.setSize(window.innerWidth, window.innerHeight);
            renderer.domElement.style.position = 'absolute';
            renderer.domElement.style.top = '0';
            renderer.domElement.style.left = '0';
            renderer.domElement.style.zIndex = '0';
            heroSection.appendChild(renderer.domElement);
            
            const geometry = new THREE.TorusKnotGeometry(1, 0.3, 100, 16);
            const material = new THREE.MeshBasicMaterial({ color: 0x2563eb, wireframe: true });
            const knot = new THREE.Mesh(geometry, material);
            scene.add(knot);
            
            const starsGeometry = new THREE.BufferGeometry();
            const starsCount = 1000;
            const starsPositions = new Float32Array(starsCount * 3);
            for (let i = 0; i < starsCount; i++) {
                starsPositions[i*3] = (Math.random() - 0.5) * 2000;
                starsPositions[i*3+1] = (Math.random() - 0.5) * 1000;
                starsPositions[i*3+2] = (Math.random() - 0.5) * 500 - 500;
            }
            starsGeometry.setAttribute('position', new THREE.BufferAttribute(starsPositions, 3));
            const starsMaterial = new THREE.PointsMaterial({ color: 0xffffff, size: 0.5 });
            const stars = new THREE.Points(starsGeometry, starsMaterial);
            scene.add(stars);
            
            camera.position.z = 5;
            
            function animate() {
                requestAnimationFrame(animate);
                knot.rotation.x += 0.01;
                knot.rotation.y += 0.01;
                stars.rotation.y += 0.001;
                renderer.render(scene, camera);
            }
            animate();
            
            window.addEventListener('resize', () => {
                camera.aspect = window.innerWidth / window.innerHeight;
                camera.updateProjectionMatrix();
                renderer.setSize(window.innerWidth, window.innerHeight);
            });
        }
        
        // ============================================
        // 11. SKILL BARS ANIMATION
        // ============================================
        function animateSkillBars() {
            document.querySelectorAll('.skill-progress-bar').forEach(bar => {
                const width = bar.getAttribute('data-width');
                if (width) bar.style.width = width + '%';
            });
        }
        
        const skillsSection = document.querySelector('#skills');
        if (skillsSection) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateSkillBars();
                        observer.disconnect();
                    }
                });
            });
            observer.observe(skillsSection);
        }
        
        // ============================================
        // 12. PARALLAX EFFECT
        // ============================================
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelector('.hero');
            if (parallax) {
                parallax.style.transform = `translateY(${scrolled * 0.5}px)`;
            }
        });
        
        // ============================================
        // 13. AUTO-HIDE ALERTS
        // ============================================
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
        
        // ============================================
        // 14. COUNTER ANIMATION
        // ============================================
        const counters = document.querySelectorAll('.counter');
        const speed = 200;
        
        function startCounter(counter) {
            const target = parseInt(counter.getAttribute('data-target'));
            let count = 0;
            const increment = target / speed;
            
            function updateCount() {
                count += increment;
                if (count < target) {
                    counter.innerText = Math.ceil(count);
                    setTimeout(updateCount, 20);
                } else {
                    counter.innerText = target;
                }
            }
            updateCount();
        }
        
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    startCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        });
        
        counters.forEach(counter => counterObserver.observe(counter));
        
        // ============================================
        // 15. ROTATING TEXT
        // ============================================
        const roles = ['Software Developer', 'Graphics Designer', 'Network Engineer', 'CCTV Specialist', 'System Administrator'];
        let roleIndex = 0, charIndex = 0, isDeleting = false;
        const rotatingText = document.getElementById('rotatingText');
        
        function typeEffect() {
            if (!rotatingText) return;
            const currentRole = roles[roleIndex];
            if (isDeleting) {
                rotatingText.textContent = currentRole.substring(0, charIndex - 1);
                charIndex--;
            } else {
                rotatingText.textContent = currentRole.substring(0, charIndex + 1);
                charIndex++;
            }
            
            if (!isDeleting && charIndex === currentRole.length) {
                isDeleting = true;
                setTimeout(typeEffect, 2000);
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                roleIndex = (roleIndex + 1) % roles.length;
                setTimeout(typeEffect, 500);
            } else {
                setTimeout(typeEffect, isDeleting ? 50 : 100);
            }
        }
        
        typeEffect();
        
        console.log('✅ All scripts loaded successfully!');
    })();
</script>
@stack('scripts')
</body>
</html>