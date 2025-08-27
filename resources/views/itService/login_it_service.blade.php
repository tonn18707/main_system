<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Login | IT Service</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background: #f1f6fb;
            background-image: radial-gradient(circle at top left, #bbdefb, #e3f2fd);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-container {
            background: white;
            padding: 50px 40px;
            border-radius: 18px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 420px;
            transition: transform 0.3s ease;
        }

        .login-container:hover {
            transform: translateY(-4px);
        }

        .login-container h1 {
            text-align: center;
            color: #1565c0;
            margin-bottom: 35px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: 500;
            color: #444;
            margin-bottom: 6px;
            display: block;
        }

        input[type="text"],
        input[type="password"] {
            width: 95%;
            padding: 10px 14px;
            font-size: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            background-color: #fafafa;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #42a5f5;
            background-color: #ffffff;
        }

        .remember {
            display: flex;
            align-items: center;
            font-size: 14px;
            color: #555;
            margin-bottom: 25px;
        }

        .remember input {
            margin-right: 8px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(45deg, #42a5f5, #1e88e5);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(66, 165, 245, 0.4);
            transition: background 0.2s ease;
        }

        button:hover {
            background: linear-gradient(45deg, #1e88e5, #1565c0);
        }

        .error-msg {
            color: #e53935;
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
        }

        @media (max-width: 500px) {
            .login-container {
                padding: 30px 20px;
            }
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
        <h1>ระบบแจ้งซ่อมบำรุง IT</h1>

        <form method="POST" action="{{ route('login_check.index') }}">
            @csrf
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="USER" placeholder="Enter your username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="PASSWORD" placeholder="Enter your password">
            </div>

            <div class="remember">
                <input type="checkbox" id="remember">
                <label for="remember">จดจำฉันไว้</label>
            </div>

            {{-- <button id="login-btn" onclick="submitLogin()">เข้าสู่ระบบ</button> --}}
            <button id="login-btn" type="submit">เข้าสู่ระบบ</button>

            <div class="error-msg" id="error-msg"></div>
        </form>
    </div>

    {{-- <script>
function submitLogin() {
    const USER = document.getElementById('username').value;
    const PASSWORD = document.getElementById('password').value;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('/login_check', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken, // สำคัญมาก
            'Accept': 'application/json'
        },
        body: JSON.stringify({ USER, PASSWORD })
    })
    .then(async res => {
        if (res.ok) {
            window.location.href = "/itservice"; // หรือเปลี่ยนหน้าอื่น
        } else {
            const result = await res.json();
            document.getElementById('error-msg').innerText = result.message || 'Login failed';
        }
    })
    .catch(err => {
        console.error(err);
        document.getElementById('error-msg').innerText = 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์';
    });
}
</script> --}}
</body>

</html>
