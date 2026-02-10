@extends('layout')

@push('styles')
    <style>
        body {
            background: linear-gradient(135deg, #1a0b2e 0%, #2d1b4e 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #fff;
            min-height: 100vh;
            /* padding: 20px; */
        }

        .leaderboard-container {
            max-width: 100%;
            margin: 0 auto;
            margin-top: 40px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 32px;
            color: #f4d03f;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .header p {
            color: #b8a8d4;
            font-size: 14px;
        }

        .player-count {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            background: rgba(255, 255, 255, 0.05);
            padding: 8px;
            border-radius: 12px;
            width: fit-content;
        }

        .tab {
            padding: 10px 20px;
            background: transparent;
            border: none;
            color: #b8a8d4;
            cursor: pointer;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .tab.active {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .card {
            background: rgba(88, 50, 140, 0.3);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: bold;
        }

        .card-header .icon {
            font-size: 24px;
        }

        .ranking-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .ranking-item {
            text-align: center;
        }

        .ranking-label {
            color: #b8a8d4;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .ranking-value {
            font-size: 28px;
            font-weight: bold;
        }

        .ranking-value.rank {
            color: #f4d03f;
        }

        .ranking-value.percentile {
            color: #9b59d0;
        }

        .ranking-value.rating {
            color: #fff;
        }

        .ranking-value.role {
            color: #fff;
            background: #f4d03f;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 14px;
            display: inline-block;
        }

        .ranking-value.winrate {
            color: #4caf50;
        }

        .ranking-subtext {
            color: #b8a8d4;
            font-size: 11px;
            margin-top: 4px;
        }

        .progress-indicator {
            background: rgba(255, 193, 7, 0.2);
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .player-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .player-item {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.05);
            padding: 12px 16px;
            border-radius: 12px;
            transition: all 0.3s;
        }

        .player-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .player-rank {
            font-size: 14px;
            color: #b8a8d4;
            min-width: 30px;
        }

        .player-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #f4d03f, #f39c12);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
        }

        .player-info {
            flex: 1;
        }

        .player-name {
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .player-badge {
            background: #f4d03f;
            color: #2d1b4e;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }

        .player-stats {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 18px;
            font-weight: bold;
        }

        .stat-label {
            font-size: 11px;
            color: #b8a8d4;
        }

        .win-rate {
            color: #4caf50;
            font-weight: bold;
        }

        .streak-badge {
            background: rgba(255, 152, 0, 0.2);
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .play-style-badge {
            background: #f4d03f;
            color: #2d1b4e;
            padding: 12px 24px;
            border-radius: 24px;
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 16px;
        }

        .style-tags {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .style-tag {
            background: rgba(255, 255, 255, 0.1);
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            color: #b8a8d4;
        }

        .reputation-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .reputation-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .reputation-label {
            color: #b8a8d4;
            font-size: 14px;
        }

        .reputation-value {
            font-size: 16px;
            font-weight: bold;
        }

        .badge-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .badge-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            text-align: center;
        }

        .stat-card-value {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .stat-card-label {
            color: #b8a8d4;
            font-size: 12px;
        }

        .form-indicator {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        .form-badge {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        .form-badge.win {
            background: #4caf50;
        }

        .form-badge.loss {
            background: #f44336;
        }

        .stats-bottom-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .stat-detail {
            text-align: center;
        }

        .stat-detail-label {
            color: #b8a8d4;
            font-size: 12px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .stat-detail-value {
            font-size: 24px;
            font-weight: bold;
        }

        .rival-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .rival-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .rival-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .rival-info {
            flex: 1;
        }

        .rival-name {
            font-size: 15px;
            font-weight: 600;
        }

        .rival-subtext {
            color: #b8a8d4;
            font-size: 11px;
        }

        .rival-stats {
            display: flex;
            gap: 20px;
            margin-bottom: 12px;
        }

        .rival-stat {
            text-align: center;
        }

        .rival-stat-value {
            font-size: 20px;
            font-weight: bold;
        }

        .rival-stat-label {
            color: #b8a8d4;
            font-size: 11px;
        }

        .last-match {
            text-align: center;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .last-match-label {
            color: #b8a8d4;
            font-size: 11px;
            margin-bottom: 4px;
        }

        .last-match-result {
            color: #4caf50;
            font-size: 16px;
            font-weight: bold;
        }

        .debt-text {
            color: #b8a8d4;
            font-size: 11px;
            margin-top: 8px;
        }

        .streak-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .streak-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.05);
            padding: 10px 14px;
            border-radius: 8px;
        }

        .streak-player {
            font-size: 14px;
        }

        .streak-count {
            background: rgba(255, 152, 0, 0.3);
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: bold;
        }

        .fire-icon {
            color: #ff9800;
        }

        .star-icon {
            color: #f4d03f;
        }

        .trophy-icon {
            color: #f4d03f;
        }

        .flame-icon {
            color: #ff5722;
        }

        .crown-icon {
            color: #f4d03f;
        }

        .sidebar-section {
            margin-bottom: 20px;
        }
    </style>
@endpush

@section('content')
    <div class="leaderboard-container">
        <div class="player-count">
            👥 45,892 Players
        </div>

        <div class="header">
            <h1>Leader Board</h1>
            <p>Track your ranking and compete with the best Spades players</p>
        </div>

        <div class="tabs">
            <button class="tab">Today</button>
            <button class="tab">This Week</button>
            <button class="tab">This Month</button>
            <button class="tab">Season</button>
            <button class="tab active">All-Time</button>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="icon crown-icon">👑</span>
                <span>Your Ranking</span>
            </div>

            <div class="ranking-grid">
                <div class="ranking-item">
                    <div class="ranking-label">Global Rank</div>
                    <div class="ranking-value rank">#214</div>
                    <div class="ranking-subtext">▲ vs last week</div>
                </div>
                <div class="ranking-item">
                    <div class="ranking-label">Local Rank</div>
                    <div class="ranking-value rank">#12</div>
                    <div class="ranking-subtext">in your area</div>
                </div>
                <div class="ranking-item">
                    <div class="ranking-label">Percentile</div>
                    <div class="ranking-value percentile">Top 3%</div>
                    <div class="ranking-subtext">of all players</div>
                </div>
                <div class="ranking-item">
                    <div class="ranking-label">Skill Rating</div>
                    <div class="ranking-value rating">1847</div>
                    <div class="ranking-subtext">ELO</div>
                </div>
                <div class="ranking-item">
                    <div class="ranking-label">Role</div>
                    <div class="ranking-value role">Table Boss</div>
                </div>
                <div class="ranking-item">
                    <div class="ranking-label">Win Rate</div>
                    <div class="ranking-value winrate">68%</div>
                </div>
            </div>

            <div class="progress-indicator">
                ⚡ You're <strong>2 wins</strong> away from Top 100! Keep pushing!
            </div>
        </div>

        <div class="grid-3">
            <div>
                <div class="card">
                    <div class="card-header">
                        <span class="icon trophy-icon">🏆</span>
                        <span>Top Players</span>
                    </div>

                    <div class="player-list">
                        <div class="player-item">
                            <div class="player-rank">#1</div>
                            <div class="player-avatar">SP</div>
                            <div class="player-info">
                                <div class="player-name">
                                    SpadesLegend
                                    <span class="fire-icon">🔥</span>
                                    <span class="player-badge">Legend</span>
                                </div>
                            </div>
                            <div class="player-stats">
                                <div class="stat-item">
                                    <div class="stat-value">2156</div>
                                    <div class="stat-label">ELO</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value win-rate">82%</div>
                                    <div class="stat-label">Win Rate</div>
                                </div>
                                <div class="streak-badge">
                                    🔥 23
                                </div>
                            </div>
                        </div>

                        <div class="player-item">
                            <div class="player-rank">#2</div>
                            <div class="player-avatar">NI</div>
                            <div class="player-info">
                                <div class="player-name">
                                    NilMaster
                                    <span class="fire-icon">🔥</span>
                                    <span class="player-badge">Legend</span>
                                </div>
                            </div>
                            <div class="player-stats">
                                <div class="stat-item">
                                    <div class="stat-value">2089</div>
                                    <div class="stat-label">ELO</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value win-rate">79%</div>
                                    <div class="stat-label">Win Rate</div>
                                </div>
                                <div class="streak-badge">
                                    🔥 15
                                </div>
                            </div>
                        </div>

                        <div class="player-item">
                            <div class="player-rank">#3</div>
                            <div class="player-avatar">TA</div>
                            <div class="player-info">
                                <div class="player-name">
                                    TableDominator
                                    <span class="player-badge">Legend</span>
                                </div>
                            </div>
                            <div class="player-stats">
                                <div class="stat-item">
                                    <div class="stat-value">2034</div>
                                    <div class="stat-label">ELO</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value win-rate">77%</div>
                                    <div class="stat-label">Win Rate</div>
                                </div>
                                <div class="streak-badge">
                                    🔥 8
                                </div>
                            </div>
                        </div>

                        <div class="player-item">
                            <div class="player-rank">#4</div>
                            <div class="player-avatar">BI</div>
                            <div class="player-info">
                                <div class="player-name">
                                    BidKing2024
                                    <span class="fire-icon">🔥</span>
                                    <span class="player-badge">Table Boss</span>
                                </div>
                            </div>
                            <div class="player-stats">
                                <div class="stat-item">
                                    <div class="stat-value">1998</div>
                                    <div class="stat-label">ELO</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value win-rate">75%</div>
                                    <div class="stat-label">Win Rate</div>
                                </div>
                                <div class="streak-badge">
                                    🔥 12
                                </div>
                            </div>
                        </div>

                        <div class="player-item">
                            <div class="player-rank">#5</div>
                            <div class="player-avatar">CL</div>
                            <div class="player-info">
                                <div class="player-name">
                                    ClutchPlayer
                                    <span class="player-badge">Table Boss</span>
                                </div>
                            </div>
                            <div class="player-stats">
                                <div class="stat-item">
                                    <div class="stat-value">1956</div>
                                    <div class="stat-label">ELO</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value win-rate">74%</div>
                                    <div class="stat-label">Win Rate</div>
                                </div>
                                <div class="streak-badge">
                                    🔥 5
                                </div>
                            </div>
                        </div>

                        <div class="player-item">
                            <div class="player-rank">#6</div>
                            <div class="player-avatar">SI</div>
                            <div class="player-info">
                                <div class="player-name">
                                    SilentStorm
                                    ⭐
                                    <span class="player-badge">Table Boss</span>
                                </div>
                            </div>
                            <div class="player-stats">
                                <div class="stat-item">
                                    <div class="stat-value">1923</div>
                                    <div class="stat-label">ELO</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value win-rate">73%</div>
                                    <div class="stat-label">Win Rate</div>
                                </div>
                            </div>
                        </div>

                        <div class="player-item">
                            <div class="player-rank">#7</div>
                            <div class="player-avatar">CA</div>
                            <div class="player-info">
                                <div class="player-name">
                                    CardShark
                                    <span class="player-badge">Table Boss</span>
                                </div>
                            </div>
                            <div class="player-stats">
                                <div class="stat-item">
                                    <div class="stat-value">1901</div>
                                    <div class="stat-label">ELO</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value win-rate">72%</div>
                                    <div class="stat-label">Win Rate</div>
                                </div>
                                <div class="streak-badge">
                                    🔥 9
                                </div>
                            </div>
                        </div>

                        <div class="player-item">
                            <div class="player-rank">#8</div>
                            <div class="player-avatar">NI</div>
                            <div class="player-info">
                                <div class="player-name">
                                    NightOwlSpades
                                    ⭐
                                    <span class="player-badge">Table Boss</span>
                                </div>
                            </div>
                            <div class="player-stats">
                                <div class="stat-item">
                                    <div class="stat-value">1889</div>
                                    <div class="stat-label">ELO</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value win-rate">71%</div>
                                    <div class="stat-label">Win Rate</div>
                                </div>
                            </div>
                        </div>

                        <div class="player-item">
                            <div class="player-rank">#9</div>
                            <div class="player-avatar">RI</div>
                            <div class="player-info">
                                <div class="player-name">
                                    RiskTaker
                                    <span class="player-badge">Table Boss</span>
                                </div>
                            </div>
                            <div class="player-stats">
                                <div class="stat-item">
                                    <div class="stat-value">1867</div>
                                    <div class="stat-label">ELO</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value win-rate">70%</div>
                                    <div class="stat-label">Win Rate</div>
                                </div>
                                <div class="streak-badge">
                                    🔥 4
                                </div>
                            </div>
                        </div>

                        <div class="player-item">
                            <div class="player-rank">#10</div>
                            <div class="player-avatar">VE</div>
                            <div class="player-info">
                                <div class="player-name">
                                    VeteranPlayer
                                    <span class="player-badge">Table Boss</span>
                                </div>
                            </div>
                            <div class="player-stats">
                                <div class="stat-item">
                                    <div class="stat-value">1854</div>
                                    <div class="stat-label">ELO</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value win-rate">69%</div>
                                    <div class="stat-label">Win Rate</div>
                                </div>
                                <div class="streak-badge">
                                    🔥 6
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <span class="icon">📊</span>
                        <span>Your Performance Stats</span>
                    </div>

                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-card-value">342</div>
                            <div class="stat-card-label">Games Played</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-card-value" style="color: #4caf50;">233</div>
                            <div class="stat-card-label">Total Wins</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-card-value" style="color: #ff9800;">7</div>
                            <div class="stat-card-label">Current Streak</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-card-value" style="color: #f44336;">15</div>
                            <div class="stat-card-label">Best Streak</div>
                        </div>
                    </div>

                    <div class="ranking-label" style="margin-bottom: 8px;">Recent Form (Last 10 Games)</div>
                    <div class="form-indicator">
                        <div class="form-badge win">W</div>
                        <div class="form-badge win">W</div>
                        <div class="form-badge loss">L</div>
                        <div class="form-badge win">W</div>
                        <div class="form-badge win">W</div>
                        <div class="form-badge win">W</div>
                        <div class="form-badge win">W</div>
                        <div class="form-badge loss">L</div>
                        <div class="form-badge win">W</div>
                        <div class="form-badge win">W</div>
                    </div>

                    <div class="stats-bottom-grid" style="margin-top: 24px;">
                        <div class="stat-detail">
                            <div class="stat-detail-label">
                                📊 Avg Bid
                            </div>
                            <div class="stat-detail-value">4.2</div>
                        </div>
                        <div class="stat-detail">
                            <div class="stat-detail-label">
                                ✅ Bid Success
                            </div>
                            <div class="stat-detail-value">78%</div>
                        </div>
                        <div class="stat-detail">
                            <div class="stat-detail-label">
                                🎯 Nil Success
                            </div>
                            <div class="stat-detail-value">85%</div>
                        </div>
                    </div>

                    <div class="stats-bottom-grid" style="margin-top: 20px;">
                        <div class="stat-detail">
                            <div class="stat-detail-label">
                                👁️ Blind Nil
                            </div>
                            <div class="stat-detail-value">8/12</div>
                        </div>
                        <div class="stat-detail">
                            <div class="stat-detail-label">
                                📚 Books/Game
                            </div>
                            <div class="stat-detail-value">6.3</div>
                        </div>
                        <div class="stat-detail">
                            <div class="stat-detail-label">
                                📖 Overbooks Given
                            </div>
                            <div class="stat-detail-value">127</div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="sidebar-section">
                    <div class="card">
                        <div class="card-header">
                            <span class="icon">🎮</span>
                            <span>Your Play Style</span>
                        </div>

                        <div class="play-style-badge">
                            Aggressive Bidder
                        </div>

                        <div class="style-tags">
                            <div class="style-tag">Strategist</div>
                            <div class="style-tag">Clutch Performer</div>
                        </div>
                    </div>
                </div>

                <div class="sidebar-section">
                    <div class="card">
                        <div class="card-header">
                            <span class="icon star-icon">⭐</span>
                            <span>Reputation</span>
                        </div>

                        <div class="reputation-list">
                            <div class="reputation-item">
                                <div class="reputation-label">Likes / Props</div>
                                <div class="reputation-value">1,247</div>
                            </div>
                            <div class="reputation-item">
                                <div class="reputation-label">Respect Votes</div>
                                <div class="reputation-value">89</div>
                            </div>
                            <div class="reputation-item">
                                <div class="reputation-label">Fair Play Rating</div>
                                <div class="reputation-value">⭐ 4.8</div>
                            </div>
                            <div class="reputation-item">
                                <div class="reputation-label">Endorsements</div>
                                <div class="reputation-value">156</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sidebar-section">
                    <div class="card">
                        <div class="card-header">
                            <span class="icon trophy-icon">🏅</span>
                            <span>Badges</span>
                        </div>

                        <div class="badge-list">
                            <div class="badge-item">
                                <span>🏆</span>
                                <span>10-Game Win Streak</span>
                            </div>
                            <div class="badge-item">
                                <span>🏆</span>
                                <span>Perfect Nil Game</span>
                            </div>
                            <div class="badge-item">
                                <span>🏆</span>
                                <span>Beat a Top 1% Player</span>
                            </div>
                            <div class="badge-item">
                                <span>🏆</span>
                                <span>1,000 Games Played</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sidebar-section">
                    <div class="card">
                        <div class="card-header">
                            <span class="icon flame-icon">⚔️</span>
                            <span>Top Rival</span>
                        </div>

                        <div class="rival-card">
                            <div class="rival-header">
                                <div class="rival-avatar">SP</div>
                                <div class="rival-info">
                                    <div class="rival-name">SpadesKing99</div>
                                    <div class="rival-subtext">Your nemesis</div>
                                </div>
                            </div>

                            <div class="rival-stats">
                                <div class="rival-stat">
                                    <div class="rival-stat-value" style="color: #4caf50;">12</div>
                                    <div class="rival-stat-label">Wins</div>
                                </div>
                                <div class="rival-stat">
                                    <div class="rival-stat-value" style="color: #f44336;">8</div>
                                    <div class="rival-stat-label">Losses</div>
                                </div>
                            </div>

                            <div class="last-match">
                                <div class="last-match-label">Last Match</div>
                                <div class="last-match-result">Win</div>
                                <div class="debt-text">😈 He owes you one...</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sidebar-section">
                    <div class="card">
                        <div class="card-header">
                            <span class="icon fire-icon">🔥</span>
                            <span>Hot Streaks</span>
                        </div>

                        <div class="streak-list">
                            <div class="streak-item">
                                <div class="streak-player">🔥 SpadesLegend</div>
                                <div class="streak-count">23W</div>
                            </div>
                            <div class="streak-item">
                                <div class="streak-player">🔥 NilMaster</div>
                                <div class="streak-count">15W</div>
                            </div>
                            <div class="streak-item">
                                <div class="streak-player">🔥 BidKing2024</div>
                                <div class="streak-count">12W</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
