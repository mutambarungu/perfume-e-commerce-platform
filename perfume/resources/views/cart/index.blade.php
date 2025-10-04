<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        :root {
            --primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --accent: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --success: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --danger: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --dark: #0f0f23;
            --light: #ffffff;
            --glass: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --shadow-lg: 0 35px 60px -12px rgba(0, 0, 0, 0.3);
            --text-primary: #1a1a2e;
            --text-secondary: #6b7280;
            --bg-pattern: radial-gradient(circle at 25% 25%, rgba(102, 126, 234, 0.1) 0%, transparent 50%),
                         radial-gradient(circle at 75% 75%, rgba(118, 75, 162, 0.1) 0%, transparent 50%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #667eea 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--bg-pattern);
            z-index: -1;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            position: relative;
        }

        .glass-morphism {
            background: var(--glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .glass-morphism::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        }

        .cart-header {
            padding: 3rem;
            text-align: center;
            position: relative;
        }

        .cart-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 900;
            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
            background-size: 300%;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientShift 8s ease infinite;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .cart-subtitle {
            color: var(--light);
            font-size: 1.2rem;
            font-weight: 300;
            opacity: 0.8;
        }

        .cart-content {
            padding: 0 3rem 3rem;
        }

        .cart-item {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .cart-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s;
        }

        .cart-item:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-lg);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .cart-item:hover::before {
            left: 100%;
        }

        .item-image {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .item-image img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .cart-item:hover .item-image img {
            transform: scale(1.1);
        }

        .item-details h5 {
            color: var(--light);
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 0.5rem;
            letter-spacing: -0.01em;
        }

        .item-meta {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .item-price {
            font-size: 1.8rem;
            font-weight: 800;
            background: var(--accent);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .item-price-small {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
        }

        .btn-remove {
            background: var(--danger);
            border: none;
            border-radius: 12px;
            padding: 0.8rem 1.5rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-remove::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.3s, height 0.3s;
        }

        .btn-remove:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-remove:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(250, 112, 154, 0.4);
        }

        .cart-summary {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border-radius: 24px;
            padding: 3rem;
            margin-top: 3rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
        }

        .total-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .total-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.2rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .total-price {
            font-size: 3.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.02em;
        }

        .btn-checkout {
            background: var(--primary);
            border: none;
            border-radius: 16px;
            padding: 1.2rem 3rem;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            width: 100%;
            margin-bottom: 1rem;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-checkout::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-checkout:hover::before {
            left: 100%;
        }

        .btn-checkout:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 16px;
            padding: 1rem 2rem;
            color: white;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            color: white;
        }

        .alert-success {
            background: rgba(67, 233, 123, 0.2);
            border: none;
            border-radius: 16px;
            color: #10b981;
            border-left: 4px solid #43e97b;
            padding: 1.5rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
        }

        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .empty-icon {
            font-size: 6rem;
            background: var(--accent);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 2rem;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .empty-cart h4 {
            color: white;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .empty-cart p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.7;
        }

        .floating-particles {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            animation: float-particle 15s infinite linear;
        }

        @keyframes float-particle {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-10vh) rotate(360deg);
                opacity: 0;
            }
        }

        @media (max-width: 768px) {
            .cart-container {
                padding: 1rem;
            }
            
            .cart-header,
            .cart-content {
                padding: 2rem 1.5rem;
            }
            
            .cart-summary {
                padding: 2rem;
            }
            
            .cart-item {
                padding: 1.5rem;
            }
            
            .total-price {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="floating-particles"></div>
    
    @extends('layouts.app')

    @section('content')
    <div class="container-fluid cart-container">
        <div class="glass-morphism">
            <div class="cart-header">
                <h1 class="cart-title">
                    <i class="fas fa-shopping-cart me-3"></i>Premium Cart
                </h1>
                <p class="cart-subtitle">Your luxury shopping experience awaits</p>
            </div>

            <div class="cart-content">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    </div>
                @endif

                @if($cartItems->count() > 0)
                    @php $total = 0; @endphp
                    @foreach($cartItems as $item)
                        @php 
                            $itemTotal = $item->product->price * $item->quantity;
                            $total += $itemTotal;
                        @endphp
                        <div class="cart-item">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <div class="item-image">
                                        <img src="/images/{{ $item->product->image }}" alt="{{ $item->product->name }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="item-details">
                                        <h5>{{ $item->product->name }}</h5>
                                        <p class="item-meta">
                                            <i class="fas fa-cubes me-2"></i>Quantity: {{ $item->quantity }}
                                        </p>
                                        <div class="item-price">${{ number_format($itemTotal, 2) }}</div>
                                        <div class="item-price-small">${{ number_format($item->product->price, 2) }} each</div>
                                    </div>
                                </div>
                                <div class="col-md-3 text-center">
                                    <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-remove">
                                            <i class="fas fa-trash me-2"></i> Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                    <div class="cart-summary">
                        <div class="total-section">
                            <div class="total-label">Total Amount</div>
                            <div class="total-price">${{ number_format($total, 2) }}</div>
                        </div>
                        
                        <form method="POST" action="{{ route('checkout') }}">
                            @csrf
                            <button class="btn btn-checkout">
                                <i class="fas fa-lock me-2"></i> Secure Checkout
                            </button>
                        </form>
                        
                        <button class="btn btn-back" onclick="goBack()">
                            <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                        </button>
                    </div>
                @else
                    <div class="empty-cart">
                        <div class="empty-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h4>Your cart is empty</h4>
                        <p>Discover amazing products and start your luxury shopping journey</p>
                        <button class="btn btn-back" onclick="goBack()">
                            <i class="fas fa-sparkles me-2"></i> Start Shopping
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Enhanced back functionality
        function goBack() {
            if (document.referrer !== "") {
                sessionStorage.setItem('scrollPosition', window.pageYOffset);
                window.location.href = document.referrer;
                window.location.href = "/home";
            } 
        }
        
        // Restore scroll position
        window.addEventListener('load', function() {
            if (sessionStorage.getItem('scrollPosition') !== null) {
                window.scrollTo(0, parseInt(sessionStorage.getItem('scrollPosition')));
                sessionStorage.removeItem('scrollPosition');
            }
        });

        // Create floating particles
        function createParticles() {
            const container = document.querySelector('.floating-particles');
            const particleCount = 50;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 15 + 's';
                particle.style.animationDuration = (15 + Math.random() * 10) + 's';
                container.appendChild(particle);
            }
        }

        // Initialize particles on load
        document.addEventListener('DOMContentLoaded', createParticles);

        // Add smooth entrance animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        });

        document.querySelectorAll('.cart-item').forEach((item) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(30px)';
            item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(item);
        });
    </script>
</body>
</html>