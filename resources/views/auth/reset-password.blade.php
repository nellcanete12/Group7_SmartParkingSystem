<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password - Smart Parking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --ink:    #0f172a;
            --slate:  #334155;
            --muted:  #94a3b8;
            --line:   #e2e8f0;
            --accent: #2563eb;
            --accent2:#0ea5e9;
            --danger: #ef4444;
            --success:#10b981;
            --card:   #ffffff;
            --bg:     #f1f5f9;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            background: var(--card);
            border-radius: 24px;
            width: 100%;
            max-width: 440px;
            padding: 40px;
            box-shadow: 0 24px 48px -12px rgba(0,0,0,0.10);
        }
        .btn-primary {
            width: 100%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #fff;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            padding: 11px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
        }
        .field input {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            margin-bottom: 16px;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #ef4444;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #10b981;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <h2 style="font-family: 'Syne', sans-serif; font-size:24px; margin-bottom:20px;">
        <i class="fas fa-lock" style="margin-right:10px; color:var(--accent);"></i>Set New Password
    </h2>
    
    @if($errors->any())
        <div class="alert-error">
            <i class="fas fa-exclamation-circle" style="margin-right:5px;"></i>
            {{ $errors->first() }}
        </div>
    @endif

    @if(session('status'))
        <div class="alert-success">
            <i class="fas fa-check-circle" style="margin-right:5px;"></i>
            {{ session('status') }}
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">
        
        <div>
            <label style="display:block; font-size:13px; color:var(--slate); margin-bottom:5px;">New Password</label>
            <div class="field">
                <input type="password" name="password" placeholder="Min. 8 characters" required>
            </div>
        </div>
        
        <div>
            <label style="display:block; font-size:13px; color:var(--slate); margin-bottom:5px;">Confirm Password</label>
            <div class="field">
                <input type="password" name="password_confirmation" placeholder="Repeat password" required>
            </div>
        </div>
        
        <button type="submit" class="btn-primary">
            <i class="fas fa-save" style="margin-right:6px;"></i> Reset Password
        </button>
    </form>
    
    <p style="text-align:center; margin-top:20px; font-size:13px;">
        <a href="{{ route('login') }}" style="color:var(--accent); text-decoration:none;">
            <i class="fas fa-arrow-left" style="margin-right:5px;"></i>Back to Login
        </a>
    </p>
</div>

</body>
</html>