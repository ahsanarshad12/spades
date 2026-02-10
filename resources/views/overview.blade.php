@extends('layout')

@section('title', 'Overview - BJ Spades')

@push('styles')
    <style>
        .start {
            margin-top: 50px;
        }

        /* Welcome Section */
        .welcome-section {
            margin-bottom: 40px;
            /* margin-top: 40px; */
        }

        .welcome-title {
            font-family: 'Cinzel', serif;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .welcome-title .highlight {
            color: var(--golden-yellow);
            text-transform: uppercase;
        }

        .welcome-subtitle {
            color: var(--text-gray);
            font-size: 15px;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .action-card {
            background: rgba(45, 27, 78, 0.4);
            border: 1px solid rgba(108, 74, 182, 0.3);
            border-radius: 16px;
            padding: 24px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(244, 196, 48, 0.05), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .action-card:hover {
            border-color: var(--golden-yellow);
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(244, 196, 48, 0.2);
        }

        .action-card:hover::before {
            opacity: 1;
        }

        .action-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--golden-yellow), var(--dark-gold));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .action-title {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .action-subtitle {
            font-size: 13px;
            color: var(--text-gray);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: rgba(45, 27, 78, 0.4);
            border: 1px solid rgba(108, 74, 182, 0.3);
            border-radius: 16px;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(244, 196, 48, 0.1), transparent);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            background: rgba(244, 196, 48, 0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--golden-yellow);
        }

        .stat-change {
            font-size: 13px;
            color: var(--success-green);
            font-weight: 600;
        }

        .stat-change.negative {
            color: var(--danger-red);
        }

        .stat-label {
            font-size: 13px;
            color: var(--text-gray);
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-white);
        }

        .stat-value.gold {
            color: var(--golden-yellow);
        }

        /* Main Grid */
        .main-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 24px;
            margin-bottom: 32px;
        }

        /* Balance Card */
        .balance-card {
            background: linear-gradient(135deg, rgba(45, 27, 78, 0.6), rgba(74, 47, 111, 0.4));
            border: 1px solid rgba(108, 74, 182, 0.3);
            border-radius: 20px;
            padding: 32px;
            position: relative;
            overflow: hidden;
        }

        .balance-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(244, 196, 48, 0.15), transparent);
            border-radius: 50%;
        }

        .balance-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .balance-label {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            color: var(--text-gray);
        }

        .balance-icon {
            width: 40px;
            height: 40px;
            background: rgba(244, 196, 48, 0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--golden-yellow);
        }

        .eye-icon {
            cursor: pointer;
            color: var(--text-gray);
            transition: color 0.3s ease;
        }

        .eye-icon:hover {
            color: var(--text-white);
        }

        .balance-amount {
            font-size: 48px;
            font-weight: 700;
            color: var(--golden-yellow);
            margin-bottom: 8px;
        }

        .balance-change {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--success-green);
            margin-bottom: 32px;
        }

        .balance-actions {
            display: flex;
            gap: 16px;
        }

        .btn {
            flex: 1;
            padding: 14px 24px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--golden-yellow), var(--dark-gold));
            color: var(--deep-purple);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(244, 196, 48, 0.4);
        }

        .btn-secondary {
            background: rgba(45, 27, 78, 0.6);
            color: var(--text-white);
            border: 1px solid rgba(108, 74, 182, 0.4);
        }

        .btn-secondary:hover {
            background: rgba(45, 27, 78, 0.8);
            border-color: var(--bright-purple);
        }

        /* Game Statistics */
        .game-stats-card {
            background: rgba(45, 27, 78, 0.4);
            border: 1px solid rgba(108, 74, 182, 0.3);
            border-radius: 20px;
            padding: 28px;
        }

        .card-title {
            font-family: 'Cinzel', serif;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 24px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .win-rate-circle {
            width: 160px;
            height: 160px;
            margin: 0 auto 24px;
            position: relative;
        }

        .circle-bg {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: conic-gradient(var(--golden-yellow) 68%, rgba(45, 27, 78, 0.5) 0);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .circle-inner {
            width: 120px;
            height: 120px;
            background: var(--rich-purple);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .circle-label {
            font-size: 12px;
            color: var(--text-gray);
            margin-bottom: 4px;
        }

        .circle-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-white);
        }

        .performance-badge {
            text-align: center;
            margin-bottom: 20px;
        }

        .badge-text {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-white);
            margin-bottom: 4px;
        }

        .badge-subtext {
            font-size: 12px;
            color: var(--success-green);
        }

        .mini-stats {
            display: flex;
            justify-content: space-around;
            gap: 16px;
            margin-bottom: 24px;
        }

        .mini-stat {
            text-align: center;
        }

        .mini-stat-value {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-white);
            margin-bottom: 4px;
        }

        .mini-stat-label {
            font-size: 11px;
            color: var(--text-gray);
        }

        .rank-badge {
            background: linear-gradient(135deg, var(--golden-yellow), var(--dark-gold));
            color: var(--deep-purple);
            padding: 8px 16px;
            border-radius: 8px;
            text-align: center;
            font-weight: 700;
            font-size: 13px;
        }

        /* Last Games */
        .last-games {
            margin-top: 20px;
        }

        .games-title {
            font-size: 13px;
            color: var(--text-gray);
            margin-bottom: 12px;
        }

        .games-grid {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 6px;
        }

        .game-result {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
        }

        .game-result.win {
            background: rgba(16, 185, 129, 0.2);
            color: var(--success-green);
        }

        .game-result.loss {
            background: rgba(239, 68, 68, 0.2);
            color: var(--danger-red);
        }

        /* Tournaments Section */
        .tournaments-section {
            background: rgba(45, 27, 78, 0.4);
            border: 1px solid rgba(108, 74, 182, 0.3);
            border-radius: 20px;
            padding: 32px;
            margin-bottom: 32px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Cinzel', serif;
            font-size: 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .title-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--golden-yellow), var(--dark-gold));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--deep-purple);
        }

        .view-all-link {
            color: var(--golden-yellow);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .view-all-link:hover {
            gap: 10px;
        }

        /* Tournament Cards */
        .tournaments-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .tournament-card {
            background: rgba(26, 11, 46, 0.5);
            border: 1px solid rgba(108, 74, 182, 0.2);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .tournament-card:hover {
            border-color: var(--golden-yellow);
            transform: translateX(4px);
        }

        .tournament-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .tournament-info h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .tournament-meta {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 13px;
            color: var(--text-gray);
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .tournament-status {
            padding: 6px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-registering {
            background: rgba(244, 196, 48, 0.15);
            color: var(--golden-yellow);
        }

        .status-starting {
            background: rgba(108, 74, 182, 0.2);
            color: var(--bright-purple);
        }

        .prize-section {
            margin-bottom: 12px;
        }

        .prize-label {
            font-size: 12px;
            color: var(--text-gray);
            margin-bottom: 4px;
        }

        .prize-amount {
            font-size: 24px;
            font-weight: 700;
            color: var(--golden-yellow);
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: rgba(45, 27, 78, 0.6);
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--golden-yellow), var(--dark-gold));
            border-radius: 3px;
            transition: width 0.3s ease;
        }

        .tournament-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .join-btn {
            padding: 10px 24px;
            background: linear-gradient(135deg, var(--golden-yellow), var(--dark-gold));
            color: var(--deep-purple);
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .join-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(244, 196, 48, 0.4);
        }

        /* Recent Transactions */
        .transactions-section {
            background: rgba(45, 27, 78, 0.4);
            border: 1px solid rgba(108, 74, 182, 0.3);
            border-radius: 20px;
            padding: 32px;
        }

        .transactions-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .transaction-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            background: rgba(26, 11, 46, 0.4);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .transaction-item:hover {
            background: rgba(26, 11, 46, 0.6);
        }

        .transaction-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .icon-green {
            background: rgba(16, 185, 129, 0.15);
            color: var(--success-green);
        }

        .icon-yellow {
            background: rgba(244, 196, 48, 0.15);
            color: var(--golden-yellow);
        }

        .icon-purple {
            background: rgba(108, 74, 182, 0.2);
            color: var(--bright-purple);
        }

        .transaction-details {
            flex: 1;
        }

        .transaction-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .transaction-time {
            font-size: 12px;
            color: var(--text-gray);
        }

        .transaction-amount {
            font-size: 15px;
            font-weight: 700;
        }

        .amount-positive {
            color: var(--success-green);
        }

        .amount-negative {
            color: var(--text-white);
        }

        .transaction-status {
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 600;
        }

        .status-completed {
            background: rgba(16, 185, 129, 0.15);
            color: var(--success-green);
        }

        .status-pending {
            background: rgba(244, 196, 48, 0.15);
            color: var(--golden-yellow);
        }

        @media (max-width: 1200px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <div class="start">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1 class="welcome-title">WELCOME BACK, <span class="highlight">JOHN</span></h1>
            <p class="welcome-subtitle">Here's what's happening with your account today.</p>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <div class="action-card">
                <div class="action-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                        <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                        <path d="M4 22h16"></path>
                        <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                        <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                        <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
                    </svg>
                </div>
                <div class="action-title">Tournaments</div>
                <div class="action-subtitle">Browse & join events</div>
            </div>

            <div class="action-card">
                <div class="action-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <div class="action-title">Play Friends</div>
                <div class="action-subtitle">Challenge a friend</div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </div>
                    <div class="stat-change">+12.5%</div>
                </div>
                <div class="stat-label">Total Winnings</div>
                <div class="stat-value gold">8,450 TOKENS</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="2" y="7" width="20" height="15" rx="2" ry="2"></rect>
                            <polyline points="17 2 12 7 7 2"></polyline>
                        </svg>
                    </div>
                    <div class="stat-change">+23 this week</div>
                </div>
                <div class="stat-label">Games Played</div>
                <div class="stat-value">342</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                            <path d="M4 22h16"></path>
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
                        </svg>
                    </div>
                    <div class="stat-change">+2 this month</div>
                </div>
                <div class="stat-label">Tournaments Won</div>
                <div class="stat-value">18</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                    </div>
                    <div class="stat-change">+5%</div>
                </div>
                <div class="stat-label">Win Rate</div>
                <div class="stat-value">68%</div>
            </div>
        </div>

        <!-- Main Grid -->
        <div class="main-grid">
            <!-- Balance Card -->
            <div class="balance-card">
                <div class="balance-header">
                    <div class="balance-label">
                        <div class="balance-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <path d="M7 15h0M2 9.5h20"></path>
                            </svg>
                        </div>
                        <div>
                            <div style="font-size: 12px;">Available Balance</div>
                            <div style="font-size: 11px; opacity: 0.7;">Main Wallet</div>
                        </div>
                    </div>
                    <div class="eye-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </div>
                </div>

                <div class="balance-amount">12,450 TOKENS</div>
                <div class="balance-change">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                        <polyline points="17 6 23 6 23 12"></polyline>
                    </svg>
                    <span>+1,250 tokens this week</span>
                </div>

                <div class="balance-actions">
                    <button class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <polyline points="19 12 12 19 5 12"></polyline>
                        </svg>
                        Deposit
                    </button>
                    <button class="btn btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <line x1="12" y1="19" x2="12" y2="5"></line>
                            <polyline points="5 12 12 5 19 12"></polyline>
                        </svg>
                        Withdraw
                    </button>
                </div>
            </div>

            <!-- Game Statistics -->
            <div class="game-stats-card">
                <h2 class="card-title">Game Statistics</h2>

                <div class="win-rate-circle">
                    <div class="circle-bg">
                        <div class="circle-inner">
                            <div class="circle-label">Win Rate</div>
                            <div class="circle-value">68%</div>
                        </div>
                    </div>
                </div>

                <div class="performance-badge">
                    <div class="badge-text">Above average</div>
                    <div class="badge-subtext">+5% from last month</div>
                </div>

                <div class="mini-stats">
                    <div class="mini-stat">
                        <div class="mini-stat-value">342</div>
                        <div class="mini-stat-label">Games<br>Played</div>
                    </div>
                    <div class="mini-stat">
                        <div class="mini-stat-value">5</div>
                        <div class="mini-stat-label">Win<br>Streak</div>
                    </div>
                    <div class="mini-stat">
                        <div class="rank-badge">DIAMOND</div>
                        <div class="mini-stat-label" style="margin-top: 4px;">Current<br>Rank</div>
                    </div>
                </div>

                <div class="last-games">
                    <div class="games-title">Last 10 Games</div>
                    <div class="games-grid">
                        <div class="game-result win">W</div>
                        <div class="game-result win">W</div>
                        <div class="game-result loss">L</div>
                        <div class="game-result win">W</div>
                        <div class="game-result win">W</div>
                        <div class="game-result win">W</div>
                        <div class="game-result loss">L</div>
                        <div class="game-result win">W</div>
                        <div class="game-result win">W</div>
                        <div class="game-result win">W</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Tournaments -->
        <div class="tournaments-section">
            <div class="section-header">
                <div class="section-title">
                    <div class="title-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                            <path d="M4 22h16"></path>
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
                        </svg>
                    </div>
                    Upcoming Tournaments
                </div>
                <a href="#" class="view-all-link">
                    Browse All
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            </div>

            <div class="tournaments-list">
                <!-- Tournament 1 -->
                <div class="tournament-card">
                    <div class="tournament-header">
                        <div class="tournament-info">
                            <h3>SATURDAY NIGHT SHOWDOWN</h3>
                            <div class="tournament-meta">
                                <div class="meta-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    48/64
                                </div>
                                <div class="meta-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    Today, 8:00 PM
                                </div>
                            </div>
                        </div>
                        <div class="tournament-status status-registering">Registering</div>
                    </div>

                    <div class="prize-section">
                        <div class="prize-label">Prize Pool</div>
                        <div class="prize-amount">$5,000</div>
                    </div>

                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 75%;"></div>
                    </div>

                    <div class="tournament-footer">
                        <div style="font-size: 12px; color: var(--text-gray);">75% filled</div>
                        <button class="join-btn">Join $25</button>
                    </div>
                </div>

                <!-- Tournament 2 -->
                <div class="tournament-card">
                    <div class="tournament-header">
                        <div class="tournament-info">
                            <h3>HIGH ROLLER CHAMPIONSHIP</h3>
                            <div class="tournament-meta">
                                <div class="meta-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    112/128
                                </div>
                                <div class="meta-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    Tomorrow, 3:00 PM
                                </div>
                            </div>
                        </div>
                        <div class="tournament-status status-registering">Registering</div>
                    </div>

                    <div class="prize-section">
                        <div class="prize-label">Prize Pool</div>
                        <div class="prize-amount">$25,000</div>
                    </div>

                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 87%;"></div>
                    </div>

                    <div class="tournament-footer">
                        <div style="font-size: 12px; color: var(--text-gray);">87% filled</div>
                        <button class="join-btn">Join $100</button>
                    </div>
                </div>

                <!-- Tournament 3 -->
                <div class="tournament-card">
                    <div class="tournament-header">
                        <div class="tournament-info">
                            <h3>BEGINNER'S LUCK</h3>
                            <div class="tournament-meta">
                                <div class="meta-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    28/32
                                </div>
                                <div class="meta-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    Today, 6:30 PM
                                </div>
                            </div>
                        </div>
                        <div class="tournament-status status-starting">Starting Soon</div>
                    </div>

                    <div class="prize-section">
                        <div class="prize-label">Prize Pool</div>
                        <div class="prize-amount">$500</div>
                    </div>

                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 87%;"></div>
                    </div>

                    <div class="tournament-footer">
                        <div style="font-size: 12px; color: var(--text-gray);">87% filled</div>
                        <button class="join-btn">Join $10</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="transactions-section">
            <div class="section-header">
                <div class="section-title">
                    <div class="title-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </div>
                    Recent Transactions
                </div>
                <a href="#" class="view-all-link">
                    View All
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            </div>

            <div class="transactions-list">
                <div class="transaction-item">
                    <div class="transaction-icon icon-green">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                            <path d="M4 22h16"></path>
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
                        </svg>
                    </div>
                    <div class="transaction-details">
                        <div class="transaction-title">Tournament #3421</div>
                        <div class="transaction-time">Today, 2:30 PM</div>
                    </div>
                    <div style="text-align: right;">
                        <div class="transaction-amount amount-positive">+500 tokens</div>
                        <div class="transaction-status status-completed">completed</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon icon-yellow">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="2" y="7" width="20" height="15" rx="2" ry="2"></rect>
                            <polyline points="17 2 12 7 7 2"></polyline>
                        </svg>
                    </div>
                    <div class="transaction-details">
                        <div class="transaction-title">Saturday Night S...</div>
                        <div class="transaction-time">Today, 1:00 PM</div>
                    </div>
                    <div style="text-align: right;">
                        <div class="transaction-amount amount-negative">25 tokens</div>
                        <div class="transaction-status status-completed">completed</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon icon-green">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <polyline points="19 12 12 19 5 12"></polyline>
                        </svg>
                    </div>
                    <div class="transaction-details">
                        <div class="transaction-title">Visa •••• 4242</div>
                        <div class="transaction-time">Yesterday</div>
                    </div>
                    <div style="text-align: right;">
                        <div class="transaction-amount amount-positive">+200 tokens</div>
                        <div class="transaction-status status-completed">completed</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon icon-yellow">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="2" y="7" width="20" height="15" rx="2" ry="2"></rect>
                            <polyline points="17 2 12 7 7 2"></polyline>
                        </svg>
                    </div>
                    <div class="transaction-details">
                        <div class="transaction-title">Quick Match vs...</div>
                        <div class="transaction-time">Yesterday</div>
                    </div>
                    <div style="text-align: right;">
                        <div class="transaction-amount amount-negative">50 tokens</div>
                        <div class="transaction-status status-completed">completed</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon icon-purple">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <line x1="12" y1="19" x2="12" y2="5"></line>
                            <polyline points="5 12 12 5 19 12"></polyline>
                        </svg>
                    </div>
                    <div class="transaction-details">
                        <div class="transaction-title">Bank Transfer</div>
                        <div class="transaction-time">Dec 28</div>
                    </div>
                    <div style="text-align: right;">
                        <div class="transaction-amount amount-negative">300 tokens</div>
                        <div class="transaction-status status-pending">pending</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
