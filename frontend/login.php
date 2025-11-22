<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema DMC - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #000;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
            perspective: 1000px;
        }

        /* Fondo animado épico */
        body::before {
            content: '';
            position: absolute;
            inset: -100%;
            background: 
                conic-gradient(from 0deg at 50% 50%, #0d47a1 0deg, #1976d2 60deg, #42a5f5 120deg, #009688 180deg, #0d47a1 240deg, #1976d2 300deg, #0d47a1 360deg);
            animation: rotate 15s linear infinite;
            opacity: 0.4;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg) scale(2); }
            100% { transform: rotate(360deg) scale(2); }
        }

        body::after {
            content: '';
            position: absolute;
            inset: 0;
            background: 
                repeating-linear-gradient(0deg, transparent, transparent 50px, rgba(13, 71, 161, 0.3) 50px, rgba(13, 71, 161, 0.3) 52px),
                repeating-linear-gradient(90deg, transparent, transparent 50px, rgba(13, 71, 161, 0.3) 50px, rgba(13, 71, 161, 0.3) 52px);
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .particles {
            position: absolute;
            inset: 0;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: white;
            border-radius: 50%;
            box-shadow: 0 0 10px white;
            animation: particle 8s linear infinite;
        }

        @keyframes particle {
            0% { transform: translate(0, 100vh) scale(0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translate(var(--tx), -100vh) scale(1); opacity: 0; }
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            position: relative;
            z-index: 10;
            animation: appear 1s ease-out;
        }

        @keyframes appear {
            0% { opacity: 0; transform: scale(0.8) rotateX(20deg); }
            100% { opacity: 1; transform: scale(1) rotateX(0deg); }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(40px);
            border-radius: 32px;
            padding: 50px 45px;
            box-shadow: 
                0 40px 120px rgba(13, 71, 161, 0.6),
                0 0 0 1px rgba(255, 255, 255, 0.1),
                inset 0 0 80px rgba(13, 71, 161, 0.2);
            border: 2px solid transparent;
            background-clip: padding-box;
            position: relative;
            transform-style: preserve-3d;
            transition: all 0.3s ease;
        }

        .login-card::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 32px;
            padding: 2px;
            background: linear-gradient(45deg, #0d47a1, #1976d2, #42a5f5, #009688, #0d47a1);
            background-size: 300% 300%;
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            animation: borderGlow 4s linear infinite;
            z-index: -1;
        }

        @keyframes borderGlow {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .login-card::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 32px;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
            pointer-events: none;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 45px;
            position: relative;
            z-index: 2;
        }

        .logo-container {
            position: relative;
            display: inline-block;
            margin-bottom: 25px;
        }

        .logo-imagen {
            width: 120px;
            height: 120px;
            border-radius: 28px;
            box-shadow: 
                0 20px 60px rgba(13, 71, 161, 0.8),
                0 0 40px rgba(66, 165, 245, 0.6);
            animation: logoFloat 4s ease-in-out infinite;
            border: 4px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 2;
        }

        @keyframes logoFloat {
            0%, 100% { transform: translateY(0px) rotateZ(0deg); }
            25% { transform: translateY(-15px) rotateZ(-5deg); }
            75% { transform: translateY(-15px) rotateZ(5deg); }
        }

        .logo-container::before {
            content: '';
            position: absolute;
            inset: -15px;
            border-radius: 50%;
            border: 3px solid rgba(13, 71, 161, 0.5);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0; }
        }

        .company-name {
            font-size: 36px;
            font-weight: 700;
            background: linear-gradient(135deg, #42a5f5, #1976d2, #0d47a1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
            letter-spacing: -1px;
            text-shadow: 0 0 30px rgba(66, 165, 245, 0.5);
            animation: titleGlow 3s ease-in-out infinite;
        }

        @keyframes titleGlow {
            0%, 100% { filter: brightness(1); }
            50% { filter: brightness(1.3); }
        }

        .company-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 16px;
            font-weight: 500;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        .alert {
            border-radius: 16px;
            font-size: 14px;
            padding: 16px 20px;
            margin-bottom: 25px;
            border: none;
            animation: alertShake 0.5s, alertGlow 2s infinite;
            position: relative;
            z-index: 2;
            background: rgba(229, 57, 53, 0.9);
            color: white;
            box-shadow: 0 8px 32px rgba(229, 57, 53, 0.4);
        }

        @keyframes alertShake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px) rotate(-2deg); }
            75% { transform: translateX(10px) rotate(2deg); }
        }

        @keyframes alertGlow {
            0%, 100% { box-shadow: 0 8px 32px rgba(229, 57, 53, 0.4); }
            50% { box-shadow: 0 8px 40px rgba(229, 57, 53, 0.8); }
        }

        .input-group {
            margin-bottom: 25px;
            position: relative;
            z-index: 2;
        }

        .input-group-text {
            background: linear-gradient(135deg, #0d47a1, #1976d2);
            border: none;
            color: white;
            font-size: 22px;
            border-radius: 16px 0 0 16px;
            padding: 16px 20px;
            box-shadow: 0 4px 15px rgba(13, 71, 161, 0.4);
        }

        .form-control {
            border: 2px solid rgba(66, 165, 245, 0.3);
            border-left: none;
            border-radius: 0 16px 16px 0;
            padding: 16px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-control:focus {
            border-color: #42a5f5;
            box-shadow: 0 0 0 4px rgba(66, 165, 245, 0.2), 0 0 30px rgba(66, 165, 245, 0.4);
            outline: none;
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .btn-login {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #0d47a1, #1976d2, #42a5f5, #009688);
            background-size: 300% 300%;
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            box-shadow: 0 15px 40px rgba(13, 71, 161, 0.6);
            position: relative;
            z-index: 2;
            letter-spacing: 1px;
            text-transform: uppercase;
            animation: btnPulse 3s ease-in-out infinite;
        }

        @keyframes btnPulse {
            0%, 100% { background-position: 0% 50%; transform: translateY(0); }
            50% { background-position: 100% 50%; transform: translateY(-2px); }
        }

        .btn-login:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 20px 60px rgba(13, 71, 161, 0.8);
            animation: none;
            background-position: 100% 50%;
        }

        .btn-login:active {
            transform: translateY(-2px) scale(0.98);
        }

        .role-indicator {
            margin-top: 35px;
            padding: 20px 22px;
            background: rgba(66, 165, 245, 0.15);
            border-radius: 16px;
            text-align: center;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.8;
            box-shadow: 0 8px 32px rgba(13, 71, 161, 0.3);
            position: relative;
            z-index: 2;
            border: 1px solid rgba(66, 165, 245, 0.3);
        }

        .role-indicator b {
            color: #42a5f5;
            font-weight: 600;
            text-shadow: 0 0 10px rgba(66, 165, 245, 0.5);
        }

        @media (hover: hover) {
            .login-card:hover {
                transform: scale(1.02);
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 40px 30px;
            }
            .company-name {
                font-size: 30px;
            }
            .logo-imagen {
                width: 100px;
                height: 100px;
            }
        }

        .side-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 5;
            animation: floatLogo 6s ease-in-out infinite;
        }

        .side-logo img {
            width: 550px;
            height: 550px;
            object-fit: contain;
            border-radius: 40px;
            border: 6px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            box-shadow:
            0 60px 150px rgba(13, 71, 161, 0.9),
            0 0 180px rgba(66, 165, 245, 0.7),
            inset 0 0 50px rgba(255, 255, 255, 0.25);
            transform-style: preserve-3d;
            animation: floatLogo 7s ease-in-out infinite, rotateLogo 16s linear infinite;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
    }

        .side-logo img::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(
            120deg,
            rgba(255, 255, 255, 0.2) 0%,
            rgba(255, 255, 255, 0.6) 50%,
            rgba(255, 255, 255, 0.2) 100%
    );
            transform: skewX(-25deg);
            animation: shineEffect 6s ease-in-out infinite;
        }

        @keyframes shineEffect {
            0% { left: -100%; opacity: 0; }
            30% { opacity: 1; }
            50% { left: 130%; opacity: 1; }
            100% { left: 130%; opacity: 0; }
        }

        @keyframes floatLogo {
            0%, 100% { transform: translateY(-50%) translateX(0); }
            50% { transform: translateY(-55%) translateX(15px); }
        }

        @keyframes rotateLogo {
            0% { transform: rotateY(0deg); }
            100% { transform: rotateY(360deg); }
        }

        .side-logo img:hover {
            transform: scale(1.2) rotateY(25deg);
            box-shadow:
            0 70px 180px rgba(66, 165, 245, 1),
            0 0 250px rgba(13, 71, 161, 0.9);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .side-logo {
            display: none;
    }
}

        .main-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 120px;
            width: 100%;
            height: 100vh;
            position: relative;
            z-index: 10;
        }

@media (max-width: 992px) {
    .main-wrapper {
        flex-direction: column;
        gap: 50px;
        height: auto;
        padding: 60px 0;
    }
}

.side-logo {
  transform: translateY(20px); /* baja ligeramente el logo */
}

@keyframes floatLogo {
  0%, 100% { transform: translateY(20px) translateX(0); }
  50% { transform: translateY(10px) translateX(15px); }
}

    </style>
</head>

<body>
    <div class="particles">
        <div class="particle" style="left: 10%; animation-delay: 0s; --tx: 20px;"></div>
        <div class="particle" style="left: 20%; animation-delay: 1s; --tx: -30px;"></div>
        <div class="particle" style="left: 30%; animation-delay: 2s; --tx: 40px;"></div>
        <div class="particle" style="left: 40%; animation-delay: 0.5s; --tx: -20px;"></div>
        <div class="particle" style="left: 50%; animation-delay: 1.5s; --tx: 30px;"></div>
        <div class="particle" style="left: 60%; animation-delay: 2.5s; --tx: -40px;"></div>
        <div class="particle" style="left: 70%; animation-delay: 0.8s; --tx: 25px;"></div>
        <div class="particle" style="left: 80%; animation-delay: 1.8s; --tx: -35px;"></div>
        <div class="particle" style="left: 90%; animation-delay: 2.2s; --tx: 45px;"></div>
    </div>

    <!-- CONTENEDOR CENTRAL -->
    <div class="main-wrapper">
        <div class="side-logo">
            <img src="../assets/img/Logo de Sistema DMC 3.png" alt="Logo Sistema DMC">
        </div>

        <div class="login-container">
            <div class="login-card" id="loginCard">
                <div class="logo-section">
                    <div class="logo-container">
                        <img src="../assets/img/mina.gif" class="logo-imagen" alt="Logo Minas">
                    </div>
                    <h2 class="company-name">Sistema DMC</h2>
                    <p class="company-subtitle">Sistema de Desempeño y Medición de Costos</p>
                </div>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <form action="../backend/auth.php" method="POST">
                    <div class="input-group">
                        <span class="input-group-text">🧑🏻</span>
                        <input type="text" name="usuario" class="form-control" placeholder="Nombre de usuario" required>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text">🔑</span>
                        <input type="password" name="clave" class="form-control" placeholder="Contraseña" required>
                    </div>
                    <button type="submit" class="btn-login">Iniciar sesión</button>
                </form>

                <div class="role-indicator">
                    Acceso autorizado solo para: <b>Gerente General</b>, <b>Contador</b> y <b>Asistente Contable</b>
                </div>
            </div>
        </div>
    </div>
</body>

</html>




