<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxe Fragrance Collection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=Lato:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --luxury-purple: #6B46C1;
            --deep-purple: #4C1D95;
            --rose-gold: #E8B4CB;
            --champagne: #F7E7CE;
            --pearl-white: #FEFCF8;
            --charcoal: #2D2A32;
            --soft-lavender: #E5E7EB;
            --gradient-luxury: linear-gradient(135deg, #6B46C1 0%, #E8B4CB 50%, #F7E7CE 100%);
            --gradient-card: linear-gradient(145deg, #FEFCF8 0%, #F7E7CE 100%);
            --shadow-elegant: 0 20px 60px rgba(107, 70, 193, 0.15);
            --shadow-hover: 0 30px 80px rgba(107, 70, 193, 0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--gradient-luxury);
            font-family: 'Lato', sans-serif;
            min-height: 100vh;
            color: var(--charcoal);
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
            background: 
                radial-gradient(circle at 20% 80%, rgba(232, 180, 203, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(247, 231, 206, 0.3) 0%, transparent 50%);
            animation: etherealFloat 30s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes etherealFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(-30px, -50px) rotate(90deg); }
            50% { transform: translate(50px, -30px) rotate(180deg); }
            75% { transform: translate(-20px, 40px) rotate(270deg); }
        }

        .elegant-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 3rem 2rem;
        }

        .header-section {
            background: rgba(254, 252, 248, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 3rem 2rem;
            margin-bottom: 4rem;
            box-shadow: var(--shadow-elegant);
            border: 1px solid rgba(232, 180, 203, 0.2);
            text-align: center;
            position: relative;
        }

        .header-section::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: var(--gradient-luxury);
            border-radius: 32px;
            z-index: -1;
        }

        .collection-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--deep-purple);
            margin-bottom: 1rem;
            text-shadow: 0 4px 8px rgba(107, 70, 193, 0.1);
        }

        .collection-subtitle {
            font-size: 1.3rem;
            color: var(--luxury-purple);
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .add-fragrance-btn {
            background: var(--gradient-luxury);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 10px 30px rgba(107, 70, 193, 0.3);
            position: relative;
            overflow: hidden;
        }

        .add-fragrance-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }

        .add-fragrance-btn:hover::before {
            left: 100%;
        }

        .add-fragrance-btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 50px rgba(107, 70, 193, 0.4);
            color: white;
        }

        .success-alert {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 20px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            font-weight: 500;
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.2);
        }

        .fragrances-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2.5rem;
            margin-bottom: 3rem;
        }

        .fragrance-card {
            background: var(--gradient-card);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: var(--shadow-elegant);
            transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            border: 1px solid rgba(232, 180, 203, 0.2);
            position: relative;
            transform-style: preserve-3d;
        }

        .fragrance-card:hover {
            transform: translateY(-15px) rotateX(5deg);
            box-shadow: var(--shadow-hover);
        }

        .fragrance-image {
            height: 280px;
            position: relative;
            background: linear-gradient(135deg, #E8B4CB 0%, #F7E7CE 100%);
            overflow: hidden;
        }

        .fragrance-image::before {
            content: '✨';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 5rem;
            opacity: 0.2;
            z-index: 1;
        }

        .fragrance-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s ease;
            z-index: 2;
            position: relative;
        }

        .fragrance-card:hover .fragrance-image img {
            transform: scale(1.1);
        }

        .fragrance-details {
            padding: 2rem;
            text-align: center;
        }

        .fragrance-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            font-weight: 600;
            color: var(--deep-purple);
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .fragrance-price {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--luxury-purple);
            margin-bottom: 1.5rem;
            font-family: 'Cormorant Garamond', serif;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
            justify-content: center;
        }

        .luxury-btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 15px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
        }

        .btn-view {
            background: linear-gradient(135deg, #6B46C1 0%, #8B5CF6 100%);
            color: white;
            box-shadow: 0 8px 20px rgba(107, 70, 193, 0.3);
        }

        .btn-edit {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
            color: white;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
        }

        .btn-delete {
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
            color: white;
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
        }

        .luxury-btn:hover {
            transform: translateY(-3px);
            color: white;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            background: rgba(254, 252, 248, 0.9);
            border-radius: 30px;
            backdrop-filter: blur(20px);
            box-shadow: var(--shadow-elegant);
        }

        .empty-icon {
            font-size: 6rem;
            color: var(--rose-gold);
            margin-bottom: 2rem;
            opacity: 0.7;
        }

        .empty-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            color: var(--deep-purple);
            margin-bottom: 1rem;
        }

        .empty-text {
            font-size: 1.2rem;
            color: var(--luxury-purple);
            margin-bottom: 2rem;
        }

        .pagination {
            justify-content: center;
            margin-top: 3rem;
        }

        .page-link {
            background: rgba(254, 252, 248, 0.9);
            border: 1px solid rgba(232, 180, 203, 0.3);
            color: var(--luxury-purple);
            padding: 0.8rem 1.2rem;
            border-radius: 12px;
            margin: 0 0.3rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .page-item.active .page-link {
            background: var(--gradient-luxury);
            color: white;
            box-shadow: 0 8px 20px rgba(107, 70, 193, 0.3);
        }

        .page-link:hover {
            background: var(--luxury-purple);
            color: white;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .elegant-container {
                padding: 2rem 1rem;
            }

            .collection-title {
                font-size: 2.5rem;
            }

            .fragrances-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
            }

            .luxury-btn {
                width: 100%;
                max-width: 200px;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <div class="elegant-container">
        <div class="header-section">
            <h1 class="collection-title">Fragrance Collection</h1>
            <p class="collection-subtitle">Discover the essence of luxury in every bottle</p>
            <a href="{{ route('products.create') }}" class="add-fragrance-btn">
                <i class="fas fa-magic"></i> Add New Fragrance
            </a>
        </div>

        @if(session('success'))
            <div class="success-alert">{{ session('success') }}</div>
        @endif

        @if($products->count() > 0)
            <div class="fragrances-grid">
                @foreach($products as $product)
                    <div class="fragrance-card">
                        <div class="fragrance-image">
                            <img src="/images/{{ $product->image }}" alt="{{ $product->name }}">
                        </div>
                        <div class="fragrance-details">
                            <h3 class="fragrance-name">{{ $product->name }}</h3>
                            <p class="fragrance-price">${{ $product->price }}</p>
                            
                            <div class="action-buttons">
                                <a href="{{ route('products.show', $product) }}" class="luxury-btn btn-view">
                                    <i class="fas fa-eye"></i> Discover
                                </a>

                                @if($product->user_id == auth()->id())
                                    <a href="{{ route('products.edit', $product) }}" class="luxury-btn btn-edit">
                                        <i class="fas fa-palette"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="luxury-btn btn-delete" onclick="return confirm('Remove this fragrance from your collection?')">
                                            <i class="fas fa-times"></i> Remove
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $products->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-spray-can"></i>
                </div>
                <h2 class="empty-title">No Fragrances Yet</h2>
                <p class="empty-text">Start building your luxurious fragrance collection</p>
                <a href="{{ route('products.create') }}" class="add-fragrance-btn">
                    <i class="fas fa-magic"></i> Create Your First Fragrance
                </a>
            </div>
        @endif
    </div>
    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elegant card entrance animation
            const cards = document.querySelectorAll('.fragrance-card');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0) rotateX(0)';
                        }, index * 150);
                    }
                });
            }, { threshold: 0.1 });

            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px) rotateX(-10deg)';
                card.style.transition = 'all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                observer.observe(card);
            });
        });
    </script>
</body>
</html>