<x-guest-layout>
    <style>
        /* Dark Theme Styles */
        .dark-login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        .dark-login-container::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.3) 0%, transparent 70%);
            border-radius: 50%;
            top: -250px;
            left: -250px;
            animation: float 8s ease-in-out infinite;
        }

        .dark-login-container::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(168, 85, 247, 0.3) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -200px;
            right: -200px;
            animation: float 10s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(50px, 50px) scale(1.1); }
        }

        .dark-card {
            max-width: 1200px;
            width: 100%;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            z-index: 1;
        }

        .dark-form-section {
            padding: 60px 50px;
            background: rgba(30, 41, 59, 0.5);
        }

        .dark-logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4); }
            50% { transform: scale(1.05); box-shadow: 0 15px 40px rgba(99, 102, 241, 0.6); }
        }

        .dark-title {
            color: #ffffff;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .dark-subtitle {
            color: #94a3b8;
            font-size: 15px;
        }

        .dark-label {
            display: block;
            color: #e2e8f0;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .dark-input-wrapper {
            position: relative;
        }

        .dark-input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            pointer-events: none;
            z-index: 1;
        }

        .dark-input {
            width: 100%;
            padding: 16px 20px 16px 55px !important;
            background: rgba(30, 41, 59, 0.8) !important;
            border: 2px solid rgba(100, 116, 139, 0.3) !important;
            border-radius: 15px !important;
            color: #ffffff !important;
            font-size: 15px;
            transition: all 0.3s ease;
            outline: none;
        }

        .dark-input:focus {
            border-color: #6366f1 !important;
            background: rgba(30, 41, 59, 1) !important;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1) !important;
        }

        .dark-input::placeholder {
            color: #64748b;
        }

        .dark-checkbox-wrapper {
            display: flex;
            align-items: center;
        }

        .dark-checkbox {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            cursor: pointer;
            accent-color: #6366f1;
        }

        .dark-checkbox-label {
            color: #cbd5e1;
            font-size: 14px;
            margin: 0;
        }

        .dark-forgot-link {
            color: #818cf8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .dark-forgot-link:hover {
            color: #a5b4fc;
        }

        .dark-btn-primary {
            width: 100%;
            padding: 18px !important;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%) !important;
            color: white !important;
            border: none !important;
            border-radius: 15px !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4) !important;
        }

        .dark-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(99, 102, 241, 0.6) !important;
        }

        .dark-divider {
            display: flex;
            align-items: center;
            margin: 30px 0;
        }

        .dark-divider::before,
        .dark-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(100, 116, 139, 0.3);
        }

        .dark-divider span {
            padding: 0 20px;
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
        }

        .dark-btn-secondary {
            width: 100%;
            padding: 18px !important;
            background: transparent !important;
            color: #818cf8 !important;
            border: 2px solid #6366f1 !important;
            border-radius: 15px !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(99, 102, 241, 0.2);
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .dark-btn-secondary:hover {
            background: rgba(99, 102, 241, 0.1) !important;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }

        .dark-illustration {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .dark-illustration::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -100px;
            right: -50px;
            animation: float 6s ease-in-out infinite;
        }

        .dark-illustration::after {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            bottom: -75px;
            left: -30px;
            animation: float 6s ease-in-out infinite;
            animation-delay: 2s;
        }

        .dark-main-icon {
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .dark-badge {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 8px 20px;
            border-radius: 20px;
            color: white;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
            margin: 0 5px;
        }

        .dark-feature-item {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }

        .dark-feature-item:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateX(5px);
        }

        .dark-feature-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .dark-footer-text {
            text-align: center;
            margin-top: 30px;
            color: #64748b;
            font-size: 12px;
        }

        .dark-footer-text a {
            color: #818cf8;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .dark-illustration {
                display: none !important;
            }
            .dark-form-section {
                padding: 40px 30px;
            }
        }
    </style>

    <div class="dark-login-container">
        <div class="dark-card">
            <div class="grid grid-cols-1 md:grid-cols-2">
                {{-- LEFT : FORM --}}
                <div class="dark-form-section">
                    <div class="text-center mb-8">
                        <div class="dark-logo-icon">
                            <svg width="45" height="45" viewBox="0 0 24 24" fill="white">
                                <path d="M12 14L21 9L12 4L3 9L12 14Z"/>
                                <path d="M12 14L18.16 10.58C18.71 12.55 19 14.64 19 16.78C19 17.7 18.93 18.59 18.79 19.46C16.54 20.43 14.07 21 11.5 21C8.93 21 6.46 20.43 4.21 19.46C4.07 18.59 4 17.7 4 16.78C4 14.64 4.29 12.55 4.84 10.58L12 14Z"/>
                            </svg>
                        </div>
                        <h2 class="dark-title">Selamat Datang! 👋</h2>
                        <p class="dark-subtitle">Masuk ke akun Anda untuk melanjutkan</p>
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="dark-label">Email Address</label>
                            <div class="dark-input-wrapper">
                                <div class="dark-input-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 8L10.89 13.26C11.55 13.67 12.45 13.67 13.11 13.26L21 8M5 19H19C20.1 19 21 18.1 21 17V7C21 5.9 20.1 5 19 5H5C3.9 5 3 5.9 3 7V17C3 18.1 3.9 19 5 19Z"/>
                                    </svg>
                                </div>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="dark-input"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="nama@email.com"
                                />
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="dark-label">Password</label>
                            <div class="dark-input-wrapper">
                                <div class="dark-input-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="5" y="11" width="14" height="10" rx="2"/>
                                        <path d="M12 17C12.5523 17 13 16.5523 13 16C13 15.4477 12.5523 15 12 15C11.4477 15 11 15.4477 11 16C11 16.5523 11.4477 17 12 17Z"/>
                                        <path d="M8 11V7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7V11"/>
                                    </svg>
                                </div>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="dark-input"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password Anda"
                                />
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Remember & Forgot Password -->
                        <div class="flex items-center justify-between">
                            <div class="dark-checkbox-wrapper">
                                <input type="checkbox" id="remember_me" name="remember" class="dark-checkbox">
                                <label for="remember_me" class="dark-checkbox-label">Ingat saya</label>
                            </div>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="dark-forgot-link">
                                    Lupa Password?
                                </a>
                            @endif
                        </div>

                        <!-- Login Button -->
                        <button type="submit" class="dark-btn-primary">
                            Masuk ke Dashboard
                        </button>

                        <!-- Divider -->
                        <div class="dark-divider">
                            <span>Belum punya akun?</span>
                        </div>

                        <!-- Register Button -->
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="dark-btn-secondary">
                                Daftar Sekarang
                            </a>
                        @endif
                    </form>

                    <div class="dark-footer-text">
                        Dengan masuk, Anda menyetujui 
                        <a href="#">Syarat & Ketentuan</a> dan 
                        <a href="#">Kebijakan Privasi</a>
                    </div>
                </div>

                {{-- RIGHT : ILLUSTRATION --}}
                <div class="dark-illustration hidden md:flex">
                    <div style="text-align: center; position: relative; z-index: 1; max-width: 400px;">
                        <div class="dark-main-icon">
                            <svg width="80" height="80" viewBox="0 0 24 24" fill="white">
                                <path d="M12 14L21 9L12 4L3 9L12 14Z"/>
                                <path d="M12 14L18.16 10.58C18.71 12.55 19 14.64 19 16.78C19 17.7 18.93 18.59 18.79 19.46C16.54 20.43 14.07 21 11.5 21C8.93 21 6.46 20.43 4.21 19.46C4.07 18.59 4 17.7 4 16.78C4 14.64 4.29 12.55 4.84 10.58L12 14Z"/>
                            </svg>
                        </div>

                        <h2 style="color: white; font-size: 36px; font-weight: 700; margin-bottom: 15px;">PMB Online</h2>
                        <p style="color: rgba(255, 255, 255, 0.9); font-size: 18px; margin-bottom: 25px;">Sistem Penerimaan Mahasiswa Baru</p>

                        <div style="margin-bottom: 40px;">
                            <span class="dark-badge">Cepat</span>
                            <span class="dark-badge">Aman</span>
                            <span class="dark-badge">Modern</span>
                        </div>

                        <div>
                            <div class="dark-feature-item">
                                <div class="dark-feature-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <path d="M12 6V12L16 14"/>
                                    </svg>
                                </div>
                                <div style="text-align: left;">
                                    <h3 style="color: white; font-size: 16px; font-weight: 600; margin-bottom: 3px;">Pendaftaran 24/7</h3>
                                    <p style="color: rgba(255, 255, 255, 0.8); font-size: 13px; margin: 0;">Daftar kapan saja, dimana saja</p>
                                </div>
                            </div>

                            <div class="dark-feature-item">
                                <div class="dark-feature-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                        <path d="M9 12L11 14L15 10"/>
                                        <circle cx="12" cy="12" r="10"/>
                                    </svg>
                                </div>
                                <div style="text-align: left;">
                                    <h3 style="color: white; font-size: 16px; font-weight: 600; margin-bottom: 3px;">Proses Mudah</h3>
                                    <p style="color: rgba(255, 255, 255, 0.8); font-size: 13px; margin: 0;">Langkah sederhana & intuitif</p>
                                </div>
                            </div>

                            <div class="dark-feature-item">
                                <div class="dark-feature-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                        <path d="M18 8C18 6.4087 17.3679 4.88258 16.2426 3.75736C15.1174 2.63214 13.5913 2 12 2C10.4087 2 8.88258 2.63214 7.75736 3.75736C6.63214 4.88258 6 6.4087 6 8C6 15 3 17 3 17H21C21 17 18 15 18 8Z"/>
                                        <path d="M13.73 21C13.5542 21.3031 13.3019 21.5547 12.9982 21.7295C12.6946 21.9044 12.3504 21.9965 12 21.9965C11.6496 21.9965 11.3054 21.9044 11.0018 21.7295C10.6982 21.5547 10.4458 21.3031 10.27 21"/>
                                    </svg>
                                </div>
                                <div style="text-align: left;">
                                    <h3 style="color: white; font-size: 16px; font-weight: 600; margin-bottom: 3px;">Notifikasi Real-time</h3>
                                    <p style="color: rgba(255, 255, 255, 0.8); font-size: 13px; margin: 0;">Update status secara langsung</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>