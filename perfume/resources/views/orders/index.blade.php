<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1e40af;
            --secondary-color: #3b82f6;
            --accent-color: #dbeafe;
            --dark-blue: #1e3a8a;
            --light-bg: #eff6ff;
            --glass-bg: rgba(255, 255, 255, 0.9);
            --glass-border: rgba(59, 130, 246, 0.2);
            --text-dark: #1e293b;
            --text-light: #64748b;
            --home-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        body {
            background: linear-gradient(135deg, var(--light-bg) 0%, #dbeafe 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
            min-height: 100vh;
            padding: 20px;
        }

        .orders-container {
            max-width: 900px;
            margin: 2rem auto;
        }

        .glass-panel {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            border: 1px solid var(--glass-border);
            box-shadow: 0 8px 32px rgba(30, 58, 138, 0.1);
            overflow: hidden;
            padding: 2rem;
        }

        .orders-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .orders-title {
            color: var(--dark-blue);
            font-weight: 700;
            margin: 0;
            border-bottom: 2px solid var(--secondary-color);
            padding-bottom: 0.5rem;
        }

        .navigation-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .order-card {
            background: rgba(219, 234, 254, 0.5);
            border-radius: 12px;
            border: 1px solid rgba(59, 130, 246, 0.2);
            margin-bottom: 1.5rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(30, 58, 138, 0.15);
            border-color: var(--secondary-color);
        }

        .order-header {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .order-id {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .order-date {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .order-body {
            padding: 1.5rem;
        }

        .order-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            margin-bottom: 0.75rem;
            border: 1px solid rgba(59, 130, 246, 0.1);
        }

        .order-item:last-child {
            margin-bottom: 0;
        }

        .item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            margin-right: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .item-details {
            flex-grow: 1;
        }

        .item-name {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .item-quantity {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .item-price {
            color: #059669;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .order-summary {
            background: rgba(219, 234, 254, 0.7);
            border-radius: 8px;
            padding: 1rem;
            margin-top: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .order-total {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.2rem;
        }

        .order-status {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.2);
            color: #d97706;
        }

        .status-processing {
            background: rgba(59, 130, 246, 0.2);
            color: var(--primary-color);
        }

        .status-completed {
            background: rgba(16, 185, 129, 0.2);
            color: #059669;
        }

        .status-cancelled {
            background: rgba(239, 68, 68, 0.2);
            color: #dc2626;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.2);
            color: #065f46;
            border: none;
            border-left: 4px solid #10b981;
            border-radius: 8px;
        }

        .empty-orders {
            text-align: center;
            padding: 3rem;
            color: var(--text-light);
        }

        .empty-icon {
            font-size: 4rem;
            color: var(--secondary-color);
            margin-bottom: 1rem;
            opacity: 0.7;
        }

        .explore-btn {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 1rem;
            text-decoration: none;
            display: inline-block;
        }

        .explore-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(30, 58, 138, 0.2);
            color: white;
        }

        .btn-home {
            background: var(--home-gradient);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-block;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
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
            color: white;
            text-decoration: none;
        }

        .btn-orders {
            background: var(--success-gradient);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 6px 12px rgba(5, 150, 105, 0.2);
        }

        .btn-orders:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(5, 150, 105, 0.3);
            color: white;
            text-decoration: none;
        }

        .refresh-notice {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.1));
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            text-align: center;
            color: #065f46;
            font-weight: 500;
        }

        .auto-refresh-indicator {
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(16, 185, 129, 0.9);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .auto-refresh-indicator.show {
            opacity: 1;
        }

        @media (max-width: 768px) {
            .orders-container {
                padding: 1rem;
            }
            
            .glass-panel {
                padding: 1.5rem;
            }
            
            .orders-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .navigation-buttons {
                width: 100%;
                justify-content: center;
            }
            
            .btn-home, .btn-orders {
                flex: 1;
                text-align: center;
            }
            
            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .order-summary {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .order-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .item-price {
                margin-top: 0.5rem;
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>
    <div class="auto-refresh-indicator" id="refreshIndicator">
        <i class="fas fa-sync-alt me-1"></i> Page will refresh in <span id="countdown">30</span>s
    </div>

    @extends('layouts.app')

    @section('content')
    <div class="container orders-container">
        <div class="glass-panel">
            <div class="orders-header">
                <h2 class="orders-title"><i class="fas fa-receipt me-2"></i>My Orders</h2>
                <div class="navigation-buttons">
                    <button class="btn-home" onclick="goToHome()">
                        <i class="fas fa-home me-2"></i>Go to Home
                    </button>
                    <a href="{{ route('orders.index') }}" class="btn-orders">
                        <i class="fas fa-refresh me-2"></i>Refresh Orders
                    </a>
                </div>
            </div>

            <div class="refresh-notice">
                <i class="fas fa-info-circle me-2"></i>
                This page automatically refreshes every 30 seconds to show the latest orders. 
                Click "Go to Home" to return to the main page with a fresh view.
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if($orders->count() > 0)
                @foreach($orders as $order)
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-id">Order #{{ $order->id }}</div>
                            <div class="order-date">{{ $order->created_at->format('M d, Y') }}</div>
                        </div>
                        <div class="order-body">
                            @foreach($order->items as $item)
                                <div class="order-item">
                                    <img src="/images/{{ $item->product->image }}" alt="{{ $item->product->name }}" class="item-image">
                                    <div class="item-details">
                                        <div class="item-name">{{ $item->product->name }}</div>
                                        <div class="item-quantity">Quantity: {{ $item->quantity }}</div>
                                    </div>
                                    <div class="item-price">${{ number_format($item->price * $item->quantity, 2) }}</div>
                                </div>
                            @endforeach
                            
                            <div class="order-summary">
                                <div>
                                    <strong class="order-total">Total: ${{ number_format($order->total, 2) }}</strong>
                                </div>
                                <div>
                                    <span class="order-status status-{{ $order->status }}">
                                        <i class="fas 
                                            @if($order->status == 'pending') fa-clock 
                                            @elseif($order->status == 'processing') fa-cog 
                                            @elseif($order->status == 'completed') fa-check-circle 
                                            @elseif($order->status == 'cancelled') fa-times-circle 
                                            @endif me-1"></i>
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-orders">
                    <div class="empty-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h4>You have no orders yet</h4>
                    <p>Start shopping to see your orders here</p>
                    <a href="{{ route('products.index') }}" class="explore-btn">
                        <i class="fas fa-store me-2"></i> Explore Products
                    </a>
                    <br><br>
                    <button class="btn-home" onclick="goToHome()">
                        <i class="fas fa-home me-2"></i>Go to Home
                    </button>
                </div>
            @endif
        </div>
    </div>
    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Function to go to home with refresh
        function goToHome() {
    // Clear any running intervals
    if (window.refreshInterval) {
        clearInterval(window.refreshInterval);
    }
    if (window.countdownInterval) {
        clearInterval(window.countdownInterval);
    }

    // Navigate and refresh home
    window.location.replace("{{ route('home') }}");
}


        // Auto refresh functionality with countdown
        let countdown = 30;
        const refreshIndicator = document.getElementById('refreshIndicator');
        const countdownElement = document.getElementById('countdown');

        // Show refresh indicator after 25 seconds
        setTimeout(() => {
            refreshIndicator.classList.add('show');
        }, 25000);

        // Update countdown
        window.countdownInterval = setInterval(() => {
            countdown--;
            countdownElement.textContent = countdown;
            
            if (countdown <= 0) {
                clearInterval(window.countdownInterval);
                // Refresh the page
                window.location.reload();
            }
        }, 1000);

        // Main auto refresh every 30 seconds
        window.refreshInterval = setTimeout(function() {
            window.location.reload();
        }, 30000);

        // Add subtle animation to order cards when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const orderCards = document.querySelectorAll('.order-card');
            orderCards.forEach((card, index) => {
                card.style.opacity = "0";
                card.style.transform = "translateY(20px)";
                
                setTimeout(() => {
                    card.style.transition = "opacity 0.5s ease, transform 0.5s ease";
                    card.style.opacity = "1";
                    card.style.transform = "translateY(0)";
                }, 100 + (index * 100));
            });

            // Animate the refresh notice
            const refreshNotice = document.querySelector('.refresh-notice');
            if (refreshNotice) {
                refreshNotice.style.opacity = "0";
                refreshNotice.style.transform = "translateY(-10px)";
                
                setTimeout(() => {
                    refreshNotice.style.transition = "opacity 0.5s ease, transform 0.5s ease";
                    refreshNotice.style.opacity = "1";
                    refreshNotice.style.transform = "translateY(0)";
                }, 200);
            }
        });

        // Clear intervals when page is about to unload
        window.addEventListener('beforeunload', function() {
            if (window.refreshInterval) {
                clearInterval(window.refreshInterval);
            }
            if (window.countdownInterval) {
                clearInterval(window.countdownInterval);
            }
        });

        // Handle page visibility change to pause/resume countdown
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                // Page is hidden, pause countdown
                if (window.countdownInterval) {
                    clearInterval(window.countdownInterval);
                }
                if (window.refreshInterval) {
                    clearTimeout(window.refreshInterval);
                }
            } else {
                // Page is visible again, resume countdown
                window.countdownInterval = setInterval(() => {
                    countdown--;
                    if (countdownElement) {
                        countdownElement.textContent = countdown;
                    }
                    
                    if (countdown <= 0) {
                        clearInterval(window.countdownInterval);
                        window.location.reload();
                    }
                }, 1000);
            }
        });
    </script>
</body>
</html>