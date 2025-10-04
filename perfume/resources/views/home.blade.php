<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxe Fragrance Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #8B4A9C;
            --secondary-color: #2D1B3D;
            --accent-gold: #D4AF37;
            --accent-rose: #E8B4CB;
            --dark-purple: #1A0B2E;
            --light-purple: #F5F3FF;
            --cream: #FDF7F0;
            --pearl: #F8F6F3;
            --gradient-main: linear-gradient(135deg, #8B4A9C 0%, #D4AF37 100%);
            --gradient-card: linear-gradient(145deg, rgba(255,255,255,0.9), rgba(248,246,243,0.8));
            --shadow-soft: 0 10px 40px rgba(139, 74, 156, 0.1);
            --shadow-hover: 0 20px 60px rgba(139, 74, 156, 0.2);
            --transition-smooth: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #F5F3FF 0%, #FDF7F0 50%, #F8F6F3 100%);
            color: var(--secondary-color);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(139, 74, 156, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(212, 175, 55, 0.05) 0%, transparent 50%);
            z-index: -1;
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .welcome-title {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            background: var(--gradient-main);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            text-shadow: 0 4px 8px rgba(139, 74, 156, 0.1);
        }

        .welcome-subtitle {
            font-size: 1.2rem;
            color: var(--secondary-color);
            opacity: 0.8;
            font-weight: 300;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--gradient-card);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            padding: 2rem;
            text-align: center;
            box-shadow: var(--shadow-soft);
            transition: var(--transition-smooth);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-main);
        }

        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--shadow-hover);
        }

        .stat-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: var(--gradient-main);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            box-shadow: 0 8px 24px rgba(139, 74, 156, 0.3);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
            font-family: 'Playfair Display', serif;
        }

        .stat-label {
            font-size: 1.1rem;
            color: var(--secondary-color);
            opacity: 0.8;
            font-weight: 500;
        }

        .actions-section {
            background: var(--gradient-card);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            padding: 2.5rem;
            margin-bottom: 3rem;
            box-shadow: var(--shadow-soft);
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--gradient-main);
            border-radius: 2px;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .action-btn {
            background: var(--gradient-main);
            color: white;
            border: none;
            border-radius: 16px;
            padding: 1.2rem 2rem;
            font-size: 1.1rem;
            font-weight: 500;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            transition: var(--transition-smooth);
            box-shadow: 0 8px 24px rgba(139, 74, 156, 0.3);
            position: relative;
            overflow: hidden;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .action-btn:hover::before {
            left: 100%;
        }

        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(139, 74, 156, 0.4);
            color: white;
        }

        .featured-section {
            background: var(--gradient-card);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: var(--shadow-soft);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-soft);
            transition: var(--transition-smooth);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .product-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-hover);
        }

        .product-image {
            height: 240px;
            background: linear-gradient(135deg, #E8B4CB 0%, #D4AF37 100%);
            position: relative;
            overflow: hidden;
        }

        .product-image::before {
            content: '🌸';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 4rem;
            opacity: 0.3;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition-smooth);
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-info {
            padding: 1.8rem;
            text-align: center;
        }

        .product-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 0.8rem;
        }

        .product-price {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1.2rem;
            font-family: 'Playfair Display', serif;
        }

        .product-btn {
            background: var(--gradient-main);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.8rem 1.8rem;
            font-weight: 500;
            transition: var(--transition-smooth);
            text-decoration: none;
            display: inline-block;
        }

        .product-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 74, 156, 0.4);
            color: white;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1rem;
            }

            .welcome-title {
                font-size: 2.5rem;
            }

            .stats-grid,
            .action-buttons,
            .products-grid {
                grid-template-columns: 1fr;
            }

            .stat-card,
            .actions-section,
            .featured-section {
                padding: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .welcome-title {
                font-size: 2rem;
            }

            .stat-number {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <div class="dashboard-container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1 class="welcome-title">Welcome to Luxe Fragrance</h1>
            <p class="welcome-subtitle">Discover your signature scent, {{ auth()->user()->name }}</p>
        </div>
        
        <!-- Quick Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-spray-can"></i>
                </div>
                <div class="stat-number">{{ $productsCount }}</div>
                <div class="stat-label">My Fragrances</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="stat-number">{{ $ordersCount }}</div>
                <div class="stat-label">Fragrance Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="stat-number">{{ $cartCount }}</div>
                <div class="stat-label">Wishlist Items</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="actions-section">
            <h3 class="section-title">Quick Actions</h3>
            <div class="action-buttons">
                <a href="{{ route('products.create') }}" class="action-btn">
                    <i class="fas fa-plus-circle"></i>
                    Add New Fragrance
                </a>
                <a href="{{ route('products.index') }}" class="action-btn">
                    <i class="fas fa-palette"></i>
                    My Fragrance Collection
                </a>
                <a href="{{ route('orders.index') }}" class="action-btn">
                    <i class="fas fa-clipboard-list"></i>
                    Order History
                </a>
                <a href="{{ route('cart.index') }}" class="action-btn">
                    <i class="fas fa-heart"></i>
                    My Wishlist
                </a>
            </div>
        </div>

        <!-- Featured Fragrances -->
        <div class="featured-section">
            <h3 class="section-title">Featured Fragrances</h3>
            <div class="products-grid">
                @foreach($featuredProducts as $product)
                <div class="product-card">
                    <div class="product-image">
                        <img src="/images/{{ $product->image }}" alt="{{ $product->name }}">
                    </div>
                    <div class="product-info">
                        <h4 class="product-name">{{ $product->name }}</h4>
                        <p class="product-price">${{ $product->price }}</p>
                        <a href="{{ route('products.show', $product) }}" class="product-btn">
                            Discover Scent
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>