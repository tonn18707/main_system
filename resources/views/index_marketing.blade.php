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
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="icon" type="image/png" href="{{ asset('myfavicon.ico') }}">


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
            font-weight: bold;
            border: 1px solid #000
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

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(-20px, -20px) scale(1.1);
            }

            66% {
                transform: translate(20px, -10px) scale(0.9);
            }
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
            from {
                text-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
            }

            to {
                text-shadow: 0 0 30px rgba(0, 212, 255, 0.8), 0 0 40px rgba(0, 212, 255, 0.5);
            }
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

        .section-header-total {
            text-align: center;
            margin-top: 2rem;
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
            to {
                background-position: 200% center;
            }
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
            100% {
                transform: rotate(360deg);
            }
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

        .success {
            background: linear-gradient(90deg, var(--success-color), var(--warning-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2.5rem;
            font-weight: 800;
            text-align: center;
            animation: blink 1s ease-in-out infinite, shake 2s ease-in-out infinite;
        }

        @keyframes blink {

            0%,
            50%,
            100% {
                opacity: 1;
            }

            25%,
            75% {
                opacity: 0.3;
            }
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-5px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(5px);
            }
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
            100% {
                transform: rotate(360deg);
            }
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

        /* .btn-group{
        transform: translateY(-4.5px);

        } */
        .detaildate {
            display: flex;
        }

        @media (max-width: 1600px) {
            .detaildate {
                width: 735px !important;
            }
        }

        @media (max-width: 1024px) {
            .btn-group {
                transform: translateY(-60px);
                margin-left: 450px;
            }

            .d-block,
            .m-text {
                color: #000 !important;
            }

            .detaildate {
                display: none;
            }
        }


        @media (max-width: 500px) {
            .btn-group {
                transform: translateY(0px) !important;
                margin-left: 30px !important;
            }

            .navbar {
                height: 200px !important;
            }

            .detaildate {
                display: none;
            }

        }

        .navbar {
            height: 80px;
        }

        .trans {
            transform: translateY(4px);
        }



        #pageLoader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: transparent;
            color: #00d4ff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.3s ease;
        }

        #pageLoader .spinner {
            width: 50px;
            height: 50px;
            border: 6px solid #ccc;
            border-top: 6px solid #00d4ff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <!-- Floating Particles -->
    <div class="particles" id="particles"></div>

    <!-- Loading Spinner -->
    {{-- <div class="loading" id="loading">
        <div class="spinner"></div>
    </div> --}}
    <!-- Loading Overlay -->
    <div id="pageLoader" style="display: none;">
        <div class="spinner"></div>
        <p>กำลังโหลดข้อมูล...</p>
    </div>


    <!-- Header -->
    <nav class="navbar header py-3">
        <div class="container-fluid">
            <div class="row w-100 align-items-center">
                <div class="col-lg-12 col-md-12 mb-3 mb-lg-0 col-md-8" id="btn-nav">
                    <div class="d-flex flex-wrap align-items-center gap-3 trans">
                        <div class="input-group" style="max-width: 200px;">
                            {{-- <span class="input-group-text glass border-0">
                                <i class="bi bi-calendar3"></i>
                            </span> --}}
                            <input type="date" class="form-control date-input" id="startDate">
                        </div>
                        <div class="input-group" style="max-width: 200px;">
                            {{-- <span class="input-group-text glass border-0">
                                <i class="bi bi-calendar3"></i>
                            </span> --}}
                            <input type="date" class="form-control date-input" id="endDate">
                        </div>
                        {{-- <button class="btn btn-glow" data-page="query" onclick="refreshData('ALL')">
                            <i class="bi bi-arrow-clockwise me-2"></i>ดึงข้อมูล
                        </button> --}}
                        <div class="pack-count" style="font-size:27px;">
                            <div class="input-select-revno">
                                <label for="">แพ็คครั้งที่</label>
                                <select id="min-select">
                                    <option value="0" selected>0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                </select>

                                <label for="max">ถึง</label>
                                <select id="max-select">
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6" selected>6</option>
                                </select>
                            </div>
                        </div>
                        <div class="btn-group">
                            <button class="btn btn-glow" data-page="ALL" onclick="refreshData('ALL')">ALL</button>
                            <button class="btn btn-glow" data-page="MP" onclick="refreshData('MP')">MP</button>
                            <button class="btn btn-glow" data-page="CRM" onclick="refreshData('CRM')">CRM</button>
                        </div>
                        <div class="detaildate" style="width: 800px; font-size:27px;">
                            <div class="input-group" style="max-width: 300px; gap:15px;">
                                {{-- <span class="input-group-text glass border-0">
                                <i class="bi bi-calendar3"></i>
                            </span> --}}
                                <label for="">วันที่แพ็ค</label>
                                {{-- <input type="date" class="form-control date-input" id="startDate"> --}}
                                <div class="datepack" id="datepack"></div>
                            </div>
                            <div class="type-date" style="max-width: 500px; gap:35px; display:flex;">
                                <label id="weekdayLabel" style="max-width: 200px;">วัน ...</label>
                                <div class="time-pack"id="realtimeClock" style="max-width: 300px;">--:--:--</div>
                            </div>

                        </div>
                    </div>
                </div>
                {{-- <div class="col-lg-6 col-md-12 text-lg-end text-center">
                    <div class="datetime" id="currentDateTime">
                        <i class="bi bi-clock me-2"></i>
                        <span id="dateTimeText"></span>
                    </div>
                </div> --}}
            </div>
        </div>
    </nav>
    <div class="test">
    </div>
    <!-- Main Content -->
    @if ($page == 'ALL')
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
                                        <!-- <div class="service-logo logo-spx me-3">eeeeeee</div> -->
                                        <img src={{ asset('img/BMP/SPX5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataALL['SPX']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataALL['SPX']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataALL['SPX']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataALL['SPX']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- J&T -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-jt me-3">J&T</div> -->
                                        <img src={{ asset('img/BMP/JT5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataALL['J&T']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataALL['J&T']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataALL['J&T']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataALL['J&T']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- FLASH -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-flash me-3">FLASH</div> -->
                                        <img src={{ asset('img/BMP/FLASH5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataALL['FLASH']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataALL['FLASH']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataALL['FLASH']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataALL['FLASH']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- LEX -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-lex me-3">LEX</div> -->
                                        <img src={{ asset('img/BMP/LEX5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataALL['LEX']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataALL['LEX']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataALL['LEX']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataALL['LEX']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- DHL -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-dhl me-3">DHL</div> -->
                                        <img src={{ asset('img/BMP/DHL5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataALL['DHL']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataALL['DHL']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataALL['DHL']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataALL['DHL']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- BEST -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-best me-3">BEST</div> -->
                                        <img src={{ asset('img/BMP/BEST5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataALL['BEST']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataALL['BEST']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataALL['BEST']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataALL['BEST']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Kerry -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-kerry me-3">Kerry</div> -->
                                        <img src={{ asset('img/BMP/KERRY5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataALL['KERRY']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataALL['KERRY']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataALL['KERRY']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataALL['KERRY']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- thai post -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-kerry me-3">Kerry</div> -->
                                        <img src={{ asset('img/BMP/thai_post.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataALL['KERRY']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataALL['KERRY']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataALL['KERRY']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataALL['KERRY']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- NOVA post -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-kerry me-3">Kerry</div> -->
                                        <img src={{ asset('img/BMP/NOVA7.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataALL['NOVA']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataALL['NOVA']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataALL['NOVA']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataALL['NOVA']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- other post -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-kerry me-3">Kerry</div> -->
                                        <img src={{ asset('img/BMP/SO_OTHER.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($orTherShipping))
                                                    @foreach ($orTherShipping as $data_orther)
                                                        <div class="col-4">
                                                            <small class="text-white d-block">ทั้งหมด</small>
                                                            <div class="data-value value-total">
                                                                {{ $data_orther['total'] }}</div>
                                                        </div>
                                                        <div class="col-4">
                                                            <small class="text-white d-block">แพ็ค</small>
                                                            <div class="data-value value-delivered">
                                                                {{ $data_orther['packed'] }}</div>
                                                        </div>
                                                        <div class="col-4">
                                                            <small class="text-white d-block">เหลือ</small>
                                                            <div class="data-value value-failed">
                                                                {{ $data_orther['remaining'] }}</div>
                                                        </div>
                                                    @endforeach
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            0</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            0</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            0</div>
                                                    </div>
                                                @endif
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
                                            <!-- <i class="bi bi-bag-fill"></i> -->
                                            <img src={{ asset('img/BMP/shopee.png') }} alt="" height="65"
                                                width="65">
                                        </div>
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($SaleschannelsdataALL['SHOPEE']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $SaleschannelsdataALL['SHOPEE']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $SaleschannelsdataALL['SHOPEE']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $SaleschannelsdataALL['SHOPEE']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Lazada -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-lazada me-3">Laz</div> -->
                                        <img src={{ asset('img/BMP/lazada.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($SaleschannelsdataALL['LAZADA']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $SaleschannelsdataALL['LAZADA']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $SaleschannelsdataALL['LAZADA']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $SaleschannelsdataALL['LAZADA']['remaining'] }}</div>
                                                    </div>
                                                @endif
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
                                            <!-- <i class="bi bi-music-note-beamed"></i> -->
                                            <img src={{ asset('img/BMP/tiktok.png') }} alt="" height="65"
                                                width="65">
                                        </div>
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($SaleschannelsdataALL['TIKTOK']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $SaleschannelsdataALL['TIKTOK']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $SaleschannelsdataALL['TIKTOK']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $SaleschannelsdataALL['TIKTOK']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <div class="service-logo logo-tiktok me-3">
                                            <!-- <i class="bi bi-music-note-beamed"></i> -->
                                            <img src={{ asset('img/BMP/AMAZE.png') }} alt="" height="65"
                                                width="65" style="border-radius: 50px;">
                                        </div>
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($SaleschannelsdataALL['AMAZE']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $SaleschannelsdataALL['AMAZE']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $SaleschannelsdataALL['AMAZE']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $SaleschannelsdataALL['AMAZE']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <div class="service-logo logo-tiktok me-3">
                                            <!-- <i class="bi bi-music-note-beamed"></i> -->
                                            <img src={{ asset('img/BMP/SO_CRM5.png') }} alt="" height="65"
                                                width="65">
                                        </div>
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($SaleschannelsdataALL['CRM']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $SaleschannelsdataALL['CRM']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $SaleschannelsdataALL['CRM']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $SaleschannelsdataALL['CRM']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Summary Section -->
                        <div class="col-12">
                            {{-- <div class="glass rounded-4 p-4"> --}}
                            @if (isset($SaleschannelsdataALL['Total']))
                                <div class="section-header-total">
                                    <h2 class="section-title">
                                        <i class="bi bi-bar-chart-fill me-3"></i>สรุปผล
                                    </h2>
                                </div>
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="summary-card">
                                            <h5 class="text-white mb-3 m-text">
                                                <i class="bi bi-box-seam me-2 m-text"></i>ทั้งหมด
                                            </h5>
                                            <div class="summary-value value-total">
                                                {{ $SaleschannelsdataALL['Total']['total'] }}
                                            </div>
                                            <div class="percentage">100%</div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-success"
                                                    style="width: 100%; background: var(--secondary-color);"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="summary-card">
                                            <h5 class="text-white mb-3 m-text">
                                                <i class="bi bi-check-circle me-2 m-text"></i>แพ็คแล้ว
                                            </h5>
                                            <div class="summary-value value-delivered">
                                                {{ $SaleschannelsdataALL['Total']['packed'] }}
                                            </div>
                                            <div class="percentage">
                                                {{ $SaleschannelsdataALL['Total']['packPercentage'] }}%
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar"
                                                    style="width:{{ $SaleschannelsdataALL['Total']['packPercentage'] }}%; background: var(--secondary-color);">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="summary-card">
                                            <h5 class="text-white mb-3 m-text">
                                                <i class="bi bi-exclamation-triangle me-2 m-text"></i>คงเหลือ
                                            </h5>
                                            <div class="summary-value value-failed">
                                                {{ $SaleschannelsdataALL['Total']['remaining'] }}
                                            </div>
                                            <div class="percentage">
                                                {{ $SaleschannelsdataALL['Total']['remainingPercentage'] }}%
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-danger"
                                                    style="width:{{ $SaleschannelsdataALL['Total']['remainingPercentage'] }}%;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="warning mt-4" id="warningMessage">
                                    <i class="bi bi-exclamation-diamond-fill me-2"></i>Warning!
                                </div>
                            @endif
                            {{-- </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif()
    @if ($page == 'MP')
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
                                        <!-- <div class="service-logo logo-spx me-3">eeeeeee</div> -->
                                        <img src={{ asset('img/BMP/SPX5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataMP['SPX']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataMP['SPX']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataMP['SPX']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataMP['SPX']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- J&T -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-jt me-3">J&T</div> -->
                                        <img src={{ asset('img/BMP/JT5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataMP['J&T']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataMP['J&T']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataMP['J&T']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataMP['J&T']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- FLASH -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-flash me-3">FLASH</div> -->
                                        <img src={{ asset('img/BMP/FLASH5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataMP['FLASH']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataMP['FLASH']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataMP['FLASH']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataMP['FLASH']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- LEX -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-lex me-3">LEX</div> -->
                                        <img src={{ asset('img/BMP/LEX5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataMP['LEX']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataMP['LEX']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataMP['LEX']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataMP['LEX']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- DHL -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-dhl me-3">DHL</div> -->
                                        <img src={{ asset('img/BMP/DHL5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataMP['DHL']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataMP['DHL']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataMP['DHL']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataMP['DHL']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- BEST -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-best me-3">BEST</div> -->
                                        <img src={{ asset('img/BMP/BEST5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataMP['BEST']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataMP['BEST']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataMP['BEST']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataMP['BEST']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Kerry -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-kerry me-3">Kerry</div> -->
                                        <img src={{ asset('img/BMP/KERRY5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataMP['KERRY']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataMP['KERRY']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataMP['KERRY']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataMP['KERRY']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- thai post -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-kerry me-3">Kerry</div> -->
                                        <img src={{ asset('img/BMP/thai_post.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataMP['KERRY']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataMP['KERRY']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataMP['KERRY']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataMP['KERRY']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- NOVA post -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-kerry me-3">Kerry</div> -->
                                        <img src={{ asset('img/BMP/NOVA7.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataMP['NOVA']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataMP['NOVA']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataMP['NOVA']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataMP['NOVA']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- other post -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-kerry me-3">Kerry</div> -->
                                        <img src={{ asset('img/BMP/SO_OTHER.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($orTherShipping))
                                                    @foreach ($orTherShipping as $data_orther)
                                                        <div class="col-4">
                                                            <small class="text-white d-block">ทั้งหมด</small>
                                                            <div class="data-value value-total">
                                                                {{ $data_orther['total'] }}</div>
                                                        </div>
                                                        <div class="col-4">
                                                            <small class="text-white d-block">แพ็ค</small>
                                                            <div class="data-value value-delivered">
                                                                {{ $data_orther['packed'] }}</div>
                                                        </div>
                                                        <div class="col-4">
                                                            <small class="text-white d-block">เหลือ</small>
                                                            <div class="data-value value-failed">
                                                                {{ $data_orther['remaining'] }}</div>
                                                        </div>
                                                    @endforeach
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            0</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            0</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            0</div>
                                                    </div>
                                                @endif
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
                                            <!-- <i class="bi bi-bag-fill"></i> -->
                                            <img src={{ asset('img/BMP/shopee.png') }} alt="" height="65"
                                                width="65">
                                        </div>
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($SaleschannelsdataMP['SHOPEE']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $SaleschannelsdataMP['SHOPEE']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $SaleschannelsdataMP['SHOPEE']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $SaleschannelsdataMP['SHOPEE']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Lazada -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-lazada me-3">Laz</div> -->
                                        <img src={{ asset('img/BMP/lazada.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($SaleschannelsdataMP['LAZADA']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $SaleschannelsdataMP['LAZADA']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $SaleschannelsdataMP['LAZADA']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $SaleschannelsdataMP['LAZADA']['remaining'] }}</div>
                                                    </div>
                                                @endif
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
                                            <!-- <i class="bi bi-music-note-beamed"></i> -->
                                            <img src={{ asset('img/BMP/tiktok.png') }} alt="" height="65"
                                                width="65">
                                        </div>
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($SaleschannelsdataMP['TIKTOK']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $SaleschannelsdataMP['TIKTOK']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $SaleschannelsdataMP['TIKTOK']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $SaleschannelsdataMP['TIKTOK']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <div class="service-logo logo-tiktok me-3">
                                            <!-- <i class="bi bi-music-note-beamed"></i> -->
                                            <img src={{ asset('img/BMP/AMAZE.png') }} alt="" height="65"
                                                width="65" style="border-radius: 50px;">
                                        </div>
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($SaleschannelsdataMP['AMAZE']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $SaleschannelsdataMP['AMAZE']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $SaleschannelsdataMP['AMAZE']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $SaleschannelsdataMP['AMAZE']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            {{-- <div class="glass rounded-4 p-4"> --}}
                            @if (isset($SaleschannelsdataMP['Total']))
                                <div class="section-header-total">
                                    <h2 class="section-title">
                                        <i class="bi bi-bar-chart-fill me-3"></i>สรุปผล
                                    </h2>
                                </div>
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="summary-card">
                                            <h5 class="text-white mb-3 m-text">
                                                <i class="bi bi-box-seam me-2 m-text"></i>ทั้งหมด
                                            </h5>
                                            <div class="summary-value value-total">
                                                {{ $SaleschannelsdataMP['Total']['totalAll'] }}
                                            </div>
                                            <div class="percentage">100%</div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-success"
                                                    style="width: 100%; background: var(--secondary-color);"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="summary-card">
                                            <h5 class="text-white mb-3 m-text">
                                                <i class="bi bi-check-circle me-2 m-text"></i>แพ็คแล้ว
                                            </h5>
                                            <div class="summary-value value-delivered">
                                                {{ $SaleschannelsdataMP['Total']['packedAll'] }}
                                            </div>
                                            <div class="percentage">
                                                {{ $SaleschannelsdataMP['Total']['packPercentageAll'] }}%
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar"
                                                    style="width:{{ $SaleschannelsdataMP['Total']['packPercentageAll'] }}%; background: var(--secondary-color);">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="summary-card">
                                            <h5 class="text-white mb-3 m-text">
                                                <i class="bi bi-exclamation-triangle me-2 m-text"></i>คงเหลือ
                                            </h5>
                                            <div class="summary-value value-failed">
                                                {{ $SaleschannelsdataMP['Total']['remainingAll'] }}
                                            </div>
                                            <div class="percentage">
                                                {{ $SaleschannelsdataMP['Total']['remainingPercentageAll'] }}%
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-danger"
                                                    style="width:{{ $SaleschannelsdataMP['Total']['remainingPercentageAll'] }}%;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="warning mt-4" id="warningMessage">
                                    <i class="bi bi-exclamation-diamond-fill me-2"></i>Warning!
                                </div>
                            @endif
                            {{-- </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif()
    @if ($page == 'CRM')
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
                                        <!-- <div class="service-logo logo-spx me-3">eeeeeee</div> -->
                                        <img src={{ asset('img/BMP/SPX5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataCRM['SPX']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataCRM['SPX']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataCRM['SPX']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataCRM['SPX']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- J&T -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-jt me-3">J&T</div> -->
                                        <img src={{ asset('img/BMP/JT5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataCRM['J&T']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataCRM['J&T']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataCRM['J&T']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataCRM['J&T']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- FLASH -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-flash me-3">FLASH</div> -->
                                        <img src={{ asset('img/BMP/FLASH5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataCRM['FLASH']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataCRM['FLASH']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataCRM['FLASH']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataCRM['FLASH']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- LEX -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-lex me-3">LEX</div> -->
                                        <img src={{ asset('img/BMP/LEX5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataCRM['LEX']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataCRM['LEX']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataCRM['LEX']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataCRM['LEX']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- DHL -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-dhl me-3">DHL</div> -->
                                        <img src={{ asset('img/BMP/DHL5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataCRM['DHL']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataCRM['DHL']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataCRM['DHL']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataCRM['DHL']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- BEST -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-best me-3">BEST</div> -->
                                        <img src={{ asset('img/BMP/BEST5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataCRM['BEST']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataCRM['BEST']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataCRM['BEST']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataCRM['BEST']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Kerry -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-kerry me-3">Kerry</div> -->
                                        <img src={{ asset('img/BMP/KERRY5.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataCRM['KERRY']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataCRM['KERRY']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataCRM['KERRY']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataCRM['KERRY']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- thai post -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-kerry me-3">Kerry</div> -->
                                        <img src={{ asset('img/BMP/thai_post.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataCRM['KERRY']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataCRM['KERRY']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataCRM['KERRY']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataCRM['KERRY']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-kerry me-3">Kerry</div> -->
                                        <img src={{ asset('img/BMP/NOVA7.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($shippingDataCRM['NOVA']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $shippingDataCRM['NOVA']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $shippingDataCRM['NOVA']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $shippingDataCRM['NOVA']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- other post -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="service-logo logo-kerry me-3">Kerry</div> -->
                                        <img src={{ asset('img/BMP/SO_OTHER.png') }} alt="" height="65"
                                            width="65">
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($orTherShipping))
                                                    @foreach ($orTherShipping as $data_orther)
                                                        <div class="col-4">
                                                            <small class="text-white d-block">ทั้งหมด</small>
                                                            <div class="data-value value-total">
                                                                {{ $data_orther['total'] }}</div>
                                                        </div>
                                                        <div class="col-4">
                                                            <small class="text-white d-block">แพ็ค</small>
                                                            <div class="data-value value-delivered">
                                                                {{ $data_orther['packed'] }}</div>
                                                        </div>
                                                        <div class="col-4">
                                                            <small class="text-white d-block">เหลือ</small>
                                                            <div class="data-value value-failed">
                                                                {{ $data_orther['remaining'] }}</div>
                                                        </div>
                                                    @endforeach
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            0</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            0</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            0</div>
                                                    </div>
                                                @endif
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
                            <!-- CRM -->
                            <div class="col-md-6">
                                <div class="service-card h-100">
                                    <div class="d-flex align-items-center">
                                        <div class="service-logo logo-tiktok me-3">
                                            <!-- <i class="bi bi-music-note-beamed"></i> -->
                                            <img src={{ asset('img/BMP/SO_CRM5.png') }} alt=""
                                                height="65" width="65">
                                        </div>
                                        <div class="flex-fill">
                                            <div class="row text-center">
                                                @if (isset($SaleschannelsdataCRM['CRM']))
                                                    <div class="col-4">
                                                        <small class="text-white d-block">ทั้งหมด</small>
                                                        <div class="data-value value-total">
                                                            {{ $SaleschannelsdataCRM['CRM']['total'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">แพ็ค</small>
                                                        <div class="data-value value-delivered">
                                                            {{ $SaleschannelsdataCRM['CRM']['packed'] }}</div>
                                                    </div>
                                                    <div class="col-4">
                                                        <small class="text-white d-block">เหลือ</small>
                                                        <div class="data-value value-failed">
                                                            {{ $SaleschannelsdataCRM['CRM']['remaining'] }}</div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            {{-- <div class="glass rounded-4 p-4"> --}}
                            @if (isset($SaleschannelsdataCRM['Total']))
                                <div class="section-header-total">
                                    <h2 class="section-title">
                                        <i class="bi bi-bar-chart-fill me-3"></i>สรุปผล
                                    </h2>
                                </div>
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="summary-card">
                                            <h5 class="text-white mb-3 m-text">
                                                <i class="bi bi-box-seam me-2 m-text"></i>ทั้งหมด
                                            </h5>
                                            <div class="summary-value value-total">
                                                {{ $SaleschannelsdataCRM['Total']['total'] }}
                                            </div>
                                            <div class="percentage">100%</div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-success"
                                                    style="width: 100%; background: var(--secondary-color);"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="summary-card">
                                            <h5 class="text-white mb-3 m-text">
                                                <i class="bi bi-check-circle me-2 m-text"></i>แพ็คแล้ว
                                            </h5>
                                            <div class="summary-value value-delivered">
                                                {{ $SaleschannelsdataCRM['Total']['packed'] }}
                                            </div>
                                            <div class="percentage">
                                                {{ $SaleschannelsdataCRM['Total']['packPercentage'] }}%
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar"
                                                    style="width:{{ $SaleschannelsdataCRM['Total']['packPercentage'] }}%; background: var(--secondary-color);">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="summary-card">
                                            <h5 class="text-white mb-3 m-text">
                                                <i class="bi bi-exclamation-triangle me-2 m-text"></i>คงเหลือ
                                            </h5>
                                            <div class="summary-value value-failed">
                                                {{ $SaleschannelsdataCRM['Total']['remaining'] }}
                                            </div>
                                            <div class="percentage">
                                                {{ $SaleschannelsdataCRM['Total']['remainingPercentage'] }}%
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-danger"
                                                    style="width:{{ $SaleschannelsdataCRM['Total']['remainingPercentage'] }}%;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="warning mt-4" id="warningMessage">
                                    <i class="bi bi-exclamation-diamond-fill me-2"></i>Warning!
                                </div>
                            @endif
                            {{-- </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif()
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
        // function updateDateTime() {
        //     const now = new Date();
        //     const options = {
        //         year: 'numeric',
        //         month: '2-digit',
        //         day: '2-digit',
        //         hour: '2-digit',
        //         minute: '2-digit',
        //         second: '2-digit',
        //         hour12: false,
        //         timeZone: 'Asia/Bangkok'
        //     };

        //     const formatter = new Intl.DateTimeFormat('th-TH', options);
        //     const parts = formatter.formatToParts(now);

        //     let dateStr = '';
        //     parts.forEach(part => {
        //         if (part.type === 'day') dateStr += part.value + '/';
        //         else if (part.type === 'month') dateStr += part.value + '/';
        //         else if (part.type === 'year') dateStr += part.value + ' ';
        //         else if (part.type === 'hour') dateStr += '(' + getDayName(now) + ') ' + part.value + ':';
        //         else if (part.type === 'minute') dateStr += part.value + ':';
        //         else if (part.type === 'second') dateStr += part.value;
        //     });

        //     document.getElementById('dateTimeText').textContent = 'อัพเดตล่าสุด : ' + dateStr;
        // }



        function getDayName(date) {
            const days = ['อาทิตย์', 'จันทร์', 'อังคาร', 'พุธ', 'พฤหัส', 'ศุกร์', 'เสาร์'];
            return days[date.getDay()];
        }

        let minSelect = document.getElementById('min-select');
        let maxSelect = document.getElementById('max-select');
        minSelect.addEventListener('change', () => {
            localStorage.setItem('minSelect', minSelect.value);
        });

        maxSelect.addEventListener('change', () => {
            localStorage.setItem('maxSelect', maxSelect.value);
        });
        let minSelect_str = localStorage.getItem('minSelect');
        let maxSelect_str = localStorage.getItem('maxSelect');

        // console.log(minSelect_str, maxSelect_str);

        if (minSelect_str && maxSelect_str) {
            //  console.log('have');
            minSelect.value = minSelect_str;
            maxSelect.value = maxSelect_str;
        } else {
            // console.log('dont have');
            minSelect.value = 0;
            maxSelect.value = 6;
        }

        // Refresh data function
        function refreshData(page) {
            let expireMinutes = 60;
            let now = new Date();
            //const loading = document.getElementById('loading');
            //loading.classList.add('show');
            let currentParams = new URLSearchParams(window.location.search);
            let currentStart = currentParams.get('start_date');
            let currentEnd = currentParams.get('end_date');
            let currentPage = currentParams.get('page');
            let start = document.getElementById('startDate').value;
            let end = document.getElementById('endDate').value;

            // let start = document.getElementById('startDate').value;
            // let end = document.getElementById('endDate').value;
            let buttons = document.querySelectorAll('.btn-glow');
            buttons.forEach(button => button.classList.remove('active'));


            let activeButton = document.querySelector(`button[data-page="${page}"]`);
            if (activeButton) {
                let pageValue = activeButton.getAttribute('data-page');
                //console.log('in if active'+pageValue);
                let data_active = {
                    value: pageValue,
                    expiry: now.getTime() + expireMinutes * 60 * 1000
                };
                localStorage.setItem('activePage', JSON.stringify(data_active));
                activeButton.classList.add('active');
            } else {
                // ถ้าไม่เจอ page ปัจจุบัน → ใส่ active ให้ปุ่ม ALL
                const defaultButton = document.querySelector('button[data-page="ALL"]');
                const pageValue = defaultButton.getAttribute('data-page');
                //console.log('in else active'+defaultButton);
                let data_active = {
                    value: pageValue,
                    expiry: now.getTime() + expireMinutes * 60 * 1000
                };
                localStorage.setItem('activePage', JSON.stringify(data_active));
                if (defaultButton) {
                    defaultButton.classList.add('active');
                }
            }

            if (start || end) {
                document.getElementById('pageLoader').style.display = 'flex';
                // document.getElementById('pageLoader').style.display = 'flex';
                let data_start = {
                    value: start,
                    expiry: now.getTime() + expireMinutes * 60 * 1000
                };
                let data_end = {
                    value: end,
                    expiry: now.getTime() + expireMinutes * 60 * 1000
                };
                localStorage.setItem('startDate', JSON.stringify(data_start));
                localStorage.setItem('endDate', JSON.stringify(data_end));
                let reverstJson = localStorage.getItem('activePage');
                let page = JSON.parse(reverstJson);
                const url =
                    `/telesale?start_date=${encodeURIComponent(start)}&end_date=${encodeURIComponent(end)}&page=${encodeURIComponent(page.value)}&minSelect=${encodeURIComponent(minSelect.value)}&maxSelect=${encodeURIComponent(maxSelect.value)}`;
                window.location.href = url;
            } else {
                if (currentStart || currentEnd || currentPage) {

                    document.getElementById('pageLoader').style.display = 'flex';
                    let data_start = {
                        value: currentStart,
                        expiry: now.getTime() + expireMinutes * 60 * 1000
                    };
                    let data_end = {
                        value: currentEnd,
                        expiry: now.getTime() + expireMinutes * 60 * 1000
                    };
                    localStorage.setItem('startDate', JSON.stringify(data_start));
                    localStorage.setItem('endDate', JSON.stringify(data_end));
                    page = currentPage;
                    const url =
                        `/telesale?start_date=${encodeURIComponent(currentStart)}&end_date=${encodeURIComponent(currentEnd)}&page=${encodeURIComponent(page.value)}&minSelect=${encodeURIComponent(minSelect.value)}&maxSelect=${encodeURIComponent(maxSelect.value)}`;
                    window.location.href = url;
                } else {
                    let today = new Date();
                    start = today.toISOString().split('T')[0];
                    end = today.toISOString().split('T')[0];
                    page = "ALL";
                    document.getElementById('pageLoader').style.display = 'flex';
                    let data_start = {
                        value: start,
                        expiry: now.getTime() + expireMinutes * 60 * 1000
                    };
                    let data_end = {
                        value: end,
                        expiry: now.getTime() + expireMinutes * 60 * 1000
                    };
                    localStorage.setItem('startDate', JSON.stringify(data_start));
                    localStorage.setItem('endDate', JSON.stringify(data_end));
                    const url =
                        `/telesale?start_date=${encodeURIComponent(start)}&end_date=${encodeURIComponent(end)}&page=${encodeURIComponent(page)}&minSelect=${encodeURIComponent(minSelect.value)}&maxSelect=${encodeURIComponent(maxSelect.value)}`;
                    window.location.href = url;
                }
            }

            // const urlParams = new URLSearchParams(window.location.search);
            // const page = urlParams.get('page') || 'ALL';


            // Simulate data refresh
            setTimeout(() => {
                // updateDateTime();
                // loading.classList.remove('show');


                const warningElement = document.getElementById('warningMessage');
                const remainingPercentage = 15;

                if (remainingPercentage > 10) {
                    warningElement.style.display = 'block';
                } else {
                    warningElement.style.display = 'none';
                }


            }, 1500);

        }



        setInterval(() => {
            const urlParams = new URLSearchParams(window.location.search);
            const page = urlParams.get('page') || 'ALL';

            refreshData(page);
            // console.log('currentPage= ' + page);
        }, 60000);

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

        $(document).ready(function() {
            let reverstJson1 = localStorage.getItem('activePage');
            let activePage = JSON.parse(reverstJson1);
            let reverstJson2 = localStorage.getItem('endDate');
            let endDate = JSON.parse(reverstJson2);
            let reverstJson3 = localStorage.getItem('startDate');
            let startDate = JSON.parse(reverstJson3);



            if (activePage) {
                const activeButton = document.querySelector(`button[data-page="${activePage.value}"]`);
                if (activeButton) {
                    activeButton.classList.add('active');
                }
            }
            if (startDate) {
                document.getElementById('startDate').value = startDate.value;
                // document.getElementById('datepack').textContent = startDate.value;

            }


            if (endDate) {
                document.getElementById('endDate').value = endDate.value;
            }

            const remainingValue = $('.summary-value.value-failed').text().trim();
            const warningMessage = $('#warningMessage');

            if (parseInt(remainingValue) === 0) {

                warningMessage
                    .removeClass('warning')
                    .addClass('success')
                    .html(`
                        <div class="success mt-4" id="successMessage">
                            <i class="bi bi-check-circle-fill me-2"></i>Success!
                        </div>
                    `);
            }
            let currentParams = new URLSearchParams(window.location.search);
            let currentStart = currentParams.get('start_date');
            let currentEnd = currentParams.get('end_date');
            let currentPage = currentParams.get('page');
            // let currentParams = new URLSearchParams(window.location.search);
            // let page = currentParams.get('page');
            if (!currentStart || !currentEnd || !currentPage) {
                console.log('here โหลดครั้งแรก');
                refreshData();
            }
            //   let startDateInput = document.getElementById("startDate");
            //   console.log(startDateInput);


        });

        function updateClock() {
            let now = new Date();
            let hours = String(now.getHours()).padStart(2, '0');
            let minutes = String(now.getMinutes()).padStart(2, '0');
            let seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('realtimeClock').textContent = `${hours}:${minutes}:${seconds}`;
        }

        // เรียกฟังก์ชันทุก 1 วินาที
        setInterval(updateClock, 1000);
        updateClock(); // เรียกครั้งแรกทันที

        document.addEventListener("DOMContentLoaded", function() {
            let startDateInput = document.getElementById("startDate");
            let reverstJson3 = localStorage.getItem('startDate');
            let startDate = JSON.parse(reverstJson3);
            // console.log(startDateInput.value);
            let weekdayLabel = document.getElementById("weekdayLabel");
            let dateChange = document.getElementById('datepack');

            let days = ["วันอาทิตย์", "วันจันทร์", "วันอังคาร", "วันพุธ", "วันพฤหัสบดี", "วันศุกร์", "วันเสาร์"];

            function formatDateToThaiStyle(dateStr) {
                const date = new Date(dateStr);
                if (isNaN(date)) return "-";

                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0'); // +1 เพราะเดือนเริ่มที่ 0
                const year = String(date.getFullYear()).slice(-2); // เอาแค่ 2 ตัวท้าย

                return `${day}/${month}/${year}`;
            }

            function updateDayLabel(dateStr) {
                let date = new Date(dateStr);
                if (!isNaN(date)) {
                    let dayName = days[date.getDay()];
                    weekdayLabel.textContent = dayName;

                    dateChange.textContent = formatDateToThaiStyle(dateStr);


                } else {
                    weekdayLabel.textContent = "วัน ...";
                }
            }

            if (startDate && startDate.value) {
                console.log('startDate.value = ' + startDate.value);
                updateDayLabel(startDate.value);
            }
            startDateInput.addEventListener("change", function() {
                updateDayLabel(this.value);
            });
        });
    </script>
</body>

</html>
