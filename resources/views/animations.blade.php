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
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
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
            height: 400px;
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
            margin-bottom: 30px;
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

        .filters-bar {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 30px;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            font-weight: 600;
        }

        .filter-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            outline: none;
        }

        .filter-select option {
            background: #2d1b4e;
            color: #fff;
        }

        .filter-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            cursor: pointer;
        }

        .filter-checkbox input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .animations-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 50px;
        }

        .animation-card {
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

        .animation-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        .animation-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(138, 43, 226, 0.3);
            border-color: rgba(212, 165, 116, 0.3);
        }

        .featured-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            color: #2d1b4e;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .animation-icon-wrapper {
            width: 80px;
            height: 80px;
            margin: 0 auto 15px;
            background: rgba(212, 165, 116, 0.15);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .animation-icon {
            font-size: 40px;
        }

        .play-button {
            position: absolute;
            bottom: -5px;
            right: -5px;
            width: 32px;
            height: 32px;
            background: rgba(212, 165, 116, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .play-button:hover {
            background: #d4a574;
            transform: scale(1.1);
        }

        .play-button::before {
            content: '▶';
            color: #2d1b4e;
            font-size: 12px;
            margin-left: 2px;
        }

        .animation-title {
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 8px;
            text-align: center;
        }

        .animation-description {
            color: rgba(255, 255, 255, 0.5);
            font-size: 12px;
            text-align: center;
            margin-bottom: 15px;
            min-height: 36px;
        }

        .animation-category {
            display: inline-block;
            background: rgba(138, 43, 226, 0.2);
            color: #a78bfa;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .animation-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }

        .animation-price {
            color: #d4a574;
            font-size: 18px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .buy-button {
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            color: #2d1b4e;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .buy-button:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(212, 165, 116, 0.4);
        }

        .owned-badge {
            background: rgba(74, 222, 128, 0.2);
            color: #4ade80;
            border: 1px solid rgba(74, 222, 128, 0.3);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .section-title {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-icon {
            color: #d4a574;
            font-size: 20px;
        }

        .section-count {
            background: rgba(212, 165, 116, 0.2);
            color: #d4a574;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
        }

        .section-divider {
            margin: 50px 0 30px;
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: rgba(42, 28, 68, 0.95);
            backdrop-filter: blur(40px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            max-width: 600px;
            width: 100%;
            padding: 30px;
            position: relative;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .modal-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
        }

        .modal-header-icon {
            color: #d4a574;
            font-size: 24px;
        }

        .modal-title {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .preview-area {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 60px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 250px;
            position: relative;
        }

        .preview-icon-large {
            width: 120px;
            height: 120px;
            background: rgba(212, 165, 116, 0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .preview-status {
            position: absolute;
            bottom: 15px;
            left: 15px;
            background: rgba(74, 222, 128, 0.2);
            border: 1px solid rgba(74, 222, 128, 0.3);
            color: #4ade80;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #4ade80;
            border-radius: 50%;
            animation: pulse-dot 2s ease-in-out infinite;
        }

        @keyframes pulse-dot {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .modal-animation-name {
            color: #fff;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .modal-animation-category {
            display: inline-block;
            background: rgba(212, 165, 116, 0.2);
            color: #d4a574;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .modal-animation-description {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .how-it-works-section {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .how-it-works-title {
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .how-it-works-text {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            line-height: 1.6;
        }

        .modal-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-price {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #d4a574;
            font-size: 24px;
            font-weight: 700;
        }

        .modal-buy-button {
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            color: #2d1b4e;
            border: none;
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-buy-button:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(212, 165, 116, 0.4);
        }

        .section-content {
            display: none;
        }

        .section-content.active {
            display: block;
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Animations Store</h1>
            <p class="page-subtitle">Personalize your gameplay with exclusive animations</p>
        </div>

        <!-- Filters Bar -->
        <div class="filters-bar">
            <div class="filter-group">
                <span class="filter-label">🔍 SORT BY:</span>
                <select class="filter-select" id="sortFilter">
                    <option value="all">All Animations</option>
                    <option value="popular">Most Popular</option>
                    <option value="newest">Newest</option>
                    <option value="price-low">Price: Low to High</option>
                    <option value="price-high">Price: High to Low</option>
                </select>
            </div>
            <div class="filter-group">
                <span class="filter-label">📁 Category:</span>
                <select class="filter-select" id="categoryFilter">
                    <option value="all">All Categories</option>
                    <option value="purchase">Available For Purchase</option>
                    <option value="life">Available For Life</option>
                    <option value="system">System Animations</option>
                    <option value="table">Table & Deck</option>
                    <option value="card">Card Backs</option>
                    <option value="emote">Emotes & Moods</option>
                    <option value="cosmetic">Cosmetic & Decorative</option>
                </select>
            </div>
            <div class="filter-group">
                <span class="filter-label">🎯 Type:</span>
                <select class="filter-select" id="typeFilter">
                    <option value="all">All Types</option>
                    <option value="animated">Animated</option>
                    <option value="static">Static</option>
                </select>
            </div>
            <label class="filter-checkbox">
                <input type="checkbox" id="ownedFilter">
                <span>⭐ Show Owned Only</span>
            </label>
        </div>

        <!-- Available For Purchase Section -->
        <div class="section-content active" id="section-purchase">
            <h2 class="section-title">
                <span class="section-icon">🛒</span>
                AVAILABLE FOR PURCHASE
                <span class="section-count">38 Unique Animations</span>
            </h2>
            <div class="animations-grid">
                <!-- Row 1 -->
                <div class="animation-card" data-category="purchase" data-price="1250">
                    <span class="featured-badge">Featured</span>
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎴</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Card Effect</span>
                    <h3 class="animation-title">Card-Hand Regular</h3>
                    <p class="animation-description">Classic card hand animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,250 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1500">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🌙</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Theme</span>
                    <h3 class="animation-title">Card-Hand (Black)</h3>
                    <p class="animation-description">Dark themed card hand</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,500 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="2000">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎲</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Special</span>
                    <h3 class="animation-title">Card-Hand (Standard)</h3>
                    <p class="animation-description">Premium standard animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 2,000 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1800">
                    <span class="featured-badge">Featured</span>
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🏆</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Victory</span>
                    <h3 class="animation-title">Card-Hand Win Victory</h3>
                    <p class="animation-description">Victory celebration effect</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,800 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <!-- Row 2 -->
                <div class="animation-card" data-category="purchase" data-price="2500">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎨</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Design</span>
                    <h3 class="animation-title">Hand Slap (Color Splash)</h3>
                    <p class="animation-description">Colorful slap animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 2,500 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="900">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">👏</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Action</span>
                    <h3 class="animation-title">Slap Card Panel</h3>
                    <p class="animation-description">Quick slap effect</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 900 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="3000">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🌊</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Premium</span>
                    <h3 class="animation-title">Hand Slap A Wave</h3>
                    <p class="animation-description">Wave motion slap</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 3,000 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1100">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">💨</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Effect</span>
                    <h3 class="animation-title">Slap Move (Left-Right)</h3>
                    <p class="animation-description">Directional slap move</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,100 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <!-- Row 3 -->
                <div class="animation-card" data-category="purchase" data-price="1600">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">⚡</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Strike</span>
                    <h3 class="animation-title">Lightning Strike All Four</h3>
                    <p class="animation-description">Multi-directional lightning</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,600 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1450">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🔴</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Play</span>
                    <h3 class="animation-title">Red Circle And Play</h3>
                    <p class="animation-description">Red circle play effect</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,450 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="2200">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">💥</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Impact</span>
                    <h3 class="animation-title">Wham Bam (Cert)</h3>
                    <p class="animation-description">Explosive impact animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 2,200 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1350">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎯</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Precision</span>
                    <h3 class="animation-title">The Slap On Deal</h3>
                    <p class="animation-description">Precise deal animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,350 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <!-- Row 4 -->
                <div class="animation-card" data-category="purchase" data-price="750">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">👋</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Emote</span>
                    <h3 class="animation-title">Hand Wave Action</h3>
                    <p class="animation-description">Friendly wave gesture</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 750 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1700">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🃏</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Card Flip</span>
                    <h3 class="animation-title">Ace Upside Idle Animation</h3>
                    <p class="animation-description">Idle ace flip animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,700 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1900">
                    <span class="featured-badge">Featured</span>
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎪</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Special</span>
                    <h3 class="animation-title">Ace Upside Live Animation</h3>
                    <p class="animation-description">Live ace animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,900 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1550">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🌟</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Background</span>
                    <h3 class="animation-title">Full Upside Idle Animation</h3>
                    <p class="animation-description">Complete idle effect</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,550 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <!-- Row 5 -->
                <div class="animation-card" data-category="purchase" data-price="2100">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎬</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Motion</span>
                    <h3 class="animation-title">Full Upside Live Animation</h3>
                    <p class="animation-description">Dynamic full animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 2,100 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="950">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎆</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Celebrate</span>
                    <h3 class="animation-title">Win Star Race Animation</h3>
                    <p class="animation-description">Victory star celebration</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 950 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1400">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">💫</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Win</span>
                    <h3 class="animation-title">Star Rise Win Notification</h3>
                    <p class="animation-description">Rising star win effect</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,400 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="450">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🔔</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Alert</span>
                    <h3 class="animation-title">Simple Notification</h3>
                    <p class="animation-description">Basic alert animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 450 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <!-- Row 6 -->
                <div class="animation-card" data-category="purchase" data-price="850">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎊</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Confetti</span>
                    <h3 class="animation-title">Rise Eye Idle</h3>
                    <p class="animation-description">Floating eye animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 850 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1250">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">👁️</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Watch</span>
                    <h3 class="animation-title">Rise Eye Animation</h3>
                    <p class="animation-description">Active eye tracking</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,250 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="2800">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">💰</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Premium</span>
                    <h3 class="animation-title">Win Eye Idle (Round)</h3>
                    <p class="animation-description">Circular eye victory</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 2,800 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="3200">
                    <span class="featured-badge">Featured</span>
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🌀</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Epic</span>
                    <h3 class="animation-title">Win Eye Animation (Round)</h3>
                    <p class="animation-description">Epic eye swirl effect</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 3,200 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <!-- Row 7 -->
                <div class="animation-card" data-category="purchase" data-price="1050">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎭</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Mood</span>
                    <h3 class="animation-title">Win Eye Idle (Irregular)</h3>
                    <p class="animation-description">Unique eye pattern</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,050 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1650">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">✨</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Sparkle</span>
                    <h3 class="animation-title">Win Eye Animation</h3>
                    <p class="animation-description">Sparkling eye effect</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,650 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="2400">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎨</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Art</span>
                    <h3 class="animation-title">Slow Focus (Irregular)</h3>
                    <p class="animation-description">Artistic focus shift</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 2,400 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="950">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎯</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Focus</span>
                    <h3 class="animation-title">Table Full Precision</h3>
                    <p class="animation-description">Full table focus</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 950 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <!-- Row 8 -->
                <div class="animation-card" data-category="purchase" data-price="650">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🧊</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Basic</span>
                    <h3 class="animation-title">Board-Card Regular</h3>
                    <p class="animation-description">Standard board layout</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 650 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1850">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🌈</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Colorful</span>
                    <h3 class="animation-title">Card-Style Multi-Splash</h3>
                    <p class="animation-description">Rainbow card effect</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,850 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1200">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎴</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Traditional</span>
                    <h3 class="animation-title">Balanced-Board Layout</h3>
                    <p class="animation-description">Balanced card spread</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,200 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="2600">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎪</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Extravagant</span>
                    <h3 class="animation-title">Presidential Splash Strategy</h3>
                    <p class="animation-description">Presidential style play</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 2,600 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <!-- Row 9 -->
                <div class="animation-card" data-category="purchase" data-price="1300">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎲</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Deck</span>
                    <h3 class="animation-title">Deck Back Art (Stripes)</h3>
                    <p class="animation-description">Striped deck design</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,300 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1500">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🌀</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Pattern</span>
                    <h3 class="animation-title">Deck Back Pattern (Round)</h3>
                    <p class="animation-description">Circular deck pattern</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,500 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="1750">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">💎</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Luxury</span>
                    <h3 class="animation-title">Luxury Diamond Back</h3>
                    <p class="animation-description">Diamond pattern deck</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,750 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="purchase" data-price="900">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🔷</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Simple</span>
                    <h3 class="animation-title">Back-Style (Blue)</h3>
                    <p class="animation-description">Classic blue back</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 900 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <!-- Row 10 -->
                <div class="animation-card" data-category="purchase" data-price="800">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🔴</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Classic</span>
                    <h3 class="animation-title">Dynamic-Color (Ocean)</h3>
                    <p class="animation-description">Ocean wave effect</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 800 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available For Life Section -->
        <div class="section-content" id="section-life">
            <div class="section-divider">
                <h2 class="section-title">
                    <span class="section-icon">🌟</span>
                    AVAILABLE FOR LIFE
                    <span class="section-count">8 Lifetime Animations</span>
                </h2>
            </div>
            <div class="animations-grid">
                <div class="animation-card" data-category="life" data-owned="true">
                    <span class="featured-badge">Owned</span>
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎯</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Premium</span>
                    <h3 class="animation-title">Card-Hand Win Victory</h3>
                    <p class="animation-description">Lifetime victory effect</p>
                    <div class="animation-footer">
                        <span class="owned-badge">✓ Owned</span>
                    </div>
                </div>

                <div class="animation-card" data-category="life" data-owned="true">
                    <span class="featured-badge">Owned</span>
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🌊</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Lifetime</span>
                    <h3 class="animation-title">Hand Slap A Wave</h3>
                    <p class="animation-description">Forever wave slap</p>
                    <div class="animation-footer">
                        <span class="owned-badge">✓ Owned</span>
                    </div>
                </div>

                <div class="animation-card" data-category="life" data-owned="true">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎨</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Artistic</span>
                    <h3 class="animation-title">One Minute Lace (On Hand)</h3>
                    <p class="animation-description">Elegant lace pattern</p>
                    <div class="animation-footer">
                        <span class="owned-badge">✓ Owned</span>
                    </div>
                </div>

                <div class="animation-card" data-category="life" data-owned="true">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">💎</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Exclusive</span>
                    <h3 class="animation-title">Red Minute Lace</h3>
                    <p class="animation-description">Ruby lace design</p>
                    <div class="animation-footer">
                        <span class="owned-badge">✓ Owned</span>
                    </div>
                </div>

                <div class="animation-card" data-category="life" data-owned="true">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🌟</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Eternal</span>
                    <h3 class="animation-title">Astro-Elf Lace</h3>
                    <p class="animation-description">Celestial lace effect</p>
                    <div class="animation-footer">
                        <span class="owned-badge">✓ Owned</span>
                    </div>
                </div>

                <div class="animation-card" data-category="life" data-owned="true">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🏆</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Champion</span>
                    <h3 class="animation-title">Can Man (Rookie) Plus</h3>
                    <p class="animation-description">Champion rookie style</p>
                    <div class="animation-footer">
                        <span class="owned-badge">✓ Owned</span>
                    </div>
                </div>

                <div class="animation-card" data-category="life" data-owned="true">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">⭐</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Master</span>
                    <h3 class="animation-title">Mastery Glow Circle</h3>
                    <p class="animation-description">Master level aura</p>
                    <div class="animation-footer">
                        <span class="owned-badge">✓ Owned</span>
                    </div>
                </div>

                <div class="animation-card" data-category="life" data-owned="true">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">✨</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Legacy</span>
                    <h3 class="animation-title">Shine Burst Plus Value</h3>
                    <p class="animation-description">Enhanced burst effect</p>
                    <div class="animation-footer">
                        <span class="owned-badge">✓ Owned</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Animations Section -->
        <div class="section-content" id="section-system">
            <div class="section-divider">
                <h2 class="section-title">
                    <span class="section-icon">⚙️</span>
                    SYSTEM ANIMATIONS
                    <span class="section-count">99 Tech Animations</span>
                </h2>
            </div>
            <div class="animations-grid">
                <!-- Row 1 -->
                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🔄</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Loading</span>
                    <h3 class="animation-title">Rotate Spin</h3>
                    <p class="animation-description">Circular loading spinner</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">⏳</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Wait</span>
                    <h3 class="animation-title">Timer Animation</h3>
                    <p class="animation-description">Countdown timer effect</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">📊</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Progress</span>
                    <h3 class="animation-title">Progress Bar Load</h3>
                    <p class="animation-description">Loading progress bar</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">💫</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Transition</span>
                    <h3 class="animation-title">Fade In-Out Smooth</h3>
                    <p class="animation-description">Smooth fade transition</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <!-- Row 2 -->
                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🔔</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Alert</span>
                    <h3 class="animation-title">Notification Pop</h3>
                    <p class="animation-description">Pop-up notification</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">✅</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Success</span>
                    <h3 class="animation-title">Success Checkmark</h3>
                    <p class="animation-description">Success confirmation</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">❌</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Error</span>
                    <h3 class="animation-title">Error Cross</h3>
                    <p class="animation-description">Error indicator</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">⚠️</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Warning</span>
                    <h3 class="animation-title">Warning Alert</h3>
                    <p class="animation-description">Warning message</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <!-- Row 3 -->
                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">📥</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Download</span>
                    <h3 class="animation-title">Download Arrow</h3>
                    <p class="animation-description">Download indicator</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">📤</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Upload</span>
                    <h3 class="animation-title">Upload Arrow</h3>
                    <p class="animation-description">Upload progress</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🔍</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Search</span>
                    <h3 class="animation-title">Search Pulse</h3>
                    <p class="animation-description">Searching animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🔐</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Security</span>
                    <h3 class="animation-title">Lock Animation</h3>
                    <p class="animation-description">Security lock effect</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <!-- Row 4 -->
                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🔓</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Unlock</span>
                    <h3 class="animation-title">Unlock Effect</h3>
                    <p class="animation-description">Unlock animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎮</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Control</span>
                    <h3 class="animation-title">Button Press</h3>
                    <p class="animation-description">Button click feedback</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🌐</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Network</span>
                    <h3 class="animation-title">Connection Status</h3>
                    <p class="animation-description">Network connection</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>

                <div class="animation-card" data-category="system">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">📶</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Signal</span>
                    <h3 class="animation-title">Signal Strength</h3>
                    <p class="animation-description">Signal indicator</p>
                    <div class="animation-footer">
                        <div class="animation-price">System</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table & Deck Section -->
        <div class="section-content" id="section-table">
            <div class="section-divider">
                <h2 class="section-title">
                    <span class="section-icon">🎲</span>
                    TABLE & DECK
                    <span class="section-count">5 Variations</span>
                </h2>
            </div>
            <div class="animations-grid">
                <div class="animation-card" data-category="table" data-price="1500">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🃏</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Table</span>
                    <h3 class="animation-title">Classic Green Felt</h3>
                    <p class="animation-description">Traditional casino table</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,500 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="table" data-price="2000">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎨</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Deck</span>
                    <h3 class="animation-title">Luxury Red Table</h3>
                    <p class="animation-description">Premium red surface</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 2,000 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="table" data-price="2500">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">💎</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Premium</span>
                    <h3 class="animation-title">Diamond Pattern Table</h3>
                    <p class="animation-description">Luxury diamond design</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 2,500 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="table" data-price="1800">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🌟</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Special</span>
                    <h3 class="animation-title">Royal Blue Deck</h3>
                    <p class="animation-description">Regal blue theme</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,800 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="table" data-price="3000">
                    <span class="featured-badge">Featured</span>
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">👑</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Elite</span>
                    <h3 class="animation-title">Presidential Gold</h3>
                    <p class="animation-description">Ultimate luxury table</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 3,000 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Backs Section -->
        <div class="section-content" id="section-card">
            <div class="section-divider">
                <h2 class="section-title">
                    <span class="section-icon">🎴</span>
                    CARD BACKS
                    <span class="section-count">5 Designs</span>
                </h2>
            </div>
            <div class="animations-grid">
                <div class="animation-card" data-category="card" data-price="800">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🔷</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Classic</span>
                    <h3 class="animation-title">Traditional Blue Back</h3>
                    <p class="animation-description">Classic blue pattern</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 800 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="card" data-price="900">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🔴</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Standard</span>
                    <h3 class="animation-title">Classic Red Back</h3>
                    <p class="animation-description">Traditional red design</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 900 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="card" data-price="1200">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">⭐</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Decorative</span>
                    <h3 class="animation-title">Star Pattern Back</h3>
                    <p class="animation-description">Celestial star design</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,200 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="card" data-price="1500">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">👑</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Royal</span>
                    <h3 class="animation-title">Royal Crown Back</h3>
                    <p class="animation-description">Majestic crown pattern</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,500 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="card" data-price="2000">
                    <span class="featured-badge">Featured</span>
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">💎</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Premium</span>
                    <h3 class="animation-title">Diamond Elite Back</h3>
                    <p class="animation-description">Exclusive diamond design</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 2,000 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Emotes & Moods Section -->
        <div class="section-content" id="section-emote">
            <div class="section-divider">
                <h2 class="section-title">
                    <span class="section-icon">😊</span>
                    EMOTES & MOODS
                    <span class="section-count">5 Reactions</span>
                </h2>
            </div>
            <div class="animations-grid">
                <div class="animation-card" data-category="emote" data-price="500">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">😊</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Happy</span>
                    <h3 class="animation-title">Happy Smile</h3>
                    <p class="animation-description">Cheerful expression</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 500 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="emote" data-price="550">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">😎</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Cool</span>
                    <h3 class="animation-title">Cool Shades</h3>
                    <p class="animation-description">Confident attitude</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 550 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="emote" data-price="600">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🤔</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Thinking</span>
                    <h3 class="animation-title">Thinking Hard</h3>
                    <p class="animation-description">Contemplative mood</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 600 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="emote" data-price="700">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">😂</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Laugh</span>
                    <h3 class="animation-title">Laughing Out Loud</h3>
                    <p class="animation-description">Hilarious reaction</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 700 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="emote" data-price="800">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">😱</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Shocked</span>
                    <h3 class="animation-title">Mind Blown</h3>
                    <p class="animation-description">Surprised reaction</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 800 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cosmetic & Decorative Section -->
        <div class="section-content" id="section-cosmetic">
            <div class="section-divider">
                <h2 class="section-title">
                    <span class="section-icon">✨</span>
                    COSMETIC & DECORATIVE
                    <span class="section-count">5 Effects</span>
                </h2>
            </div>
            <div class="animations-grid">
                <div class="animation-card" data-category="cosmetic" data-price="1000">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🌟</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Glow</span>
                    <h3 class="animation-title">Golden Aura</h3>
                    <p class="animation-description">Radiant golden glow</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,000 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="cosmetic" data-price="1100">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">💫</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Sparkle</span>
                    <h3 class="animation-title">Star Sparkles</h3>
                    <p class="animation-description">Twinkling star effect</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,100 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="cosmetic" data-price="1300">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🎆</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Fireworks</span>
                    <h3 class="animation-title">Celebration Burst</h3>
                    <p class="animation-description">Festive fireworks</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,300 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="cosmetic" data-price="1500">
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">🌈</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Rainbow</span>
                    <h3 class="animation-title">Rainbow Trail</h3>
                    <p class="animation-description">Colorful rainbow path</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 1,500 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>

                <div class="animation-card" data-category="cosmetic" data-price="2000">
                    <span class="featured-badge">Featured</span>
                    <div class="animation-icon-wrapper">
                        <div class="animation-icon">👑</div>
                        <div class="play-button"></div>
                    </div>
                    <span class="animation-category">Royal</span>
                    <h3 class="animation-title">Crown Majesty</h3>
                    <p class="animation-description">Regal crown animation</p>
                    <div class="animation-footer">
                        <div class="animation-price">✨ 2,000 tokens</div>
                        <button class="buy-button">🛒 Buy</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Animation Preview Modal -->
    <div class="modal-overlay" id="previewModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()">✕</button>

            <div class="modal-header">
                <span class="modal-header-icon">▶</span>
                <h2 class="modal-title">Animation Preview</h2>
            </div>

            <div class="preview-area">
                <div class="preview-icon-large" id="modalIcon">🔥</div>
                <div class="preview-status">
                    <span class="status-dot"></span>
                    Preview Playing
                </div>
            </div>

            <h3 class="modal-animation-name" id="modalName">Animation Name</h3>
            <span class="modal-animation-category" id="modalCategory">Category</span>

            <p class="modal-animation-description" id="modalDescription">Animation description here</p>

            <div class="how-it-works-section">
                <h4 class="how-it-works-title">How It Works</h4>
                <p class="how-it-works-text" id="modalHowItWorks">This animation enhances your gameplay experience with
                    unique visual effects.</p>
            </div>

            <div class="modal-footer">
                <div class="modal-price" id="modalPrice">✨ <span id="modalPriceValue">1,000</span> tokens</div>
                <button class="modal-buy-button" id="modalBuyButton">🛒 Buy Now</button>
            </div>
        </div>
    </div>

    <script>
        // Modal functions
        function openModal(icon, name, category, description, price, howItWorks) {
            document.getElementById('modalIcon').textContent = icon;
            document.getElementById('modalName').textContent = name;
            document.getElementById('modalCategory').textContent = category;
            document.getElementById('modalDescription').textContent = description;
            document.getElementById('modalHowItWorks').textContent = howItWorks;

            const priceElement = document.getElementById('modalPrice');
            const buyButton = document.getElementById('modalBuyButton');

            if (price === 'Owned' || price === 'System') {
                priceElement.innerHTML = price === 'Owned' ? '<span style="color: #4ade80;">✓ Already Owned</span>' :
                    '<span style="color: #a78bfa;">System Animation</span>';
                buyButton.style.display = 'none';
            } else {
                priceElement.innerHTML = `✨ <span id="modalPriceValue">${price}</span> tokens`;
                buyButton.style.display = 'flex';
            }

            const modal = document.getElementById('previewModal');
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('previewModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        document.getElementById('previewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Enhanced play button click handler
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('play-button')) {
                e.stopPropagation();
                const card = e.target.closest('.animation-card');
                const icon = card.querySelector('.animation-icon').textContent;
                const title = card.querySelector('.animation-title').textContent;
                const category = card.querySelector('.animation-category').textContent;
                const description = card.querySelector('.animation-description').textContent;

                let price = 'System';
                const priceElement = card.querySelector('.animation-price');
                if (priceElement) {
                    const priceText = priceElement.textContent.trim();
                    price = priceText.replace('✨', '').replace('tokens', '').trim();
                }
                if (card.querySelector('.owned-badge')) {
                    price = 'Owned';
                }

                const howItWorks =
                    `This ${title} animation enhances your gameplay with ${description.toLowerCase()}. Activate it to add a unique visual flair to your gaming experience.`;

                openModal(icon, title, category, description, price, howItWorks);
            }
        });

        // Category filter functionality
        const categoryFilter = document.getElementById('categoryFilter');
        categoryFilter.addEventListener('change', function() {
            const selectedCategory = this.value;

            // Hide all sections
            document.querySelectorAll('.section-content').forEach(section => {
                section.classList.remove('active');
            });

            // Show selected section or all sections
            if (selectedCategory === 'all') {
                document.querySelectorAll('.section-content').forEach(section => {
                    section.classList.add('active');
                });
            } else {
                const sectionId = 'section-' + selectedCategory;
                const targetSection = document.getElementById(sectionId);
                if (targetSection) {
                    targetSection.classList.add('active');
                }
            }
        });

        // Sort functionality
        const sortFilter = document.getElementById('sortFilter');
        sortFilter.addEventListener('change', function() {
            const sortValue = this.value;
            const grids = document.querySelectorAll('.animations-grid');

            grids.forEach(grid => {
                const cards = Array.from(grid.querySelectorAll('.animation-card'));

                cards.sort((a, b) => {
                    const priceA = parseInt(a.dataset.price) || 0;
                    const priceB = parseInt(b.dataset.price) || 0;

                    switch (sortValue) {
                        case 'price-low':
                            return priceA - priceB;
                        case 'price-high':
                            return priceB - priceA;
                        case 'newest':
                            return 0;
                        case 'popular':
                            return priceB - priceA;
                        default:
                            return 0;
                    }
                });

                cards.forEach(card => grid.appendChild(card));
            });
        });

        // Show owned filter
        const ownedFilter = document.getElementById('ownedFilter');
        ownedFilter.addEventListener('change', function() {
            const cards = document.querySelectorAll('.animation-card');

            cards.forEach(card => {
                if (this.checked) {
                    if (card.dataset.owned === 'true') {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                } else {
                    card.style.display = '';
                }
            });
        });

        // Initialize - show all sections by default
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.section-content').forEach(section => {
                section.classList.add('active');
            });
        });
    </script>
@endsection
