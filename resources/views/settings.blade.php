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

        /* Page Header */
        .page-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 40px;
        }

        .header-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            box-shadow: 0 8px 20px rgba(212, 165, 116, 0.3);
        }

        .header-content h1 {
            color: #fff;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header-content p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 15px;
        }

        /* Tab Navigation */
        .tabs-navigation {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 8px;
            display: flex;
            gap: 8px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .tabs-navigation::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        .tab-button {
            flex: 1;
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.6);
            padding: 14px 20px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .tab-button:hover {
            color: rgba(255, 255, 255, 0.8);
            background: rgba(255, 255, 255, 0.05);
        }

        .tab-button.active {
            background: rgba(138, 43, 226, 0.4);
            color: #fff;
            box-shadow: 0 4px 12px rgba(138, 43, 226, 0.3);
        }

        /* Settings Card */
        .settings-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .settings-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        /* Tab Content */
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .section-title {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-subtitle {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            margin-bottom: 35px;
        }

        /* Form Elements */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            color: #fff;
            font-size: 14px;
            font-weight: 600;
        }

        .form-input,
        .form-textarea {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
            transition: all 0.3s ease;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .form-input:focus,
        .form-textarea:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(212, 165, 116, 0.5);
            box-shadow: 0 0 0 3px rgba(212, 165, 116, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-hint {
            color: rgba(255, 255, 255, 0.5);
            font-size: 13px;
        }

        .character-count {
            color: rgba(255, 255, 255, 0.5);
            font-size: 12px;
            margin-top: 5px;
        }

        /* Save Button */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 35px;
        }

        .btn-save {
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            color: #2d1b4e;
            border: none;
            padding: 14px 35px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212, 165, 116, 0.4);
        }

        /* Information Tab */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        /* Profile Image Tab */
        .avatar-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 25px;
            margin-bottom: 40px;
        }

        .avatar-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(212, 165, 116, 0.2);
            border: 4px solid rgba(212, 165, 116, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            position: relative;
            overflow: hidden;
        }

        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-actions {
            display: flex;
            gap: 15px;
        }

        .btn-upload,
        .btn-remove {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #fff;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-upload:hover,
        .btn-remove:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(212, 165, 116, 0.5);
        }

        .btn-remove {
            border-color: rgba(248, 113, 113, 0.3);
        }

        .btn-remove:hover {
            background: rgba(248, 113, 113, 0.1);
            border-color: rgba(248, 113, 113, 0.5);
        }

        /* Social Media Tab */
        .social-links-grid {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .social-input-group {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .social-icon {
            width: 50px;
            height: 50px;
            background: rgba(212, 165, 116, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .social-input-wrapper {
            flex: 1;
        }

        .social-label {
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        /* Settings Sections */
        .settings-section {
            margin-bottom: 35px;
        }

        .settings-section:last-child {
            margin-bottom: 0;
        }

        .settings-item {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .settings-item-info h4 {
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .settings-item-info p {
            color: rgba(255, 255, 255, 0.5);
            font-size: 13px;
        }

        /* Toggle Switch */
        .toggle-switch {
            position: relative;
            width: 52px;
            height: 28px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.1);
            transition: 0.3s;
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 4px;
            bottom: 3px;
            background: white;
            transition: 0.3s;
            border-radius: 50%;
        }

        input:checked+.toggle-slider {
            background: linear-gradient(135deg, #d4a574 0%, #b8935f 100%);
            border-color: #d4a574;
        }

        input:checked+.toggle-slider:before {
            transform: translateX(24px);
        }

        @media (max-width: 768px) {

            .form-grid,
            .info-grid {
                grid-template-columns: 1fr;
            }

            .tabs-navigation {
                flex-wrap: wrap;
            }

            .tab-button {
                flex: 1 1 45%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-icon">👤</div>
            <div class="header-content">
                <h1>User Settings</h1>
                <p>Manage your profile, personal information, and social links</p>
            </div>
        </div>

        <!-- Tabs Navigation -->
        <div class="tabs-navigation">
            <button class="tab-button active" data-tab="profile">Profile</button>
            <button class="tab-button" data-tab="information">Information</button>
            <button class="tab-button" data-tab="profile-image">Profile Image</button>
            <button class="tab-button" data-tab="social-media">Social Media</button>
        </div>

        <!-- Settings Card -->
        <div class="settings-card">
            <!-- Profile Tab -->
            <div class="tab-content active" id="profile">
                <h2 class="section-title">Public Profile</h2>
                <p class="section-subtitle">This information will be visible to other players</p>

                <form>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-input" value="JohnDoe99" placeholder="Enter username">
                            <span class="form-hint">This is your unique identifier on the platform</span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Display Name</label>
                            <input type="text" class="form-input" value="John Doe" placeholder="Enter display name">
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Tagline</label>
                            <input type="text" class="form-input" value="Never underestimate a good nil bid"
                                placeholder="Enter your tagline" maxlength="60">
                            <span class="character-count">34/60 characters</span>
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Bio</label>
                            <textarea class="form-textarea" placeholder="Tell other players about yourself" maxlength="300">Spades enthusiast since 2018. 3x tournament champion.</textarea>
                            <span class="character-count">53/300 characters</span>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save">
                            💾 Save Profile
                        </button>
                    </div>
                </form>
            </div>

            <!-- Information Tab -->
            <div class="tab-content" id="information">
                <h2 class="section-title">Personal Information</h2>
                <p class="section-subtitle">Update your personal details and contact information</p>

                <form>
                    <div class="info-grid">
                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-input" value="John" placeholder="Enter first name">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-input" value="Doe" placeholder="Enter last name">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-input" value="john.doe@example.com" placeholder="Enter email">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-input" value="+1 (555) 123-4567" placeholder="Enter phone">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Country</label>
                            <input type="text" class="form-input" value="United States" placeholder="Enter country">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Language</label>
                            <select class="form-input">
                                <option>English</option>
                                <option>Spanish</option>
                                <option>French</option>
                                <option>German</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save">
                            💾 Save Information
                        </button>
                    </div>
                </form>
            </div>

            <!-- Profile Image Tab -->
            <div class="tab-content" id="profile-image">
                <h2 class="section-title">Profile Picture</h2>
                <p class="section-subtitle">Upload or change your profile picture</p>

                <div class="avatar-section">
                    <div class="avatar-preview">
                        👤
                    </div>
                    <div class="avatar-actions">
                        <button class="btn-upload">📤 Upload Image</button>
                        <button class="btn-remove">🗑 Remove</button>
                    </div>
                    <p class="form-hint">Recommended size: 400x400px. Max file size: 5MB</p>
                </div>

                <div class="settings-section">
                    <h3 class="section-title" style="font-size: 18px; margin-bottom: 20px;">Avatar Settings</h3>

                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h4>Show avatar in games</h4>
                            <p>Display your profile picture during gameplay</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h4>Show avatar in leaderboards</h4>
                            <p>Display your profile picture on leaderboard rankings</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        💾 Save Changes
                    </button>
                </div>
            </div>

            <!-- Social Media Tab -->
            <div class="tab-content" id="social-media">
                <h2 class="section-title">Social Media Links</h2>
                <p class="section-subtitle">Connect your social media profiles to share with other players</p>

                <form>
                    <div class="social-links-grid">
                        <div class="social-input-group">
                            <div class="social-icon">📘</div>
                            <div class="social-input-wrapper">
                                <label class="social-label">Facebook</label>
                                <input type="text" class="form-input" placeholder="https://facebook.com/yourprofile">
                            </div>
                        </div>

                        <div class="social-input-group">
                            <div class="social-icon">🐦</div>
                            <div class="social-input-wrapper">
                                <label class="social-label">Twitter</label>
                                <input type="text" class="form-input" placeholder="https://twitter.com/yourhandle">
                            </div>
                        </div>

                        <div class="social-input-group">
                            <div class="social-icon">📷</div>
                            <div class="social-input-wrapper">
                                <label class="social-label">Instagram</label>
                                <input type="text" class="form-input" placeholder="https://instagram.com/yourprofile">
                            </div>
                        </div>

                        <div class="social-input-group">
                            <div class="social-icon">🎮</div>
                            <div class="social-input-wrapper">
                                <label class="social-label">Twitch</label>
                                <input type="text" class="form-input" placeholder="https://twitch.tv/yourchannel">
                            </div>
                        </div>

                        <div class="social-input-group">
                            <div class="social-icon">▶️</div>
                            <div class="social-input-wrapper">
                                <label class="social-label">YouTube</label>
                                <input type="text" class="form-input" placeholder="https://youtube.com/yourchannel">
                            </div>
                        </div>

                        <div class="social-input-group">
                            <div class="social-icon">🎵</div>
                            <div class="social-input-wrapper">
                                <label class="social-label">TikTok</label>
                                <input type="text" class="form-input" placeholder="https://tiktok.com/@yourhandle">
                            </div>
                        </div>
                    </div>

                    <div class="settings-section" style="margin-top: 35px;">
                        <h3 class="section-title" style="font-size: 18px; margin-bottom: 20px;">Privacy Settings</h3>

                        <div class="settings-item">
                            <div class="settings-item-info">
                                <h4>Show social links on profile</h4>
                                <p>Allow other players to see your social media links</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save">
                            💾 Save Social Links
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Tab switching functionality
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all tabs and buttons
                document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(content => content.classList.remove(
                    'active'));

                // Add active class to clicked button
                this.classList.add('active');

                // Show corresponding tab content
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });

        // Character counter for tagline
        const taglineInput = document.querySelector('input[maxlength="60"]');
        if (taglineInput) {
            taglineInput.addEventListener('input', function() {
                const counter = this.nextElementSibling;
                counter.textContent = `${this.value.length}/60 characters`;
            });
        }

        // Character counter for bio
        const bioTextarea = document.querySelector('textarea[maxlength="300"]');
        if (bioTextarea) {
            bioTextarea.addEventListener('input', function() {
                const counter = this.nextElementSibling;
                counter.textContent = `${this.value.length}/300 characters`;
            });
        }
    </script>
@endsection
