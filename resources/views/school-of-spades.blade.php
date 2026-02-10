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
            padding: 20px;
            margin-top: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .title-section h1 {
            color: #fff;
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 5px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .title-section p {
            color: #b8a3d9;
            font-size: 14px;
        }

        .game-mode-buttons {
            display: flex;
            gap: 10px;
        }

        .mode-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .mode-btn.active {
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            color: #2d1b4e;
        }

        .mode-btn:not(.active) {
            background: rgba(138, 43, 226, 0.3);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .mode-btn:not(.active):hover {
            background: rgba(138, 43, 226, 0.5);
        }

        .premium-label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .crown-icon {
            color: #d4a574;
            font-size: 24px;
        }

        .premium-label h2 {
            color: #d4a574;
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .game-table-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            /* min-height: 600px; */
            position: relative;
        }

        .game-table {
            position: relative;
            width: 500px;
            height: 500px;
        }

        .table-surface {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1a6b4a 0%, #2d8659 100%);
            border-radius: 50%;
            border: 12px solid #8b4513;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5),
                inset 0 0 30px rgba(0, 0, 0, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .center-logo {
            width: 80px;
            height: 80px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: rgba(0, 0, 0, 0.2);
        }

        .spade-icon {
            color: #d4a574;
            font-size: 32px;
            margin-bottom: 5px;
        }

        .center-logo span {
            color: #d4a574;
            font-size: 10px;
            text-transform: uppercase;
        }

        .card-placeholder {
            position: absolute;
            width: 60px;
            height: 85px;
            border: 2px dashed rgba(255, 255, 255, 0.3);
            border-radius: 5px;
        }

        .card-placeholder.top {
            top: 50px;
            left: 50%;
            transform: translateX(-50%);
        }

        .card-placeholder.right {
            top: 50%;
            right: 50px;
            transform: translateY(-50%);
        }

        .card-placeholder.bottom {
            bottom: 50px;
            left: 50%;
            transform: translateX(-50%);
        }

        .card-placeholder.left {
            top: 50%;
            left: 50px;
            transform: translateY(-50%);
        }

        .player {
            position: absolute;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .player-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4a2c6b 0%, #6b4a8d 100%);
            border: 3px solid #8a2be2;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            font-size: 20px;
            font-weight: bold;
            position: relative;
            box-shadow: 0 4px 12px rgba(138, 43, 226, 0.5);
        }

        .player-status {
            position: absolute;
            bottom: -3px;
            right: -3px;
            width: 24px;
            height: 24px;
            background: #8a2be2;
            border-radius: 50%;
            border: 2px solid #2d1b4e;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .player-status svg {
            width: 14px;
            height: 14px;
            fill: #fff;
        }

        .player-name {
            color: #fff;
            font-size: 14px;
            font-weight: 600;
        }

        .team-badge {
            background: rgba(138, 43, 226, 0.8);
            color: #fff;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .player.top {
            top: -80px;
            left: 50%;
            transform: translateX(-50%);
        }

        .player.top .player-avatar {
            border-color: #d4a574;
            background: linear-gradient(135deg, #8b6f47 0%, #a68a5c 100%);
        }

        .player.top .player-status {
            background: #d4a574;
        }

        .player.top .team-badge {
            background: rgba(212, 165, 116, 0.8);
            color: #2d1b4e;
        }

        .player.right {
            top: 50%;
            right: -120px;
            transform: translateY(-50%);
        }

        .player.bottom {
            bottom: -100px;
            left: 50%;
            transform: translateX(-50%);
        }

        .player.bottom .player-avatar {
            border-color: #d4a574;
            background: linear-gradient(135deg, #8b6f47 0%, #a68a5c 100%);
        }

        .player.bottom .player-status {
            background: #d4a574;
        }

        .player.bottom .team-badge {
            background: rgba(212, 165, 116, 0.8);
            color: #2d1b4e;
        }

        .player.left {
            top: 50%;
            left: -120px;
            transform: translateY(-50%);
        }

        .dealer-box {
            position: absolute;
            bottom: 50px;
            right: 100px;
            background: #fff;
            border-radius: 12px;
            padding: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .dealer-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #2d1b4e;
            /* overflow: hidden; */
        }

        .dealer-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .dealer-name {
            color: #2d1b4e;
            font-size: 14px;
            font-weight: 700;
        }

        .dealer-badge {
            background: #000;
            color: #fff;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="header">
            <div class="title-section">
                <h1>SCHOOL OF SPADES</h1>
                <p>Learn the art of Spades from the masters</p>
            </div>
            <div class="game-mode-buttons">
                <button class="mode-btn active">👥 4 Players</button>
                <button class="mode-btn">2 Teams</button>
            </div>
        </div>

        <div class="premium-label">
            <span class="crown-icon">👑</span>
            <h2>PREMIUM CARD TABLE</h2>
        </div>

        <div class="game-table-wrapper">
            <div class="game-table">
                <div class="table-surface">
                    <div class="center-logo">
                        <div class="spade-icon">♠</div>
                        <span>Bi Spades</span>
                    </div>

                    <div class="card-placeholder top"></div>
                    <div class="card-placeholder right"></div>
                    <div class="card-placeholder bottom"></div>
                    <div class="card-placeholder left"></div>
                </div>

                <div class="player top">
                    <div class="player-avatar">
                        P1
                        <div class="player-status">
                            <svg viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                            </svg>
                        </div>
                    </div>
                    <div class="player-name">Player 1</div>
                    <div class="team-badge">Team A</div>
                </div>

                <div class="player right">
                    <div class="player-avatar">
                        P2
                        <div class="player-status">
                            <svg viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                            </svg>
                        </div>
                    </div>
                    <div class="player-name">Player 2</div>
                    <div class="team-badge">Team B</div>
                </div>

                <div class="player bottom">
                    <div class="player-avatar">
                        P3
                        <div class="player-status">
                            <svg viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                            </svg>
                        </div>
                    </div>
                    <div class="player-name">Player 3</div>
                    <div class="team-badge">Team A</div>
                </div>

                <div class="player left">
                    <div class="player-avatar">
                        P4
                        <div class="player-status">
                            <svg viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                            </svg>
                        </div>
                    </div>
                    <div class="player-name">Player 4</div>
                    <div class="team-badge">Team B</div>
                </div>
            </div>

            <div class="dealer-box">
                <div class="dealer-avatar">
                    <img src="https://via.placeholder.com/50" alt="Dealer">
                </div>
                <div class="dealer-name">Dealer</div>
                <div class="dealer-badge">Official</div>
            </div>
        </div>
    </div>
@endsection
