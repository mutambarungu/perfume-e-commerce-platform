<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Product Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        :root {
            --primary: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 50%, #ff6b6b 100%);
            --secondary: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
            --accent: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
            --warning: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
            --danger: linear-gradient(135deg, #fc466b 0%, #3f5efb 100%);
            --home-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --dark: #0f0f23;
            --light: #ffffff;
            --glass: rgba(255, 255, 255, 0.1);
            --glass-strong: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --shadow-xl: 0 35px 70px -15px rgba(0, 0, 0, 0.35);
            --text-primary: #1a1a2e;
            --text-secondary: #6b7280;
            --glow: 0 0 20px rgba(255, 107, 107, 0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4ecdc4 100%);
            background-size: 500% 500%;
            animation: ultraGradient 20s ease infinite;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 107, 107, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(78, 205, 196, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(240, 147, 251, 0.1) 0%, transparent 50%);
            z-index: -1;
        }

        @keyframes ultraGradient {
            0% { background-position: 0% 50%; }
            25% { background-position: 100% 50%; }
            50% { background-position: 100% 100%; }
            75% { background-position: 0% 100%; }
            100% { background-position: 0% 50%; }
        }

        .product-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            position: relative;
        }

        .glass-morphism {
            background: var(--glass);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-radius: 32px;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
        }

        .glass-morphism::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
        }

        .product-hero {
            padding: 4rem;
            position: relative;
        }

        .product-image-container {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--shadow-xl);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-image-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255,107,107,0.1), rgba(78,205,196,0.1));
            z-index: 1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .product-image-container:hover::before {
            opacity: 1;
        }

        .product-image-container:hover {
            transform: scale(1.05) rotateY(10deg);
            box-shadow: var(--glow), var(--shadow-xl);
        }

        .product-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-image-container:hover .product-image {
            transform: scale(1.1);
        }

        .product-details {
            padding: 2rem;
        }

        .product-title {
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 900;
            background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #f093fb);
            background-size: 300%;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: ultraGradient 8s ease infinite;
            margin-bottom: 1.5rem;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .product-description {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.2rem;
            line-height: 1.6;
            margin-bottom: 2rem;
            font-weight: 300;
        }

        .product-meta {
            background: var(--glass-strong);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid var(--glass-border);
            position: relative;
        }

        .meta-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            font-size: 1.1rem;
        }

        .meta-item:last-child {
            margin-bottom: 0;
        }

        .meta-icon {
            width: 24px;
            height: 24px;
            margin-right: 15px;
            background: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.8rem;
        }

        .product-price {
            font-size: clamp(3rem, 6vw, 4.5rem);
            font-weight: 900;
            background: linear-gradient(135deg, #56ab2f, #a8e6cf);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 2rem;
            letter-spacing: -0.02em;
            text-shadow: 0 0 30px rgba(86, 171, 47, 0.3);
        }

        .stock-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .stock-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .stock-badge:hover::before {
            left: 100%;
        }

        .in-stock {
            background: var(--success);
            color: white;
            box-shadow: 0 10px 25px rgba(86, 171, 47, 0.3);
        }

        .out-of-stock {
            background: var(--danger);
            color: white;
            box-shadow: 0 10px 25px rgba(252, 70, 107, 0.3);
        }

        .alert {
            backdrop-filter: blur(15px);
            border: none;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            font-weight: 600;
            position: relative;
            overflow: hidden;
        }

        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .alert-success {
            background: rgba(86, 171, 47, 0.2);
            color: #a8e6cf;
            border-left: 4px solid #56ab2f;
        }

        .alert-danger {
            background: rgba(252, 70, 107, 0.2);
            color: #ff8a95;
            border-left: 4px solid #fc466b;
        }

        .quantity-section {
            margin-bottom: 2rem;
        }

        .quantity-label {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            display: block;
        }

        .quantity-control {
            width: 120px;
            padding: 1rem;
            border: 2px solid var(--glass-border);
            border-radius: 12px;
            background: var(--glass);
            color: black;
            font-size: 1.1rem;
            font-weight: 600;
            text-align: center;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .quantity-control:focus {
            outline: none;
            border-color: rgba(255, 107, 107, 0.5);
            box-shadow: 0 0 20px rgba(255, 107, 107, 0.2);
        }

        .btn-add-cart {
            background: var(--primary);
            border: none;
            border-radius: 16px;
            padding: 1.5rem 3rem;
            color: white;
            font-weight: 800;
            font-size: 1.2rem;
            width: 100%;
            margin-bottom: 1rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: var(--glow);
        }

        .btn-add-cart::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.4s, height 0.4s;
        }

        .btn-add-cart:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-add-cart:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 20px 40px rgba(255, 107, 107, 0.4);
        }

        .btn-notify {
            background: var(--warning);
            border: none;
            border-radius: 16px;
            padding: 1.2rem 2.5rem;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-notify:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 216, 155, 0.4);
        }

        .login-prompt {
            background: var(--glass-strong);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 2rem;
            border: 1px solid var(--glass-border);
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .login-prompt::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--warning);
        }

        .login-prompt p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .login-prompt a {
            color: #ffd89b;
            text-decoration: none;
            font-weight: 700;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: rgba(255, 216, 155, 0.2);
            transition: all 0.3s ease;
        }

        .login-prompt a:hover {
            background: rgba(255, 216, 155, 0.3);
            transform: scale(1.05);
        }

        .divider {
            height: 2px;
            background: linear-gradient(to right, transparent, rgba(255, 255, 255, 0.3), transparent);
            margin: 3rem 0;
            position: relative;
        }

        .divider::before {
            content: '✨';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(255, 255, 255, 0.1);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 1.2rem;
        }

        .navigation-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-back {
            background: var(--glass);
            border: 2px solid var(--glass-border);
            border-radius: 16px;
            padding: 1rem 2rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            flex: 1;
        }

        .btn-back:hover {
            background: var(--glass-strong);
            border-color: rgba(255, 255, 255, 0.4);
            transform: translateY(-2px);
            color: white;
        }

        .btn-home {
            background: var(--home-gradient);
            border: none;
            border-radius: 16px;
            padding: 1rem 2rem;
            color: white;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            flex: 1;
        }

        .btn-home::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.4s, height 0.4s;
        }

        .btn-home:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-home:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4);
        }

        .floating-elements {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: -1;
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(45deg, rgba(255,107,107,0.1), rgba(78,205,196,0.1));
            animation: float-shape 20s infinite ease-in-out;
        }

        .floating-shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: -2s;
        }

        .floating-shape:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 10%;
            animation-delay: -8s;
        }

        .floating-shape:nth-child(3) {
            width: 60px;
            height: 60px;
            bottom: 20%;
            left: 20%;
            animation-delay: -15s;
        }

        @keyframes float-shape {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
                opacity: 0.3;
            }
            25% {
                transform: translateY(-20px) rotate(90deg);
                opacity: 0.5;
            }
            50% {
                transform: translateY(-10px) rotate(180deg);
                opacity: 0.3;
            }
            75% {
                transform: translateY(-30px) rotate(270deg);
                opacity: 0.4;
            }
        }

        .pulse-glow {
            animation: pulse-glow 3s ease-in-out infinite alternate;
        }

        @keyframes pulse-glow {
            0% {
                box-shadow: 0 0 20px rgba(255, 107, 107, 0.2);
            }
            100% {
                box-shadow: 0 0 40px rgba(255, 107, 107, 0.4), 0 0 60px rgba(78, 205, 196, 0.2);
            }
        }

        @media (max-width: 768px) {
            .product-container {
                padding: 1rem;
            }
            
            .product-hero {
                padding: 2rem;
            }
            
            .product-details {
                padding: 1.5rem;
            }
            
            .product-image {
                height: 300px;
            }
            
            .product-meta {
                padding: 1.5rem;
            }
            
            .btn-add-cart {
                padding: 1.2rem 2rem;
                font-size: 1rem;
            }
            
            .navigation-buttons {
                flex-direction: column;
            }
            
            .btn-back, .btn-home {
                flex: none;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="floating-elements">
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
    </div>
    
    @extends('layouts.app')

    @section('content')
    <div class="container-fluid product-container">
        <div class="glass-morphism pulse-glow">
            <div class="product-hero">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="product-image-container">
                            <img src="/images/{{ $product->image }}" class="product-image" alt="{{ $product->name }}">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="product-details">
                            <h1 class="product-title">{{ $product->name }}</h1>
                            <p class="product-description">{{ $product->description }}</p>
                            
                            <div class="product-meta">
                                <div class="meta-item">
                                    <div class="meta-icon">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                    <span>Category: {{ ucfirst($product->category) }}</span>
                                </div>
                                <div class="meta-item">
                                    <div class="meta-icon">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <span>Seller: {{ $product->user->name ?? 'Premium Store' }}</span>
                                </div>
                            </div>

                            <div class="product-price">${{ number_format($product->price, 2) }}</div>
                            
                            @if($product->stock > 0)
                                <div class="stock-badge in-stock">
                                    <i class="fas fa-check-circle me-2"></i>
                                    In Stock ({{ $product->stock }} available)
                                </div>
                            @else
                                <div class="stock-badge out-of-stock">
                                    <i class="fas fa-times-circle me-2"></i>
                                    Out of Stock
                                </div>
                            @endif

                            {{-- Flash messages --}}
                            @if(session('success'))
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                                </div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                                </div>
                            @endif

                            {{-- Add to Cart Form --}}
                            @auth
                                @if($product->stock > 0)
                                    <form method="POST" action="{{ route('cart.store') }}" id="addToCartForm">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <div class="quantity-section">
                                            <label class="quantity-label">
                                                <i class="fas fa-cubes me-2"></i>Quantity
                                            </label>
                                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="quantity-control">
                                        </div>
                                        <button type="submit" class="btn btn-add-cart">
                                            <i class="fas fa-shopping-cart me-3"></i>Add to Cart
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-notify">
                                        <i class="fas fa-bell me-2"></i>Notify When Available
                                    </button>
                                @endif
                            @else
                                <div class="login-prompt">
                                    <p>
                                        <i class="fas fa-lock me-2"></i>
                                        Experience luxury shopping - 
                                        <a href="{{ route('login') }}">Sign in</a> 
                                        to add this premium item to your collection
                                    </p>
                                </div>
                            @endauth

                            <div class="divider"></div>

                            <div class="navigation-buttons">
                                <button class="btn btn-back" onclick="window.history.back();">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Collection
                                </button>
                                <button class="btn btn-home" onclick="goToHome();">
                                    <i class="fas fa-home me-2"></i>Go to Home
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Function to go to home with refresh
        function goToHome() {
    window.location.replace("{{ route('home') }}");
}

        // Enhanced product image animations
        document.addEventListener('DOMContentLoaded', function() {
            const productImage = document.querySelector('.product-image-container');
            const details = document.querySelector('.product-details');
            
            // Initial state
            productImage.style.opacity = "0";
            productImage.style.transform = "scale(0.8) rotateY(-15deg)";
            details.style.opacity = "0";
            details.style.transform = "translateX(50px)";
            
            // Animate in
            setTimeout(() => {
                productImage.style.transition = "all 1s cubic-bezier(0.4, 0, 0.2, 1)";
                productImage.style.opacity = "1";
                productImage.style.transform = "scale(1) rotateY(0deg)";
                
                setTimeout(() => {
                    details.style.transition = "all 0.8s cubic-bezier(0.4, 0, 0.2, 1)";
                    details.style.opacity = "1";
                    details.style.transform = "translateX(0)";
                }, 300);
            }, 100);
        });

        // Interactive quantity control
        const quantityInput = document.querySelector('.quantity-control');
        if (quantityInput) {
            quantityInput.addEventListener('focus', function() {
                this.style.transform = 'scale(1.05)';
                this.style.boxShadow = '0 0 30px rgba(255, 107, 107, 0.3)';
            });
            
            quantityInput.addEventListener('blur', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = '';
            });
        }

        // Add to cart form submission with home redirect
        const addToCartForm = document.getElementById('addToCartForm');
        if (addToCartForm) {
            addToCartForm.addEventListener('submit', function(e) {
                // Let the form submit normally, then redirect to home
                setTimeout(() => {
                    goToHome();
                }, 1000); // Wait 1 second for the form to process
            });
        }

        // Add to cart button enhancement
        const addToCartBtn = document.querySelector('.btn-add-cart');
        if (addToCartBtn) {
            addToCartBtn.addEventListener('click', function(e) {
                // Create ripple effect
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        }

        // Mouse parallax effect for floating shapes
        document.addEventListener('mousemove', (e) => {
            const shapes = document.querySelectorAll('.floating-shape');
            const mouseX = e.clientX / window.innerWidth;
            const mouseY = e.clientY / window.innerHeight;
            
            shapes.forEach((shape, index) => {
                const speed = (index + 1) * 0.5;
                const x = (mouseX - 0.5) * speed * 20;
                const y = (mouseY - 0.5) * speed * 20;
                
                shape.style.transform = `translate(${x}px, ${y}px) rotate(${x}deg)`;
            });
        });
    </script>

    <style>
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            pointer-events: none;
        }

        @keyframes ripple-animation {
            to {
                transform: scale(2);
                opacity: 0;
            }
        }
    </style>
</body>
</html>