<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Kelompok 2 - Smart Meeting Room</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        /* ============ GLOBAL VARIABLES ============ */
        :root {
            --bg-main: linear-gradient(135deg, #060919 0%, #0c102b 50%, #13132e 100%);
            --panel-bg: rgba(10, 22, 47, 0.45);
            --panel-border: rgba(0, 163, 255, 0.15);
            --panel-hover: rgba(0, 163, 255, 0.35);
            --neon-blue: #00f0ff;
            --neon-green: #00ffaa;
            --neon-red: #ff3838;
            --text-primary: #f0f3ff;
            --text-dim: rgba(255, 255, 255, 0.45);
            --text-muted: rgba(255, 255, 255, 0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', system-ui, sans-serif;
            background: var(--bg-main);
            color: var(--text-primary);
            min-height: 100vh;
            padding: 16px;
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient Background Glow */
        body::before, body::after {
            content: '';
            position: fixed;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            filter: blur(120px);
            opacity: 0.12;
        }
        body::before { top: -10%; left: -10%; background: var(--neon-blue); }
        body::after { bottom: -10%; right: -10%; background: var(--neon-blue); }

        .container-custom {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* ============ SCROLLBAR ============ */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: rgba(0, 0, 0, 0.2); border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: var(--neon-blue); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--neon-green); }

        /* ============ NAVBAR ============ */
        .navbar-custom {
            background: var(--panel-bg);
            backdrop-filter: blur(16px);
            border-radius: 24px;
            border: 1px solid var(--panel-border);
            padding: 14px 24px;
            margin-bottom: 28px;
            margin-top: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .logo {
            font-size: 30px;
            font-weight: 600;
            background: linear-gradient(90deg, #fff, var(--neon-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
        }
        .logo i {
            -webkit-text-fill-color: var(--neon-blue);
            margin-right: 8px;
        }

        .nav-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            padding: 6px 14px;
            background: rgba(0, 0, 0, 0.4);
            border-radius: 40px;
            border: 1px solid var(--panel-border);
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .nav-badge i { color: var(--neon-green); font-size: 11px; }
        .nav-badge span { color: var(--neon-green); font-weight: 600; }
        .nav-badge:hover {
            border-color: var(--neon-blue);
            transform: translateY(-2px);
        }

        /* ============ KELOMPOK CARD ============ */
        .kelompok-card {
            background: var(--panel-bg);
            backdrop-filter: blur(14px);
            border-radius: 24px;
            padding: 32px;
            text-align: center;
            border: 1px solid var(--panel-border);
            margin-bottom: 28px;
            transition: all 0.4s ease;
        }
        .kelompok-card:hover {
            border-color: var(--panel-hover);
            transform: translateY(-4px);
        }

        .kelompok-icon {
            font-size: 64px;
            color: var(--neon-blue);
            margin-bottom: 16px;
        }

        .kelompok-title {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, var(--neon-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }

        .kelompok-subtitle {
            font-size: 14px;
            color: var(--text-dim);
            letter-spacing: 1px;
        }

        /* ============ ANGGOTA LIST ============ */
        .anggota-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .anggota-item {
            display: flex;
            align-items: center;
            gap: 20px;
            background: var(--panel-bg);
            backdrop-filter: blur(14px);
            border-radius: 20px;
            padding: 20px 24px;
            margin-bottom: 16px;
            border: 1px solid var(--panel-border);
            transition: all 0.3s ease;
        }

        .anggota-item:hover {
            transform: translateX(8px);
            border-color: var(--neon-blue);
            background: rgba(0, 240, 255, 0.08);
        }

        .anggota-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--neon-blue), #0088aa);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            color: white;
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.3);
        }

        .anggota-info {
            flex: 1;
        }

        .anggota-nama {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        .anggota-nim {
            font-size: 13px;
            color: var(--text-dim);
        }

        .anggota-nim i {
            color: var(--neon-blue);
            margin-right: 6px;
        }

        .anggota-icon {
            font-size: 24px;
            color: var(--neon-blue);
            opacity: 0.6;
            transition: all 0.3s ease;
        }

        .anggota-item:hover .anggota-icon {
            opacity: 1;
            transform: translateX(5px);
            color: var(--neon-green);
        }

        /* ============ BACK BUTTON ============ */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--neon-blue), #0088aa);
            border: none;
            padding: 12px 28px;
            border-radius: 40px;
            color: white;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-top: 16px;
        }

        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 240, 255, 0.3);
            color: white;
        }

        /* ============ FOOTER ============ */
        .footer {
            text-align: center;
            margin-top: 32px;
            padding: 20px;
            padding-top: 30px;
            color: var(--text-muted);
            font-size: 13px;
            letter-spacing: 1px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .logo {
                font-size: 20px;
            }

            .kelompok-card {
                padding: 24px;
            }

            .kelompok-title {
                font-size: 22px;
            }

            .kelompok-icon {
                font-size: 48px;
            }

            .anggota-item {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }

            .anggota-avatar {
                width: 70px;
                height: 70px;
                font-size: 28px;
            }

            .anggota-nama {
                font-size: 16px;
            }

            .anggota-nim {
                font-size: 11px;
            }

            .anggota-icon {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="container-custom">
        <!-- Navbar -->
        <div class="navbar-custom d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="logo">
                <i class="fa-solid fa-chart-simple"></i> SMART MEETING ROOM
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="dashboard.html" class="nav-badge" style="text-decoration: none;">
                    <i class="fas fa-home"></i>
                    <span>DASHBOARD</span>
                </a>
            </div>
        </div>

        <!-- Kelompok Card -->
        <div class="kelompok-card">
            <div class="kelompok-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="kelompok-title">KELOMPOK 2</div>
            <div class="kelompok-subtitle">
                <i class="fas fa-microchip"></i> Projek Akhir CoE IoT - Smart Meeting Room
            </div>
        </div>

        <!-- Daftar Anggota -->
        <div class="anggota-list">
            <!-- Anggota 1 -->
            <div class="anggota-item">
                <div class="anggota-avatar">
                    <i class="fas fa-user-astronaut"></i>
                </div>
                <div class="anggota-info">
                    <div class="anggota-nama">Aditiya Afrizaldi</div>
                    <div class="anggota-nim">
                        <i class="fas fa-id-card"></i> 202310130311004
                    </div>
                </div>
                <div class="anggota-icon">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>

            <!-- Anggota 2 -->
            <div class="anggota-item">
                <div class="anggota-avatar">
                    <i class="fa-solid fa-user-nurse"></i>
                </div>
                <div class="anggota-info">
                    <div class="anggota-nama">Ratih Bunga Aprilia Nirwana</div>
                    <div class="anggota-nim">
                        <i class="fas fa-id-card"></i> 202310130311030
                    </div>
                </div>
                <div class="anggota-icon">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>

            <!-- Anggota 3 -->
            <div class="anggota-item">
                <div class="anggota-avatar">
                    <i class="fas fa-user-ninja"></i>
                </div>
                <div class="anggota-info">
                    <div class="anggota-nama">Fahrizal Irfanda Bagaskara</div>
                    <div class="anggota-nim">
                        <i class="fas fa-id-card"></i> 202310130311045
                    </div>
                </div>
                <div class="anggota-icon">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>
        </div>


        <div class="footer">
            <p><i class="fas fa-microchip"></i> Smart Meeting Room | IoT Monitoring System | Kelompok 2</p>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>