<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Luxury Fragrance</title>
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
            --gradient-luxury: linear-gradient(135deg, #6B46C1 0%, #E8B4CB 50%, #F7E7CE 100%);
            --gradient-form: linear-gradient(145deg, #FEFCF8 0%, rgba(247, 231, 206, 0.5) 100%);
            --shadow-elegant: 0 25px 70px rgba(107, 70, 193, 0.15);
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
            padding: 2rem 0;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 30% 70%, rgba(232, 180, 203, 0.2) 0%, transparent 60%),
                radial-gradient(circle at 70% 30%, rgba(247, 231, 206, 0.2) 0%, transparent 60%);
            animation: dreamyFloat 25s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes dreamyFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(-20px, -40px) scale(1.1); }
            66% { transform: translate(40px, -20px) scale(0.9); }
        }

        .form-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .main-form-card {
            background: var(--gradient-form);
            backdrop-filter: blur(25px);
            border-radius: 35px;
            padding: 3rem;
            box-shadow: var(--shadow-elegant);
            border: 1px solid rgba(232, 180, 203, 0.3);
            position: relative;
            overflow: hidden;
        }

        .main-form-card::before {
            content: '';
            position: absolute;
            top: -3px;
            left: -3px;
            right: -3px;
            bottom: -3px;
            background: var(--gradient-luxury);
            border-radius: 38px;
            z-index: -1;
            opacity: 0.7;
        }

        .form-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .form-icon {
            width: 100px;
            height: 100px;
            background: var(--gradient-luxury);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 2.5rem;
            color: white;
            box-shadow: 0 15px 40px rgba(107, 70, 193, 0.3);
            position: relative;
        }

        .form-icon::after {
            content: '';
            position: absolute;
            inset: -10px;
            border: 2px solid transparent;
            border-radius: 50%;
            background: var(--gradient-luxury);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: xor;
            animation: iconGlow 3s ease-in-out infinite;
        }

        @keyframes iconGlow {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.1); }
        }

        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            font-weight: 700;
            color: var(--deep-purple);
            margin-bottom: 0.5rem;
            text-shadow: 0 4px 8px rgba(107, 70, 193, 0.1);
        }

        .form-subtitle {
            font-size: 1.2rem;
            color: var(--luxury-purple);
            opacity: 0.8;
        }

        .luxury-form {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6);
        }

        .form-group {
            margin-bottom: 2rem;
            position: relative;
        }

        .form-label {
            font-weight: 600;
            color: var(--deep-purple);
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid rgba(232, 180, 203, 0.3);
            border-radius: 15px;
            padding: 1rem 1.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            color: var(--charcoal);
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 1);
            border-color: var(--luxury-purple);
            box-shadow: 0 0 0 4px rgba(107, 70, 193, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: rgba(45, 42, 50, 0.5);
            font-style: italic;
        }

        .price-stock-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .image-preview-section {
            background: linear-gradient(135deg, rgba(232, 180, 203, 0.1) 0%, rgba(247, 231, 206, 0.1) 100%);
            border: 2px dashed rgba(107, 70, 193, 0.3);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            margin: 2rem 0;
            transition: all 0.3s ease;
        }

        .image-preview-section:hover {
            border-color: var(--luxury-purple);
            background: linear-gradient(135deg, rgba(232, 180, 203, 0.15) 0%, rgba(247, 231, 206, 0.15) 100%);
        }

        .preview-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            color: var(--deep-purple);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .current-image {
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            max-width: 250px;
            height: auto;
            margin-bottom: 1.5rem;
            border: 3px solid rgba(232, 180, 203, 0.3);
        }

        .info-text {
            color: var(--luxury-purple);
            font-style: italic;
            margin-top: 0.5rem;
            opacity: 0.8;
        }

        .submit-btn {
            background: var(--gradient-luxury);
            color: white;
            border: none;
            border-radius: 20px;
            padding: 1.2rem 3rem;
            font-size: 1.2rem;
            font-weight: 600;
            width: 100%;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 15px 40px rgba(107, 70, 193, 0.3);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 25px 60px rgba(107, 70, 193, 0.4);
        }

        .fragrance-categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 0.5rem;
        }

        .category-option {
            background: rgba(255, 255, 255, 0.7);
            border: 2px solid rgba(232, 180, 203, 0.3);
            border-radius: 15px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }

        .category-option:hover,
        .category-option.selected {
            background: var(--gradient-luxury);
            color: white;
            border-color: var(--deep-purple);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(107, 70, 193, 0.2);
        }

        .category-icon {
            font-size: 1.5rem;
        }

        @media (max-width: 768px) {
            .form-container {
                padding: 0 1rem;
            }

            .main-form-card {
                padding: 2rem;
                border-radius: 25px;
            }

            .form-title {
                font-size: 2.2rem;
            }

            .price-stock-row {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .luxury-form {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <div class="form-container">
        <div class="main-form-card">
            <div class="form-header">
                <div class="form-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h1 class="form-title">Edit Fragrance</h1>
                <p class="form-subtitle">Refine your signature scent</p>
            </div>

            <div class="luxury-form">
                <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-spray-can"></i>
                            Fragrance Name
                        </label>
                        <input type="text" name="name" class="form-control" value="{{ $product->name }}" required placeholder="Enter your fragrance name">
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-feather-alt"></i>
                            Fragrance Description
                        </label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Describe the notes, mood, and essence of your fragrance...">{{ $product->description }}</textarea>
                    </div>

                    <div class="price-stock-row">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-gem"></i>
                                Price ($)
                            </label>
                            <input type="number" name="price" step="0.01" class="form-control" value="{{ $product->price }}" required placeholder="0.00">
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-boxes"></i>
                                Stock Available
                            </label>
                            <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required placeholder="Quantity">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tags"></i>
                            Fragrance Category
                        </label>
                        <select name="category" class="form-select">
                            <option value="perfume" {{ $product->category == 'perfume' ? 'selected' : '' }}>🌹 Perfume</option>
                            <option value="cologne" {{ $product->category == 'cologne' ? 'selected' : '' }}>🌿 Cologne</option>
                            <option value="essential-oils" {{ $product->category == 'essential-oils' ? 'selected' : '' }}>🌸 Essential Oils</option>
                            <option value="body-mist" {{ $product->category == 'body-mist' ? 'selected' : '' }}>💫 Body Mist</option>
                            <option value="luxury-collection" {{ $product->category == 'luxury-collection' ? 'selected' : '' }}>👑 Luxury Collection</option>
                        </select>
                    </div>

                    <div class="image-preview-section">
                        <h3 class="preview-title">
                            <i class="fas fa-image"></i>
                            Current Fragrance Image
                        </h3>
                        <img src="/images/{{ $product->image }}" class="current-image" alt="Current fragrance">
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-camera"></i>
                                Upload New Image
                            </label>
                            <input type="file" name="image" class="form-control">
                            <div class="info-text">Leave blank to keep current image</div>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">
                        <i class="fas fa-magic me-2"></i> Update Fragrance
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Image preview functionality
            const fileInput = document.querySelector('input[type="file"]');
            const currentImage = document.querySelector('.current-image');
            
            fileInput.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        currentImage.src = e.target.result;
                        currentImage.style.transform = 'scale(1.05)';
                        setTimeout(() => {
                            currentImage.style.transform = 'scale(1)';
                        }, 300);
                    }
                    
                    reader.readAsDataURL(e.target.files[0]);
                }
            });

            // Form animation
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.opacity = '0';
                group.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    group.style.transition = 'all 0.5s ease';
                    group.style.opacity = '1';
                    group.style.transform = 'translateY(0)';
                }, 100 + (index * 100));
            });
        });
    </script>
</body>
</html>