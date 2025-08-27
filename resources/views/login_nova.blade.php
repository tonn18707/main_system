<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LOGIN NOVA</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}" />
    {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}
</head>
<body>
    <main>
            <div class="login-template">
                    <div class="logo-nova-login">
                        <img src="{{ asset('images/NOVALOGO.jpg') }}" alt="img" height="80" width="280" />
                    </div>
                <form action="{{ route('login.login_check') }}" method="POST">
                     @csrf
                    <div class="login-input-form">
                        <div class="login-user">
                            <input type="text" class="input-login" name="USERNAME" placeholder="User" />
                        </div>
                        <div class="login-password">
                            <input type="password" class="input-login" name="PASSWORD" placeholder="Password" />
                        </div>
                    </div>

                    <div class="login-btn">
                        <button class="submit-btn" type="submit" name="login-btn">LOGIN</button>
                    </div>

                    <div class="remember-box-login">
                        <input type="checkbox" name="remember" id="remember" />
                        <label for="remember"> Remember Me</label>
                    </div>
                    <div class="forgot-pass">
                        <a href="">Forgot Password</a>
                    </div>
                    </form>
            </div>



    </main>
    {{-- <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
console.log(csrfToken); // ตรวจสอบว่าค่า CSRF token ตรงกับที่ส่งมาจากฟอร์มหรือไม่

    </script> --}}
</body>

</html>
