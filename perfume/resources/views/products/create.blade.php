<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Luxury Fragrance</title>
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
            --success-green: #059669;
            --gradient-luxury: linear-gradient(135deg, #6B46C1 0%, #E8B4CB 50%, #F7E7CE 100%);
            --gradient-form: linear-gradient(145deg, #FEFCF8 0%, rgba(247, 231, 206, 0.4) 100%);
            --shadow-elegant: 0 30px 80px rgba(107, 70, 193, 0.15);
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
                radial-gradient(circle at 25% 75%, rgba(232, 180, 203, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 75% 25%, rgba(247, 231, 206, 0.3) 0%, transparent 50%);
            animation: mysticalFloat 28s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes mysticalFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(-40px, -30px) rotate(90deg); }
            50% { transform: translate(30px, -40px) rotate(180deg); }
            75% { transform: translate(-20px, 30px) rotate(270deg); }
        }

        .creation-container {
            max-width: 950px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .main-creation-card {
            background: var(--gradient-form);
            backdrop-filter: blur(30px);
            border-radius: 40px;
            padding: 3.5rem;
            box-shadow: var(--shadow-elegant);
            border: 1px solid rgba(232, 180, 203, 0.4);
            position: relative;
            overflow: hidden;
        }

        .main-creation-card::before {
            content: '';
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            background: var(--gradient-luxury);
            border-radius: 44px;
            z-index: -1;
            opacity: 0.8;
        }

        .creation-header {
            text-align: center;
            margin-bottom: 3.5rem;
            position: relative;
        }

        .creation-icon {
            width: 120px;
            height: 120px;
            background: var(--gradient-luxury);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: 3rem;
            color: white;
            box-shadow: 0 20px 50px rgba(107, 70, 193, 0.4);
            position: relative;
            animation: iconPulse 4s ease-in-out infinite;
        }

        @keyframes iconPulse {
            0%, 100% { transform: scale(1) rotate(0deg); }
            25% { transform: scale(1.05) rotate(5deg); }
            50% { transform: scale(1.1) rotate(0deg); }
            75% { transform: scale(1.05) rotate(-5deg); }
        }

        .creation-icon::after {
            content: '';
            position: absolute;
            inset: -15px;
            border: 3px solid transparent;
            border-radius: 50%;
            background: var(--gradient-luxury);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: xor;
            animation: iconHalo 3s linear infinite;
        }

        @keyframes iconHalo {
            0% { transform: rotate(0deg); opacity: 0.3; }
            50% { opacity: 0.7; }
            100% { transform: rotate(360deg); opacity: 0.3; }
        }

        .creation-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.2rem;
            font-weight: 700;
            color: var(--deep-purple);
            margin-bottom: 0.8rem;
            text-shadow: 0 4px 8px rgba(107, 70, 193, 0.1);
        }

        .creation-subtitle {
            font-size: 1.3rem;
            color: var(--luxury-purple);
            opacity: 0.9;
            font-style: italic;
        }

        .success-notification {
            background: linear-gradient(135deg, var(--success-green) 0%, #10B981 100%);
            color: white;
            border: none;
            border-radius: 20px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            font-weight: 600;
            text-align: center;
            box-shadow: 0 15px 40px rgba(5, 150, 105, 0.3);
            animation: slideInFromTop 0.5s ease;
        }

        @keyframes slideInFromTop {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .error-notification {
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
            color: white;
            border: none;
            border-radius: 20px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            animation: slideInFromTop 0.5s ease;
        }

        .luxury-creation-form {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 3rem;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: inset 0 2px 0 rgba(255, 255, 255, 0.7);
        }

        .form-section {
            margin-bottom: 2.5rem;
            position: relative;
        }

        .section-label {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--deep-purple);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .luxury-input, .luxury-textarea, .luxury-select {
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid rgba(232, 180, 203, 0.4);
            border-radius: 18px;
            padding: 1.2rem 1.8rem;
            font-size: 1rem;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            color: var(--charcoal);
            width: 100%;
        }

        .luxury-input:focus, .luxury-textarea:focus, .luxury-select:focus {
            background: rgba(255, 255, 255, 1);
            border-color: var(--luxury-purple);
            box-shadow: 0 0 0 6px rgba(107, 70, 193, 0.1);
            outline: none;
            transform: translateY(-2px);
        }

        .luxury-input::placeholder, .luxury-textarea::placeholder {
            color: rgba(45, 42, 50, 0.5);
            font-style: italic;
        }

        .dual-input-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .category-selection {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .category-card {
            background: rgba(255, 255, 255, 0.8);
            border: 2px solid rgba(232, 180, 203, 0.3);
            border-radius: 18px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--gradient-luxury);
            transition: left 0.4s ease;
            z-index: -1;
        }

        .category-card:hover::before,
        .category-card.selected::before {
            left: 0;
        }

        .category-card:hover,
        .category-card.selected {
            color: white;
            border-color: var(--deep-purple);
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(107, 70, 193, 0.3);
        }

        .category-emoji {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .category-name {
            font-weight: 600;
            font-size: 1rem;
        }

        .image-upload-zone {
            background: linear-gradient(135deg, rgba(232, 180, 203, 0.1) 0%, rgba(247, 231, 206, 0.1) 100%);
            border: 3px dashed rgba(107, 70, 193, 0.3);
            border-radius: 25px;
            padding: 3rem;
            text-align: center;
            transition: all 0.4s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .image-upload-zone:hover {
            border-color: var(--luxury-purple);
            background: linear-gradient(135deg, rgba(232, 180, 203, 0.2) 0%, rgba(247, 231, 206, 0.2) 100%);
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 4rem;
            color: var(--rose-gold);
            margin-bottom: 1rem;
            animation: floatUpDown 3s ease-in-out infinite;
        }

        @keyframes floatUpDown {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .upload-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            color: var(--deep-purple);
            margin-bottom: 0.5rem;
        }

        .upload-hint {
            color: var(--luxury-purple);
            font-style: italic;
            opacity: 0.8;
        }

        .create-btn {
            background: var(--gradient-luxury);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 1.5rem 4rem;
            font-size: 1.3rem;
            font-weight: 700;
            width: 100%;
            transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 20px 50px rgba(107, 70, 193, 0.3);
            position: relative;
            overflow: hidden;
            margin-top: 2rem;
        }

        .create-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.8s;
        }

        .create-btn:hover::before {
            left: 100%;
        }

        .create-btn:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 35px 80px rgba(107, 70, 193, 0.4);
        }

        .fragrance-preview {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 25px;
            padding: 2rem;
            margin-top: 2rem;
            text-align: center;
            border: 1px solid rgba(232, 180, 203, 0.3);
        }

        .preview-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            color: var(--deep-purple);
            margin-bottom: 1rem;
        }

        .preview-content {
            color: var(--luxury-purple);
            font-style: italic;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .creation-container {
                padding: 0 1rem;
            }

            .main-creation-card {
                padding: 2rem;
                border-radius: 25px;
            }

            .creation-title {
                font-size: 2.5rem;
            }

            .dual-input-row {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .luxury-creation-form {
                padding: 2rem;
            }

            .category-selection {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    @extends('layouts.app')

    @section('content')
    <div class="creation-container">
        <div class="main-creation-card">
            <div class="creation-header">
                <div class="creation-icon">
                    <i class="fas fa-magic"></i>
                </div>
                <h1 class="creation-title">Create New Fragrance</h1>
                <p class="creation-subtitle">Craft your signature scent masterpiece</p>
            </div>

            @if(session('success'))
                <div class="success-notification">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error-notification">
                    <h5><i class="fas fa-exclamation-triangle me-2"></i>Please correct the following:</h5>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="luxury-creation-form">
                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-section">
                        <label class="section-label">
                            <i class="fas fa-spray-can"></i>
                            Fragrance Name
                        </label>
                        <input type="text" name="name" class="luxury-input" required placeholder="Enter your exquisite fragrance name...">
                    </div>
                    
                    <div class="form-section">
                        <label class="section-label">
                            <i class="fas fa-feather-alt"></i>
                            Fragrance Story
                        </label>
                        <textarea name="description" class="luxury-textarea" rows="4" placeholder="Describe the enchanting notes, the mood it evokes, and the memories it creates..."></textarea>
                    </div>
                    
                    <div class="dual-input-row">
                        <div class="form-section">
                            <label class="section-label">
                                <i class="fas fa-gem"></i>
                                Luxury Price ($)
                            </label>
                            <input type="number" name="price" step="0.01" class="luxury-input" required placeholder="0.00">
                        </div>
                        <div class="form-section">
                            <label class="section-label">
                                <i class="fas fa-boxes"></i>
                                Available Stock
                            </label>
                            <input type="number" name="stock" class="luxury-input" required placeholder="Quantity available">
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <label class="section-label">
                            <i class="fas fa-tags"></i>
                            Fragrance Category
                        </label>
                        <div class="category-selection">
                            <div class="category-card" data-value="perfume">
                                <span class="category-emoji">🌹</span>
                                <div class="category-name">Perfume</div>
                            </div>
                            <div class="category-card" data-value="cologne">
                                <span class="category-emoji">🌿</span>
                                <div class="category-name">Cologne</div>
                            </div>
                            <div class="category-card" data-value="essential-oils">
                                <span class="category-emoji">🌸</span>
                                <div class="category-name">Essential Oils</div>
                            </div>
                            <div class="category-card" data-value="body-mist">
                                <span class="category-emoji">💫</span>
                                <div class="category-name">Body Mist</div>
                            </div>
                            <div class="category-card" data-value="luxury-collection">
                                <span class="category-emoji">👑</span>
                                <div class="category-name">Luxury Collection</div>
                            </div>
                        </div>
                        <input type="hidden" name="category" id="selectedCategory" value="perfume">
                    </div>
                    
                    <div class="form-section">
                        <label class="section-label">
                            <i class="fas fa-camera"></i>
                            Fragrance Image
                        </label>
                        <div class="image-upload-zone" onclick="document.getElementById('imageInput').click()">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="upload-text">Upload Your Fragrance Image</div>
                            <div class="upload-hint">Click to select or drag and drop</div>
                        </div>
                        <input type="file" name="image" id="imageInput" class="d-none" required>
                    </div>
                    
                    <button type="submit" class="create-btn">
                        <i class="fas fa-sparkles me-2"></i> Create Luxury Fragrance
                    </button>
                </form>
            </div>

            <div class="fragrance-preview">
                <h3 class="preview-title">
                    <i class="fas fa-eye me-2"></i>Preview
                </h3>
                <p class="preview-content">Your exquisite fragrance will appear here with luxurious presentation</p>
            </div>
        </div>
    </div>
    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Category selection functionality
            const categoryCards = document.querySelectorAll('.category-card');
            const selectedCategoryInput = document.getElementById('selectedCategory');
            
            // Set default selection
            categoryCards[0].classList.add('selected');
            
            categoryCards.forEach(card => {
                card.addEventListener('click', function() {
                    // Remove selection from all cards
                    categoryCards.forEach(c => c.classList.remove('selected'));
                    // Add selection to clicked card
                    this.classList.add('selected');
                    // Update hidden input
                    selectedCategoryInput.value = this.dataset.value;
                });
            });

            // Image upload preview
            const fileInput = document.getElementById('imageInput');
            const uploadZone = document.querySelector('.image-upload-zone');
            
            fileInput.addEventListener('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    const fileName = e.target.files[0].name;
                    uploadZone.innerHTML = `
                        <div class="upload-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="upload-text">Image Selected</div>
                        <div class="upload-hint">${fileName}</div>
                    `;
                    uploadZone.style.borderColor = 'var(--success-green)';
                    uploadZone.style.background = 'linear-gradient(135deg, rgba(5, 150, 105, 0.1) 0%, rgba(16, 185, 129, 0.1) 100%)';
                }
            });

            // Form sections animation
            const formSections = document.querySelectorAll('.form-section');
            formSections.forEach((section, index) => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(30px)';
                setTimeout(() => {
                    section.style.transition = 'all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }, 150 + (index * 100));
            });

            // Enhanced input focus effects
            const inputs = document.querySelectorAll('.luxury-input, .luxury-textarea');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>
</html>