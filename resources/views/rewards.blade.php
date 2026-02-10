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
            width: 300px;
            /* height: 300px; */
            background: radial-gradient(circle, rgba(138, 43, 226, 0.3) 0%, transparent 70%);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            animation: pulse 4s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            /* height: 400px; */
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
            padding: 20px;
            margin-top: 40px;
        }

        .page-header {
            display: flex;
            flex-direction: column;
            align-items: flex-start;

        }

        .page-title {
            color: #d4a574;
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .page-subtitle {
            color: rgba(255, 255, 255, 0.7);
            font-size: 16px;
        }

        .stats-banner {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 40px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            position: relative;
            overflow: hidden;
        }

        .stats-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 40px;
            font-weight: bold;
            color: #d4a574;
            margin-bottom: 8px;
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }

        .stat-stars {
            color: #d4a574;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .boosted-section {
            margin-bottom: 40px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .section-icon {
            color: #d4a574;
            font-size: 24px;
        }

        .section-title {
            color: #fff;
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .limited-badge {
            background: rgba(212, 165, 116, 0.2);
            color: #d4a574;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .boosted-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .boosted-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .boosted-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        .boosted-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(138, 43, 226, 0.3);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .brand-logo {
            width: 45px;
            height: 45px;
            background: #fff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .brand-info {
            flex: 1;
        }

        .brand-name {
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .brand-bonus {
            color: #d4a574;
            font-size: 14px;
            font-weight: 700;
        }

        .card-badges {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .badge-boosted {
            background: rgba(74, 222, 128, 0.2);
            color: #4ade80;
        }

        .badge-extra {
            background: rgba(212, 165, 116, 0.2);
            color: #d4a574;
        }

        .badge-limited {
            background: rgba(138, 43, 226, 0.2);
            color: #a78bfa;
        }

        .search-bar {
            margin-bottom: 25px;
        }

        .search-input {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 15px 20px;
            color: #fff;
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .search-input:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(212, 165, 116, 0.5);
        }

        .category-filters {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: rgba(212, 165, 116, 0.2);
            border-color: rgba(212, 165, 116, 0.5);
            color: #d4a574;
        }

        .cards-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .available-count {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }

        .gift-cards-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 50px;
        }

        .gift-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 25px;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .gift-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        .gift-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(138, 43, 226, 0.3);
            border-color: rgba(212, 165, 116, 0.3);
        }

        .popular-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .card-icon-wrapper {
            width: 60px;
            height: 60px;
            background: rgba(212, 165, 116, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .card-icon {
            font-size: 32px;
        }

        .card-brand-logo {
            width: 60px;
            height: 60px;
            background: #fff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-title {
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .card-description {
            color: rgba(255, 255, 255, 0.5);
            font-size: 13px;
            margin-bottom: 15px;
        }

        .card-bonus {
            color: #d4a574;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .card-range {
            color: rgba(255, 255, 255, 0.5);
            font-size: 12px;
        }

        .how-it-works {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .how-it-works::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        .how-title {
            color: #fff;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 40px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .step-item {
            text-align: center;
        }

        .step-number {
            width: 70px;
            height: 70px;
            background: rgba(212, 165, 116, 0.15);
            border: 2px solid rgba(212, 165, 116, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: #d4a574;
            font-size: 28px;
            font-weight: bold;
        }

        .step-title {
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .step-description {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            line-height: 1.6;
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Gift Certificates</h1>
            <p class="page-subtitle">Earn bonus tokens on gift cards from your favorite brands</p>
        </div>

        <!-- Stats Banner -->
        <div class="stats-banner">
            <div class="stat-item">
                <div class="stat-value">12,500+</div>
                <div class="stat-label">Active Members</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">85,000</div>
                <div class="stat-label">Tokens Earned</div>
            </div>
            <div class="stat-item">
                <div class="stat-stars">⭐⭐⭐⭐⭐</div>
                <div class="stat-label">5,000+ Reviews</div>
            </div>
        </div>

        <!-- Boosted Deals Section -->
        <div class="boosted-section">
            <div class="section-header">
                <span class="section-icon">⚡</span>
                <h2 class="section-title">Boosted Deals</h2>
                <span class="limited-badge">Limited Time</span>
            </div>

            <div class="boosted-cards">
                <div class="boosted-card">
                    <div class="card-header">
                        <div class="brand-logo">
                            <img src="https://via.placeholder.com/45" alt="Amazon">
                        </div>
                        <div class="brand-info">
                            <div class="brand-name">Amazon</div>
                            <div class="brand-bonus">5% Bonus</div>
                        </div>
                    </div>
                    <div class="card-badges">
                        <span class="badge badge-boosted">✓ Boosted</span>
                        <span class="badge badge-extra">Extra $10</span>
                    </div>
                </div>

                <div class="boosted-card">
                    <div class="card-header">
                        <div class="brand-logo" style="background: #00704A;">
                            <span style="color: white; font-size: 20px;">★</span>
                        </div>
                        <div class="brand-info">
                            <div class="brand-name">Starbucks</div>
                            <div class="brand-bonus">8% Bonus</div>
                        </div>
                    </div>
                    <div class="card-badges">
                        <span class="badge badge-boosted">✓ Boosted</span>
                    </div>
                </div>

                <div class="boosted-card">
                    <div class="card-header">
                        <div class="brand-logo" style="background: #171A21;">
                            <span style="color: white; font-size: 20px;">♟</span>
                        </div>
                        <div class="brand-info">
                            <div class="brand-name">Steam</div>
                            <div class="brand-bonus">12% Bonus</div>
                        </div>
                    </div>
                    <div class="card-badges">
                        <span class="badge badge-boosted">✓ Boosted</span>
                        <span class="badge badge-limited">Limited Time</span>
                    </div>
                </div>

                <div class="boosted-card">
                    <div class="card-header">
                        <div class="brand-logo" style="background: #CC0000;">
                            <span style="color: white; font-size: 20px;">◎</span>
                        </div>
                        <div class="brand-info">
                            <div class="brand-name">Target</div>
                            <div class="brand-bonus">11% Bonus</div>
                        </div>
                    </div>
                    <div class="card-badges">
                        <span class="badge badge-boosted">✓ Boosted</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="search-bar">
            <input type="text" class="search-input" placeholder="🔍 Search gift cards...">
        </div>

        <!-- Category Filters -->
        <div class="category-filters">
            <button class="filter-btn active">💰 All</button>
            <button class="filter-btn">🛍 Shopping</button>
            <button class="filter-btn">🍽 Food & Dining</button>
            <button class="filter-btn">🎮 Entertainment</button>
            <button class="filter-btn">🎯 Gaming</button>
            <button class="filter-btn">✈ Travel</button>
            <button class="filter-btn">👕 Fashion</button>
            <button class="filter-btn">🏠 Home</button>
        </div>

        <!-- All Gift Cards Section -->
        <div class="cards-section-header">
            <h2 class="section-title">All Gift Cards</h2>
            <span class="available-count">12 available</span>
        </div>

        <div class="gift-cards-grid">
            <!-- Amazon -->
            <div class="gift-card">
                <span class="popular-badge">✨ Popular</span>
                <div class="card-brand-logo">
                    <img src="https://via.placeholder.com/60" alt="Amazon">
                </div>
                <div class="card-title">Amazon</div>
                <div class="card-description">Shop millions of products</div>
                <div class="card-bonus">⚡ 5% Bonus</div>
                <div class="card-range">25 - 500 tokens</div>
            </div>

            <!-- Starbucks -->
            <div class="gift-card">
                <span class="popular-badge">✨ Popular</span>
                <div class="card-icon-wrapper">
                    <div class="card-icon">🎁</div>
                </div>
                <div class="card-title">Starbucks</div>
                <div class="card-description">Coffee & refreshments</div>
                <div class="card-bonus">⚡ 8% Bonus</div>
                <div class="card-range">10 - 100 tokens</div>
            </div>

            <!-- Steam -->
            <div class="gift-card">
                <span class="popular-badge">✨ Popular</span>
                <div class="card-icon-wrapper">
                    <div class="card-icon">🎁</div>
                </div>
                <div class="card-title">Steam</div>
                <div class="card-description">PC games & software</div>
                <div class="card-bonus">⚡ 12% Bonus</div>
                <div class="card-range">20 - 200 tokens</div>
            </div>

            <!-- Netflix -->
            <div class="gift-card">
                <div class="card-icon-wrapper">
                    <div class="card-icon">🎁</div>
                </div>
                <div class="card-title">Netflix</div>
                <div class="card-description">Movies & TV shows</div>
                <div class="card-bonus">⚡ 4% Bonus</div>
                <div class="card-range">25 - 100 tokens</div>
            </div>

            <!-- Uber Eats -->
            <div class="gift-card">
                <span class="popular-badge">✨ Popular</span>
                <div class="card-icon-wrapper">
                    <div class="card-icon">🎁</div>
                </div>
                <div class="card-title">Uber Eats</div>
                <div class="card-description">Food delivery</div>
                <div class="card-bonus">⚡ 6% Bonus</div>
                <div class="card-range">25 - 200 tokens</div>
            </div>

            <!-- Nike -->
            <div class="gift-card">
                <span class="popular-badge">✨ Popular</span>
                <div class="card-icon-wrapper">
                    <div class="card-icon">🎁</div>
                </div>
                <div class="card-title">Nike</div>
                <div class="card-description">Athletic apparel & shoes</div>
                <div class="card-bonus">⚡ 10% Bonus</div>
                <div class="card-range">50 - 500 tokens</div>
            </div>

            <!-- PlayStation -->
            <div class="gift-card">
                <div class="card-icon-wrapper">
                    <div class="card-icon">🎁</div>
                </div>
                <div class="card-title">PlayStation</div>
                <div class="card-description">Games & subscriptions</div>
                <div class="card-bonus">⚡ 8% Bonus</div>
                <div class="card-range">25 - 250 tokens</div>
            </div>

            <!-- DoorDash -->
            <div class="gift-card">
                <div class="card-icon-wrapper">
                    <div class="card-icon">🎁</div>
                </div>
                <div class="card-title">DoorDash</div>
                <div class="card-description">Food delivery service</div>
                <div class="card-bonus">⚡ 5% Bonus</div>
                <div class="card-range">25 - 150 tokens</div>
            </div>

            <!-- Home Depot -->
            <div class="gift-card">
                <div class="card-icon-wrapper">
                    <div class="card-icon">🎁</div>
                </div>
                <div class="card-title">Home Depot</div>
                <div class="card-description">Home improvement</div>
                <div class="card-bonus">⚡ 7% Bonus</div>
                <div class="card-range">50 - 500 tokens</div>
            </div>

            <!-- Southwest Airlines -->
            <div class="gift-card">
                <div class="card-icon-wrapper">
                    <div class="card-icon">🎁</div>
                </div>
                <div class="card-title">Southwest Airlines</div>
                <div class="card-description">Flight credits</div>
                <div class="card-bonus">⚡ 3% Bonus</div>
                <div class="card-range">100 - 1000 tokens</div>
            </div>

            <!-- Spotify -->
            <div class="gift-card">
                <span class="popular-badge">✨ Popular</span>
                <div class="card-icon-wrapper">
                    <div class="card-icon">🎁</div>
                </div>
                <div class="card-title">Spotify</div>
                <div class="card-description">Music streaming</div>
                <div class="card-bonus">⚡ 5% Bonus</div>
                <div class="card-range">10 - 60 tokens</div>
            </div>

            <!-- Apple -->
            <div class="gift-card">
                <span class="popular-badge">✨ Popular</span>
                <div class="card-icon-wrapper">
                    <div class="card-icon">🎁</div>
                </div>
                <div class="card-title">Apple</div>
                <div class="card-description">Apps, music & more</div>
                <div class="card-bonus">⚡ 4% Bonus</div>
                <div class="card-range">25 - 500 tokens</div>
            </div>
        </div>

        <!-- How It Works Section -->
        <div class="how-it-works">
            <h2 class="how-title">How It Works</h2>
            <div class="steps-grid">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <div class="step-title">Choose A Gift Card</div>
                    <div class="step-description">Browse our selection of gift cards from popular brands</div>
                </div>
                <div class="step-item">
                    <div class="step-number">2</div>
                    <div class="step-title">Use Your Tokens</div>
                    <div class="step-description">Purchase with tokens from your tournament winnings</div>
                </div>
                <div class="step-item">
                    <div class="step-number">3</div>
                    <div class="step-title">Earn Bonus Tokens</div>
                    <div class="step-description">Get tokens back on every gift card purchase</div>
                </div>
            </div>
        </div>
    </div>
@endsection
