<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>เข้าสู่ระบบ แจ้งซ่อมบำรุง</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(to right, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 420px;
            position: relative;
            overflow: hidden;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h1 {
            font-size: 24px;
            color: #667eea;
            margin-bottom: 10px;
        }

        .login-header h2 {
            font-size: 28px;
            color: #333;
        }

        .login-header p {
            font-size: 14px;
            color: #888;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 15px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            border-color: #667eea;
            outline: none;
        }

        .form-group label {
            position: absolute;
            top: 50%;
            left: 16px;
            transform: translateY(-50%);
            color: #aaa;
            font-size: 16px;
            pointer-events: none;
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .btn:hover {
            transform: scale(1.03);
        }

        .form-footer {
            margin-top: 16px;
            text-align: center;
            font-size: 14px;
        }

        .form-footer a {
            color: #667eea;
            text-decoration: none;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    @if (session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif
    @if (session('error'))
        <x-alert type="error" :message="session('error')" />
    @endif
    <div class="login-container">
        <div class="login-header">
            <h1>ระบบแจ้งซ่อมบำรุง</h1>
            <h2>เข้าสู่ระบบ</h2>
            <p>กรุณากรอกชื่อผู้ใช้และรหัสผ่านของคุณ</p>
        </div>
        <form action="{{ route('ITmaintenance.login_check') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="username">👤</label>
                <input type="text" id="username" name="username" placeholder="ชื่อผู้ใช้" required />
            </div>
            <div class="form-group">
                <label for="password">🔒</label>
                <input type="password" id="password" name="password" placeholder="รหัสผ่าน" required />
            </div>
            <button class="btn" type="submit">เข้าสู่ระบบ</button>
        </form>
        <div class="form-footer">
            <p>ลืมรหัสผ่าน? <a href="#">รีเซ็ตรหัสผ่าน</a></p>
        </div>
    </div>
</body>

</html>
