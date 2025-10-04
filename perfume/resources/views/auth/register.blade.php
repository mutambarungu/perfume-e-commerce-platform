@extends('layouts.app')

@section('content')
<style>
    /* Hide any extra navigation or header elements */
    .navbar, .nav, header, .header, .top-nav {
        display: none !important;
    }
    
    body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .auth-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        position: relative;
        overflow: hidden;
    }
    
    /* Animated background elements */
    .auth-container::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        animation: float 20s ease-in-out infinite;
        opacity: 0.3;
    }
    
    @keyframes float {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(-20px, -20px) rotate(2deg); }
        66% { transform: translate(20px, 20px) rotate(-2deg); }
    }
    
    .auth-card {
        background: rgba(255, 255, 255, 0.95);
        border: none;
        border-radius: 24px;
        box-shadow: 
            0 32px 64px rgba(0, 0, 0, 0.12),
            0 8px 32px rgba(102, 126, 234, 0.15);
        overflow: hidden;
        backdrop-filter: blur(20px);
        max-width: 480px;
        width: 100%;
        position: relative;
        transform: translateY(0);
        transition: all 0.3s ease;
    }
    
    .auth-card:hover {
        transform: translateY(-5px);
        box-shadow: 
            0 40px 80px rgba(0, 0, 0, 0.15),
            0 12px 40px rgba(102, 126, 234, 0.2);
    }
    
    .auth-header {
        background: linear-gradient(135deg, #2c3e50, #34495e);
        color: white;
        text-align: center;
        padding: 40px 0;
        font-size: 32px;
        font-weight: 300;
        letter-spacing: 2px;
        margin: 0;
        border: none;
        position: relative;
        overflow: hidden;
    }
    
    .auth-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        animation: shimmer 3s infinite;
    }
    
    @keyframes shimmer {
        0% { left: -100%; }
        100% { left: 100%; }
    }
    
    .auth-body {
        padding: 50px 40px;
        background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
    }
    
    .form-group {
        margin-bottom: 30px;
        position: relative;
    }
    
    .form-label {
        display: block;
        margin-bottom: 10px;
        color: #2c3e50;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .form-input {
        width: 100%;
        padding: 18px 24px;
        border: 2px solid #e8e9ea;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        background: #ffffff;
        box-sizing: border-box;
        position: relative;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 
            0 0 0 4px rgba(102, 126, 234, 0.1),
            0 8px 24px rgba(102, 126, 234, 0.15);
        transform: translateY(-2px);
    }
    
    .form-input::placeholder {
        color: #a0a0a0;
        transition: opacity 0.3s ease;
    }
    
    .form-input:focus::placeholder {
        opacity: 0.6;
    }
    
    .form-input.is-invalid {
        border-color: #e74c3c;
        background: #fdf2f2;
        animation: shake 0.5s ease-in-out;
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    
    .invalid-feedback {
        color: #e74c3c;
        font-size: 13px;
        margin-top: 8px;
        display: block;
        font-weight: 500;
    }
    
    .btn-register {
        width: 100%;
        padding: 18px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none;
        border-radius: 12px;
        color: white;
        font-size: 16px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        margin-top: 20px;
        position: relative;
        overflow: hidden;
    }
    
    .btn-register::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s ease;
    }
    
    .btn-register:hover {
        transform: translateY(-3px);
        box-shadow: 
            0 12px 32px rgba(102, 126, 234, 0.4),
            0 4px 16px rgba(118, 75, 162, 0.3);
        background: linear-gradient(135deg, #5a6fd8, #6a4190);
    }
    
    .btn-register:hover::before {
        left: 100%;
    }
    
    .btn-register:active {
        transform: translateY(-1px);
        transition: transform 0.1s ease;
    }
    
    .auth-footer {
        text-align: center;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 2px solid #f0f1f2;
        position: relative;
    }
    
    .auth-footer::before {
        content: '';
        position: absolute;
        top: -1px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 2px;
        background: linear-gradient(90deg, #667eea, #764ba2);
    }
    
    .auth-footer p {
        margin: 0;
        color: #6c757d;
        font-size: 15px;
    }
    
    .auth-link {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .auth-link:hover {
        color: #764ba2;
        text-decoration: none;
    }
    
    .auth-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        transition: width 0.3s ease;
    }
    
    .auth-link:hover::after {
        width: 100%;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .auth-container {
            padding: 15px;
            min-height: 100vh;
        }
        
        .auth-body {
            padding: 40px 30px;
        }
        
        .auth-header {
            font-size: 28px;
            padding: 35px 20px;
        }
        
        .form-input {
            padding: 16px 20px;
            font-size: 16px;
        }
        
        .btn-register {
            padding: 16px;
            font-size: 15px;
        }
    }
    
    @media (max-width: 480px) {
        .auth-card {
            border-radius: 20px;
            margin: 10px;
        }
        
        .auth-body {
            padding: 30px 25px;
        }
        
        .auth-header {
            font-size: 24px;
            padding: 30px 15px;
            letter-spacing: 1px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
    }
</style>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            {{ __('Create Account') }}
        </div>
        
        <div class="auth-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="form-group">
                    <label for="name" class="form-label">{{ __('Full Name') }}</label>
                    <input id="name" 
                           type="text" 
                           class="form-input @error('name') is-invalid @enderror" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           autocomplete="name" 
                           autofocus
                           placeholder="Enter your full name">
                    
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <input id="email" 
                           type="email" 
                           class="form-input @error('email') is-invalid @enderror" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autocomplete="email"
                           placeholder="Enter your email address">
                    
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" 
                           type="password" 
                           class="form-input @error('password') is-invalid @enderror" 
                           name="password" 
                           required 
                           autocomplete="new-password"
                           placeholder="Create a secure password">
                    
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                    <input id="password-confirm" 
                           type="password" 
                           class="form-input" 
                           name="password_confirmation" 
                           required 
                           autocomplete="new-password"
                           placeholder="Confirm your password">
                </div>
                
                <button type="submit" class="btn-register">
                    {{ __('Create Account') }}
                </button>
            </form>
            
            <div class="auth-footer">
                <p>Already have an account? <a href="{{ route('login') }}" class="auth-link">Sign in here</a></p>
            </div>
        </div>
    </div>
</div>
@endsection