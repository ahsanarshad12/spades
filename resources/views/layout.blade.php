<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BJ Spades - Gaming Platform')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Urbanist:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --deep-purple: #1a0b2e;
            --rich-purple: #2d1b4e;
            --accent-purple: #4a2f6f;
            --bright-purple: #6c4ab6;
            --golden-yellow: #f4c430;
            --dark-gold: #c9a227;
            --text-white: #ffffff;
            --text-gray: #b8a9d1;
            --success-green: #10b981;
            --danger-red: #ef4444;
            --card-bg: rgba(45, 27, 78, 0.6);
        }

        body {
            font-family: 'Urbanist', sans-serif;
            background: linear-gradient(135deg, #1a0b2e 0%, #2d1b4e 50%, #1a0b2e 100%);
            color: var(--text-white);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                radial-gradient(circle at 20% 50%, rgba(108, 74, 182, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(244, 196, 48, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(108, 74, 182, 0.08) 0%, transparent 40%);
            pointer-events: none;
            z-index: 0;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 240px;
            background: rgba(26, 11, 46, 0.95);
            border-right: 1px solid rgba(108, 74, 182, 0.2);
            /* padding: 24px 0; */
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            backdrop-filter: blur(10px);
            z-index: 100;
        }

        .logo-container {
            padding: 0 24px 32px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo img {
            margin-top: 10px;
            width: 50%;
            height: 50%;
            object-fit: contain
        }

        .nav-menu {
            flex: 1;
            overflow-y: auto;
        }

        .nav-item {
            padding: 14px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-gray);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            font-weight: 500;
            font-size: 15px;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 0;
            background: var(--golden-yellow);
            transition: height 0.3s ease;
            border-radius: 0 4px 4px 0;
        }

        .nav-item:hover,
        .nav-item.active {
            color: var(--text-white);
            background: rgba(108, 74, 182, 0.15);
        }

        .nav-item.active::before,
        .nav-item:hover::before {
            height: 60%;
        }

        .nav-item.active {
            background: rgba(244, 196, 48, 0.1);
        }

        .nav-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sign-out {
            margin-top: auto;
            border-top: 1px solid rgba(108, 74, 182, 0.2);
            padding-top: 16px;
        }

        /* Main Content */
        .main-content {
            background-image: url("images/mainBg.png");
            /* apni image ka path */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            /* 👈 ye fixed karega */

            min-height: 100vh;
            width: 100%;
        }


        .main-content {
            flex: 1;
            margin-left: 240px;
            padding: 32px 40px;
        }

        /* Top Bar */
        .top-bar {
            display: flex;
            /* justify-content: space-between; */
            align-items: center;

            position: fixed;
            top: 3px;
            /* thoda gap upar se */
            left: 50%;
            transform: translateX(-30%);
            gap: 20%;
            /* center align */

            width: 100%;
            z-index: 50;

            /* Glass Effect */
            background: rgba(15, 15, 15, 0.2);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            /* border: 1px solid rgba(255, 255, 255, 0.3); */
            border-radius: 15px;

            /* padding: 12px 20px; */

            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
        }



        .search-bar {
            flex: 1;
            max-width: 500px;
        }

        .search-input {
            width: 100%;
            padding: 12px 20px 12px 48px;
            background: rgba(45, 27, 78, 0.4);
            border: 1px solid rgba(108, 74, 182, 0.3);
            border-radius: 12px;
            color: var(--text-white);
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
            position: relative;
        }

        .search-input:focus {
            border-color: var(--bright-purple);
            background: rgba(45, 27, 78, 0.6);
        }

        .search-input::placeholder {
            color: rgba(184, 169, 209, 0.6);
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-bell {
            position: relative;
            width: 40px;
            height: 40px;
            background: rgba(45, 27, 78, 0.4);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .notification-bell:hover {
            background: rgba(45, 27, 78, 0.7);
        }

        .notification-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 18px;
            height: 18px;
            background: var(--danger-red);
            border-radius: 50%;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 8px 16px;
            background: rgba(45, 27, 78, 0.4);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .user-profile:hover {
            background: rgba(45, 27, 78, 0.7);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--golden-yellow), var(--dark-gold));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            color: var(--deep-purple);
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
        }

        .user-badge {
            font-size: 11px;
            color: var(--golden-yellow);
        }

        /* Page Header Styles */
        .page-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 32px;
            padding: 24px;
            background: rgba(45, 27, 78, 0.4);
            border: 1px solid rgba(108, 74, 182, 0.3);
            border-radius: 16px;
            backdrop-filter: blur(10px);
        }

        .header-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--golden-yellow), var(--dark-gold));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            flex-shrink: 0;
        }

        .header-content h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-white);
        }

        .header-content p {
            font-size: 14px;
            color: var(--text-gray);
            line-height: 1.5;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
            }

            .logo-container {
                padding: 0 16px 24px;
            }

            .logo {
                width: 48px;
                height: 48px;
                font-size: 18px;
            }

            .nav-item span {
                display: none;
            }

            .nav-item {
                justify-content: center;
                padding: 14px 16px;
            }

            .main-content {
                margin-left: 80px;
                padding: 24px 20px;
            }

            .page-header {
                flex-direction: column;
                text-align: center;
            }

            .header-content h1 {
                font-size: 24px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo-container">
                <div class="logo"><img src="/images/logo.png" alt=""></div>
            </div>

            <nav class="nav-menu">
                <a href="{{ route('overview') }}" class="nav-item {{ request()->routeIs('overview') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                    </div>
                    <span>Overview</span>
                </a>

                <a href="{{ route('tournaments') }}"
                    class="nav-item {{ request()->routeIs('tournaments') ? 'active' : '' }}">
                    <div class="nav-icon">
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
                    <span>Tournaments</span>
                </a>

                <a href="{{ route('leaderboard') }}"
                    class="nav-item {{ request()->routeIs('leaderboard') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M16 16v-4"></path>
                            <path d="M12 16V8"></path>
                            <path d="M8 16v-2"></path>
                            <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                        </svg>
                    </div>
                    <span>LeaderBoard</span>
                </a>

                <a href="{{ route('school') }}" class="nav-item {{ request()->routeIs('school') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                        </svg>
                    </div>
                    <span>School of Spades</span>
                </a>

                <a href="{{ route('wallet') }}" class="nav-item {{ request()->routeIs('wallet') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                            <path d="M7 15h0M2 9.5h20"></path>
                        </svg>
                    </div>
                    <span>Wallet</span>
                </a>

                <a href="{{ route('rewards') }}" class="nav-item {{ request()->routeIs('rewards') ? 'active' : '' }}">
                    <div class="nav-icon">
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
                    <span>Rewards</span>
                </a>

                <a href="{{ route('animations') }}"
                    class="nav-item {{ request()->routeIs('animations') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path
                                d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z">
                            </path>
                            <path d="M5 3v4"></path>
                            <path d="M19 17v4"></path>
                            <path d="M3 5h4"></path>
                            <path d="M17 19h4"></path>
                        </svg>
                    </div>
                    <span>Animations</span>
                </a>

                <a href="{{ route('sales') }}" class="nav-item {{ request()->routeIs('sales') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M3 3v18h18"></path>
                            <path d="M18 17V9"></path>
                            <path d="M13 17V5"></path>
                            <path d="M8 17v-3"></path>
                        </svg>
                    </div>
                    <span>Sales Funnel</span>
                </a>

                <a href="{{ route('settings') }}"
                    class="nav-item {{ request()->routeIs('settings') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path
                                d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z">
                            </path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </div>
                    <span>Settings</span>
                </a>
            </nav>

            <div class="sign-out">
                <a href="{{ route('logout') }}" class="nav-item">
                    <div class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                    </div>
                    <span>Sign Out</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="search-bar">
                    <input type="text" class="search-input" placeholder="Search tournaments, players...">
                </div>

                <div class="user-section">
                    <div class="notification-bell">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        <div class="notification-badge">1</div>
                    </div>

                    <div class="user-profile">
                        <div class="user-avatar">JD</div>
                        <div class="user-info">
                            <div class="user-name">John Doe</div>
                            <div class="user-badge">VIP Member</div>
                        </div>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>
            </div>

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>

</html>
