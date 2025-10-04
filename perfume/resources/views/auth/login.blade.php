@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        min-height: 100vh !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    /* Hide any duplicate login/register text */
    .navbar .nav-link,
    .navbar .dropdown-menu,
    .auth-links {
        display: none !important;
    }
    
    .auth-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        position: relative;
        background: transparent;
    }
    
    .auth-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(255, 255, 255, 0.08) 0%, transparent 50%);
    }
    
    .auth-card {
        background: rgba(255, 255, 255, 0.95);
        border: none;
        border-radius: 24px;
        box-shadow: 
            0 32px 64px rgba(0, 0, 0, 0.15),
            0 0 0 1px rgba(255, 255, 255, 0.1);
        overflow: hidden;
        backdrop-filter: blur(20px);
        max-width: 480px;
        width: 100%;
        position: relative;
        z-index: 10;
    }
    
    .auth-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
        background-size: 200% 100%;
        animation: shimmer 2s linear infinite;
    }
    
    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
    
    .auth-header {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: white;
        text-align: center;
        padding: 2.5rem 2rem;
        margin: 0;
        border: none;
        position: relative;
        overflow: hidden;
    }
    
    .auth-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255,255,255,0.03), transparent);
        transform: rotate(45deg);
        animation: shine 3s infinite;
    }
    
    @keyframes shine {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }
    
    .auth-header h1 {
        font-size: 2rem;
        font-weight: 300;
        letter-spacing: 2px;
        margin: 0;
        text-transform: uppercase;
        position: relative;
        z-index: 2;
    }
    
    .auth-body {
        padding: 3rem 2.5rem;
        background: rgba(255, 255, 255, 0.98);
    }
    
    .form-group {
        margin-bottom: 2rem;
        position: relative;
    }
    
    .form-label {
        display: block;
        margin-bottom: 0.75rem;
        color: #2c3e50;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .form-input {
        width: 100%;
        padding: 1.25rem 1.5rem;
        border: 2px solid #e1e8ed;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #f8f9fa;
        box-sizing: border-box;
        font-family: inherit;
    }
    
    .form-input::placeholder {
        color: #8e9aaf;
        font-weight: 400;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 
            0 0 0 4px rgba(102, 126, 234, 0.1),
            0 8px 16px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }
    
    .form-input.is-invalid {
        border-color: #e74c3c;
        background: #fef7f7;
        box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.1);
    }
    
    .invalid-feedback {
        color: #e74c3c;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: block;
        font-weight: 500;
    }
    
    .btn-login {
        width: 100%;
        padding: 1.25rem 2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 12px;
        color: white;
        font-size: 1.1rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        margin-top: 1.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
    }
    
    .btn-login::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }
    
    .btn-login:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 32px rgba(102, 126, 234, 0.4);
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    }
    
    .btn-login:hover::before {
        left: 100%;
    }
    
    .btn-login:active {
        transform: translateY(-1px);
    }
    
    .auth-footer {
        text-align: center;
        margin-top: 2.5rem;
        padding-top: 2rem;
        border-top: 1px solid rgba(226, 232, 240, 0.8);
    }
    
    .auth-footer p {
        margin-bottom: 0;
        color: #64748b;
        font-weight: 400;
    }
    
    .auth-link {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .auth-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        transition: width 0.3s ease;
    }
    
    .auth-link:hover {
        color: #764ba2;
    }
    
    .auth-link:hover::after {
        width: 100%;
    }
    
    /* Hide navigation elements that might show login/register */
    .navbar-nav .nav-link[href*="login"],
    .navbar-nav .nav-link[href*="register"],
    .dropdown-menu .dropdown-item[href*="login"],
    .dropdown-menu .dropdown-item[href*="register"] {
        display: none !important;
    }
    
    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .auth-container {
            padding: 1rem;
        }
        
        .auth-body {
            padding: 2rem 1.5rem;
        }
        
        .auth-header {
            padding: 2rem 1.5rem;
        }
        
        .auth-header h1 {
            font-size: 1.75rem;
        }
        
        .form-input {
            padding: 1rem 1.25rem;
        }
    }
    
    @media (max-width: 480px) {
        .auth-card {
            margin: 0 1rem;
        }
        
        .auth-header h1 {
            font-size: 1.5rem;
            letter-spacing: 1px;
        }
        
        .btn-login {
            font-size: 1rem;
            letter-spacing: 1px;
        }
    }
</style>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Welcome Back</h1>
        </div>
        
        <div class="auth-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" 
                           type="email" 
                           class="form-input @error('email') is-invalid @enderror" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autocomplete="email" 
                           autofocus
                           placeholder="Enter your email address">
                    
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" 
                           type="password" 
                           class="form-input @error('password') is-invalid @enderror" 
                           name="password" 
                           required 
                           autocomplete="current-password"
                           placeholder="Enter your password">
                    
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                
                <button type="submit" class="btn-login">
                    Sign In
                </button>
            </form>
            
            <div class="auth-footer">
                <p>Don't have an account? <a href="{{ route('register') }}" class="auth-link">Create one here</a></p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hide any navigation login/register links
    const navLinks = document.querySelectorAll('a[href*="login"], a[href*="register"]');
    navLinks.forEach(link => {
        if (link.closest('.auth-card')) return; // Don't hide links inside the login form
        link.style.display = 'none';
    });
    
    // Form animation
    const formInputs = document.querySelectorAll('.form-input');
    formInputs.forEach((input, index) => {
        input.style.opacity = '0';
        input.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            input.style.transition = 'all 0.6s ease';
            input.style.opacity = '1';
            input.style.transform = 'translateY(0)';
        }, 200 + (index * 100));
    });
    
    // Button animation
    const submitBtn = document.querySelector('.btn-login');
    if (submitBtn) {
        submitBtn.style.opacity = '0';
        submitBtn.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            submitBtn.style.transition = 'all 0.6s ease';
            submitBtn.style.opacity = '1';
            submitBtn.style.transform = 'translateY(0)';
        }, 600);
    }
});

// Form submission handling
const loginForm = document.querySelector('form');
if (loginForm) {
    loginForm.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('.btn-login');
        submitBtn.innerHTML = 'Signing In...';
        submitBtn.disabled = true;
    });
}
</script>
@endsection