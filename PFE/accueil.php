<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DocTaza - Innovation en Santé</title>
    <style>
        :root {
            --primary: #4FC3F7;
            --primary-light: #80DEEA;
            --primary-dark: #00897B;
            --secondary: #4FC3F7;
            --accent: #80DEEA;
            --text-dark: #2D3436;
            --text-light: #636E72;
            --white: #FFFFFF;
            --gray-light: #F5F6FA;
            --gradient-primary: linear-gradient(135deg, #4FC3F7 0%, #80DEEA 100%);
            --gradient-secondary: linear-gradient(135deg, #4FC3F7 0%, #80DEEA 100%);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--gray-light);
            color: var(--text-dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Navigation */
        nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 0.6rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
        }

        .logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.2rem;
            margin-left: 4%;
            margin-top: 0.3%;
        }

        .logo img {
            width: 100px;
            height: auto;
        }

        .logo div {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--text-dark);
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
            font-family: cursive;
            margin-top: -6px;
        }

        .nav-links {
            display: flex;
            gap: 1.2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            font-size: 0.9rem;
            position: relative;
            padding: 0.5rem 0;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient-primary);
            transition: var(--transition);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-buttons {
            display: flex;
        }

        .nav-button {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            font-size: 0.71rem;
            margin-right: 16px;
        }

        .nav-button.doctor {
            background: var(--gradient-secondary);
            color: var(--white);
            border: none;
            margin-right: 40px;
        }

        .nav-button.doctor:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(79, 195, 247, 0.3);
        }

        .login {
            color: var(--primary);
            border: 1px solid var(--primary);
            
        }

        .login:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
        }

        .register {
            background: var(--gradient-primary);
            color: var(--white);
        }

        .register:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(108, 99, 255, 0.3);
        }

        /* Hero Section */
        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            padding: 6rem 2rem 3.2rem;
            position: relative;
            overflow: hidden;
            margin-top: 0;
        }

        .hero-content {
            max-width: 450px;
            z-index: 2;
            margin-left: 2.8%;
        }

        .hero h1 {
            font-size: 2.3rem;
            line-height: 1.2;
            margin-bottom: 0.9rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 0.8rem;
            color: var(--text-light);
            margin-bottom: 1.2rem;
        }

        .search-box {
            background: var(--white);
            padding: 1rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: flex;
            gap: 0.5rem;
            max-width: 410px;
        }

        .search-box form {
            display: flex;
            width: 100%;
            gap: 0.5rem;
        }

        .search-box input {
            flex: 1;
            padding: 0.8rem 0.6rem;
            border: none;
            font-size: 0.7rem;
            outline: none;
            background: var(--gray-light);
            border-radius: 6px;
        }

        .search-box button {
            background: var(--gradient-primary);
            color: var(--white);
            border: none;
            padding: 0.8rem 1.2rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            font-size: 0.7rem;
        }

        .search-box button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(108, 99, 255, 0.3);
        }

        .hero-image {
            position: absolute;
            right: 0;
            top: 0;
            width: 50%;
            height: 100%;
            background: url('bg2.png') center/cover;
            clip-path: polygon(20% 0, 100% 0, 100% 100%, 0% 100%);
            
        }

        .hero-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gradient-primary);
            opacity: 0.1;
        }

        .hero-stats {
            display: flex;
            gap: 1.5rem;
            margin-top: 1.8rem;
        }

        .stat-item {
            background: rgba(255, 255, 255, 0.9);
            padding: 1.1rem 0.8rem;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: var(--transition);
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .stat-number {
            font-size: 1.7rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.3rem;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 0.7rem;
        }

        .hero-badges {
            display: flex;
            gap: 0.6rem;
            margin-top: 1.2rem;
            flex-wrap: wrap;
        }

        .badge {
            background: var(--white);
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            font-size: 0.6rem;
            color: var(--primary);
            border: 1px solid var(--primary);
            transition: var(--transition);
        }

        .badge:hover {
            background: var(--primary);
            color: var(--white);
        }

        .hero-cta {
            margin-top: 2rem;
            display: flex;
            gap: 0.8rem;
            align-items: center;
        }

        .cta-button {
            padding: 0.7rem 1.4rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            font-size: 0.7rem;
        }

        .primary-cta {
            background: var(--gradient-primary);
            color: var(--white);
        }

        .secondary-cta {
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .primary-cta:hover, .secondary-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 191, 165, 0.3);
        }

        .secondary-cta:hover {
            background: var(--primary);
            color: var(--white);
        }

        /* Features Section */
        .features {
            padding: 5rem 1rem;
            background: var(--white);
        }

        .section-title {
            text-align: center;
            margin-bottom: 2rem;
        }

        .section-title h2 {
            font-size: 1.7rem;
            margin-bottom: 0.5rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-title p {
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
            font-size: 0.7rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 0rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .feature-card {
            background: var(--white);
            padding: 2rem 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            width: 80%;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .feature-icon svg {
            width: 100%;
            height: 100%;
            fill: none;
            stroke: var(--primary);
            stroke-width: 2;
        }

        .feature-card h3 {
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }

        .feature-card p {
            color: var(--text-light);
            font-size: 0.7rem;
        }

        /* Doctors Section */
        .doctors {
            padding: 3rem 1rem;
            background: var(--gray-light);
            position: relative;
        }

        .doctors .section-title {
            margin-bottom: 2rem;
        }

        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(3, 220px);
            max-width: 700px;
            margin: 0 auto;
            justify-content: center;
            gap: 3rem;
        }

        .doctor-card {
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: var(--transition);
            width: 220px;
            height: auto;
        }

        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }

        .doctor-image {
            width: 100%;
            height: 140px;
            object-fit: cover;
        }

        .doctor-info {
            padding: 1rem;
        }

        .doctor-info h3 {
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
            color: var(--text-dark);
        }

        .doctor-info p {
            color: var(--text-light);
            margin-bottom: 0.8rem;
            font-size: 0.7rem;
        }

        .doctor-rating {
            color: #FFD700;
            margin-bottom: 0.8rem;
            font-size: 0.7rem;
        }

        .book-button {
            background: var(--gradient-primary);
            color: var(--white);
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            transition: var(--transition);
            font-size: 0.7rem;
        }

        .see-more {
            text-align: center;
            margin-top: 1.5rem;
        }

        .see-more-button {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.3rem 0.6rem;
            background: var(--white);
            color: var(--primary);
            border: 1px solid var(--primary);
            border-radius: 18px;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            font-size: 0.65rem;
        }

        .see-more-button:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 191, 165, 0.3);
        }

        .see-more-button::after {
            content: '→';
            font-size: 1.2rem;
            transition: var(--transition);
        }

        .see-more-button:hover::after {
            transform: translateX(5px);
        }

        /* Footer */
        footer {
            background: var(--text-dark);
            color: var(--white);
            padding: 1.5rem 1rem 0.8rem;
        }

        .footer-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .footer-logo .logo {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 0rem;
            margin-right: 5%;
        }

        .footer-logo .logo img {
            width: 90px;
            height: auto;
        }

        .footer-logo .logo div {
            font-size: 0.5rem;
            color: var(--white);
            margin-top: -6px;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 0.8rem;
            margin-top: 0.8rem;
        }

        .social-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 0.8rem;
            transition: var(--transition);
            background-size: 60%;
            background-position: center;
            background-repeat: no-repeat;
        }

        .social-icon.facebook {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>');
        }

        .social-icon.instagram {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>');
        }

        .social-icon.twitter {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>');
        }

        .social-icon.linkedin {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>');
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.2rem;
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 1rem;
            margin-right: 8%;
        }

        .footer-section h3 {
            font-size: 0.9rem;
            margin-bottom: 0.8rem;
            position: relative;
            display: inline-block;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 3px;
            background:rgb(98, 162, 245);
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.4rem;
        }

        .footer-section ul li a {
            color: var(--white);
            text-decoration: none;
            opacity: 0.8;
            transition: var(--transition);
            font-size: 0.75rem;
        }

        .footer-section ul li a:hover {
            opacity: 1;
            padding-left: 5px;
        }

        .copyright {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 0.8rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            opacity: 0.7;
            font-size: 0.7rem;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .hero h1 {
                font-size: 3rem;
            }
            
            .hero-stats {
                gap: 1.5rem;
            }
            
            .stat-item {
                padding: 1.2rem;
            }
            
            .stat-number {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 992px) {
            .hero {
                padding-top: 100px;
            }

            .hero-content {
                max-width: 100%;
                padding-right: 2rem;
            }

            .hero-image {
                width: 45%;
            }
            
            .features-grid,
            .doctors-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .search-box {
                max-width: 100%;
            }
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                padding: 1rem;
                position: relative;
            }

            .nav-links {
                margin: 1rem 0;
                flex-wrap: wrap;
                justify-content: center;
                gap: 1.5rem;
            }

            .nav-buttons {
                margin-top: 1rem;
            }

            .hero {
                flex-direction: column;
                text-align: center;
                padding-top: 4rem;
            }

            .hero-content {
                padding-right: 0;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .hero-image {
                position: relative;
                width: 100%;
                height: 300px;
                clip-path: none;
                margin-top: 2rem;
            }

            .hero-stats {
                flex-direction: column;
                gap: 1rem;
            }

            .stat-item {
                width: 100%;
            }

            .hero-badges {
                justify-content: center;
            }

            .hero-cta {
                flex-direction: column;
                gap: 1rem;
            }

            .search-box {
                flex-direction: column;
            }

            .features-grid,
            .doctors-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-button {
                padding: 0.3rem 0.8rem;
                font-size: 0.75rem;
            }

            .doctors-grid {
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                padding: 0 0.5rem;
            }

            .doctor-card {
                width: 220px;
            }

            .doctor-image {
                height: 140px;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .nav-links {
                gap: 1rem;
            }

            .nav-button {
                padding: 0.3rem 0.8rem;
                font-size: 0.75rem;
            }

            .feature-card {
                padding: 1.5rem;
            }

            .doctor-card {
                margin: 0 1rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .footer-section h3::after {
                left: 50%;
                transform: translateX(-50%);
            }

            .social-icons {
                gap: 1rem;
            }

            .social-icon {
                width: 35px;
                height: 35px;
                font-size: 1rem;
            }

            .doctors-grid {
                grid-template-columns: 1fr;
                max-width: 280px;
                margin: 0 auto;
            }

            .doctor-card {
                width: 100%;
            }
        }

        @media (max-width: 400px) {
            .hero h1 {
                font-size: 1.8rem;
            }

            .hero-badges {
                flex-direction: column;
                align-items: center;
            }

            .badge {
                width: 100%;
                text-align: center;
            }

            .nav-links {
                font-size: 0.9rem;
            }

            .logo img {
                width: 100px;
            }

            .footer-logo .logo img {
                width: 100px;
            }
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">
            <img src="logo.png" alt="DocTaza">
            <div>TAZA</div>
        </div>
        <ul class="nav-links">
            <li><a href="#docteurs">Docteurs</a></li>
            <li><a href="recherche.html">Spécialités</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="a_propos.html">À propos</a></li>
        </ul>
        <div class="nav-buttons">
            <a href="conInsc.php" class="nav-button doctor">Je suis Médecin</a>
            <a href="conInsc.php" class="nav-button login">Connexion</a>
            <a href="conInsc.php" class="nav-button register">Inscription</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Révolutionnez votre expérience médicale</h1>
            <p>Découvrez une nouvelle façon de prendre soin de votre santé avec des médecins experts et des technologies innovantes.</p>
            
            <div class="search-box">
                <form action="recherche.html" method="get" onsubmit="return handleSearch(event)">
                    <input type="text" id="searchInput" name="q" placeholder="Rechercher un médecin, une spécialité...">
                    <button type="submit">Rechercher</button>
                </form>
            </div>

            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Médecins Experts</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Satisfaction</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support</div>
                </div>
            </div>

            <div class="hero-badges">
                <span class="badge">Certifié ISO 9001</span>
                <span class="badge">Médecins Vérifiés</span>
                <span class="badge">Paiement Sécurisé</span>
            </div>

            <div class="hero-cta">
                <a href="#" class="cta-button primary-cta">Prendre un Rendez-vous</a>
                <a href="a_propos.html" class="cta-button secondary-cta">En savoir plus</a>
            </div>
        </div>
        <div class="hero-image"></div>
    </section>

    <section class="features">
        <div class="section-title">
            <h2>Pourquoi Choisir DocTaza ?</h2>
            <p>Une plateforme complète pour la gestion de vos rendez-vous médicaux</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm0-2a8 8 0 100-16 8 8 0 000 16zm1-8h4v2h-6V7h2v5z"/>
                    </svg>
                </div>
                <h3>Rendez-vous Rapides</h3>
                <p>Prenez rendez-vous en quelques clics, 24h/24 et 7j/7</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                    </svg>
                </div>
                <h3>Médecins Vérifiés</h3>
                <p>Accédez à des professionnels de santé qualifiés et expérimentés</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M17 1.01L7 1c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-1.99-2-1.99zM17 19H7V5h10v14zm-4.2-5.78v1.75l3.2-2.99L12.8 9v1.7c-3.11.43-4.35 2.56-4.8 4.7 1.11-1.5 2.58-2.18 4.8-2.18z"/>
                    </svg>
                </div>
                <h3>Gestion en Ligne</h3>
                <p>Gérez vos rendez-vous et votre dossier médical en toute simplicité</p>
            </div>
        </div>
    </section>

    <section class="doctors" id="docteurs">
        <div class="section-title">
            <h2>Nos médecins experts</h2>
            <p>Découvrez notre sélection de médecins les plus appréciés</p>
        </div>
        <div class="doctors-grid">
            <div class="doctor-card">
                <img src="https://img.freepik.com/free-photo/doctor-with-his-arms-crossed-white-background_1368-5790.jpg" alt="Dr. Benali" class="doctor-image">
                <div class="doctor-info">
                    <h3>Dr. Ahmed Benali</h3>
                    <p>Médecin Généraliste</p>
                    <p><i class="fas fa-map-marker-alt"></i> 45 Avenue Hassan II, Taza</p>
                    <div class="doctor-rating">
                        <div class="rating-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <span class="rating-count">(98 avis)</span>
                    </div>
                    <a href="rendezV.html?id=1" class="book-button">Prendre rendez-vous</a>
                </div>
            </div>
            <div class="doctor-card">
                <img src="https://img.freepik.com/free-photo/woman-doctor-wearing-lab-coat-with-stethoscope-isolated_1303-29791.jpg" alt="Dr. Alami" class="doctor-image">
                <div class="doctor-info">
                    <h3>Dr. Fatima Alami</h3>
                    <p>Pédiatre</p>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Rue Mohammed V, Taza</p>
                    <div class="doctor-rating">
                        <div class="rating-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="rating-count">(156 avis)</span>
                    </div>
                    <a href="rendezV.html?id=2" class="book-button">Prendre rendez-vous</a>
                </div>
            </div>
            <div class="doctor-card">
                <img src="data:image/jpeg;base64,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" alt="Dr. Idrissi" class="doctor-image">
                <div class="doctor-info">
                    <h3>Dr. Karima Idrissi</h3>
                    <p>Dermatologue</p>
                    <p><i class="fas fa-map-marker-alt"></i> 78 Boulevard Moulay Rachid, Taza</p>
                    <div class="doctor-rating">
                        <div class="rating-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                        <span class="rating-count">(87 avis)</span>
                    </div>
                    <a href="rendezV.html?id=3" class="book-button">Prendre rendez-vous</a>
                </div>
            </div>
        </div>
        <div class="see-more">
            <a href="recherche.html" class="see-more-button">Voir plus de médecins</a>
        </div>
    </section>

    <footer>
        <div class="footer-logo">
            <div class="logo">
                <img src="logo1.png" alt="DocTaza">
                <div>TAZA</div>
            </div>
            <div class="social-icons">
                <a href="#" class="social-icon facebook"></a>
                <a href="#" class="social-icon instagram"></a>
                <a href="#" class="social-icon twitter"></a>
                <a href="#" class="social-icon linkedin"></a>
            </div>
        </div>
        <div class="footer-content">
            <div class="footer-section">
                <h3>À propos</h3>
                <ul>
                    <li><a href="#">Notre histoire</a></li>
                    <li><a href="#">Notre mission</a></li>
                    <li><a href="#">Notre équipe</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Pour les Patients</h3>
                <ul>
                    <li><a href="#">Trouver un médecin</a></li>
                    <li><a href="#">Prendre rendez-vous</a></li>
                    <li><a href="#">Téléconsultation</a></li>
                    <li><a href="#">Mon espace patient</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Pour les Médecins</h3>
                <ul>
                    <li><a href="#">S'inscrire comme médecin</a></li>
                    <li><a href="#">Gérer mon cabinet</a></li>
                    <li><a href="#">Gérer mes rendez-vous</a></li>
                    <li><a href="#">Mon espace médecin</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <ul>
                    <li><a href="#">Support</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Nous contacter</a></li>
                    <li><a href="#">Centre d'aide</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p>© 2024 DocTaza. Tous droits réservés.</p>
        </div>
    </footer>

    <script>
        function handleSearch(event) {
            event.preventDefault();
            const searchTerm = document.getElementById('searchInput').value;
            window.location.href = `recherche.html?q=${encodeURIComponent(searchTerm)}`;
            return false;
        }
    </script>
</body>
</html> 