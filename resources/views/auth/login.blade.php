<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Smart Parking — Auth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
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
            overflow: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 20%, rgba(37,99,235,0.10) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 80%, rgba(14,165,233,0.08) 0%, transparent 60%),
                radial-gradient(ellipse 40% 40% at 60% 10%, rgba(99,102,241,0.07) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
            animation: meshShift 12s ease-in-out infinite alternate;
        }
        @keyframes meshShift {
            0%   { opacity: 1; transform: scale(1) rotate(0deg); }
            100% { opacity: .85; transform: scale(1.04) rotate(1deg); }
        }
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(circle, rgba(37,99,235,0.12) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
            z-index: 0;
        }
        .auth-card {
            position: relative;
            z-index: 1;
            background: var(--card);
            border-radius: 24px;
            width: 100%;
            max-width: 440px;
            padding: 40px 40px 36px;
            box-shadow:
                0 0 0 1px rgba(37,99,235,0.06),
                0 4px 6px -1px rgba(0,0,0,0.04),
                0 24px 48px -12px rgba(0,0,0,0.10);
            overflow: hidden;
        }
        .panel {
            display: none;
            animation: panelIn .35s cubic-bezier(.4,0,.2,1);
        }
        .panel.active { display: block; }
        @keyframes panelIn {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .logo-ring {
            width: 56px; height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 24px rgba(37,99,235,0.30);
        }
        h1 { font-family: 'Syne', sans-serif; font-weight: 800; color: var(--ink); }
        h2 { font-family: 'Syne', sans-serif; font-weight: 700; color: var(--ink); }
        .field { position: relative; }
        .field-icon {
            position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
            color: var(--muted); font-size: 13px; pointer-events: none;
        }
        .field input {
            width: 100%;
            padding: 10px 14px 10px 36px;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--ink);
            background: #f8fafc;
            transition: border-color .18s, box-shadow .18s, background .18s;
            outline: none;
        }
        .field input:focus {
            border-color: var(--accent);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.10);
        }
        .field input::placeholder { color: var(--muted); }
        .toggle-pw {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            color: var(--muted); cursor: pointer; font-size: 13px;
            transition: color .15s;
        }
        .toggle-pw:hover { color: var(--accent); }
        .btn-primary {
            width: 100%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #fff;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            font-size: 14px;
            padding: 11px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: opacity .18s, transform .18s, box-shadow .18s;
            box-shadow: 0 4px 16px rgba(37,99,235,0.25);
            letter-spacing: .3px;
        }
        .btn-primary:hover  { opacity: .92; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,0.30); }
        .btn-primary:active { transform: translateY(0); }
        .btn-primary:disabled { opacity: .6; cursor: not-allowed; transform: none; }
        .divider {
            display: flex; align-items: center; gap: 12px;
            color: var(--muted); font-size: 12px; margin: 18px 0;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: var(--line);
        }
        .alert {
            border-radius: 8px; padding: 10px 14px; font-size: 13px;
            display: flex; align-items: flex-start; gap: 8px; margin-bottom: 18px;
        }
        .alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: var(--danger); }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: var(--success); }
        .alert-info    { background: #eff6ff; border: 1px solid #bfdbfe; color: var(--accent); }
        .otp-group { display: flex; gap: 10px; justify-content: center; }
        .otp-box {
            width: 46px; height: 52px;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            text-align: center;
            font-family: 'Syne', sans-serif;
            font-size: 22px; font-weight: 700;
            color: var(--ink);
            background: #f8fafc;
            outline: none;
            transition: border-color .18s, box-shadow .18s;
        }
        .otp-box:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
            background: #fff;
        }
        .otp-box.filled { border-color: var(--accent); background: #eff6ff; }
        .link-btn {
            background: none; border: none; cursor: pointer;
            color: var(--accent); font-size: 13px; font-family: 'DM Sans', sans-serif;
            font-weight: 500; padding: 0; text-decoration: underline;
            text-underline-offset: 2px;
        }
        .link-btn:hover { color: #1d4ed8; }
        .strength-bar { display: flex; gap: 4px; margin-top: 6px; }
        .strength-seg {
            height: 3px; flex: 1; border-radius: 4px;
            background: var(--line); transition: background .25s;
        }
        .strength-seg.weak   { background: var(--danger); }
        .strength-seg.fair   { background: #f59e0b; }
        .strength-seg.strong { background: var(--success); }
        #countdown { font-variant-numeric: tabular-nums; }
        .spinner {
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .6s linear infinite;
            display: inline-block; vertical-align: middle;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        label.form-label {
            display: block; font-size: 13px;
            font-weight: 500; color: var(--slate); margin-bottom: 5px;
        }
        .space-y { display: flex; flex-direction: column; gap: 14px; }
        .text-xs-muted { font-size: 12px; color: var(--muted); }
        .back-btn {
            background: none; border: none; cursor: pointer;
            color: var(--muted); font-size: 13px; display: flex; align-items: center; gap: 6px;
            font-family: 'DM Sans', sans-serif; padding: 0; margin-bottom: 16px;
            transition: color .15s;
        }
        .back-btn:hover { color: var(--ink); }
    </style>
</head>
<body>
<div class="auth-card">

    {{-- PANEL 1 — LOGIN --}}
    <div class="panel active" id="panel-login">
        <div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;">
            <div class="logo-ring">
                <i class="fas fa-parking" style="color:#fff;font-size:22px;"></i>
            </div>
            <div>
                <h1 style="font-size:20px;margin:0;line-height:1.2;">Smart Parking</h1>
                <p style="font-size:13px;color:var(--muted);margin:0;">Admin Dashboard</p>
            </div>
        </div>

        @if ($errors->any())
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle" style="margin-top:1px;flex-shrink:0;"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        @if (session('status'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle" style="margin-top:1px;flex-shrink:0;"></i>
            <span>{{ session('status') }}</span>
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="space-y">
                <div>
                    <label class="form-label">Email Address</label>
                    <div class="field">
                        <span class="field-icon"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" value="{{ old('email') }}"
                               placeholder="you@example.com" required autofocus>
                    </div>
                </div>
                <div>
                    <label class="form-label">Password</label>
                    <div class="field">
                        <span class="field-icon"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="login-pw"
                               placeholder="••••••••" required>
                        <span class="toggle-pw" onclick="togglePw('login-pw',this)">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <label style="display:flex;align-items:center;gap:6px;font-size:13px;color:var(--slate);cursor:pointer;">
                        <input type="checkbox" name="remember"
                               style="accent-color:var(--accent);width:14px;height:14px;">
                        Remember me
                    </label>
                    <button type="button" class="link-btn" onclick="show('panel-forgot')">
                        Forgot password?
                    </button>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-sign-in-alt" style="margin-right:6px;"></i> Sign In
                </button>
            </div>
        </form>

        <div class="divider">or</div>
        <p style="text-align:center;font-size:13px;color:var(--muted);">
            Don't have an account?
            <button class="link-btn" onclick="show('panel-register')">Create one</button>
        </p>
    </div>


    {{-- PANEL 2 — REGISTER --}}
    <div class="panel" id="panel-register">
        <button class="back-btn" onclick="show('panel-login')">
            <i class="fas fa-arrow-left"></i> Back to login
        </button>

        <h2 style="font-size:18px;margin:0 0 4px;">Create Account</h2>
        <p class="text-xs-muted" style="margin-bottom:20px;">
            Fill in your details — we'll send a verification code to your email.
        </p>

        <div id="reg-error" class="alert alert-error" style="display:none;">
            <i class="fas fa-exclamation-circle" style="margin-top:1px;flex-shrink:0;"></i>
            <span id="reg-error-msg"></span>
        </div>

        <div class="space-y">
            <div>
                <label class="form-label">Full Name</label>
                <div class="field">
                    <span class="field-icon"><i class="fas fa-user"></i></span>
                    <input type="text" id="reg-name" placeholder="Juan dela Cruz" required>
                </div>
            </div>

            <div>
                <label class="form-label">Email Address</label>
                <div class="field">
                    <span class="field-icon"><i class="fas fa-envelope"></i></span>
                    <input type="email" id="reg-email" placeholder="you@example.com" required>
                </div>
            </div>

            <div>
                <label class="form-label">Password</label>
                <div class="field">
                    <span class="field-icon"><i class="fas fa-lock"></i></span>
                    <input type="password" id="reg-pw" placeholder="Min. 8 characters"
                           oninput="checkStrength(this.value)" required>
                    <span class="toggle-pw" onclick="togglePw('reg-pw',this)">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
                <div class="strength-bar" id="strength-bar">
                    <div class="strength-seg" id="s1"></div>
                    <div class="strength-seg" id="s2"></div>
                    <div class="strength-seg" id="s3"></div>
                    <div class="strength-seg" id="s4"></div>
                </div>
                <p id="strength-label" class="text-xs-muted" style="margin-top:4px;font-size:11px;"></p>
            </div>

            <div>
                <label class="form-label">Confirm Password</label>
                <div class="field">
                    <span class="field-icon"><i class="fas fa-lock"></i></span>
                    <input type="password" id="reg-pw2" placeholder="Repeat password" required>
                    <span class="toggle-pw" onclick="togglePw('reg-pw2',this)">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>

            <button class="btn-primary" id="reg-btn" onclick="sendVerification()">
                <i class="fas fa-paper-plane" style="margin-right:6px;"></i> Send Verification Code
            </button>
        </div>
    </div>


    {{-- PANEL 3 — EMAIL VERIFICATION --}}
    <div class="panel" id="panel-verify">
        <div style="text-align:center;margin-bottom:24px;">
            <div style="width:56px;height:56px;border-radius:16px;
                        background:linear-gradient(135deg,#10b981,#34d399);
                        display:flex;align-items:center;justify-content:center;
                        margin:0 auto 14px;box-shadow:0 8px 24px rgba(16,185,129,.28);">
                <i class="fas fa-envelope-open-text" style="color:#fff;font-size:22px;"></i>
            </div>
            <h2 style="font-size:18px;margin:0 0 6px;">Check Your Email</h2>
            <p class="text-xs-muted">
                We sent a 6-digit code to<br>
                <strong id="verify-email-display" style="color:var(--ink);"></strong>
            </p>
        </div>

        <div id="verify-error" class="alert alert-error" style="display:none;">
            <i class="fas fa-exclamation-circle" style="margin-top:1px;flex-shrink:0;"></i>
            <span id="verify-error-msg"></span>
        </div>

        <div id="verify-success" class="alert alert-success" style="display:none;">
            <i class="fas fa-check-circle" style="margin-top:1px;flex-shrink:0;"></i>
            <span id="verify-success-msg"></span>
        </div>

        <div class="otp-group" style="margin-bottom:20px;">
            <input class="otp-box" maxlength="1" id="o1" oninput="otpInput(this,'o2')" onkeydown="otpBack(event,this,'')">
            <input class="otp-box" maxlength="1" id="o2" oninput="otpInput(this,'o3')" onkeydown="otpBack(event,this,'o1')">
            <input class="otp-box" maxlength="1" id="o3" oninput="otpInput(this,'o4')" onkeydown="otpBack(event,this,'o2')">
            <input class="otp-box" maxlength="1" id="o4" oninput="otpInput(this,'o5')" onkeydown="otpBack(event,this,'o3')">
            <input class="otp-box" maxlength="1" id="o5" oninput="otpInput(this,'o6')" onkeydown="otpBack(event,this,'o4')">
            <input class="otp-box" maxlength="1" id="o6" oninput="otpInput(this,'')"   onkeydown="otpBack(event,this,'o5')">
        </div>

        <button class="btn-primary" id="verify-btn" onclick="verifyCode()" disabled>
            <i class="fas fa-check-circle" style="margin-right:6px;"></i> Verify & Create Account
        </button>

        <p style="text-align:center;margin-top:14px;font-size:13px;color:var(--muted);">
            Didn't receive it?
            <button class="link-btn" id="resend-btn" onclick="resendCode()" disabled>
                Resend code
            </button>
            <span id="countdown" style="font-size:12px;color:var(--muted);"></span>
        </p>

        <p style="text-align:center;margin-top:8px;">
            <button class="back-btn" style="display:inline-flex;justify-content:center;"
                    onclick="show('panel-register')">
                <i class="fas fa-arrow-left"></i> Back
            </button>
        </p>

        <form id="register-form" action="{{ route('register.post') }}" method="POST" style="display:none;">
            @csrf
            <input type="hidden" name="name"      id="form-name">
            <input type="hidden" name="email"     id="form-email">
            <input type="hidden" name="password"  id="form-pw">
            <input type="hidden" name="otp_token" id="form-token">
        </form>
    </div>


    {{-- PANEL 4 — FORGOT PASSWORD --}}
    <div class="panel" id="panel-forgot">
        <button class="back-btn" onclick="show('panel-login')">
            <i class="fas fa-arrow-left"></i> Back to login
        </button>

        <h2 style="font-size:18px;margin:0 0 4px;">Reset Password</h2>
        <p class="text-xs-muted" style="margin-bottom:20px;">
            Enter your email and we'll send a verification code.
        </p>

        <div id="forgot-step-1">
            <div id="forgot-error" class="alert alert-error" style="display:none;">
                <i class="fas fa-exclamation-circle" style="margin-top:1px;flex-shrink:0;"></i>
                <span id="forgot-error-msg"></span>
            </div>
            <div class="space-y">
                <div>
                    <label class="form-label">Email Address</label>
                    <div class="field">
                        <span class="field-icon"><i class="fas fa-envelope"></i></span>
                        <input type="email" id="forgot-email" placeholder="you@example.com" required>
                    </div>
                </div>
                <button class="btn-primary" id="forgot-btn" onclick="sendResetOtp()">
                    <i class="fas fa-paper-plane" style="margin-right:6px;"></i> Send Reset Code
                </button>
            </div>
        </div>

        <div id="forgot-step-2" style="display:none;">
            <div style="text-align:center;margin-bottom:24px;">
                <div style="width:56px;height:56px;border-radius:16px;
                            background:linear-gradient(135deg,#f59e0b,#fbbf24);
                            display:flex;align-items:center;justify-content:center;
                            margin:0 auto 14px;box-shadow:0 8px 24px rgba(245,158,11,.28);">
                    <i class="fas fa-key" style="color:#fff;font-size:22px;"></i>
                </div>
                <h2 style="font-size:18px;margin:0 0 6px;">Enter Reset Code</h2>
                <p class="text-xs-muted">
                    We sent a 6-digit code to<br>
                    <strong id="forgot-email-display" style="color:var(--ink);"></strong>
                </p>
            </div>

            <div id="forgot-verify-error" class="alert alert-error" style="display:none;">
                <i class="fas fa-exclamation-circle" style="margin-top:1px;flex-shrink:0;"></i>
                <span id="forgot-verify-error-msg"></span>
            </div>

            <div class="otp-group" style="margin-bottom:20px;">
                <input class="otp-box" maxlength="1" id="f1" oninput="forgotOtpInput(this,'f2')" onkeydown="forgotOtpBack(event,this,'')">
                <input class="otp-box" maxlength="1" id="f2" oninput="forgotOtpInput(this,'f3')" onkeydown="forgotOtpBack(event,this,'f1')">
                <input class="otp-box" maxlength="1" id="f3" oninput="forgotOtpInput(this,'f4')" onkeydown="forgotOtpBack(event,this,'f2')">
                <input class="otp-box" maxlength="1" id="f4" oninput="forgotOtpInput(this,'f5')" onkeydown="forgotOtpBack(event,this,'f3')">
                <input class="otp-box" maxlength="1" id="f5" oninput="forgotOtpInput(this,'f6')" onkeydown="forgotOtpBack(event,this,'f4')">
                <input class="otp-box" maxlength="1" id="f6" oninput="forgotOtpInput(this,'')"   onkeydown="forgotOtpBack(event,this,'f5')">
            </div>

            <button class="btn-primary" id="forgot-verify-btn" onclick="verifyResetOtp()" disabled>
                <i class="fas fa-check-circle" style="margin-right:6px;"></i> Verify & Continue
            </button>

            <p style="text-align:center;margin-top:14px;font-size:13px;color:var(--muted);">
                Didn't receive it?
                <button class="link-btn" onclick="resendResetOtp()">Resend code</button>
            </p>
        </div>

        {{-- Step 3: New Password Form (shown after OTP verified) --}}
        <div id="forgot-step-3" style="display:none;">
            <div style="text-align:center;margin-bottom:24px;">
                <div style="width:56px;height:56px;border-radius:16px;
                            background:linear-gradient(135deg,var(--accent),var(--accent2));
                            display:flex;align-items:center;justify-content:center;
                            margin:0 auto 14px;box-shadow:0 8px 24px rgba(37,99,235,.28);">
                    <i class="fas fa-lock" style="color:#fff;font-size:22px;"></i>
                </div>
                <h2 style="font-size:18px;margin:0 0 6px;">Set New Password</h2>
                <p class="text-xs-muted">Choose a strong password for your account.</p>
            </div>

            <div id="reset-error" class="alert alert-error" style="display:none;">
                <i class="fas fa-exclamation-circle" style="margin-top:1px;flex-shrink:0;"></i>
                <span id="reset-error-msg"></span>
            </div>

            <div id="reset-success" class="alert alert-success" style="display:none;">
                <i class="fas fa-check-circle" style="margin-top:1px;flex-shrink:0;"></i>
                <span id="reset-success-msg"></span>
            </div>

            <div class="space-y">
                <div>
                    <label class="form-label">New Password</label>
                    <div class="field">
                        <span class="field-icon"><i class="fas fa-lock"></i></span>
                        <input type="password" id="reset-password"
                               placeholder="Min. 8 characters" required
                               oninput="checkResetStrength(this.value)">
                        <span class="toggle-pw" onclick="togglePw('reset-password',this)">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <div class="strength-bar" id="reset-strength-bar">
                        <div class="strength-seg" id="rs1"></div>
                        <div class="strength-seg" id="rs2"></div>
                        <div class="strength-seg" id="rs3"></div>
                        <div class="strength-seg" id="rs4"></div>
                    </div>
                    <p id="reset-strength-label" class="text-xs-muted" style="margin-top:4px;font-size:11px;"></p>
                </div>
                <div>
                    <label class="form-label">Confirm New Password</label>
                    <div class="field">
                        <span class="field-icon"><i class="fas fa-lock"></i></span>
                        <input type="password" id="reset-password-confirm"
                               placeholder="Repeat password" required>
                        <span class="toggle-pw" onclick="togglePw('reset-password-confirm',this)">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <button type="button" class="btn-primary" id="reset-submit-btn" onclick="submitResetPassword()">
                    <i class="fas fa-save" style="margin-right:6px;"></i> Reset Password
                </button>
            </div>

            {{-- Hidden form fields for submission --}}
            <input type="hidden" id="reset-email">
            <input type="hidden" id="reset-token">
        </div>

    </div>

</div>

<script>
function show(id) {
    document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
    document.getElementById(id).classList.add('active');
}

function togglePw(id, el) {
    const inp  = document.getElementById(id);
    const icon = el.querySelector('i');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('fa-eye','fa-eye-slash');
    } else {
        inp.type = 'password';
        icon.classList.replace('fa-eye-slash','fa-eye');
    }
}

function checkStrength(val) {
    let score = 0;
    if (val.length >= 8)          score++;
    if (/[A-Z]/.test(val))        score++;
    if (/[0-9]/.test(val))        score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const segs   = ['s1','s2','s3','s4'];
    const labels = ['','Weak','Fair','Good','Strong'];
    segs.forEach((id,i) => {
        const el = document.getElementById(id);
        el.className = 'strength-seg';
        if (i < score) el.classList.add(score <= 1 ? 'weak' : score === 2 ? 'fair' : 'strong');
    });
    document.getElementById('strength-label').textContent = val.length ? labels[score] : '';
}

function checkResetStrength(val) {
    let score = 0;
    if (val.length >= 8)          score++;
    if (/[A-Z]/.test(val))        score++;
    if (/[0-9]/.test(val))        score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const segs   = ['rs1','rs2','rs3','rs4'];
    const labels = ['','Weak','Fair','Good','Strong'];
    segs.forEach((id,i) => {
        const el = document.getElementById(id);
        el.className = 'strength-seg';
        if (i < score) el.classList.add(score <= 1 ? 'weak' : score === 2 ? 'fair' : 'strong');
    });
    document.getElementById('reset-strength-label').textContent = val.length ? labels[score] : '';
}

// ── Registration OTP ──
function otpInput(el, nextId) {
    el.classList.toggle('filled', el.value.length > 0);
    if (el.value.length === 1 && nextId) document.getElementById(nextId).focus();
    checkOtpComplete();
}
function otpBack(e, el, prevId) {
    if (e.key === 'Backspace' && !el.value && prevId) document.getElementById(prevId).focus();
}
function getOtp() {
    return ['o1','o2','o3','o4','o5','o6'].map(id => document.getElementById(id).value).join('');
}
function checkOtpComplete() {
    document.getElementById('verify-btn').disabled = getOtp().length !== 6;
}
function clearOtp() {
    ['o1','o2','o3','o4','o5','o6'].forEach(id => {
        const el = document.getElementById(id);
        el.value = ''; el.classList.remove('filled');
    });
    document.getElementById('verify-btn').disabled = true;
}

// ── Countdown ──
let countdownTimer = null;
function startCountdown(seconds) {
    const btn   = document.getElementById('resend-btn');
    const label = document.getElementById('countdown');
    btn.disabled = true;
    clearInterval(countdownTimer);
    let remaining = seconds;
    function tick() {
        label.textContent = remaining > 0 ? `(${remaining}s)` : '';
        if (remaining <= 0) { clearInterval(countdownTimer); btn.disabled = false; }
        remaining--;
    }
    tick();
    countdownTimer = setInterval(tick, 1000);
}

// ── Register ──
function showRegError(msg) {
    document.getElementById('reg-error-msg').textContent = msg;
    document.getElementById('reg-error').style.display = 'flex';
}
function hideRegError() {
    document.getElementById('reg-error').style.display = 'none';
}

async function sendVerification() {
    hideRegError();
    const name  = document.getElementById('reg-name').value.trim();
    const email = document.getElementById('reg-email').value.trim();
    const pw    = document.getElementById('reg-pw').value;
    const pw2   = document.getElementById('reg-pw2').value;

    if (!name || !email || !pw || !pw2) return showRegError('Please fill in all fields.');
    if (pw.length < 8)  return showRegError('Password must be at least 8 characters.');
    if (pw !== pw2)     return showRegError('Passwords do not match.');

    const btn = document.getElementById('reg-btn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Sending…';

    try {
        const res = await fetch('{{ route("register.send-otp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ name, email, password: pw, password_confirmation: pw2 })
        });
        const data = await res.json();

        if (!res.ok) {
            showRegError(data.message ?? 'Something went wrong.');
        } else {
            document.getElementById('form-name').value  = name;
            document.getElementById('form-email').value = email;
            document.getElementById('form-pw').value    = pw;
            document.getElementById('form-token').value = data.token ?? '';
            document.getElementById('verify-email-display').textContent = email;
            clearOtp();
            show('panel-verify');
            startCountdown(60);
        }
    } catch (e) {
        showRegError('Network error — please try again.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane" style="margin-right:6px;"></i> Send Verification Code';
    }
}

async function resendCode() {
    clearOtp();
    document.getElementById('verify-error').style.display = 'none';
    try {
        const res = await fetch('{{ route("register.send-otp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                name:     document.getElementById('form-name').value,
                email:    document.getElementById('form-email').value,
                password: document.getElementById('form-pw').value,
            })
        });
        const data = await res.json();
        if (res.ok) {
            document.getElementById('form-token').value = data.token ?? '';
            document.getElementById('verify-success-msg').textContent = 'A new code has been sent!';
            document.getElementById('verify-success').style.display = 'flex';
            startCountdown(60);
        }
    } catch(e) {}
}

async function verifyCode() {
    const otp = getOtp();
    document.getElementById('verify-error').style.display   = 'none';
    document.getElementById('verify-success').style.display = 'none';

    const btn = document.getElementById('verify-btn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Verifying…';

    try {
        const res = await fetch('{{ route("register.verify-otp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                email: document.getElementById('form-email').value,
                otp,
                token: document.getElementById('form-token').value
            })
        });
        const data = await res.json();

        if (!res.ok) {
            document.getElementById('verify-error-msg').textContent = data.message ?? 'Invalid code.';
            document.getElementById('verify-error').style.display = 'flex';
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle" style="margin-right:6px;"></i> Verify & Create Account';
        } else {
            document.getElementById('verify-success-msg').textContent = 'Verified! Creating your account…';
            document.getElementById('verify-success').style.display = 'flex';
            setTimeout(() => document.getElementById('register-form').submit(), 800);
        }
    } catch(e) {
        document.getElementById('verify-error-msg').textContent = 'Network error — please try again.';
        document.getElementById('verify-error').style.display = 'flex';
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-circle" style="margin-right:6px;"></i> Verify & Create Account';
    }
}

// ── Forgot Password ──
let forgotToken = '';
let forgotEmail = '';

function showForgotError(msg) {
    document.getElementById('forgot-error-msg').textContent = msg;
    document.getElementById('forgot-error').style.display = 'flex';
}
function hideForgotError() {
    document.getElementById('forgot-error').style.display = 'none';
}
function showForgotVerifyError(msg) {
    document.getElementById('forgot-verify-error-msg').textContent = msg;
    document.getElementById('forgot-verify-error').style.display = 'flex';
}
function hideForgotVerifyError() {
    document.getElementById('forgot-verify-error').style.display = 'none';
}
function showResetError(msg) {
    document.getElementById('reset-error-msg').textContent = msg;
    document.getElementById('reset-error').style.display = 'flex';
}
function hideResetError() {
    document.getElementById('reset-error').style.display = 'none';
}
function clearForgotOtp() {
    ['f1','f2','f3','f4','f5','f6'].forEach(id => {
        const el = document.getElementById(id);
        el.value = ''; el.classList.remove('filled');
    });
    document.getElementById('forgot-verify-btn').disabled = true;
}
function getForgotOtp() {
    return ['f1','f2','f3','f4','f5','f6'].map(id => document.getElementById(id).value).join('');
}
function forgotOtpInput(el, nextId) {
    el.classList.toggle('filled', el.value.length > 0);
    if (el.value.length === 1 && nextId) document.getElementById(nextId).focus();
    document.getElementById('forgot-verify-btn').disabled = getForgotOtp().length !== 6;
}
function forgotOtpBack(e, el, prevId) {
    if (e.key === 'Backspace' && !el.value && prevId) document.getElementById(prevId).focus();
}

async function sendResetOtp() {
    hideForgotError();
    const email = document.getElementById('forgot-email').value.trim();
    if (!email) return showForgotError('Please enter your email address.');

    const btn = document.getElementById('forgot-btn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Sending…';

    try {
        const res = await fetch('{{ route("password.send-otp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email })
        });
        const data = await res.json();

        if (!res.ok) {
            showForgotError(data.message || 'Email not found.');
        } else {
            forgotToken = data.token;
            forgotEmail = data.email;
            document.getElementById('forgot-email-display').textContent = data.email;
            document.getElementById('forgot-step-1').style.display = 'none';
            document.getElementById('forgot-step-2').style.display = 'block';
            clearForgotOtp();
            document.getElementById('f1').focus();
        }
    } catch (e) {
        showForgotError('Network error — please try again.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane" style="margin-right:6px;"></i> Send Reset Code';
    }
}

async function verifyResetOtp() {
    hideForgotVerifyError();
    const otp = getForgotOtp();
    if (otp.length !== 6) return showForgotVerifyError('Please enter all 6 digits.');

    const btn = document.getElementById('forgot-verify-btn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Verifying…';

    try {
        const res = await fetch('{{ route("password.verify-otp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email: forgotEmail, otp, token: forgotToken })
        });
        const data = await res.json();

        if (!res.ok) {
            showForgotVerifyError(data.message || 'Invalid code.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle" style="margin-right:6px;"></i> Verify & Continue';
        } else {
            // OTP verified — show the new password step
            document.getElementById('forgot-step-2').style.display = 'none';
            document.getElementById('forgot-step-3').style.display = 'block';
            document.getElementById('reset-email').value = forgotEmail;
            document.getElementById('reset-token').value = forgotToken;
            // Clear any previous password inputs
            document.getElementById('reset-password').value = '';
            document.getElementById('reset-password-confirm').value = '';
            hideResetError();
            document.getElementById('reset-success').style.display = 'none';
        }
    } catch (e) {
        showForgotVerifyError('Network error — please try again.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-circle" style="margin-right:6px;"></i> Verify & Continue';
    }
}

async function resendResetOtp() {
    clearForgotOtp();
    hideForgotVerifyError();
    try {
        const res = await fetch('{{ route("password.send-otp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email: forgotEmail })
        });
        const data = await res.json();
        if (res.ok) {
            forgotToken = data.token;
            // Update the hidden token field too in case they already passed step 2
            document.getElementById('reset-token').value = forgotToken;
            showForgotVerifyError('');
            hideForgotVerifyError();
            // Show a brief success note
            const errDiv = document.getElementById('forgot-verify-error');
            errDiv.className = 'alert alert-success';
            errDiv.style.display = 'flex';
            document.getElementById('forgot-verify-error-msg').textContent = 'A new code has been sent!';
            setTimeout(() => {
                errDiv.style.display = 'none';
                errDiv.className = 'alert alert-error';
            }, 3000);
        }
    } catch(e) {}
}

// ── Reset Password (AJAX — no page reload) ──
async function submitResetPassword() {
    hideResetError();
    document.getElementById('reset-success').style.display = 'none';

    const password     = document.getElementById('reset-password').value;
    const confirmation = document.getElementById('reset-password-confirm').value;
    const email        = document.getElementById('reset-email').value;
    const token        = document.getElementById('reset-token').value;

    // Client-side validation — catches errors without any server round-trip
    if (!password) {
        return showResetError('Please enter a new password.');
    }
    if (password.length < 8) {
        return showResetError('Password must be at least 8 characters.');
    }
    if (!/[A-Z]/.test(password)) {
        return showResetError('Password must contain at least one uppercase letter.');
    }
    if (!/[a-z]/.test(password)) {
        return showResetError('Password must contain at least one lowercase letter.');
    }
    if (!/[0-9]/.test(password)) {
        return showResetError('Password must contain at least one number.');
    }
    if (password !== confirmation) {
        return showResetError('Passwords do not match.');
    }

    const btn = document.getElementById('reset-submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Resetting…';

    try {
        const res = await fetch('{{ route("password.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                email,
                token,
                password,
                password_confirmation: confirmation,
            })
        });

        const data = await res.json().catch(() => ({}));

        if (!res.ok) {
            showResetError(data.message ?? 'Something went wrong. Please try again.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save" style="margin-right:6px;"></i> Reset Password';
        } else {
            // Show success then redirect to login
            document.getElementById('reset-success-msg').textContent = 'Password reset! Redirecting to login…';
            document.getElementById('reset-success').style.display = 'flex';
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-check-circle" style="margin-right:6px;"></i> Done!';
            setTimeout(() => {
                window.location.href = '{{ route("login") }}';
            }, 1500);
        }
    } catch (e) {
        showResetError('Network error — please try again.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save" style="margin-right:6px;"></i> Reset Password';
    }
}
</script>
</body>
</html>