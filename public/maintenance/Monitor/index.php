<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Fulfillment Dashboard - Glass Morphism</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-color: #00d4ff;
            --secondary-color: #ff00ff;
            --success-color: #00ff88;
            --danger-color: #ff0066;
            --warning-color: #ffaa00;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
            --text-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Prompt', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a0033 50%, #000428 100%);
            color: #fff;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(0, 212, 255, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 0, 255, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(0, 255, 136, 0.2) 0%, transparent 50%);
            animation: backgroundMove 20s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes backgroundMove {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(-20px, -20px) scale(1.1); }
            66% { transform: translate(20px, -10px) scale(0.9); }
        }

        /* Glass Morphism Effect */
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            box-shadow: 
                0 8px 32px 0 rgba(0, 212, 255, 0.1),
                inset 0 0 0 1px rgba(255, 255, 255, 0.1);
        }

        /* Header */
        .header {
            background: rgba(26, 26, 26, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 2px solid var(--primary-color);
            box-shadow: 0 4px 30px rgba(0, 212, 255, 0.3);
        }

        .datetime {
            font-size: 1.75rem;
            color: var(--primary-color);
            font-weight: 700;
            text-shadow: var(--text-shadow);
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from { text-shadow: 0 0 20px rgba(0, 212, 255, 0.5); }
            to { text-shadow: 0 0 30px rgba(0, 212, 255, 0.8), 0 0 40px rgba(0, 212, 255, 0.5); }
        }

        /* Custom Input Styling */
        .date-input {
            background: var(--glass-bg) !important;
            border: 1px solid var(--primary-color) !important;
            color: #fff !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: all 0.3s;
        }

        .date-input:focus {
            background: rgba(0, 212, 255, 0.1) !important;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.5) !important;
            border-color: var(--primary-color) !important;
        }

        /* Buttons */
        .btn-glow {
            background: linear-gradient(135deg, var(--primary-color), #0099cc);
            border: none;
            color: #000;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 212, 255, 0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-glow:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 30px rgba(0, 212, 255, 0.6);
            background: linear-gradient(135deg, #00e5ff, var(--primary-color));
        }

        /* Service Cards */
        .service-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            transform: rotate(45deg);
            transition: all 0.5s;
            opacity: 0;
        }

        .service-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: var(--primary-color);
            box-shadow: 
                0 15px 35px rgba(0, 212, 255, 0.3),
                inset 0 0 0 1px rgba(255, 255, 255, 0.2);
        }

        .service-card:hover::before {
            opacity: 1;
        }

        /* Service Logos */
        .service-logo {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.25rem;
            position: relative;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            transition: all 0.3s;
        }

        .service-logo::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: inherit;
            filter: blur(15px);
            opacity: 0.5;
            z-index: -1;
        }

        .service-card:hover .service-logo {
            transform: scale(1.1) rotate(5deg);
        }

        /* Logo Colors with Gradient */
        .logo-spx { 
            background: linear-gradient(135deg, #ff4444, #ff6666); 
            color: #fff;
        }
        .logo-jt { 
            background: linear-gradient(135deg, #ff0000, #cc0000); 
            color: #fff;
        }
        .logo-flash { 
            background: linear-gradient(135deg, #ffdd00, #ffcc00); 
            color: #000;
        }
        .logo-lex { 
            background: linear-gradient(135deg, #0066cc, #0088ff); 
            color: #fff;
        }
        .logo-dhl { 
            background: linear-gradient(135deg, #ffcc00, #ff9900); 
            color: #d40000;
        }
        .logo-best { 
            background: linear-gradient(135deg, #fff, #f0f0f0); 
            color: #ff0000;
        }
        .logo-kerry { 
            background: linear-gradient(135deg, #ff6600, #ff8833); 
            color: #fff;
        }
        .logo-shopee { 
            background: linear-gradient(135deg, #ff6622, #ff8844); 
            color: #fff;
        }
        .logo-lazada { 
            background: linear-gradient(135deg, #1a0f91, #2a1fb1); 
            color: #fff;
        }
        .logo-tiktok { 
            background: linear-gradient(135deg, #000, #222); 
            color: #fff;
            border: 2px solid #fff;
        }

        /* Data Values */
        .data-value {
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 0.25rem;
        }

        .value-total { 
            color: var(--success-color); 
            text-shadow: 0 0 10px rgba(0, 255, 136, 0.5);
        }
        .value-delivered { 
            color: var(--secondary-color); 
            text-shadow: 0 0 10px rgba(255, 0, 255, 0.5);
        }
        .value-failed { 
            color: var(--danger-color); 
            text-shadow: 0 0 10px rgba(255, 0, 102, 0.5);
        }

        /* Section Headers */
        .section-header {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--primary-color));
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 3s linear infinite;
        }

        @keyframes shine {
            to { background-position: 200% center; }
        }

        /* Summary Cards */
        .summary-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 2px solid var(--secondary-color);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, var(--secondary-color), transparent);
            animation: rotate 4s linear infinite;
            opacity: 0.1;
        }

        @keyframes rotate {
            100% { transform: rotate(360deg); }
        }

        .summary-value {
            font-size: 3.5rem;
            font-weight: 800;
            margin: 1rem 0;
        }

        .percentage {
            font-size: 2rem;
            color: var(--primary-color);
            font-weight: 600;
        }

        /* Warning */
        .warning {
            background: linear-gradient(90deg, var(--danger-color), var(--warning-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2.5rem;
            font-weight: 800;
            text-align: center;
            animation: blink 1s ease-in-out infinite, shake 2s ease-in-out infinite;
        }

        @keyframes blink {
            0%, 50%, 100% { opacity: 1; }
            25%, 75% { opacity: 0.3; }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        /* Data Labels */
        .data-label {
            font-size: 0.875rem;
            color: #fff !important;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }
            .datetime {
                font-size: 1.25rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
            
            .data-value {
                font-size: 1.5rem;
            }
            
            .summary-value {
                font-size: 2.5rem;
            }
            
            .service-logo {
                width: 60px;
                height: 60px;
            }
        }

        /* Loading Animation */
        .loading {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: none;
        }

        .loading.show {
            display: block;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 3px solid var(--glass-border);
            border-top-color: var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        /* Floating Particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: var(--primary-color);
            border-radius: 50%;
            opacity: 0.5;
            animation: float 20s linear infinite;
        }

        @keyframes float {
            from {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.5;
            }
            90% {
                opacity: 0.5;
            }
            to {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Floating Particles -->
    <div class="particles" id="particles"></div>

    <!-- Loading Spinner -->
    <div class="loading" id="loading">
        <div class="spinner"></div>
    </div>

    <!-- Header -->
    <nav class="navbar header py-3">
        <div class="container-fluid">
            <div class="row w-100 align-items-center">
                <div class="col-lg-6 col-md-12 mb-3 mb-lg-0">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="input-group" style="max-width: 200px;">
                            <span class="input-group-text glass border-0">
                                <i class="bi bi-calendar3"></i>
                            </span>
                            <input type="date" class="form-control date-input" id="startDate">
                        </div>
                        <div class="input-group" style="max-width: 200px;">
                            <span class="input-group-text glass border-0">
                                <i class="bi bi-calendar3"></i>
                            </span>
                            <input type="date" class="form-control date-input" id="endDate">
                        </div>
                        <button class="btn btn-glow" onclick="refreshData()">
                            <i class="bi bi-arrow-clockwise me-2"></i>ดึงข้อมูล
                        </button>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 text-lg-end text-center">
                    <div class="datetime" id="currentDateTime">
                        <i class="bi bi-clock me-2"></i>
                        <span id="dateTimeText"></span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <div class="row g-4">
            <!-- Delivery Services Section -->
            <div class="col-xl-6 col-lg-12">
                <div class="glass rounded-4 p-4 h-100">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="bi bi-truck me-3"></i>ขนส่ง
                        </h2>
                    </div>
                    <div class="row g-3">
                        <!-- SPX -->
                        <div class="col-md-6">
                            <div class="service-card h-100">
                                <div class="d-flex align-items-center">
                                    <div class="service-logo">
                                        <img src="BMP/SPX5.png" alt="">
                                    </div>
                                    <div class="flex-fill">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <small class="text-white d-block">ทั้งหมด</small>
                                                <div class="data-value value-total">133</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">แพ็คแล้ว</small>
                                                <div class="data-value value-delivered">114</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">คงเหลือ</small>
                                                <div class="data-value value-failed">19</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- J&T -->
                        <div class="col-md-6">
                            <div class="service-card h-100">
                                <div class="d-flex align-items-center">
                                    <div class="service-logo logo-jt me-3">test</div>
                                    <div class="flex-fill">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <small class="text-white d-block">ทั้งหมด</small>
                                                <div class="data-value value-total">474</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">แพ็คแล้ว</small>
                                                <div class="data-value value-delivered">420</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">คงเหลือ</small>
                                                <div class="data-value value-failed">54</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- FLASH -->
                        <div class="col-md-6">
                            <div class="service-card h-100">
                                <div class="d-flex align-items-center">
                                    <div class="service-logo logo-flash me-3">FLASH</div>
                                    <div class="flex-fill">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <small class="text-white d-block">ทั้งหมด</small>
                                                <div class="data-value value-total">90</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">แพ็คแล้ว</small>
                                                <div class="data-value value-delivered">67</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">คงเหลือ</small>
                                                <div class="data-value value-failed">23</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- LEX -->
                        <div class="col-md-6">
                            <div class="service-card h-100">
                                <div class="d-flex align-items-center">
                                    <div class="service-logo logo-lex me-3">LEX</div>
                                    <div class="flex-fill">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <small class="text-white d-block">ทั้งหมด</small>
                                                <div class="data-value value-total">17</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">แพ็คแล้ว</small>
                                                <div class="data-value value-delivered">9</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">คงเหลือ</small>
                                                <div class="data-value value-failed">8</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- DHL -->
                        <div class="col-md-6">
                            <div class="service-card h-100">
                                <div class="d-flex align-items-center">
                                    <div class="service-logo logo-dhl me-3">DHL</div>
                                    <div class="flex-fill">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <small class="text-white d-block">ทั้งหมด</small>
                                                <div class="data-value value-total">0</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">แพ็คแล้ว</small>
                                                <div class="data-value value-delivered">0</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">คงเหลือ</small>
                                                <div class="data-value value-failed">0</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- BEST -->
                        <div class="col-md-6">
                            <div class="service-card h-100">
                                <div class="d-flex align-items-center">
                                    <div class="service-logo logo-best me-3">BEST</div>
                                    <div class="flex-fill">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <small class="text-white d-block">ทั้งหมด</small>
                                                <div class="data-value value-total">0</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">แพ็คแล้ว</small>
                                                <div class="data-value value-delivered">0</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">คงเหลือ</small>
                                                <div class="data-value value-failed">0</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Kerry -->
                        <div class="col-md-6">
                            <div class="service-card h-100">
                                <div class="d-flex align-items-center">
                                    <div class="service-logo logo-kerry me-3">Kerry</div>
                                    <div class="flex-fill">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <small class="text-white d-block">ทั้งหมด</small>
                                                <div class="data-value value-total">0</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">แพ็คแล้ว</small>
                                                <div class="data-value value-delivered">0</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">คงเหลือ</small>
                                                <div class="data-value value-failed">0</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- E-commerce Section -->
            <div class="col-xl-6 col-lg-12">
                <div class="glass rounded-4 p-4 h-100">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="bi bi-shop me-3"></i>ช่องทางขาย
                        </h2>
                    </div>
                    <div class="row g-3">
                        <!-- Shopee -->
                        <div class="col-md-6">
                            <div class="service-card h-100">
                                <div class="d-flex align-items-center">
                                    <div class="service-logo logo-shopee me-3">
                                        <i class="bi bi-bag-fill"></i>
                                    </div>
                                    <div class="flex-fill">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <small class="text-white d-block">ทั้งหมด</small>
                                                <div class="data-value value-total">195</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">แพ็คแล้ว</small>
                                                <div class="data-value value-delivered">157</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">คงเหลือ</small>
                                                <div class="data-value value-failed">38</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Lazada -->
                        <div class="col-md-6">
                            <div class="service-card h-100">
                                <div class="d-flex align-items-center">
                                    <div class="service-logo logo-lazada me-3">Laz</div>
                                    <div class="flex-fill">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <small class="text-white d-block">ทั้งหมด</small>
                                                <div class="data-value value-total">28</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">แพ็คแล้ว</small>
                                                <div class="data-value value-delivered">19</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">คงเหลือ</small>
                                                <div class="data-value value-failed">9</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- TikTok -->
                        <div class="col-md-6">
                            <div class="service-card h-100">
                                <div class="d-flex align-items-center">
                                    <div class="service-logo logo-tiktok me-3">
                                        <i class="bi bi-music-note-beamed"></i>
                                    </div>
                                    <div class="flex-fill">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <small class="text-white d-block">ทั้งหมด</small>
                                                <div class="data-value value-total">491</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">แพ็คแล้ว</small>
                                                <div class="data-value value-delivered">434</div>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-white d-block">คงเหลือ</small>
                                                <div class="data-value value-failed">57</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="glass rounded-4 p-4">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="bi bi-bar-chart-fill me-3"></i>สรุปผล
                        </h2>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="summary-card">
                                <h5 class="text-white mb-3">
                                    <i class="bi bi-box-seam me-2"></i>ทั้งหมด
                                </h5>
                                <div class="summary-value value-total">714</div>
								 <div class="percentage">100%</div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-success" style="width: 100%; background: var(--secondary-color);"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="summary-card">
                                <h5 class="text-white mb-3">
                                    <i class="bi bi-check-circle me-2"></i>แพ็คแล้ว
                                </h5>
                                <div class="summary-value value-delivered">610</div>
                                <div class="percentage">85%</div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar" style="width: 85%; background: var(--secondary-color);"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="summary-card">
                                <h5 class="text-white mb-3">
                                    <i class="bi bi-exclamation-triangle me-2"></i>คงเหลือ
                                </h5>
                                <div class="summary-value value-failed">104</div>
                                <div class="percentage">15%</div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-danger" style="width: 15%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="warning mt-4" id="warningMessage">
                        <i class="bi bi-exclamation-diamond-fill me-2"></i>Warning!
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 50;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 20 + 's';
                particle.style.animationDuration = (Math.random() * 20 + 20) + 's';
                particlesContainer.appendChild(particle);
            }
        }

        // Update current date and time
        function updateDateTime() {
            const now = new Date();
            const options = {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
                timeZone: 'Asia/Bangkok'
            };
            
            const formatter = new Intl.DateTimeFormat('th-TH', options);
            const parts = formatter.formatToParts(now);
            
            let dateStr = '';
            parts.forEach(part => {
                if (part.type === 'day') dateStr += part.value + '/';
                else if (part.type === 'month') dateStr += part.value + '/';
                else if (part.type === 'year') dateStr += part.value + ' ';
                else if (part.type === 'hour') dateStr += '(' + getDayName(now) + ') ' + part.value + ':';
                else if (part.type === 'minute') dateStr += part.value + ':';
                else if (part.type === 'second') dateStr += part.value;
            });
            
            document.getElementById('dateTimeText').textContent = 'อัพเดตล่าสุด : ' + dateStr;
        }

        function getDayName(date) {
            const days = ['อาทิตย์', 'จันทร์', 'อังคาร', 'พุธ', 'พฤหัส', 'ศุกร์', 'เสาร์'];
            return days[date.getDay()];
        }

        // Refresh data function
        function refreshData() {
            const loading = document.getElementById('loading');
            loading.classList.add('show');
            
            // Simulate data refresh
            setTimeout(() => {
                updateDateTime();
                loading.classList.remove('show');
                
                // Show/hide warning based on percentage
                const warningElement = document.getElementById('warningMessage');
                const remainingPercentage = 15; // This would be calculated from actual data
                
                if (remainingPercentage > 10) {
                    warningElement.style.display = 'block';
                } else {
                    warningElement.style.display = 'none';
                }
                
                // Show success toast
                showToast('ข้อมูลอัพเดตเรียบร้อยแล้ว', 'success');
            }, 1500);
        }

        // Toast notification
        function showToast(message, type = 'info') {
            const toastHtml = `
                <div class="toast align-items-center text-white bg-${type} border-0" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="bi bi-check-circle-fill me-2"></i>${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            `;
            
            const toastContainer = document.createElement('div');
            toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
            toastContainer.innerHTML = toastHtml;
            document.body.appendChild(toastContainer);
            
            const toast = new bootstrap.Toast(toastContainer.querySelector('.toast'));
            toast.show();
            
            setTimeout(() => toastContainer.remove(), 5000);
        }

        // Auto refresh every 5 minutes
        setInterval(refreshData, 300000);

        // Update time every second
        setInterval(updateDateTime, 1000);

        // Initial setup
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            updateDateTime();
            
            // Set default dates
            const today = new Date();
            const endDate = new Date(today);
            endDate.setDate(endDate.getDate() + 2);
            
            document.getElementById('startDate').valueAsDate = today;
            document.getElementById('endDate').valueAsDate = endDate;
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            if (e.key === 'F5' || (e.ctrlKey && e.key === 'r')) {
                e.preventDefault();
                refreshData();
            }
            
            if (e.key === 'F11') {
                e.preventDefault();
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen();
                } else {
                    document.exitFullscreen();
                }
            }
        });

        // Add hover sound effect (optional)
        document.querySelectorAll('.service-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                // Optional: Add sound effect here
            });
        });

        // Dynamic theme switching (optional)
        let isDarkTheme = true;
        function toggleTheme() {
            isDarkTheme = !isDarkTheme;
            if (!isDarkTheme) {
                document.body.style.background = 'linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%)';
                document.body.style.color = '#333';
            } else {
                document.body.style.background = 'linear-gradient(135deg, #0a0a0a 0%, #1a0033 50%, #000428 100%)';
                document.body.style.color = '#fff';
            }
        }
    </script>
</body>
</html>