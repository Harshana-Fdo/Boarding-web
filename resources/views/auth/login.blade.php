<x-guest-layout>
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: white;
            padding: 50px 40px;
            border-radius: 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
            max-width: 420px;
            width: 90%;
            text-align: center;
            border: 1px solid #f1f5f9;
        }
        .brand-name {
            font-size: 30px;
            font-weight: 900;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: -1.5px;
            margin-bottom: 8px;
        }
        .brand-underline {
            height: 4px;
            width: 45px;
            background: #fbbf24;
            margin: 0 auto 35px auto;
            border-radius: 10px;
        }
        .google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 16px;
            background-color: white;
            border: 2px solid #e2e8f0;
            border-radius: 18px;
            font-weight: 700;
            color: #334155;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-top: 25px;
        }
        .google-btn:hover {
            background-color: #f8fafc;
            border-color: #2563eb;
            color: #2563eb;
            transform: translateY(-2px);
        }
        .back-link {
            display: inline-block;
            margin-top: 45px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 800;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 2.5px;
            transition: color 0.3s;
        }
        .back-link:hover {
            color: #2563eb;
        }
    </style>

    <div class="login-container">
        <div class="login-card">
            <div class="brand-name">EasyBoarding</div>
            <div class="brand-underline"></div>

            <h2 style="font-size: 22px; font-weight: 800; color: #1e293b; margin-bottom: 12px;">සාදරයෙන් පිළිගනිමු!</h2>
            <p style="color: #64748b; font-size: 14px; margin-bottom: 30px; line-height: 1.6;">
                ඔබේ දැන්වීම් පාලනය කිරීමට ඔබේ Google ගිණුමෙන් ඇතුළු වන්න.
            </p>

            <a href="{{ url('auth/google') }}" class="google-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 48 48">
                    <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"/>
                    <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"/>
                    <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"/>
                    <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"/>
                </svg>
                Google ගිණුමෙන් ඇතුළු වන්න
            </a>

            <a href="/" class="back-link">← Back to Home</a>
        </div>
    </div>
</x-guest-layout>
