<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inovindo Academy — Digital &amp; Media Educational Portal</title>
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Driver.js -->
    <link rel="stylesheet" href="{{ asset('vendor/driverjs/driver.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/driverjs/driver-theme.css') }}">

    <style>
        :root {
            --primary: #0F766E;
            --primary-hover: #0D9488;
            --primary-light: #E6FFFA;
            --primary-glow: rgba(15, 118, 110, 0.15);
            --accent-blue: #0284C7;
            --accent-blue-light: #E0F2FE;
            --dark-bg: #0F172A;
            --dark-card: #1E293B;
            --body-bg: #F8FAFC;
            --card-bg: #FFFFFF;
            --border: #E2E8F0;
            --text-main: #0F172A;
            --text-muted: #64748B;
            --radius-xl: 24px;
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.03);
            --shadow-md: 0 12px 28px -6px rgba(15, 118, 110, 0.12);
            --shadow-lg: 0 24px 48px -12px rgba(15, 23, 42, 0.14);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--body-bg);
            color: var(--text-main);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .container {
            width: 100%;
            max-width: 1260px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* TOPBAR & NAVBAR */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.85);
            padding: 12px 0;
            transition: all 0.3s ease;
        }

        .navbar .container {
            max-width: 1400px;
            padding: 0 24px;
        }

        .nav-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .nav-logo-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.25);
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            border: 1px solid rgba(15, 118, 110, 0.2);
        }

        .nav-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .nav-brand-text h1 {
            font-size: 19px;
            font-weight: 800;
            color: var(--dark-bg);
            line-height: 1.1;
            letter-spacing: -0.4px;
            white-space: nowrap;
        }

        .nav-brand-text span {
            font-size: 11px;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: 0.6px;
            text-transform: uppercase;
            white-space: nowrap;
            display: block;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-item {
            position: relative;
            flex-shrink: 0;
        }

        .nav-link {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 600;
            font-size: 13.5px;
            padding: 7px 11px;
            border-radius: var(--radius-sm);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
            line-height: 1.2;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary);
            background: var(--primary-light);
        }

        .nav-chevron {
            font-size: 9px;
            transition: transform 0.2s ease;
            display: inline-block;
            margin-left: 2px;
            opacity: 0.75;
        }

        .nav-item:hover .nav-chevron {
            transform: rotate(180deg);
        }

        /* MOBILE HAMBURGER BUTTON */
        .mobile-toggle-btn {
            display: none;
            background: transparent;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 7px 10px;
            cursor: pointer;
            font-size: 20px;
            color: var(--text-main);
            transition: all 0.2s ease;
            line-height: 1;
        }

        .mobile-toggle-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }

        /* MOBILE DRAWER */
        .mobile-nav-drawer {
            display: none;
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            padding: 16px 24px 20px;
            box-shadow: var(--shadow-lg);
            position: sticky;
            top: 72px;
            z-index: 999;
            animation: slideDown 0.25s ease;
        }

        .mobile-nav-drawer.active {
            display: block;
        }

        .mobile-nav-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .mobile-nav-link {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 600;
            font-size: 14px;
            padding: 10px 14px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s ease;
        }

        .mobile-nav-link:hover, .mobile-nav-link.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .mobile-nav-actions {
            margin-top: 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding-top: 14px;
            border-top: 1px solid var(--border);
        }

        .mobile-nav-actions a {
            text-align: center;
        }

        /* DROPDOWN */
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            width: 220px;
            background: #ffffff;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
            padding: 8px;
            display: none;
            flex-direction: column;
            gap: 4px;
            z-index: 100;
            animation: fadeIn 0.2s ease;
        }

        .nav-item:hover .dropdown-menu {
            display: flex;
        }

        .dropdown-item {
            padding: 8px 12px;
            text-decoration: none;
            color: var(--text-main);
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* BUTTONS */
        .btn-nav-outline {
            text-decoration: none;
            color: var(--primary);
            font-weight: 700;
            font-size: 14px;
            padding: 9px 18px;
            border-radius: 30px;
            border: 1.5px solid var(--primary);
            transition: all 0.25s ease;
        }

        .btn-nav-outline:hover {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.3);
        }

        .btn-nav-primary {
            text-decoration: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 14px;
            padding: 9px 20px;
            border-radius: 30px;
            background: linear-gradient(135deg, var(--primary) 0%, #065F46 100%);
            box-shadow: 0 4px 14px rgba(15, 118, 110, 0.35);
            transition: all 0.25s ease;
        }

        .btn-nav-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(15, 118, 110, 0.45);
        }

        @keyframes floatGlow {
            0% { transform: translate(0, 0) scale(1); opacity: 0.65; }
            50% { transform: translate(25px, -18px) scale(1.08); opacity: 0.85; }
            100% { transform: translate(-18px, 18px) scale(0.96); opacity: 0.65; }
        }

        @keyframes floatCard {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(0.4deg); }
        }

        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.4); opacity: 0.4; }
        }

        /* HERO SECTION */
        .hero-section {
            padding: 95px 0 90px;
            position: relative;
            background: linear-gradient(140deg, #F0FDF4 0%, #E0F2FE 40%, #EFF6FF 75%, #ECFDF5 100%);
            overflow: hidden;
        }

        /* Ambient Glow Orbs */
        .hero-bg-orb {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
        }

        .orb-teal {
            width: 550px;
            height: 550px;
            background: radial-gradient(circle, rgba(13, 148, 136, 0.22) 0%, rgba(13, 148, 136, 0) 70%);
            filter: blur(65px);
            top: -120px;
            left: -120px;
            animation: floatGlow 12s ease-in-out infinite alternate;
        }

        .orb-blue {
            width: 650px;
            height: 650px;
            background: radial-gradient(circle, rgba(2, 132, 199, 0.24) 0%, rgba(6, 182, 212, 0) 70%);
            filter: blur(75px);
            bottom: -150px;
            right: -100px;
            animation: floatGlow 16s ease-in-out infinite alternate-reverse;
        }

        .orb-emerald {
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.18) 0%, rgba(16, 185, 129, 0) 70%);
            filter: blur(65px);
            top: 25%;
            left: 38%;
            animation: floatGlow 10s ease-in-out infinite alternate;
        }

        /* Tech Grid Pattern Overlay */
        .hero-grid-pattern {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(15, 118, 110, 0.18) 1.5px, transparent 1.5px);
            background-size: 28px 28px;
            mask-image: radial-gradient(ellipse at 50% 50%, black 45%, transparent 85%);
            -webkit-mask-image: radial-gradient(ellipse at 50% 50%, black 45%, transparent 85%);
            pointer-events: none;
            z-index: 1;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 52px;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 18px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(13, 148, 136, 0.3);
            box-shadow: 0 4px 20px rgba(13, 148, 136, 0.14);
            border-radius: 30px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 22px;
            transition: all 0.3s ease;
        }

        .hero-badge:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
            box-shadow: 0 6px 24px rgba(13, 148, 136, 0.22);
        }

        .badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10B981;
            box-shadow: 0 0 10px #10B981;
            position: relative;
            display: inline-block;
        }

        .badge-dot::after {
            content: "";
            position: absolute;
            inset: -3px;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.4);
            animation: pulseDot 2s infinite;
        }

        .hero-title {
            font-family: 'Outfit', sans-serif;
            font-size: 50px;
            font-weight: 800;
            line-height: 1.12;
            color: #0F172A;
            letter-spacing: -1.2px;
            margin-bottom: 20px;
        }

        .hero-title .highlight {
            background: linear-gradient(135deg, #0F766E 0%, #0284C7 50%, #2563EB 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
        }

        .hero-subtitle {
            font-size: 16.5px;
            color: #475569;
            line-height: 1.7;
            margin-bottom: 34px;
            max-width: 580px;
        }

        .hero-cta-group {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .btn-cta-main {
            text-decoration: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 15px;
            padding: 15px 30px;
            border-radius: 14px;
            background: linear-gradient(135deg, #0F766E 0%, #0D9488 50%, #0284C7 100%);
            box-shadow: 0 10px 25px rgba(15, 118, 110, 0.35);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-cta-main:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 14px 32px rgba(15, 118, 110, 0.45);
        }

        .btn-cta-secondary {
            text-decoration: none;
            color: #0F172A;
            font-weight: 700;
            font-size: 15px;
            padding: 15px 26px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border: 1.5px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-cta-secondary:hover {
            background: #ffffff;
            color: #0F766E;
            border-color: rgba(15, 118, 110, 0.4);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.15);
        }

        .hero-metrics {
            display: flex;
            align-items: center;
            gap: 36px;
            padding-top: 26px;
            border-top: 1px solid rgba(15, 118, 110, 0.15);
        }

        .metric-box {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(8px);
            padding: 10px 18px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.85);
            transition: all 0.3s ease;
        }

        .metric-box:hover {
            background: rgba(255, 255, 255, 0.95);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(15, 118, 110, 0.12);
        }

        .metric-box h3 {
            font-size: 26px;
            font-weight: 800;
            background: linear-gradient(135deg, #0F766E 0%, #0284C7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
        }

        .metric-box p {
            font-size: 12px;
            font-weight: 700;
            color: #64748B;
            margin-top: 4px;
        }

        /* HERO CARD PREVIEW ENHANCEMENTS */
        .hero-preview-wrapper {
            position: relative;
            animation: floatCard 8s ease-in-out infinite;
        }

        .hero-preview-glow {
            position: absolute;
            inset: -15px;
            background: linear-gradient(135deg, rgba(13, 148, 136, 0.35) 0%, rgba(2, 132, 199, 0.35) 50%, rgba(16, 185, 129, 0.35) 100%);
            border-radius: 32px;
            filter: blur(28px);
            opacity: 0.7;
            z-index: 1;
            transition: all 0.5s ease;
        }

        .hero-preview-wrapper:hover .hero-preview-glow {
            opacity: 0.95;
            filter: blur(34px);
        }

        .hero-preview-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: var(--radius-xl);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 25px 60px -15px rgba(15, 118, 110, 0.22);
            padding: 26px;
            position: relative;
            z-index: 2;
        }

        /* Floating Accent Badges on Hero Preview */
        .floating-accent-badge {
            position: absolute;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(13, 148, 136, 0.25);
            box-shadow: 0 10px 25px rgba(15, 118, 110, 0.18);
            border-radius: 14px;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 3;
            transition: all 0.3s ease;
        }

        .fab-1 {
            top: -20px;
            right: -15px;
            animation: floatGlow 7s ease-in-out infinite alternate;
        }

        .fab-2 {
            bottom: -22px;
            left: -20px;
            animation: floatGlow 9s ease-in-out infinite alternate-reverse;
        }

        .fab-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0F766E 0%, #0284C7 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
            box-shadow: 0 4px 10px rgba(15, 118, 110, 0.3);
        }

        .fab-text strong {
            font-size: 12.5px;
            color: #0F172A;
            display: block;
            line-height: 1.2;
        }

        .fab-text span {
            font-size: 11px;
            color: #0F766E;
            font-weight: 700;
        }

        .preview-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        .preview-header .dots {
            display: flex;
            gap: 6px;
        }

        .dot-circle {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .preview-stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }

        .p-stat {
            background: var(--body-bg);
            border: 1px solid var(--border);
            padding: 14px;
            border-radius: var(--radius-md);
        }

        .p-stat label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            display: block;
        }

        .p-stat .val {
            font-size: 18px;
            font-weight: 800;
            color: var(--dark-bg);
            margin-top: 2px;
        }

        .p-stat .tag {
            font-size: 10px;
            font-weight: 700;
            color: var(--primary);
            background: var(--primary-light);
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-block;
            margin-top: 4px;
        }

        /* SECTION COMMON */
        .section-padding {
            padding: 70px 0;
        }

        .section-header {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 48px;
        }

        .section-badge {
            font-size: 12px;
            font-weight: 800;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 8px;
            display: inline-block;
        }

        .section-title {
            font-family: 'Outfit', sans-serif;
            font-size: 34px;
            font-weight: 800;
            color: var(--dark-bg);
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .section-title .highlight-blue {
            background: linear-gradient(135deg, #0284C7 0%, #0369A1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-desc {
            font-size: 15px;
            color: var(--text-muted);
            margin-top: 10px;
        }

        /* PROGRAM UTAMA (SCREENSHOT 1) */
        .programs-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .program-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 28px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }

        .program-card:hover {
            transform: translateY(-6px);
            border-color: rgba(15, 118, 110, 0.4);
            box-shadow: var(--shadow-md);
        }

        .program-img-wrapper {
            width: 100%;
            height: 200px;
            border-radius: var(--radius-lg);
            overflow: hidden;
            margin-bottom: 20px;
            background: #F1F5F9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .program-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .program-card:hover .program-img-wrapper img {
            transform: scale(1.05);
        }

        .program-card h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--dark-bg);
            margin-bottom: 12px;
            letter-spacing: -0.3px;
        }

        .program-card p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 24px;
            flex-grow: 1;
        }

        .btn-detail {
            text-decoration: none;
            background: var(--primary);
            color: #ffffff;
            font-weight: 700;
            font-size: 13px;
            padding: 10px 24px;
            border-radius: 30px;
            letter-spacing: 0.5px;
            transition: all 0.25s ease;
            display: inline-block;
        }

        .btn-detail:hover {
            background: #047857;
            box-shadow: 0 4px 14px rgba(15, 118, 110, 0.35);
        }

        /* PORTOFOLIO SECTION (SCREENSHOT 2 & 3) */
        .portfolio-section {
            background: #ffffff;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .portfolio-tabs {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .tab-btn {
            background: var(--body-bg);
            border: 1px solid var(--border);
            color: var(--text-muted);
            font-weight: 700;
            font-size: 13px;
            padding: 10px 20px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.25s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tab-btn:hover, .tab-btn.active {
            background: var(--accent-blue);
            color: #ffffff;
            border-color: var(--accent-blue);
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.3);
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .portfolio-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .portfolio-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: rgba(2, 132, 199, 0.4);
        }

        .portfolio-thumb {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .portfolio-thumb-inner {
            width: 85%;
            height: 85%;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            padding: 12px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid var(--border);
        }

        .portfolio-tag-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            font-size: 10px;
            font-weight: 800;
            background: var(--accent-blue);
            color: #ffffff;
            padding: 3px 8px;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .portfolio-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .portfolio-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--dark-bg);
            margin-bottom: 6px;
            line-height: 1.3;
        }

        .portfolio-author {
            font-size: 12px;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .portfolio-desc {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.5;
        }

        /* QUESTION CALLOUT BANNER (SCREENSHOT 3) */
        .callout-banner {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            border-radius: var(--radius-xl);
            padding: 40px 48px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #ffffff;
            margin-top: 50px;
            box-shadow: 0 16px 36px rgba(16, 185, 129, 0.25);
            position: relative;
            overflow: hidden;
        }

        .callout-title {
            font-family: 'Outfit', sans-serif;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .btn-callout {
            text-decoration: none;
            background: var(--accent-blue);
            color: #ffffff;
            font-weight: 800;
            font-size: 14px;
            padding: 12px 28px;
            border-radius: 30px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.15);
            transition: all 0.25s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .btn-callout:hover {
            background: #0284C7;
            transform: scale(1.04);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }

        /* MOTTO SECTION (SCREENSHOT 5) */
        .motto-section {
            background: var(--body-bg);
        }

        .motto-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .motto-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 32px 24px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .motto-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
            border-color: rgba(15, 118, 110, 0.3);
        }

        .motto-img-wrapper {
            width: 140px;
            height: 140px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .motto-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.08));
        }

        .motto-card h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--dark-bg);
            margin-bottom: 10px;
        }

        .motto-card p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* GALERI SECTION (SCREENSHOT 4) */
        .gallery-section {
            background: #ffffff;
            border-top: 1px solid var(--border);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .gallery-item {
            position: relative;
            border-radius: var(--radius-lg);
            overflow: hidden;
            height: 220px;
            box-shadow: var(--shadow-sm);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 16px;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.85) 0%, rgba(15, 23, 42, 0) 100%);
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        /* FEATURES / TECH STATS */
        .tech-features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .tech-feature-box {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-sm);
        }

        .tech-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
        }

        .tech-feature-box h4 {
            font-size: 17px;
            font-weight: 700;
            color: var(--dark-bg);
            margin-bottom: 8px;
        }

        .tech-feature-box p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* FAQ ACCORDION */
        .faq-accordion {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .faq-item {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            overflow: hidden;
        }

        .faq-header {
            padding: 20px 24px;
            font-weight: 700;
            font-size: 15px;
            color: var(--dark-bg);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            user-select: none;
        }

        .faq-body {
            padding: 0 24px 20px;
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
            display: none;
        }

        .faq-item.active .faq-body {
            display: block;
        }

        /* FOOTER */
        .footer {
            background: var(--dark-bg);
            color: #94A3B8;
            padding: 60px 0 30px;
            border-top: 1px solid var(--dark-card);
            font-size: 14px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr repeat(3, 1fr);
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-brand h3 {
            color: #ffffff;
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .footer-col h4 {
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .footer-col ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer-col a {
            color: #94A3B8;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-col a:hover {
            color: #ffffff;
        }

        .footer-bottom {
            padding-top: 30px;
            border-top: 1px solid var(--dark-card);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
        }

        /* RESPONSIVE MEDIA QUERIES */
        @media (max-width: 1200px) {
            .nav-link {
                font-size: 12.5px;
                padding: 6px 8px;
            }
            .nav-menu {
                gap: 4px;
            }
            .btn-nav-outline, .btn-nav-primary {
                padding: 7px 14px;
                font-size: 12.5px;
            }
        }

        @media (max-width: 1024px) {
            .nav-menu { display: none !important; }
            .mobile-toggle-btn { display: inline-flex !important; }
            .hero-grid { grid-template-columns: 1fr; text-align: center; }
            .hero-subtitle { margin-left: auto; margin-right: auto; }
            .hero-cta-group { justify-content: center; }
            .hero-metrics { justify-content: center; }
            .programs-grid, .motto-grid { grid-template-columns: 1fr; }
            .portfolio-grid { grid-template-columns: repeat(2, 1fr); }
            .gallery-grid { grid-template-columns: repeat(2, 1fr); }
            .tech-features-grid { grid-template-columns: 1fr; }
            .callout-banner { flex-direction: column; text-align: center; gap: 20px; }
            .footer-grid { grid-template-columns: 1fr repeat(2, 1fr); }
        }

        @media (max-width: 640px) {
            .hero-title { font-size: 34px; }
            .portfolio-grid { grid-template-columns: 1fr; }
            .gallery-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
            .footer-bottom { flex-direction: column; gap: 12px; text-align: center; }
            .nav-actions { display: none; }
        }

        /* ================= MITRA KERJASAMA SECTION ================= */
        .mitra-section {
            padding: 85px 0 95px;
            background: linear-gradient(180deg, #F8FAFC 0%, #EEF2F6 50%, #F8FAFC 100%);
            position: relative;
            overflow: hidden;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .mitra-decor-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .mitra-decor-container img {
            height: 22px;
            width: auto;
            opacity: 0.9;
        }

        .mitra-section-title {
            font-size: 32px;
            font-weight: 800;
            color: var(--dark-bg);
            text-align: center;
            letter-spacing: -0.5px;
            line-height: 1.25;
            margin-bottom: 12px;
        }

        .mitra-badge-highlight {
            background: #0284C7;
            color: #ffffff;
            padding: 3px 16px;
            border-radius: 8px;
            display: inline-block;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.3);
        }

        .mitra-section-subtitle {
            text-align: center;
            color: var(--text-muted);
            font-size: 15px;
            max-width: 720px;
            margin: 0 auto 32px;
            line-height: 1.6;
        }

        /* Mitra Controls & Filter Tabs */
        .mitra-tabs-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .mitra-tab-btn {
            background: #ffffff;
            border: 1.5px solid var(--border);
            color: var(--text-muted);
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .mitra-tab-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .mitra-tab-btn.active {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 4px 14px rgba(15, 118, 110, 0.3);
        }

        /* Slider Wrapper */
        .mitra-carousel-wrapper {
            position: relative;
            width: 100%;
            overflow: hidden;
            padding: 15px 0;
        }

        .mitra-fade-left, .mitra-fade-right {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 70px;
            z-index: 5;
            pointer-events: none;
        }

        .mitra-fade-left {
            left: 0;
            background: linear-gradient(90deg, #F8FAFC 20%, rgba(248, 250, 252, 0) 100%);
        }

        .mitra-fade-right {
            right: 0;
            background: linear-gradient(270deg, #F8FAFC 20%, rgba(248, 250, 252, 0) 100%);
        }

        /* Continuous Auto-Gliding Track */
        .mitra-track {
            display: flex;
            gap: 22px;
            width: max-content;
            animation: mitraInfiniteScroll 42s linear infinite;
        }

        .mitra-carousel-wrapper:hover .mitra-track {
            animation-play-state: paused;
        }

        @keyframes mitraInfiniteScroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        /* Card Design */
        .mitra-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 22px 18px 18px;
            width: 230px;
            min-width: 230px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            user-select: none;
        }

        .mitra-card:hover {
            transform: translateY(-8px);
            border-color: var(--primary);
            box-shadow: 0 16px 32px rgba(15, 118, 110, 0.16);
        }

        .mitra-logo-box {
            width: 100%;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            padding: 6px;
        }

        .mitra-logo-box img {
            max-height: 80px;
            max-width: 130px;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.06));
            transition: transform 0.3s ease;
        }

        .mitra-card:hover .mitra-logo-box img {
            transform: scale(1.08);
        }

        .mitra-info {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .mitra-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--dark-bg);
            line-height: 1.35;
            min-height: 36px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .mitra-badge-smk {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            background: #E6FFFA;
            color: #0F766E;
            border: 1px solid rgba(15, 118, 110, 0.2);
            display: inline-block;
        }

        .mitra-badge-kampus {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            background: #E0F2FE;
            color: #0284C7;
            border: 1px solid rgba(2, 132, 199, 0.2);
            display: inline-block;
        }

        /* Nav Arrows on Slider */
        .mitra-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid var(--border);
            color: var(--dark-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(0,0,0,0.12);
            z-index: 10;
            transition: all 0.25s ease;
            font-size: 16px;
        }

        .mitra-nav-btn:hover {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 6px 18px rgba(15, 118, 110, 0.35);
        }

        .mitra-nav-prev {
            left: 15px;
        }

        .mitra-nav-next {
            right: 15px;
        }

        /* Modal Grid for All Mitra */
        .mitra-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(8px);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            animation: fadeIn 0.25s ease;
        }

        .mitra-modal-overlay.active {
            display: flex;
        }

        .mitra-modal-content {
            background: #ffffff;
            border-radius: 24px;
            width: 100%;
            max-width: 1080px;
            max-height: 85vh;
            overflow-y: auto;
            padding: 32px 36px;
            box-shadow: var(--shadow-lg);
            position: relative;
        }

        .mitra-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .mitra-modal-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--dark-bg);
        }

        .mitra-modal-close {
            background: #F1F5F9;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 18px;
            color: var(--text-muted);
            transition: all 0.2s ease;
        }

        .mitra-modal-close:hover {
            background: #E2E8F0;
            color: var(--dark-bg);
        }

        .mitra-modal-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 18px;
        }

        /* ALUR PENERIMAAN PESERTA MAGANG */
        .alur-steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .alur-step-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 26px 22px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .alur-step-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
            box-shadow: var(--shadow-md);
        }

        .step-num-badge {
            display: inline-flex;
            align-items: center;
            font-size: 11.5px;
            font-weight: 800;
            color: var(--primary);
            background: var(--primary-light);
            padding: 3px 10px;
            border-radius: 20px;
            width: fit-content;
            margin-bottom: 12px;
            border: 1px solid rgba(15, 118, 110, 0.2);
        }

        .step-icon-box {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .step-card-title {
            font-family: 'Outfit', sans-serif;
            font-size: 17px;
            font-weight: 700;
            color: var(--dark-bg);
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .step-card-desc {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.55;
            margin: 0;
        }

        @media (max-width: 992px) {
            .alur-steps-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .alur-steps-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <a href="{{ url('/') }}" class="nav-brand">
                    <div class="nav-logo-box">
                        <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Inovindo" onerror="this.src='{{ asset('images/logo.png') }}'">
                    </div>
                    <div class="nav-brand-text">
                        <h1>Inovindo Academy</h1>
                        <span>PT Inovindo Digital &amp; Media</span>
                    </div>
                </a>

                <ul class="nav-menu">
                    <li class="nav-item"><a href="{{ url('/') }}" class="nav-link active">Beranda</a></li>
                    <li class="nav-item"><a href="#alur-penerimaan" class="nav-link">Alur Penerimaan</a></li>
                    
                    <li class="nav-item">
                        <a href="#program" class="nav-link">Program<span class="nav-chevron">▾</span></a>
                        <div class="dropdown-menu">
                            <a href="#program" class="dropdown-item"><i class="bi bi-mortarboard text-primary me-2"></i>Magang / Prakerin</a>
                            <a href="#program" class="dropdown-item"><i class="bi bi-building text-primary me-2"></i>SMK Binaan</a>
                            <a href="#program" class="dropdown-item"><i class="bi bi-award text-primary me-2"></i>Uji Kompetensi Industri</a>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a href="#edukasi" class="nav-link">Inovindo For Education<span class="nav-chevron">▾</span></a>
                        <div class="dropdown-menu">
                            <a href="#edukasi" class="dropdown-item"><i class="bi bi-laptop text-primary me-2"></i>Kelas Industri Digital</a>
                            <a href="#edukasi" class="dropdown-item"><i class="bi bi-gear-wide-connected text-primary me-2"></i>Teaching Factory (TEFA)</a>
                            <a href="#edukasi" class="dropdown-item"><i class="bi bi-person-video3 text-primary me-2"></i>Guru Tamu Industri</a>
                        </div>
                    </li>

                    <li class="nav-item"><a href="#portofolio" class="nav-link">Portofolio</a></li>
                    <li class="nav-item"><a href="#motto" class="nav-link">Motto</a></li>
                    <li class="nav-item"><a href="#galeri" class="nav-link">Galeri</a></li>
                    <li class="nav-item"><a href="#mitra" class="nav-link">Mitra</a></li>
                    <li class="nav-item"><a href="#faq" class="nav-link">FAQ</a></li>
                </ul>

                <div class="nav-actions">
                    @auth
                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn-nav-primary">Dashboard Admin</a>
                        @else
                            <a href="{{ route('mahasiswa.dashboard') }}" class="btn-nav-primary">Dashboard Portal</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-nav-outline">Masuk Portal</a>
                        <a href="{{ route('register') }}" class="btn-nav-primary">Daftar Sekarang</a>
                    @endauth
                </div>

                <!-- Mobile Hamburger Toggle Button -->
                <button type="button" class="mobile-toggle-btn" id="mobileNavToggle" onclick="toggleMobileNav()" aria-label="Buka Menu Navigasi">
                    <i class="bi bi-list" style="font-size: 20px;"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- MOBILE NAV DRAWER -->
    <div class="mobile-nav-drawer" id="mobileNavDrawer">
        <ul class="mobile-nav-list">
            <li><a href="{{ url('/') }}" class="mobile-nav-link active" onclick="toggleMobileNav()">Beranda</a></li>
            <li><a href="#alur-penerimaan" class="mobile-nav-link" onclick="toggleMobileNav()">Alur Penerimaan</a></li>
            <li><a href="#program" class="mobile-nav-link" onclick="toggleMobileNav()">Program Magang &amp; Pelatihan</a></li>
            <li><a href="#edukasi" class="mobile-nav-link" onclick="toggleMobileNav()">Inovindo For Education</a></li>
            <li><a href="#portofolio" class="mobile-nav-link" onclick="toggleMobileNav()">Portofolio</a></li>
            <li><a href="#motto" class="mobile-nav-link" onclick="toggleMobileNav()">Motto</a></li>
            <li><a href="#galeri" class="mobile-nav-link" onclick="toggleMobileNav()">Galeri</a></li>
            <li><a href="#mitra" class="mobile-nav-link" onclick="toggleMobileNav()">Mitra Kerjasama</a></li>
            <li><a href="#faq" class="mobile-nav-link" onclick="toggleMobileNav()">FAQ</a></li>
        </ul>
        <div class="mobile-nav-actions">
            @auth
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn-nav-primary">Dashboard Admin</a>
                @else
                    <a href="{{ route('mahasiswa.dashboard') }}" class="btn-nav-primary">Dashboard Portal</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-nav-outline">Masuk Portal</a>
                <a href="{{ route('register') }}" class="btn-nav-primary">Daftar Sekarang</a>
            @endauth
        </div>
    </div>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <!-- Ambient Glowing Graphic Orbs -->
        <div class="hero-bg-orb orb-teal"></div>
        <div class="hero-bg-orb orb-blue"></div>
        <div class="hero-bg-orb orb-emerald"></div>

        <!-- Tech Grid Pattern Overlay -->
        <div class="hero-grid-pattern"></div>

        <div class="container" style="position:relative; z-index:2;">
            <div class="hero-grid">
                <div>
                    <div class="hero-badge">
                        <span class="badge-dot"></span>
                        <span>{{ \App\Models\LandingPageContent::get('hero_badge', 'Platform Resmi Sistem Informasi Magang & Edukasi Digital') }}</span>
                    </div>
                    <h1 class="hero-title">
                        {!! \App\Models\LandingPageContent::get('hero_title', 'Akselerasi Karir Digital di <span class="highlight">Inovindo Academy</span>') !!}
                    </h1>
                    <p class="hero-subtitle">
                        {{ \App\Models\LandingPageContent::get('hero_subtitle', 'Sistem manajemen terintegrasi untuk pendaftaran peserta magang, presensi berbasis lokasi GPS real-time, pelaporan project harian, serta penerbitan E-Sertifikat resmi terverifikasi.') }}
                    </p>
                    <div class="hero-cta-group">
                        <a href="{{ route('register') }}" class="btn-cta-main">
                            <i class="bi bi-rocket-takeoff-fill me-1"></i> {{ \App\Models\LandingPageContent::get('hero_cta_primary', 'Daftar Peserta Baru') }}
                        </a>
                        <a href="{{ route('login') }}" class="btn-cta-secondary">
                            <i class="bi bi-box-arrow-in-right me-1"></i> {{ \App\Models\LandingPageContent::get('hero_cta_secondary', 'Masuk ke Portal') }}
                        </a>
                    </div>
                    <div class="hero-metrics">
                        <div class="metric-box">
                            <h3>{{ \App\Models\LandingPageContent::get('stat_alumni_val', '500+') }}</h3>
                            <p>{{ \App\Models\LandingPageContent::get('stat_alumni_lbl', 'Alumni Peserta') }}</p>
                        </div>
                        <div class="metric-box">
                            <h3>{{ \App\Models\LandingPageContent::get('stat_kehadiran_val', '98.4%') }}</h3>
                            <p>{{ \App\Models\LandingPageContent::get('stat_kehadiran_lbl', 'Kehadiran GPS Verified') }}</p>
                        </div>
                        <div class="metric-box">
                            <h3>{{ \App\Models\LandingPageContent::get('stat_mitra_val', '45+') }}</h3>
                            <p>{{ \App\Models\LandingPageContent::get('stat_mitra_lbl', 'Mitra SMK & Kampus') }}</p>
                        </div>
                    </div>
                </div>

                <div style="position:relative;">
                    <div class="hero-preview-wrapper">
                        <!-- Glowing Blur Aura Floating Behind Card -->
                        <div class="hero-preview-glow"></div>

                        <!-- Floating Accent Badges -->
                        <div class="floating-accent-badge fab-1">
                            <div class="fab-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                            <div class="fab-text">
                                <strong>Live Presensi GPS</strong>
                                <span>Radius Validation OK</span>
                            </div>
                        </div>

                        <div class="floating-accent-badge fab-2">
                            <div class="fab-icon"><i class="bi bi-shield-check"></i></div>
                            <div class="fab-text">
                                <strong>QR Verified E-Sertifikat</strong>
                                <span>Standar Industri PT Inovindo</span>
                            </div>
                        </div>

                        <div class="hero-preview-card">
                            <div class="preview-header">
                                <div class="dots">
                                    <span class="dot-circle" style="background:#EF4444;"></span>
                                    <span class="dot-circle" style="background:#F59E0B;"></span>
                                    <span class="dot-circle" style="background:#10B981;"></span>
                                </div>
                                <span style="font-size:11.5px; font-weight:800; color:#0F766E; letter-spacing:0.5px; background:rgba(15,118,110,0.08); padding:4px 10px; border-radius:20px; border:1px solid rgba(15,118,110,0.15);">
                                    LIVE PORTAL PREVIEW
                                </span>
                            </div>

                            <div class="preview-stats-grid">
                                <div class="p-stat" style="background:rgba(240,253,244,0.7); border-color:rgba(187,247,208,0.8);">
                                    <label>Presensi GPS Real-time</label>
                                    <div class="val" style="color:#0F766E;">08:58 WIB</div>
                                    <span class="tag" style="background:#DCFCE7; color:#15803D;"><i class="bi bi-geo-alt-fill me-1"></i> Radius Kantor OK</span>
                                </div>
                                <div class="p-stat" style="background:rgba(240,249,255,0.7); border-color:rgba(186,230,253,0.8);">
                                    <label>Evaluasi &amp; Review</label>
                                    <div class="val" style="color:#0284C7;">96 / 100</div>
                                    <span class="tag" style="background:#E0F2FE; color:#0369A1;"><i class="bi bi-star-fill me-1"></i> Sangat Baik</span>
                                </div>
                                <div class="p-stat" style="background:rgba(240,249,255,0.7); border-color:rgba(186,230,253,0.8);">
                                    <label>Progres Projek Harian</label>
                                    <div class="val" style="color:#0284C7;">Selesai</div>
                                    <span class="tag" style="background:#E0F2FE; color:#0369A1;"><i class="bi bi-check2-circle me-1"></i> Project Verified</span>
                                </div>
                                <div class="p-stat" style="background:rgba(240,253,244,0.7); border-color:rgba(187,247,208,0.8);">
                                    <label>Dokumen Kelulusan</label>
                                    <div class="val" style="color:#0F766E;">Siap Cetak</div>
                                    <span class="tag" style="background:#DCFCE7; color:#15803D;"><i class="bi bi-shield-lock-fill me-1"></i> Security Barcode</span>
                                </div>
                            </div>

                            <div style="background: linear-gradient(135deg, rgba(15,118,110,0.08) 0%, rgba(2,132,199,0.08) 100%); padding: 14px; border-radius: 14px; border: 1px solid rgba(15,118,110,0.2); display: flex; align-items: center; gap: 12px;">
                                <div style="width:38px; height:38px; border-radius:10px; background:linear-gradient(135deg, #0F766E, #10B981); display:flex; align-items:center; justify-content:center; font-size:20px; color:#fff; flex-shrink:0; box-shadow:0 4px 10px rgba(15,118,110,0.25);">
                                    <i class="bi bi-trophy-fill"></i>
                                </div>
                                <div>
                                    <strong style="font-size:13px; color:#0F172A; display:block;">Praktek Kerja Berbasis Proyek Industri</strong>
                                    <span style="font-size:12px; color:#475569;">Pengalaman kerja nyata sesuai standar industri IT modern.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Smooth Curved Wave Transition -->
        <div style="position:absolute; bottom:-1px; left:0; right:0; line-height:0; overflow:hidden; z-index:2; pointer-events:none;">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none" style="position:relative; display:block; width:calc(100% + 1.3px); height:45px; fill:#f8fafc;">
                <path d="M0,0 C150,90 350,-40 500,45 C650,130 900,10 1200,50 L1200,120 L0,120 Z"></path>
            </svg>
        </div>
    </section>

    <!-- ALUR PENERIMAAN PESERTA MAGANG SECTION -->
    @php
        $alurSteps = \App\Models\LandingPageContent::get('alur_steps', []);
        if (is_string($alurSteps)) {
            $alurSteps = json_decode($alurSteps, true) ?: [];
        }
    @endphp
    <section id="alur-penerimaan" class="section-padding" style="background:#f8fafc; border-top:1px solid var(--border);">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Alur Penerimaan</span>
                <h2 class="section-title">Tahapan &amp; Prosedur Penerimaan Magang</h2>
                <p class="section-desc">Panduan langkah demi langkah bagi mahasiswa dan siswa SMK untuk bergabung dalam program magang industri di Inovindo Academy.</p>
                <div style="margin-top: 18px;">
                    <button type="button" id="alurDemoBtn" onclick="startAlurDemo()" style="background:#0f172a; color:#ffffff; border:none; padding:11px 22px; border-radius:10px; font-size:13.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:8px; box-shadow:0 8px 20px -4px rgba(15,23,42,0.28); transition:all 0.2s ease;">
                        <i class="bi bi-play-circle-fill" style="color:#fde047; font-size:16px;"></i> Lihat Demo Alur
                    </button>
                </div>
            </div>

            <div class="alur-steps-grid">
                @foreach($alurSteps as $index => $step)
                    <div class="alur-step-card" id="alur-step-{{ $index }}">
                        <div class="alur-step-number">{{ $step['step'] ?? ($index + 1) }}</div>
                        <div class="alur-step-icon">
                            <i class="fa-solid {{ $step['icon'] ?? 'fa-circle-check' }}"></i>
                        </div>
                        <h4 class="alur-step-title">{{ $step['title'] ?? '' }}</h4>
                        <p class="alur-step-desc">{{ $step['desc'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>

            <div id="alur-cta-box" style="margin-top: 40px; text-align: center; background: #ffffff; padding: 24px 32px; border-radius: 16px; border: 1px solid var(--border); box-shadow: 0 4px 15px rgba(0,0,0,0.03); max-width: 760px; margin-left: auto; margin-right: auto; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;">
                <div style="text-align: left;">
                    <h4 style="margin: 0 0 6px 0; font-size: 16px; font-weight: 700; color: #0f172a;">Siap Memulai Pengalaman Magang Profesional?</h4>
                    <p style="margin: 0; font-size: 13px; color: #64748b;">Kuota setiap batch dibatasi demi efektivitas pendampingan mentor industri.</p>
                </div>
                <a href="{{ route('register') }}" class="btn-primary" style="white-space: nowrap; padding: 10px 22px; font-size: 13px; font-weight: 700; border-radius: 10px; display: inline-flex; align-items: center; gap: 8px;">
                    Daftar Sekarang <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- PROGRAM UTAMA SECTION (SCREENSHOT 1) -->
    <section id="program" class="section-padding" style="background:#ffffff; border-top:1px solid var(--border);">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Program Utama</span>
                <h2 class="section-title">Layanan Edukasi &amp; Kemitraan Industri</h2>
                <p class="section-desc">Pilihan program unggulan yang dirancang khusus untuk menjembatani dunia pendidikan dengan standar industri profesional.</p>
            </div>

            <div class="programs-grid">
                <!-- Program 1 -->
                <div class="program-card">
                    <div class="program-img-wrapper">
                        <img src="{{ asset('images/program_magang.jpg') }}" alt="Magang / Prakerin">
                    </div>
                    <h3>MAGANG / PRAKERIN</h3>
                    <p>Magang Inovindo berfokus pada pembelajaran berbasis proyek nyata, dibimbing langsung oleh para praktisi profesional yang berpengalaman di bidangnya.</p>
                    <a href="{{ route('register') }}" class="btn-detail">DETAIL PROGRAM</a>
                </div>

                <!-- Program 2 -->
                <div class="program-card">
                    <div class="program-img-wrapper">
                        <img src="{{ asset('images/program_smk.jpg') }}" alt="SMK Binaan">
                    </div>
                    <h3>SMK BINAAN</h3>
                    <p>SMK Binaan Inovindo menghadirkan konsep pendidikan yang revolusioner. Kolaborasi erat antara sekolah dan industri menghasilkan standar kelulusan yang selaras dengan dunia industri.</p>
                    <a href="{{ route('register') }}" class="btn-detail">DETAIL PROGRAM</a>
                </div>

                <!-- Program 3 -->
                <div class="program-card">
                    <div class="program-img-wrapper">
                        <img src="{{ asset('images/program_uji.jpg') }}" alt="Uji Kompetensi Industri">
                    </div>
                    <h3>UJI KOMPETENSI INDUSTRI</h3>
                    <p>Program Uji Kompetensi Industri yang dirancang khusus untuk memetakan dan mengukur kemampuan Anda sesuai dengan standar industri yang tinggi.</p>
                    <a href="{{ route('register') }}" class="btn-detail">DETAIL PROGRAM</a>
                </div>
            </div>
        </div>
    </section>

    <!-- PORTOFOLIO SECTION (SCREENSHOT 2 & 3) -->
    <section id="portofolio" class="section-padding portfolio-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Showcase Karya</span>
                <h2 class="section-title">Karya <span class="highlight-blue">Keren</span> Peserta Inovindo Academy</h2>
                <p class="section-desc">Karya-karya peserta pelatihan, magang, dan kelas industri di Inovindo Academy.</p>
            </div>

            <!-- TABS FILTER -->
            <div class="portfolio-tabs">
                <button class="tab-btn active" onclick="filterPortfolio('all', this)">SEMUA</button>
                <button class="tab-btn" onclick="filterPortfolio('website', this)">WEBSITE</button>
                <button class="tab-btn" onclick="filterPortfolio('aplikasi', this)">APLIKASI</button>
                <button class="tab-btn" onclick="filterPortfolio('iot', this)">INTERNET OF THINGS (IOT)</button>
                <button class="tab-btn" onclick="filterPortfolio('animasi', this)">ANIMASI</button>
            </div>

            <!-- PORTFOLIO GRID -->
            <div class="portfolio-grid">
                <!-- Item 1 -->
                <div class="portfolio-card" data-category="website">
                    <div class="portfolio-thumb">
                        <span class="portfolio-tag-badge">WEBSITE</span>
                        <div class="portfolio-thumb-inner">
                            <span style="font-size:11px; font-weight:800; color:var(--primary);">#PortofolioPesertaMagang</span>
                            <div style="text-align:center;">
                                <strong style="font-size:14px; color:var(--dark-bg); display:block;">GO-SURVEY</strong>
                                <span style="font-size:11px; color:var(--text-muted);">Platform Survey Online</span>
                            </div>
                            <span style="font-size:10px; color:#94A3B8; text-align:right;">Inovindo Academy</span>
                        </div>
                    </div>
                    <div class="portfolio-body">
                        <h4 class="portfolio-title">Platform Survey Online</h4>
                        <div class="portfolio-author">Oleh | Politeknik Caltex Riau</div>
                        <p class="portfolio-desc">GoSurvey merupakan platform yang membantu anda untuk mendapatkan respon dari responden secara terstruktur.</p>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="portfolio-card" data-category="website">
                    <div class="portfolio-thumb">
                        <span class="portfolio-tag-badge">WEBSITE</span>
                        <div class="portfolio-thumb-inner">
                            <span style="font-size:11px; font-weight:800; color:var(--primary);">#PortofolioPesertaMagang</span>
                            <div style="text-align:center;">
                                <strong style="font-size:13px; color:var(--dark-bg); display:block;">PRESENSI GIS</strong>
                                <span style="font-size:10px; color:var(--text-muted);">Geographic Info System</span>
                            </div>
                            <span style="font-size:10px; color:#94A3B8; text-align:right;">Inovindo Academy</span>
                        </div>
                    </div>
                    <div class="portfolio-body">
                        <h4 class="portfolio-title">Presensi Geographic Information System</h4>
                        <div class="portfolio-author">Oleh | Universitas Komputer Indonesia</div>
                        <p class="portfolio-desc">GIS merupakan platform presensi/absensi berbasis peta digital (Geographic Information System) real-time radius.</p>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="portfolio-card" data-category="aplikasi">
                    <div class="portfolio-thumb">
                        <span class="portfolio-tag-badge">APLIKASI</span>
                        <div class="portfolio-thumb-inner">
                            <span style="font-size:11px; font-weight:800; color:var(--primary);">#PortofolioPesertaMagang</span>
                            <div style="text-align:center;">
                                <strong style="font-size:13px; color:var(--dark-bg); display:block;">KEDISIPLINAN SISWA</strong>
                                <span style="font-size:10px; color:var(--text-muted);">Laravel Framework</span>
                            </div>
                            <span style="font-size:10px; color:#94A3B8; text-align:right;">Inovindo Academy</span>
                        </div>
                    </div>
                    <div class="portfolio-body">
                        <h4 class="portfolio-title">Sistem Kedisiplinan Siswa</h4>
                        <div class="portfolio-author">Oleh | SMK Negeri 1 Kawali</div>
                        <p class="portfolio-desc">Merupakan platform yang berfungsi untuk pencatatan &amp; penghitungan poin pelanggaran siswa secara otomatis.</p>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="portfolio-card" data-category="aplikasi">
                    <div class="portfolio-thumb">
                        <span class="portfolio-tag-badge">APLIKASI</span>
                        <div class="portfolio-thumb-inner">
                            <span style="font-size:11px; font-weight:800; color:var(--primary);">#PortofolioPesertaMagang</span>
                            <div style="text-align:center;">
                                <strong style="font-size:13px; color:var(--dark-bg); display:block;">SCHOOL SUITE</strong>
                                <span style="font-size:10px; color:var(--text-muted);">Sistem Informasi Sekolah</span>
                            </div>
                            <span style="font-size:10px; color:#94A3B8; text-align:right;">Inovindo Academy</span>
                        </div>
                    </div>
                    <div class="portfolio-body">
                        <h4 class="portfolio-title">School Suite Integrasi</h4>
                        <div class="portfolio-author">Oleh | SMK Negeri 1 Kota Bengkulu</div>
                        <p class="portfolio-desc">School Suite adalah sebuah proyek riil kolaborasi inovindo dan siswa SMK Negeri 1 Kota Bengkulu berupa sistem sekolah terintegrasi.</p>
                    </div>
                </div>

                <!-- Item 5 -->
                <div class="portfolio-card" data-category="iot">
                    <div class="portfolio-thumb">
                        <span class="portfolio-tag-badge" style="background:#8B5CF6;">IOT</span>
                        <div class="portfolio-thumb-inner">
                            <span style="font-size:11px; font-weight:800; color:var(--primary);">#PortofolioPesertaMagang</span>
                            <div style="text-align:center;">
                                <strong style="font-size:13px; color:var(--dark-bg); display:block;">SMART GREENHOUSE</strong>
                                <span style="font-size:10px; color:var(--text-muted);">ESP32 &amp; IoT Dashboard</span>
                            </div>
                            <span style="font-size:10px; color:#94A3B8; text-align:right;">Inovindo Academy</span>
                        </div>
                    </div>
                    <div class="portfolio-body">
                        <h4 class="portfolio-title">Smart Greenhouse Monitoring</h4>
                        <div class="portfolio-author">Oleh | Telkom University</div>
                        <p class="portfolio-desc">Sistem monitoring kelembaban tanah dan otomasi penyiraman berbasis IoT terhubung ke cloud server.</p>
                    </div>
                </div>

                <!-- Item 6 -->
                <div class="portfolio-card" data-category="animasi">
                    <div class="portfolio-thumb">
                        <span class="portfolio-tag-badge" style="background:#EC4899;">ANIMASI</span>
                        <div class="portfolio-thumb-inner">
                            <span style="font-size:11px; font-weight:800; color:var(--primary);">#PortofolioPesertaMagang</span>
                            <div style="text-align:center;">
                                <strong style="font-size:13px; color:var(--dark-bg); display:block;">3D EXPLAINER VIDEO</strong>
                                <span style="font-size:10px; color:var(--text-muted);">Blender 3D &amp; Motion</span>
                            </div>
                            <span style="font-size:10px; color:#94A3B8; text-align:right;">Inovindo Academy</span>
                        </div>
                    </div>
                    <div class="portfolio-body">
                        <h4 class="portfolio-title">3D Motion Learning Media</h4>
                        <div class="portfolio-author">Oleh | SMKN 1 Bandung</div>
                        <p class="portfolio-desc">Video animasi pembelajaran 3D interaktif mengenai pengenalan alur kerja teknologi perangkat lunak.</p>
                    </div>
                </div>
            </div>

            <!-- BANNER PERTANYAAN (SCREENSHOT 3) -->
            <div class="callout-banner">
                <div class="callout-title">
                    Kamu Masih Punya Pertanyaan Lain?
                </div>
                <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Inovindo%20Academy" target="_blank" class="btn-callout">
                    HUBUNGI KAMI DISINI
                </a>
            </div>
        </div>
    </section>

    <!-- MOTTO SECTION (SCREENSHOT 5) -->
    <section id="motto" class="section-padding motto-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Prinsip &amp; Budaya</span>
                <h2 class="section-title">Motto Inovindo <span class="highlight-blue">Academy</span></h2>
                <p class="section-desc">Bergabunglah dengan kami untuk mengalami arti sebenarnya dari Motto Inovindo Academy.</p>
            </div>

            <div class="motto-grid">
                <!-- Motto 1 -->
                <div class="motto-card">
                    <div class="motto-img-wrapper">
                        <img src="{{ asset('images/motto_trophy.jpg') }}" alt="Profesional">
                    </div>
                    <h3>Profesional</h3>
                    <p>Menjunjung tinggi standar kerja industri digital, kedisiplinan, dan kualitas hasil proyek terbaik yang dibimbing oleh praktisi ahli.</p>
                </div>

                <!-- Motto 2 -->
                <div class="motto-card">
                    <div class="motto-img-wrapper">
                        <img src="{{ asset('images/motto_family.jpg') }}" alt="Kekeluargaan">
                    </div>
                    <h3>Kekeluargaan</h3>
                    <p>Menciptakan ekosistem belajar yang ramah, komunikatif, serta saling membimbing antarsesama peserta magang dan tim industri.</p>
                </div>

                <!-- Motto 3 -->
                <div class="motto-card">
                    <div class="motto-img-wrapper">
                        <img src="{{ asset('images/motto_togetherness.jpg') }}" alt="Kebersamaan">
                    </div>
                    <h3>Kebersamaan</h3>
                    <p>Mengedepankan semangat kolaborasi tim dalam memecahkan masalah dan merancang produk teknologi bernilai guna tinggi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- GALERI SECTION (SCREENSHOT 4) -->
    @php
        $galeriTitle = \App\Models\LandingPageContent::get('galeri_title', 'Galeri Kebersamaan Peserta Magang');
        $galeriDesc = \App\Models\LandingPageContent::get('galeri_desc', 'Suasana keceriaan dan semangat produktif peserta magang di kantor PT Inovindo Digital & Media.');
        $defaultGallery = [
            ['id' => '1', 'gambar' => 'images/inovindo.jpeg', 'caption' => 'PT. INOVINDO DIGITAL MEDIA'],
            ['id' => '2', 'gambar' => 'images/inovindoo.jpeg', 'caption' => 'INOVINDO ACADEMY'],
            ['id' => '3', 'gambar' => 'images/inovindo.jpeg', 'caption' => 'PT. INOVINDO DIGITAL MEDIA'],
            ['id' => '4', 'gambar' => 'images/inovindoo.jpeg', 'caption' => 'INOVINDO ACADEMY BATCH 2026'],
        ];
        $galeriPhotos = \App\Models\LandingPageContent::get('gallery_photos', $defaultGallery);
    @endphp
    <section id="galeri" class="section-padding gallery-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Dokumentasi Kegiatan</span>
                <h2 class="section-title">{{ $galeriTitle }}</h2>
                <p class="section-desc">{{ $galeriDesc }}</p>
            </div>

            <div class="gallery-grid">
                @forelse ($galeriPhotos as $item)
                    @php
                        $photoSrc = \Illuminate\Support\Str::startsWith($item['gambar'] ?? '', ['http://', 'https://'])
                            ? $item['gambar']
                            : asset($item['gambar'] ?? 'images/logo.jpeg');
                    @endphp
                    <div class="gallery-item">
                        <img src="{{ $photoSrc }}" alt="{{ $item['caption'] ?? 'Dokumentasi Galeri' }}" onerror="this.src='{{ asset('images/logo.jpeg') }}'">
                        <div class="gallery-overlay">{{ $item['caption'] ?? 'PT. INOVINDO DIGITAL MEDIA' }}</div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; color: var(--text-muted); padding: 40px 0;">
                        Belum ada foto dokumentasi galeri yang diunggah.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- TECH FEATURES SECTION -->
    <section id="edukasi" class="section-padding" style="background:#ffffff; border-top:1px solid var(--border);">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Keunggulan Portal Digital</span>
                <h2 class="section-title">Fitur Manajemen Magang Otomatis</h2>
            </div>

            <div class="tech-features-grid">
                <div class="tech-feature-box">
                    <div class="tech-icon"><i class="bi bi-geo-alt-fill text-primary" style="font-size:32px;"></i></div>
                    <h4>Presensi Geolocation GPS</h4>
                    <p>Verifikasi absensi kehadiran otomatis terhubung ke koordinat GPS lokasi kantor secara real-time dan transparan.</p>
                </div>

                <div class="tech-feature-box">
                    <div class="tech-icon"><i class="bi bi-clipboard2-check-fill text-primary" style="font-size:32px;"></i></div>
                    <h4>Manajemen Task &amp; Laporan Harian</h4>
                    <p>Monitoring pengerjaan project dari mentor dan pelaporan progres kegiatan harian per sekolah/universitas.</p>
                </div>

                <div class="tech-feature-box">
                    <div class="tech-icon"><i class="bi bi-award-fill text-primary" style="font-size:32px;"></i></div>
                    <h4>E-Sertifikat Resmi Terverifikasi</h4>
                    <p>Penerbitan sertifikat digital resmi pasca kegiatan yang dilengkapi enkripsi kode unik QR untuk validasi keaslian.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- MITRA KERJASAMA SECTION -->
    @php
    $daftarMitra = [
        ['name' => 'SMKN 1 Cidaun', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_01.png', 'loc' => 'Cianjur, Jawa Barat'],
        ['name' => 'SMKN 1 Cikarang Selatan', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_02.png', 'loc' => 'Bekasi, Jawa Barat'],
        ['name' => 'SMKN 1 Gunungguruh', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_03.png', 'loc' => 'Sukabumi, Jawa Barat'],
        ['name' => 'SMKN 1 Marga Sekampung', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_04.png', 'loc' => 'Lampung Timur, Lampung'],
        ['name' => 'SMKN 1 Miri Sragen', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_05.png', 'loc' => 'Sragen, Jawa Tengah'],
        ['name' => 'SMKN 2 Purwakarta', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_06.png', 'loc' => 'Purwakarta, Jawa Barat'],
        ['name' => 'SMKN 4 Tasikmalaya', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_07.png', 'loc' => 'Tasikmalaya, Jawa Barat'],
        ['name' => 'SMKN 49 Jakarta', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_08.png', 'loc' => 'Jakarta Utara, DKI Jakarta'],
        ['name' => 'SMKN 6 Balikpapan', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_09.png', 'loc' => 'Balikpapan, Kalimantan Timur'],
        ['name' => 'SMKN 8 Bandar Lampung', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_10.png', 'loc' => 'Bandar Lampung, Lampung'],
        ['name' => 'SMKN 8 Kota Bekasi', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_11.png', 'loc' => 'Bekasi, Jawa Barat'],
        ['name' => 'SMKS Informatika Sumedang', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_12.png', 'loc' => 'Sumedang, Jawa Barat'],
        ['name' => 'SMKS NU Darma Aji Indramayu', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_13.png', 'loc' => 'Indramayu, Jawa Barat'],
        ['name' => 'SMK Tadika Pertiwi', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_14.png', 'loc' => 'Depok, Jawa Barat'],
        ['name' => 'SMK Islam PB Soedirman 2 Jakarta', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_15.png', 'loc' => 'Jakarta Timur, DKI Jakarta'],
        ['name' => 'SMKN 1 Kota Bengkulu', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_16.png', 'loc' => 'Bengkulu'],
        ['name' => 'SMKN 1 Kawali', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_17.png', 'loc' => 'Ciamis, Jawa Barat'],
        ['name' => 'SMK Nurul Islam Cianjur', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_18.png', 'loc' => 'Cianjur, Jawa Barat'],
        ['name' => 'SMK Budi Bakti Ciwidey', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_19.png', 'loc' => 'Bandung, Jawa Barat'],
        ['name' => 'SMKN 17 Jakarta', 'category' => 'smk', 'badge' => 'SMK Mitra', 'logo' => 'images/mitra/mitra_20.png', 'loc' => 'Jakarta Barat, DKI Jakarta'],
        ['name' => 'Politeknik Caltex Riau', 'category' => 'kampus', 'badge' => 'Perguruan Tinggi', 'logo' => 'images/mitra/mitra_21.png', 'loc' => 'Pekanbaru, Riau'],
        ['name' => 'Universitas Pendidikan Indonesia (UPI) Kampus Cibiru', 'category' => 'kampus', 'badge' => 'Perguruan Tinggi', 'logo' => 'images/mitra/mitra_22.png', 'loc' => 'Bandung, Jawa Barat'],
        ['name' => 'Institut Budi Utomo Nasional (Instbunas) Majalengka', 'category' => 'kampus', 'badge' => 'Perguruan Tinggi', 'logo' => 'images/mitra/mitra_23.png', 'loc' => 'Majalengka, Jawa Barat'],
        ['name' => 'Universitas Muhammadiyah Kuningan', 'category' => 'kampus', 'badge' => 'Perguruan Tinggi', 'logo' => 'images/mitra/mitra_24.png', 'loc' => 'Kuningan, Jawa Barat'],
        ['name' => 'Universitas Komputer Indonesia (UNIKOM)', 'category' => 'kampus', 'badge' => 'Perguruan Tinggi', 'logo' => 'images/mitra/mitra_25.png', 'loc' => 'Bandung, Jawa Barat'],
        ['name' => 'Politeknik Negeri Padang', 'category' => 'kampus', 'badge' => 'Perguruan Tinggi', 'logo' => 'images/mitra/mitra_26.png', 'loc' => 'Padang, Sumatera Barat'],
    ];
    @endphp

    <section id="mitra" class="mitra-section">
        <div class="container">
            <!-- Decorative Waves & Direction Arrows -->
            <div class="mitra-decor-container">
                <img src="{{ asset('images/mitra/shapeimg_12.svg') }}" alt="Wave Shape" onerror="this.style.display='none'">
                <img src="{{ asset('images/mitra/shapeimg_5.svg') }}" alt="Arrow Shape" onerror="this.style.display='none'">
            </div>

            <!-- Title with Blue Highlight Badge -->
            <h2 class="mitra-section-title">
                Mitra <span class="mitra-badge-highlight">Kerjasama</span> SMK &amp; Perguruan Tinggi seluruh Indonesia
            </h2>
            <p class="mitra-section-subtitle">
                Bersama-sama, membangun jembatan menuju masa depan yang gemilang bagi lulusan SMK dan perguruan tinggi.
            </p>

            <!-- Filter Tabs & Grid Modal Trigger -->
            <div class="mitra-tabs-wrapper">
                <button type="button" class="mitra-tab-btn active" onclick="filterMitraTrack('all', this)">
                    <i class="bi bi-globe2 me-1"></i> Semua Mitra (26)
                </button>
                <button type="button" class="mitra-tab-btn" onclick="filterMitraTrack('smk', this)">
                    <i class="bi bi-building me-1"></i> SMK Binaan (20)
                </button>
                <button type="button" class="mitra-tab-btn" onclick="filterMitraTrack('kampus', this)">
                    <i class="bi bi-mortarboard me-1"></i> Perguruan Tinggi (6)
                </button>
                <button type="button" class="mitra-tab-btn" style="border-style:dashed;" onclick="openMitraModal()">
                    <i class="bi bi-grid-3x3-gap me-1"></i> Lihat Seluruh Mitra (26)
                </button>
            </div>
        </div>

        <!-- Automatic Continuous Sliding Carousel Track -->
        <div class="mitra-carousel-wrapper" id="mitraCarouselContainer">
            <div class="mitra-fade-left"></div>
            <div class="mitra-fade-right"></div>

            <button type="button" class="mitra-nav-btn mitra-nav-prev" onclick="scrollMitraManual(-1)" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
            <button type="button" class="mitra-nav-btn mitra-nav-next" onclick="scrollMitraManual(1)" aria-label="Selanjutnya"><i class="bi bi-chevron-right"></i></button>

            <div class="mitra-track" id="mitraTrack">
                {{-- Loop 1: Original items --}}
                @foreach ($daftarMitra as $m)
                    <div class="mitra-card" data-category="{{ $m['category'] }}" title="{{ $m['name'] }} • {{ $m['loc'] }}">
                        <div class="mitra-logo-box">
                            <img src="{{ asset($m['logo']) }}" alt="Logo {{ $m['name'] }}" loading="lazy" onerror="this.src='{{ asset('images/logo.jpeg') }}'">
                        </div>
                        <div class="mitra-info">
                            <span class="{{ $m['category'] === 'smk' ? 'mitra-badge-smk' : 'mitra-badge-kampus' }}">
                                {{ $m['badge'] }}
                            </span>
                            <div class="mitra-name">{{ $m['name'] }}</div>
                        </div>
                    </div>
                @endforeach

                {{-- Loop 2: Duplicate for seamless infinite marquee scroll --}}
                @foreach ($daftarMitra as $m)
                    <div class="mitra-card" data-category="{{ $m['category'] }}" title="{{ $m['name'] }} • {{ $m['loc'] }}">
                        <div class="mitra-logo-box">
                            <img src="{{ asset($m['logo']) }}" alt="Logo {{ $m['name'] }}" loading="lazy" onerror="this.src='{{ asset('images/logo.jpeg') }}'">
                        </div>
                        <div class="mitra-info">
                            <span class="{{ $m['category'] === 'smk' ? 'mitra-badge-smk' : 'mitra-badge-kampus' }}">
                                {{ $m['badge'] }}
                            </span>
                            <div class="mitra-name">{{ $m['name'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- MODAL: Full Grid of All 26 Partners -->
        <div class="mitra-modal-overlay" id="mitraModal" onclick="closeMitraModal(event)">
            <div class="mitra-modal-content" onclick="event.stopPropagation()">
                <div class="mitra-modal-header">
                    <div>
                        <h3 class="mitra-modal-title">Daftar Seluruh Mitra &amp; Instansi (26)</h3>
                        <p style="font-size:13px; color:var(--text-muted); margin-top:4px;">Kerjasama resmi PT Inovindo Digital Media bersama SMK dan Perguruan Tinggi se-Indonesia.</p>
                    </div>
                    <button type="button" class="mitra-modal-close" onclick="closeMitraModal()">&times;</button>
                </div>

                <div class="mitra-modal-grid">
                    @foreach ($daftarMitra as $idx => $m)
                        <div class="mitra-card" style="width: 100%; min-width: 0;">
                            <div class="mitra-logo-box">
                                <img src="{{ asset($m['logo']) }}" alt="Logo {{ $m['name'] }}" loading="lazy" onerror="this.src='{{ asset('images/logo.jpeg') }}'">
                            </div>
                            <div class="mitra-info">
                                <span class="{{ $m['category'] === 'smk' ? 'mitra-badge-smk' : 'mitra-badge-kampus' }}">
                                    #{{ $idx + 1 }} • {{ $m['badge'] }}
                                </span>
                                <div class="mitra-name" style="margin-top:6px;">{{ $m['name'] }}</div>
                                <small style="font-size:11px; color:#64748B;">{{ $m['loc'] }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->
    <section id="faq" class="section-padding" style="background:var(--body-bg);">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Pertanyaan Umum</span>
                <h2 class="section-title">Pertanyaan yang Sering Diajukan</h2>
            </div>

            <div class="faq-accordion">
                <div class="faq-item">
                    <div class="faq-header" onclick="toggleFaq(this)">
                        <span>Bagaimana cara mendaftar magang di Inovindo Academy?</span>
                        <span>▼</span>
                    </div>
                    <div class="faq-body">
                        Anda dapat mengklik tombol "Daftar Sekarang", mengisi formulir identitas, memilih instansi asal (SMK/Universitas), dan mengunggah berkas persyaratan magang.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-header" onclick="toggleFaq(this)">
                        <span>Bagaimana sistem presensi absensi magang dilakukan?</span>
                        <span>▼</span>
                    </div>
                    <div class="faq-body">
                        Presensi dilakukan secara digital melalui portal peserta magang dengan mendeteksi koordinat GPS perangkat Anda untuk memastikan berada dalam radius area kantor.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-header" onclick="toggleFaq(this)">
                        <span>Apakah peserta magang memperoleh sertifikat kelulusan?</span>
                        <span>▼</span>
                    </div>
                    <div class="faq-body">
                        Ya. Setiap peserta yang telah menyelesaikan periode magang dan lulus penilaian evaluasi akan menerima E-Sertifikat resmi terverifikasi QR Code dari PT Inovindo Digital &amp; Media.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3>Inovindo Academy</h3>
                    <p style="font-size:13px; line-height:1.6; max-width:320px;">Sistem Informasi Manajemen Magang &amp; Kemitraan Industri PT Inovindo Digital &amp; Media. Mewujudkan talenta digital berdaya saing tinggi.</p>
                </div>

                <div class="footer-col">
                    <h4>Navigasi</h4>
                    <ul>
                        <li><a href="#program">Program Utama</a></li>
                        <li><a href="#portofolio">Portofolio Karya</a></li>
                        <li><a href="#motto">Motto Inovindo</a></li>
                        <li><a href="#galeri">Galeri Kegiatan</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Akses Portal</h4>
                    <ul>
                        <li><a href="{{ route('login') }}">Login Peserta Magang</a></li>
                        <li><a href="{{ route('login') }}">Login Mentor / Admin</a></li>
                        <li><a href="{{ route('register') }}">Pendaftaran Akun Baru</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Kontak Kami</h4>
                    <ul>
                        <li><i class="bi bi-geo-alt-fill me-2 text-primary"></i>{{ \App\Models\LandingPageContent::get('contact_address', 'Bandung, Jawa Barat, Indonesia') }}</li>
                        <li><i class="bi bi-envelope-fill me-2 text-primary"></i>{{ \App\Models\LandingPageContent::get('contact_email', 'info@inovindoacademy.com') }}</li>
                        <li><i class="bi bi-telephone-fill me-2 text-primary"></i>{{ \App\Models\LandingPageContent::get('contact_phone', '+62 812-3456-7890') }}</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div>© {{ date('Y') }} PT Inovindo Digital &amp; Media. Hak Cipta Dilindungi.</div>
                <div>Sistem Informasi Magang v2.0 • Inovindo Academy</div>
            </div>
        </div>
    </footer>

    <!-- JAVASCRIPT FOR TABS & FAQ -->
    <script>
        function filterPortfolio(category, btn) {
            // Update active button state
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            // Filter portfolio cards
            const cards = document.querySelectorAll('.portfolio-card');
            cards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function toggleFaq(header) {
            const item = header.parentElement;
            item.classList.toggle('active');
        }

        // MOBILE NAV TOGGLE
        function toggleMobileNav() {
            const drawer = document.getElementById('mobileNavDrawer');
            if (drawer) {
                drawer.classList.toggle('active');
            }
        }

        // MITRA FILTER
        function filterMitraTrack(category, btn) {
            document.querySelectorAll('.mitra-tab-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');

            const cards = document.querySelectorAll('#mitraTrack .mitra-card');
            cards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // MITRA MANUAL CAROUSEL SCROLL (< >)
        let manualMitraOffset = 0;
        function scrollMitraManual(dir) {
            const track = document.getElementById('mitraTrack');
            if (!track) return;
            track.style.animationPlayState = 'paused';
            manualMitraOffset += dir * -250;
            track.style.transform = `translateX(${manualMitraOffset}px)`;
            track.style.transition = 'transform 0.4s ease';

            clearTimeout(window.mitraResumeTimer);
            window.mitraResumeTimer = setTimeout(() => {
                track.style.transition = '';
                track.style.transform = '';
                track.style.animationPlayState = 'running';
                manualMitraOffset = 0;
            }, 4500);
        }

        // MITRA MODAL (VIEW ALL 26)
        function openMitraModal() {
            const modal = document.getElementById('mitraModal');
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeMitraModal(event) {
            if (event && event.target !== event.currentTarget) return;
            const modal = document.getElementById('mitraModal');
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        }
    </script>

    <!-- Driver.js Tour untuk Bagian Alur Penerimaan -->
    <script src="{{ asset('vendor/driverjs/driver.js.iife.js') }}"></script>
    <script>
        function startAlurDemo() {
            if (!window.driver || !window.driver.js) return;

            const driverFn = window.driver.js.driver;
            const steps = [
                {
                    element: '#alurDemoBtn',
                    popover: {
                        title: 'Sebelum Memulai',
                        description: 'Ini adalah simulasi panduan interaktif alur penerimaan peserta magang. Klik tombol di bawah untuk melihat setiap tahapannya.',
                        side: 'bottom',
                        align: 'center',
                        nextBtnText: 'Oke, mulai!'
                    }
                }
            ];

            document.querySelectorAll('#alur-penerimaan .alur-step-card').forEach(function (card, idx) {
                const numEl = card.querySelector('.alur-step-number');
                const titleEl = card.querySelector('.alur-step-title');
                const descEl = card.querySelector('.alur-step-desc');

                const stepLabel = numEl ? numEl.textContent.trim() : ('Tahap ' + (idx + 1));
                const stepTitle = titleEl ? titleEl.textContent.trim() : ('Langkah ' + (idx + 1));
                const stepDesc = descEl ? descEl.textContent.trim() : 'Ikuti tahapan ini sesuai prosedur.';

                steps.push({
                    element: card,
                    popover: {
                        title: stepLabel + ' — ' + stepTitle,
                        description: stepDesc,
                        side: 'top',
                        align: 'center'
                    }
                });
            });

            const ctaBox = document.getElementById('alur-cta-box');
            if (ctaBox) {
                steps.push({
                    element: '#alur-cta-box',
                    popover: {
                        title: 'Daftar Sekarang',
                        description: 'Setelah memahami seluruh alur penerimaan, klik tombol "Daftar Sekarang" untuk membuat akun dan mengunggah berkas magang Anda.',
                        side: 'top',
                        align: 'center'
                    }
                });
            }

            const alurDriver = driverFn({
                showProgress: true,
                animate: true,
                allowClose: true,
                overlayOpacity: 0.72,
                stagePadding: 8,
                stageRadius: 14,
                popoverClass: 'driverjs-theme',
                progressText: '@{{current}} dari @{{total}}',
                prevBtnText: 'Sebelumnya',
                nextBtnText: 'Berikutnya',
                doneBtnText: 'Selesai',
                steps: steps
            });

            alurDriver.drive();
        }
    </script>
</body>

</html>