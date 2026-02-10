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
            /* padding: 20px; */
            margin-top: 80px;
        }

        .wallet-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .wallet-title h1 {
            color: #fff;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .wallet-title p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }

        .wallet-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-deposit {
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            color: #2d1b4e;
        }

        .btn-deposit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(212, 165, 116, 0.4);
        }

        .btn-withdraw {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .btn-withdraw:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .balance-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        .glass-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-4px);
            box-shadow: 0 8px 32px rgba(138, 43, 226, 0.2);
        }

        .balance-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .balance-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(212, 165, 116, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .balance-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            margin-bottom: 4px;
        }

        .balance-sublabel {
            color: rgba(255, 255, 255, 0.5);
            font-size: 11px;
        }

        .balance-amount {
            font-size: 32px;
            font-weight: bold;
            color: #d4a574;
        }

        .balance-amount.white {
            color: #fff;
        }

        .balance-amount.green {
            color: #4ade80;
        }

        .eye-icon {
            position: absolute;
            top: 24px;
            right: 24px;
            color: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            font-size: 18px;
        }

        .token-summary {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 30px;
        }

        .summary-title {
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .summary-item {
            text-align: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .summary-value {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .summary-value.green {
            color: #4ade80;
        }

        .summary-value.red {
            color: #f87171;
        }

        .summary-value.yellow {
            color: #fbbf24;
        }

        .summary-value.profit {
            color: #a78bfa;
        }

        .summary-label {
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-title {
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-add {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-add:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .payment-methods {
            margin-bottom: 30px;
        }

        .payment-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .payment-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .payment-card:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(212, 165, 116, 0.5);
        }

        .payment-icon {
            width: 45px;
            height: 45px;
            background: rgba(212, 165, 116, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .payment-info {
            flex: 1;
        }

        .payment-name {
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .payment-number {
            color: rgba(255, 255, 255, 0.5);
            font-size: 12px;
        }

        .payment-badge {
            background: rgba(212, 165, 116, 0.2);
            color: #d4a574;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }

        .redemption-section {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 30px;
        }

        .redemption-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .redemption-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .redemption-title-wrapper {
            flex: 1;
        }

        .redemption-title {
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .redemption-subtitle {
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
        }

        .redemption-value {
            color: #d4a574;
            font-size: 24px;
            font-weight: bold;
        }

        .gift-cards {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 20px;
        }

        .gift-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .gift-card:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(5px);
        }

        .gift-icon {
            width: 45px;
            height: 45px;
            background: rgba(212, 165, 116, 0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .gift-info {
            flex: 1;
        }

        .gift-name {
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .gift-badge {
            background: rgba(74, 222, 128, 0.2);
            color: #4ade80;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 600;
        }

        .gift-details {
            color: rgba(255, 255, 255, 0.5);
            font-size: 12px;
        }

        .gift-value {
            color: #d4a574;
            font-size: 20px;
            font-weight: bold;
        }

        .redeemed-section {
            margin-bottom: 30px;
        }

        .redeemed-title {
            color: rgba(255, 255, 255, 0.5);
            font-size: 14px;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .redeemed-item {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .redeemed-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .redeemed-info {
            flex: 1;
        }

        .redeemed-name {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .redeemed-details {
            color: rgba(255, 255, 255, 0.4);
            font-size: 12px;
        }

        .redeemed-value {
            color: rgba(212, 165, 116, 0.6);
            font-size: 16px;
            font-weight: bold;
        }

        .transaction-section {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 24px;
        }

        .transaction-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .transaction-filters {
            display: flex;
            gap: 10px;
        }

        .filter-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.2);
        }

        .download-btn {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            font-size: 16px;
            padding: 8px;
            transition: all 0.3s ease;
        }

        .download-btn:hover {
            color: #fff;
        }

        .transaction-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .transaction-item {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }

        .transaction-item:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .transaction-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .transaction-icon.success {
            background: rgba(74, 222, 128, 0.2);
            color: #4ade80;
        }

        .transaction-icon.pending {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
        }

        .transaction-icon.failed {
            background: rgba(248, 113, 113, 0.2);
            color: #f87171;
        }

        .transaction-info {
            flex: 1;
        }

        .transaction-name {
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .transaction-date {
            color: rgba(255, 255, 255, 0.5);
            font-size: 12px;
        }

        .transaction-amount {
            text-align: right;
        }

        .transaction-value {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .transaction-value.positive {
            color: #4ade80;
        }

        .transaction-value.negative {
            color: #f87171;
        }

        .transaction-status {
            font-size: 11px;
            font-weight: 600;
        }

        .transaction-status.completed {
            color: #4ade80;
        }

        .transaction-status.pending {
            color: #fbbf24;
        }

        .transaction-status.failed {
            color: #f87171;
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <!-- Header -->
        <div class="wallet-header">
            <div class="wallet-title">
                <h1>WALLET</h1>
                <p>Manage your tokens and transactions</p>
            </div>
            <div class="wallet-actions">
                <button class="btn btn-deposit">💰 Deposit</button>
                <button class="btn btn-withdraw">💸 Withdraw</button>
            </div>
        </div>

        <!-- Balance Cards -->
        <div class="balance-cards">
            <div class="glass-card">
                <div class="balance-card-header">
                    <div class="balance-icon">💳</div>
                    <div>
                        <div class="balance-label">Available Balance</div>
                        <div class="balance-sublabel">Main Wallet</div>
                    </div>
                </div>
                <div class="balance-amount">12,450 TOKENS</div>
                <span class="eye-icon">👁</span>
            </div>

            <div class="glass-card">
                <div class="balance-card-header">
                    <div class="balance-icon">⏳</div>
                    <div>
                        <div class="balance-label">Pending</div>
                        <div class="balance-sublabel">In withdrawal</div>
                    </div>
                </div>
                <div class="balance-amount white">300 TOKENS</div>
            </div>

            <div class="glass-card">
                <div class="balance-card-header">
                    <div class="balance-icon">⬇</div>
                    <div>
                        <div class="balance-label">Deposited</div>
                        <div class="balance-sublabel">Lifetime deposits</div>
                    </div>
                </div>
                <div class="balance-amount green">2,500 TOKENS</div>
            </div>
        </div>

        <!-- Token Summary -->
        <div class="token-summary">
            <h2 class="summary-title">Token Summary</h2>
            <div class="summary-grid">
                <div class="summary-item">
                    <div class="summary-value green">3,200</div>
                    <div class="summary-label">Total Winnings</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value red">1,850</div>
                    <div class="summary-label">Total Losses</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value yellow">425</div>
                    <div class="summary-label">Tournament Entries</div>
                </div>
                <div class="summary-item">
                    <div class="summary-value profit">+1,350</div>
                    <div class="summary-label">Net Profit</div>
                </div>
            </div>
        </div>

        <!-- Payment Methods -->
        <div class="payment-methods">
            <div class="section-header">
                <h2 class="section-title">Payment Methods</h2>
                <button class="btn-add">+ Add New</button>
            </div>
            <div class="payment-cards">
                <div class="payment-card">
                    <div class="payment-icon">💳</div>
                    <div class="payment-info">
                        <div class="payment-name">Visa</div>
                        <div class="payment-number">•••• 4242</div>
                    </div>
                    <div class="payment-badge">Default</div>
                </div>
                <div class="payment-card">
                    <div class="payment-icon">💳</div>
                    <div class="payment-info">
                        <div class="payment-name">Mastercard</div>
                        <div class="payment-number">•••• 8821</div>
                    </div>
                </div>
                <div class="payment-card">
                    <div class="payment-icon">🏦</div>
                    <div class="payment-info">
                        <div class="payment-name">Chase Bank</div>
                        <div class="payment-number">•••• 8789</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Redemption Center -->
        <div class="redemption-section">
            <div class="redemption-header">
                <div class="redemption-icon">🎁</div>
                <div class="redemption-title-wrapper">
                    <h2 class="redemption-title">Redemption Center</h2>
                    <p class="redemption-subtitle">Redeem your won gift cards</p>
                </div>
                <div class="redemption-value">$175</div>
            </div>

            <div class="gift-cards">
                <div class="gift-card">
                    <div class="gift-icon">✨</div>
                    <div class="gift-info">
                        <div class="gift-name">
                            Amazon Gift Card
                            <span class="gift-badge">Available</span>
                        </div>
                        <div class="gift-details">Won from New Year's Grand Prix<br>Expires: Mar 15, 2026</div>
                    </div>
                    <div class="gift-value">$50</div>
                </div>

                <div class="gift-card">
                    <div class="gift-icon">✨</div>
                    <div class="gift-info">
                        <div class="gift-name">
                            Visa Prepaid Card
                            <span class="gift-badge">Available</span>
                        </div>
                        <div class="gift-details">Won from Holiday Championship<br>Expires: Feb 28, 2026</div>
                    </div>
                    <div class="gift-value">$100</div>
                </div>

                <div class="gift-card">
                    <div class="gift-icon">✨</div>
                    <div class="gift-info">
                        <div class="gift-name">
                            PlayStation Store
                            <span class="gift-badge">Available</span>
                        </div>
                        <div class="gift-details">Won from Weekend Warriors<br>Expires: Apr 1, 2026</div>
                    </div>
                    <div class="gift-value">$25</div>
                </div>
            </div>

            <div class="redeemed-section">
                <h3 class="redeemed-title">Previously Redeemed</h3>
                <div class="redeemed-item">
                    <div class="redeemed-icon">🎁</div>
                    <div class="redeemed-info">
                        <div class="redeemed-name">Apple Gift Card</div>
                        <div class="redeemed-details">Redeemed • Pro League Finals</div>
                    </div>
                    <div class="redeemed-value">$50</div>
                </div>
            </div>
        </div>

        <!-- Transaction History -->
        <div class="transaction-section">
            <div class="transaction-header">
                <h2 class="section-title">Transaction History</h2>
                <div class="transaction-filters">
                    <button class="filter-btn active">All</button>
                    <button class="filter-btn">Deposits</button>
                    <button class="filter-btn">Withdrawals</button>
                    <button class="filter-btn">Wins</button>
                    <button class="download-btn">⬇</button>
                </div>
            </div>

            <div class="transaction-list">
                <div class="transaction-item">
                    <div class="transaction-icon success">✓</div>
                    <div class="transaction-info">
                        <div class="transaction-name">Tournament #2847 - 1st Place</div>
                        <div class="transaction-date">Jan 2, 2026, 2:30 PM</div>
                    </div>
                    <div class="transaction-amount">
                        <div class="transaction-value positive">+500 tokens</div>
                        <div class="transaction-status completed">Completed</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon success">🕐</div>
                    <div class="transaction-info">
                        <div class="transaction-name">Saturday Night Spades Entry</div>
                        <div class="transaction-date">Jan 2, 2026, 1:00 PM</div>
                    </div>
                    <div class="transaction-amount">
                        <div class="transaction-value negative">-25 tokens</div>
                        <div class="transaction-status completed">Completed</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon success">⬇</div>
                    <div class="transaction-info">
                        <div class="transaction-name">Visa •••• 4242</div>
                        <div class="transaction-date">Jan 1, 2026</div>
                    </div>
                    <div class="transaction-amount">
                        <div class="transaction-value positive">+200 tokens</div>
                        <div class="transaction-status completed">Completed</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon failed">⊗</div>
                    <div class="transaction-info">
                        <div class="transaction-name">Quick Match vs. Player_99</div>
                        <div class="transaction-date">Jan 1, 2026</div>
                    </div>
                    <div class="transaction-amount">
                        <div class="transaction-value negative">-50 tokens</div>
                        <div class="transaction-status completed">Completed</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon pending">➜</div>
                    <div class="transaction-info">
                        <div class="transaction-name">Bank Transfer to Chase</div>
                        <div class="transaction-date">Dec 28, 2025</div>
                    </div>
                    <div class="transaction-amount">
                        <div class="transaction-value negative">-300 tokens</div>
                        <div class="transaction-status pending">Pending</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon success">+</div>
                    <div class="transaction-info">
                        <div class="transaction-name">Welcome Bonus</div>
                        <div class="transaction-date">Dec 25, 2025</div>
                    </div>
                    <div class="transaction-amount">
                        <div class="transaction-value positive">+100 tokens</div>
                        <div class="transaction-status completed">Completed</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon success">⬇</div>
                    <div class="transaction-info">
                        <div class="transaction-name">Mastercard •••• 8821</div>
                        <div class="transaction-date">Dec 24, 2025</div>
                    </div>
                    <div class="transaction-amount">
                        <div class="transaction-value positive">+500 tokens</div>
                        <div class="transaction-status completed">Completed</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon success">✓</div>
                    <div class="transaction-info">
                        <div class="transaction-name">Tournament #2801 - 2nd Place</div>
                        <div class="transaction-date">Dec 23, 2025</div>
                    </div>
                    <div class="transaction-amount">
                        <div class="transaction-value positive">+250 tokens</div>
                        <div class="transaction-status completed">Completed</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon success">🕐</div>
                    <div class="transaction-info">
                        <div class="transaction-name">Pro League Entry</div>
                        <div class="transaction-date">Dec 22, 2025</div>
                    </div>
                    <div class="transaction-amount">
                        <div class="transaction-value negative">-100 tokens</div>
                        <div class="transaction-status completed">Completed</div>
                    </div>
                </div>

                <div class="transaction-item">
                    <div class="transaction-icon failed">➜</div>
                    <div class="transaction-info">
                        <div class="transaction-name">Bank Transfer</div>
                        <div class="transaction-date">Dec 20, 2025</div>
                    </div>
                    <div class="transaction-amount">
                        <div class="transaction-value negative">-200 tokens</div>
                        <div class="transaction-status failed">Failed</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
