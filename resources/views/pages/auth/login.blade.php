<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>LOGIN - SIM AKREDITASI</title>
    <meta content="Sistem Informasi Akreditasi" name="description">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    <style>
        :root {
            --uis-green: #00A551;
            --uis-yellow: #FFF742;
            --text-dark: #2c415d;
        }

        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Building Background */
        .bg-image {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("{{ asset('assets/img/gedunguis.JPG') }}") no-repeat center center;
            background-size: cover;
            z-index: 1;
        }

        /* Flipped Overlay: Darker gradient to reduce glare and improve focus */
        .bg-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(-90deg, 
                rgba(255, 255, 255, 0.95) 0%, 
                rgba(255, 255, 255, 0.6) 30%, 
                rgba(0, 40, 20, 0.4) 100%); /* Added deep green tint at the far left */
            z-index: 2;
        }

        #network-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 3;
            pointer-events: none;
        }

        .login-wrapper {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
            padding: 0 8%;
        }

        .narrative-section {
            flex: 1;
            max-width: 600px;
            color: #ffffff;
            animation: fadeInLeft 1s ease-out;
            padding: 45px;
            /* Darker, professional deep-green glassmorphism */
            background: rgba(0, 60, 30, 0.75); 
            backdrop-filter: blur(15px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            margin-right: 50px;
        }

        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .narrative-section h2 {
            font-size: 40px;
            font-weight: 800;
            margin-bottom: 25px;
            line-height: 1.2;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .narrative-section h2 span {
            display: block;
            color: var(--uis-yellow);
        }

        .narrative-section p {
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 35px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 400;
        }

        .feature-list {
            list-style: none;
            padding: 0;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 18px;
            font-size: 16px;
            font-weight: 600;
            color: #ffffff;
        }

        .feature-item i {
            width: 26px;
            height: 26px;
            background: var(--uis-green);
            color: white;
            border-radius: 8px; /* Slightly squared for a modern look */
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            flex-shrink: 0;
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            border-radius: 12px;
            padding: 45px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.12);
            animation: fadeInRight 0.8s ease-out;
            border-top: 5px solid var(--uis-green);
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .logo-section {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo-section img {
            max-height: 70px;
            margin-bottom: 15px;
        }

        .title-section h1 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
            text-transform: uppercase;
            line-height: 1.4;
            margin-bottom: 30px;
            letter-spacing: 0.5px;
            text-align: center;
        }

        .login-label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .input-group-custom {
            margin-bottom: 20px;
        }

        .form-control-custom {
            width: 100%;
            padding: 12px 18px;
            border: 1px solid #e1e8ef;
            border-radius: 8px;
            font-size: 15px;
            color: #333;
            transition: all 0.3s;
            background: #fdfdfd;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--uis-green);
            box-shadow: 0 0 0 4px rgba(0, 165, 81, 0.1);
            background: #ffffff;
        }

        .remember-forgot {
            display: flex;
            align-items: center;
            margin-top: -10px;
            margin-bottom: 25px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            font-size: 13px;
            font-weight: 600;
            color: #7a869a;
            cursor: pointer;
        }

        .remember-me input {
            margin-right: 8px;
            width: 16px;
            height: 16px;
        }

        .btn-signin {
            background-color: var(--uis-green);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px;
            width: 100%;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(0, 165, 81, 0.2);
            transition: all 0.3s;
            cursor: pointer;
        }

        .btn-signin:hover {
            background-color: #008a44;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(0, 165, 81, 0.3);
        }

        .forgot-password {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--uis-green);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .forgot-password:hover {
            color: #008a44;
            text-decoration: underline;
        }

        @media (max-width: 991px) {
            .bg-overlay {
                background: rgba(255, 255, 255, 0.95); /* Brighter for mobile focus */
            }
            .login-wrapper {
                padding: 0 5%;
                justify-content: center;
            }
            .narrative-section {
                display: none; /* Hide narrative on mobile as requested */
            }
            .login-card {
                max-width: 100%;
                margin-right: 0;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            }
        }
    </style>
</head>

<body>

    <div class="bg-image"></div>
    <div class="bg-overlay"></div>
    <canvas id="network-canvas"></canvas>

    <div class="login-wrapper">
        <!-- Narrative Section Left -->
        <div class="narrative-section">
            <h2>Melangkah Menuju <span>Keunggulan Akademik</span></h2>
            <p>Sistem Informasi Akreditasi Terpadu Universitas Ibnu Sina dirancang untuk meningkatkan standar kualitas melalui tata kelola data yang transparan, akurat, dan terintegrasi.</p>
            
            <ul class="feature-list">
                <li class="feature-item"><i>✓</i> Penjaminan Mutu Berkelanjutan</li>
                <li class="feature-item"><i>✓</i> Manajemen Data Akreditasi Terpusat</li>
                <li class="feature-item"><i>✓</i> Efisiensi Proses Pelaporan & Audit</li>
                <li class="feature-item"><i>✓</i> Integrasi Standar Nasional Pendidikan</li>
            </ul>
        </div>

        <!-- Login Card Right -->
        <div class="login-card">
            <div class="logo-section">
                <img src="{{ asset('assets/img/logouis.png') }}" alt="Logo UIS">
            </div>
            <div class="title-section">
                <h1>Sistem Informasi Akreditasi<br>Universitas Ibnu Sina</h1>
            </div>

            <form action="{{ route('login.process') }}" method="POST">
                @csrf
                <div class="input-group-custom">
                    <label class="login-label">Login</label>
                    <input type="email" name="email" class="form-control-custom @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback d-block" style="font-size: 12px; margin-top: 5px;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="input-group-custom">
                    <input type="password" name="password" id="passwordInput" class="form-control-custom @error('password') is-invalid @enderror" placeholder="Password" required>
                    @error('password')
                        <div class="invalid-feedback d-block" style="font-size: 12px; margin-top: 5px;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="remember-forgot">
                    <label class="remember-me">
                        <input type="checkbox" id="showPassword">
                        show password
                    </label>
                </div>

                <button type="submit" class="btn-signin">Sign In</button>

                <a href="#" class="forgot-password">Forgot your password?</a>
            </form>
        </div>
    </div>

    <script>
        // Show Password Toggle
        const passwordInput = document.getElementById('passwordInput');
        const showPasswordCheckbox = document.getElementById('showPassword');

        showPasswordCheckbox.addEventListener('change', function() {
            if (this.checked) {
                passwordInput.type = 'text';
            } else {
                passwordInput.type = 'password';
            }
        });

        // Network Animation Logic
        const canvas = document.getElementById('network-canvas');
        const ctx = canvas.getContext('2d');

        let particles = [];
        const particleCount = 100;
        const maxDistance = 180;
        let dpr = window.devicePixelRatio || 1;

        function init() {
            canvas.width = window.innerWidth * dpr;
            canvas.height = window.innerHeight * dpr;
            ctx.scale(dpr, dpr);
            
            canvas.style.width = window.innerWidth + 'px';
            canvas.style.height = window.innerHeight + 'px';

            particles = [];
            for (let i = 0; i < particleCount; i++) {
                particles.push({
                    x: Math.random() * window.innerWidth,
                    y: Math.random() * window.innerHeight,
                    vx: (Math.random() - 0.5) * 0.4,
                    vy: (Math.random() - 0.5) * 0.4,
                    baseSize: Math.random() * 1.5 + 1.5,
                    pulseSpeed: Math.random() * 0.05 + 0.02,
                    angle: Math.random() * Math.PI * 2
                });
            }
        }

        function animate() {
            const width = window.innerWidth;
            const height = window.innerHeight;
            
            ctx.clearRect(0, 0, width, height);

            particles.forEach((p, i) => {
                p.x += p.vx;
                p.y += p.vy;
                p.angle += p.pulseSpeed;

                if (p.x < 0 || p.x > width) p.vx *= -1;
                if (p.y < 0 || p.y > height) p.vy *= -1;

                // Pulsing size based on sine wave
                const pulseSize = p.baseSize + Math.sin(p.angle) * 1.5;

                // Nodes changed to UIS Yellow (#FFF742)
                ctx.fillStyle = 'rgba(255, 247, 66, 0.9)'; 
                ctx.beginPath();
                ctx.arc(p.x, p.y, pulseSize, 0, Math.PI * 2);
                ctx.fill();

                for (let j = i + 1; j < particles.length; j++) {
                    const p2 = particles[j];
                    const dist = Math.hypot(p.x - p2.x, p.y - p2.y);

                    if (dist < maxDistance) {
                        // Brighter and more visible green lines
                        const opacity = 0.6 * (1 - dist / maxDistance); 
                        ctx.strokeStyle = `rgba(0, 165, 81, ${opacity})`;
                        ctx.lineWidth = 1.3; 
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(p2.x, p2.y);
                        ctx.stroke();
                    }
                }
            });

            requestAnimationFrame(animate);
        }

        window.addEventListener('resize', init);
        init();
        animate();
    </script>

</body>

</html>

