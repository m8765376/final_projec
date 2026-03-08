<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام إدارة المدارس</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Tajawal', sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 50%, #7c3aed 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 2rem;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 3rem 2.5rem;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-header .icon {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
            color: white; font-size: 2rem;
        }
        .login-header h2 { font-weight: 800; color: #1e1b4b; margin: 0; }
        .login-header p { color: #64748b; margin-top: 0.5rem; }
        .form-control {
            border-radius: 10px;
            padding: 0.8rem 1rem;
            border: 2px solid #e2e8f0;
        }
        .form-control:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,0.1); }
        .btn-login {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 10px;
            padding: 0.8rem;
            font-size: 1.1rem;
            font-weight: 700;
            width: 100%;
            color: white;
        }
        .btn-login:hover { background: linear-gradient(135deg, #4338ca, #6d28d9); color: white; }
        .demo-accounts {
            background: #f1f5f9;
            border-radius: 10px;
            padding: 1rem;
            margin-top: 1.5rem;
        }
        .demo-accounts h6 { font-weight: 700; font-size: 0.85rem; color: #475569; margin-bottom: 0.5rem; }
        .demo-accounts .account {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            padding: 0.2rem 0;
            color: #64748b;
            cursor: pointer;
        }
        .demo-accounts .account:hover { color: #4f46e5; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="icon"><i class="fas fa-graduation-cap"></i></div>
                <h2>نظام إدارة المدارس</h2>
                <p>مرحباً بك، سجّل دخولك للمتابعة</p>
            </div>

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">البريد الإلكتروني</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="example@school.com"
                               value="{{ old('email') }}" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">كلمة المرور</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="كلمة المرور" required>
                    </div>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">تذكرني</label>
                </div>
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                </button>
            </form>

            <div class="demo-accounts">
                <h6><i class="fas fa-info-circle"></i> حسابات تجريبية</h6>
                <div class="account" onclick="fillLogin('admin@school.com')">
                    <span>مدير النظام</span><span>admin@school.com</span>
                </div>
                <div class="account" onclick="fillLogin('school@school.com')">
                    <span>مدير المدرسة</span><span>school@school.com</span>
                </div>
                <div class="account" onclick="fillLogin('teacher@school.com')">
                    <span>المدرس</span><span>teacher@school.com</span>
                </div>
                <div class="account" onclick="fillLogin('student@school.com')">
                    <span>الطالب</span><span>student@school.com</span>
                </div>
                <div class="account" onclick="fillLogin('parent@school.com')">
                    <span>ولي الأمر</span><span>parent@school.com</span>
                </div>
                <small class="text-muted">كلمة المرور: password</small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function fillLogin(email) {
            document.querySelector('input[name="email"]').value = email;
            document.querySelector('input[name="password"]').value = 'password';
        }
    </script>
</body>
</html>
