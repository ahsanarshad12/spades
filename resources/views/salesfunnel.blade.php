@extends('layout')

@push('styles')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a0033 0%, #2d1b4e 50%, #1a0033 100%);
            /* min-height: 100vh; */
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 400px;
            /* height: 400px; */
            background: radial-gradient(circle, rgba(138, 43, 226, 0.3) 0%, transparent 70%);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            animation: pulse 4s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: absolute;
            width: 500px;
            /* height: 500px; */
            background: radial-gradient(circle, rgba(138, 43, 226, 0.2) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -150px;
            left: -150px;
            animation: pulse 6s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.5;
            }

            50% {
                transform: scale(1.2);
                opacity: 0.8;
            }
        }

        .container {
            position: relative;
            z-index: 1;
            max-width: 100%;
            margin: 0 auto;
            padding: 40px 20px;
            margin-top: 40px;
        }

        /* Hero Section */
        .hero-section {
            text-align: center;
            padding: 60px 20px;
            margin-bottom: 60px;
        }

        .logo-badge {
            width: 140px;
            height: 140px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            border-radius: 20px;
            border: 4px solid rgba(255, 255, 255, 0.2);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 40px rgba(212, 165, 116, 0.4);
            position: relative;
        }

        .coming-soon-tag {
            position: absolute;
            top: -10px;
            right: -10px;
            background: #d4a574;
            color: #2d1b4e;
            padding: 5px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .logo-text {
            font-size: 48px;
            font-weight: 900;
            color: #2d1b4e;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .logo-subtitle {
            font-size: 16px;
            font-weight: 700;
            color: #2d1b4e;
        }

        .hero-title {
            font-size: 48px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 20px;
            line-height: 1.2;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .hero-title .highlight {
            color: #d4a574;
        }

        .hero-description {
            color: rgba(255, 255, 255, 0.7);
            font-size: 18px;
            max-width: 700px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            color: #2d1b4e;
            border: none;
            padding: 15px 35px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212, 165, 116, 0.5);
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 14px 35px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(212, 165, 116, 0.5);
        }

        /* Stats Section */
        .stats-section {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-bottom: 80px;
        }

        .stat-card {
            text-align: center;
        }

        .stat-value {
            font-size: 42px;
            font-weight: bold;
            color: #d4a574;
            margin-bottom: 10px;
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }

        .star-rating {
            color: #d4a574;
            font-size: 32px;
            margin-bottom: 10px;
        }

        /* Why Different Section */
        .why-section {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(212, 165, 116, 0.2);
            color: #d4a574;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 38px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-title .highlight {
            color: #d4a574;
        }

        .section-description {
            color: rgba(255, 255, 255, 0.7);
            font-size: 16px;
            max-width: 750px;
            margin: 0 auto 50px;
            line-height: 1.6;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 35px 25px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        .feature-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(138, 43, 226, 0.3);
            border-color: rgba(212, 165, 116, 0.3);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            background: rgba(212, 165, 116, 0.15);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .feature-title {
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 12px;
            text-transform: uppercase;
        }

        .feature-description {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            line-height: 1.6;
        }

        /* Animations Section */
        .animations-section {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 50px;
            margin-bottom: 80px;
            position: relative;
            overflow: hidden;
        }

        .animations-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        .exclusive-badge {
            position: absolute;
            top: 25px;
            right: 25px;
            background: rgba(212, 165, 116, 0.2);
            color: #d4a574;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .animations-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .animations-text h2 {
            font-size: 36px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .animations-text h2 .highlight {
            color: #d4a574;
        }

        .animations-text p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .animation-features {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .animation-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 15px;
        }

        .check-icon {
            color: #a78bfa;
            font-size: 18px;
        }

        .animations-preview {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            min-height: 350px;
        }

        .preview-cards {
            position: relative;
            width: 200px;
            height: 280px;
        }

        .preview-card {
            position: absolute;
            width: 120px;
            height: 180px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .preview-card:first-child {
            top: 20px;
            left: 0;
            transform: rotate(-15deg);
        }

        .preview-card:last-child {
            top: 20px;
            right: 0;
            transform: rotate(15deg);
        }

        .play-preview-btn {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            color: #2d1b4e;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .play-preview-btn:hover {
            transform: translateX(-50%) scale(1.05);
        }

        .preview-text {
            text-align: center;
            margin-top: 15px;
        }

        .preview-title {
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .preview-subtitle {
            color: rgba(255, 255, 255, 0.5);
            font-size: 13px;
        }

        /* Benefits Section */
        .benefits-section {
            text-align: center;
            margin-bottom: 80px;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            max-width: 900px;
            margin: 0 auto;
        }

        .benefit-item {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            text-align: left;
            transition: all 0.3s ease;
        }

        .benefit-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(212, 165, 116, 0.3);
        }

        .benefit-icon {
            width: 45px;
            height: 45px;
            background: rgba(212, 165, 116, 0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .benefit-text {
            color: rgba(255, 255, 255, 0.8);
            font-size: 15px;
            font-weight: 600;
        }

        /* Early Access Section */
        .early-access-section {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 60px 50px;
            text-align: center;
            margin-bottom: 60px;
            position: relative;
            overflow: hidden;
        }

        .early-access-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        .spade-icon {
            font-size: 48px;
            color: #d4a574;
            margin-bottom: 20px;
        }

        .early-access-title {
            font-size: 32px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .early-access-title .highlight {
            color: #d4a574;
        }

        .early-access-description {
            color: rgba(255, 255, 255, 0.7);
            font-size: 16px;
            max-width: 700px;
            margin: 0 auto 35px;
            line-height: 1.6;
        }

        .email-form {
            display: flex;
            gap: 15px;
            max-width: 550px;
            margin: 0 auto 20px;
            justify-content: center;
        }

        .email-input {
            flex: 1;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #fff;
            padding: 15px 20px;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
            transition: all 0.3s ease;
        }

        .email-input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .email-input:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(212, 165, 116, 0.5);
        }

        .submit-btn {
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            color: #2d1b4e;
            border: none;
            padding: 15px 35px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212, 165, 116, 0.4);
        }

        .disclaimer-text {
            color: rgba(255, 255, 255, 0.4);
            font-size: 13px;
        }

        /* CTA Section */
        .cta-section {
            text-align: center;
            padding: 40px 20px;
        }

        .cta-text {
            color: rgba(255, 255, 255, 0.8);
            font-size: 18px;
            margin-bottom: 25px;
        }

        .cta-button {
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            color: #2d1b4e;
            border: none;
            padding: 18px 45px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(212, 165, 116, 0.5);
        }

        @media (max-width: 768px) {

            .stats-section,
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .animations-content {
                grid-template-columns: 1fr;
            }

            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .email-form {
                flex-direction: column;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="logo-badge">
                <div class="coming-soon-tag">
                    ⏱ Coming Soon
                </div>
                <div class="logo-text">BJ</div>
                <div class="logo-subtitle">SPADES</div>
            </div>

            <h1 class="hero-title">
                The World's <span class="highlight">ONLY</span> Animated<br>
                <span class="highlight">Spades Game</span>
            </h1>

            <p class="hero-description">
                Experience Spades like never before. Big Joker Spades brings stunning animations, competitive tournaments,
                and real rewards to the classic card game you love.
            </p>

            <div class="hero-buttons">
                <button class="btn-primary">▶ Watch Preview</button>
                <button class="btn-secondary">Learn More →</button>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-section">
            <div class="stat-card">
                <div class="stat-value">50K+</div>
                <div class="stat-label">Pre-Registered Players</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">$1M+</div>
                <div class="stat-label">In Prize Pools</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">100+</div>
                <div class="stat-label">Unique Animations</div>
            </div>
            <div class="stat-card">
                <div class="star-rating">⭐ 4.9</div>
                <div class="stat-label">Beta Rating</div>
            </div>
        </div>

        <!-- Why Different Section -->
        <div class="why-section">
            <div class="section-badge">
                ⚡ Revolutionary Gaming
            </div>

            <h2 class="section-title">
                Why BJ Spades is <span class="highlight">Different</span>
            </h2>

            <p class="section-description">
                We're not just another card game. We've reimagined Spades from the ground up with cutting-edge technology
                and player-first design.
            </p>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">✨</div>
                    <h3 class="feature-title">Stunning Animations</h3>
                    <p class="feature-description">Experience cards that come alive with cinematic animations and effects
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🏆</div>
                    <h3 class="feature-title">Competitive Tournaments</h3>
                    <p class="feature-description">Compete for real prizes in daily, weekly, and championship tournaments
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3 class="feature-title">Social Gaming</h3>
                    <p class="feature-description">Play with friends or meet new opponents from around the world</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">👑</div>
                    <h3 class="feature-title">VIP Rewards</h3>
                    <p class="feature-description">Earn exclusive rewards, animations, and status as you climb the ranks</p>
                </div>
            </div>
        </div>

        <!-- Animations Section -->
        <div class="animations-section">
            <div class="exclusive-badge">
                ✨ Exclusive Feature
            </div>

            <div class="animations-content">
                <div class="animations-text">
                    <h2>Animations That <span class="highlight">Amaze</span></h2>
                    <p>
                        Every card played, every book won, every victory celebrated with breathtaking animations. From
                        subtle card flourishes to explosive victory celebrations, BJ Spades delivers an experience no other
                        Spades game can match.
                    </p>

                    <div class="animation-features">
                        <div class="animation-feature-item">
                            <span class="check-icon">✓</span>
                            <span>Card dealing animations</span>
                        </div>
                        <div class="animation-feature-item">
                            <span class="check-icon">✓</span>
                            <span>Victory celebrations</span>
                        </div>
                        <div class="animation-feature-item">
                            <span class="check-icon">✓</span>
                            <span>Special move effects</span>
                        </div>
                        <div class="animation-feature-item">
                            <span class="check-icon">✓</span>
                            <span>Customizable themes</span>
                        </div>
                    </div>
                </div>

                <div class="animations-preview">
                    <div class="preview-cards">
                        <div class="preview-card"></div>
                        <div class="preview-card"></div>
                    </div>
                    <button class="play-preview-btn">
                        ▶ Play Preview
                    </button>
                    <div class="preview-text">
                        <div class="preview-title">Preview Coming Soon</div>
                        <div class="preview-subtitle">Animations in development</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Benefits Section -->
        <div class="benefits-section">
            <h2 class="section-title">
                Everything You Get with <span class="highlight">BJ Spades</span>
            </h2>

            <div class="benefits-grid">
                <div class="benefit-item">
                    <div class="benefit-icon">🎮</div>
                    <div class="benefit-text">First-ever fully animated Spades experience</div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">🌐</div>
                    <div class="benefit-text">Real-time multiplayer with seamless matchmaking</div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">🎨</div>
                    <div class="benefit-text">Customizable avatars and card decks</div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">🎁</div>
                    <div class="benefit-text">Daily bonuses and loyalty rewards</div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">💰</div>
                    <div class="benefit-text">Tournament prize pools up to $50,000</div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">💬</div>
                    <div class="benefit-text">24/7 customer support</div>
                </div>
            </div>
        </div>

        <!-- Early Access Section -->
        <div class="early-access-section">
            <div class="spade-icon">♠</div>

            <h2 class="early-access-title">
                Be First to <span class="highlight">Play</span>
            </h2>

            <p class="early-access-description">
                Join our exclusive early access list and be among the first to experience the future of Spades. Plus, get
                500 FREE tokens when you sign up!
            </p>

            <form class="email-form">
                <input type="email" class="email-input" placeholder="Enter your email">
                <button type="submit" class="submit-btn">
                    ✨ Get Early Access
                </button>
            </form>

            <p class="disclaimer-text">No spam, ever. Unsubscribe anytime.</p>
        </div>

        <!-- CTA Section -->
        <div class="cta-section">
            <p class="cta-text">Ready to experience the future of Spades?</p>
            <button class="cta-button">
                👑 Join the Revolution
            </button>
        </div>
    </div>
@endsection
