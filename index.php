<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Sepatu Modern</title>
    <style>
    /* Reset dan variabel CSS */
    :root {
        --primary: #4a6cf7;
        --primary-dark: #3a5ce5;
        --secondary: #6c757d;
        --light: #f8f9fa;
        --dark: #212529;
        --success: #28a745;
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background-color: #f5f7ff;
        color: var(--dark);
        line-height: 1.6;
    }

    /* Header */
    header {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        padding: 1rem 0;
        box-shadow: var(--shadow);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .container {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        font-size: 1.8rem;
        font-weight: 700;
        display: flex;
        align-items: center;
    }

    .logo i {
        margin-right: 10px;
        font-size: 2rem;
    }

    nav ul {
        display: flex;
        list-style: none;
    }

    nav ul li {
        margin-left: 1.5rem;
    }

    nav ul li a {
        color: white;
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
        padding: 0.5rem 0;
        position: relative;
    }

    nav ul li a:hover {
        color: rgba(255, 255, 255, 0.8);
    }

    nav ul li a::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background-color: white;
        transition: var(--transition);
    }

    nav ul li a:hover::after {
        width: 100%;
    }

    /* Hero Section */
    .hero {
        background: linear-gradient(rgba(74, 108, 247, 0.8), rgba(74, 108, 247, 0.9)), url('https://images.unsplash.com/photo-1549298916-b41d501d3772?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 5rem 0;
        text-align: center;
        margin-bottom: 3rem;
    }

    .hero h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
        animation: fadeInDown 1s ease;
    }

    .hero p {
        font-size: 1.2rem;
        max-width: 700px;
        margin: 0 auto 2rem;
        animation: fadeInUp 1s ease 0.3s both;
    }

    .btn {
        display: inline-block;
        background-color: white;
        color: var(--primary);
        padding: 0.8rem 1.5rem;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        border: none;
        cursor: pointer;
        animation: fadeIn 1s ease 0.6s both;
    }

    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    /* Filter Section */
    .filters {
        background-color: white;
        padding: 1.5rem;
        border-radius: 10px;
        box-shadow: var(--shadow);
        margin-bottom: 2rem;
    }

    .filter-group {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: center;
    }

    .filter-group label {
        font-weight: 600;
        margin-right: 0.5rem;
    }

    .filter-group select,
    .filter-group input {
        padding: 0.5rem 1rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        outline: none;
        transition: var(--transition);
    }

    .filter-group select:focus,
    .filter-group input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(74, 108, 247, 0.2);
    }

    /* Product Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .product-card {
        background-color: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: var(--transition);
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 0.5s ease forwards;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .product-image {
        height: 200px;
        overflow: hidden;
        position: relative;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .product-card:hover .product-image img {
        transform: scale(1.1);
    }

    .product-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background-color: var(--success);
        color: white;
        padding: 0.3rem 0.7rem;
        border-radius: 3px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .product-info {
        padding: 1.5rem;
    }

    .product-category {
        color: var(--secondary);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .product-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .product-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 1rem;
    }

    .product-actions {
        display: flex;
        justify-content: space-between;
    }

    .btn-cart {
        background-color: var(--primary);
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 5px;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .btn-cart:hover {
        background-color: var(--primary-dark);
    }

    .btn-wishlist {
        background: none;
        border: none;
        color: var(--secondary);
        cursor: pointer;
        transition: var(--transition);
        font-size: 1.2rem;
    }

    .btn-wishlist:hover {
        color: #ff4757;
    }

    /* Footer */
    footer {
        background-color: var(--dark);
        color: white;
        padding: 3rem 0 1.5rem;
    }

    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .footer-section h3 {
        font-size: 1.3rem;
        margin-bottom: 1rem;
        position: relative;
        padding-bottom: 0.5rem;
    }

    .footer-section h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 2px;
        background-color: var(--primary);
    }

    .footer-section p {
        margin-bottom: 1rem;
    }

    .footer-section ul {
        list-style: none;
    }

    .footer-section ul li {
        margin-bottom: 0.5rem;
    }

    .footer-section ul li a {
        color: #ddd;
        text-decoration: none;
        transition: var(--transition);
    }

    .footer-section ul li a:hover {
        color: var(--primary);
        padding-left: 5px;
    }

    .social-links {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }

    .social-links a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        color: white;
        text-decoration: none;
        transition: var(--transition);
    }

    .social-links a:hover {
        background-color: var(--primary);
        transform: translateY(-3px);
    }

    .footer-bottom {
        text-align: center;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 0.9rem;
        color: #aaa;
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            text-align: center;
        }

        nav ul {
            margin-top: 1rem;
            justify-content: center;
        }

        nav ul li {
            margin: 0 0.75rem;
        }

        .hero h1 {
            font-size: 2.2rem;
        }

        .filter-group {
            flex-direction: column;
            align-items: flex-start;
        }

        .filter-group>div {
            width: 100%;
            margin-bottom: 1rem;
        }
    }

    @media (max-width: 480px) {
        .products-grid {
            grid-template-columns: 1fr;
        }

        .hero {
            padding: 3rem 0;
        }

        .hero h1 {
            font-size: 1.8rem;
        }
    }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <?php
    // Data produk sepatu
    $products = array(
        array(
            "id" => 1,
            "name" => "Nike Air Max 270",
            "category" => "Lifestyle",
            "price" => 1599000,
            "image" => "https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60",
            "badge" => "Bestseller"
        ),
        array(
            "id" => 2,
            "name" => "Adidas Ultraboost 21",
            "category" => "Running",
            "price" => 2299000,
            "image" => "https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60",
            "badge" => "New"
        ),
        array(
            "id" => 3,
            "name" => "Converse Chuck Taylor",
            "category" => "Casual",
            "price" => 799000,
            "image" => "https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60",
            "badge" => "Sale"
        ),
        array(
            "id" => 4,
            "name" => "Puma RS-X",
            "category" => "Lifestyle",
            "price" => 1299000,
            "image" => "https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60",
            "badge" => "Popular"
        ),
        array(
            "id" => 5,
            "name" => "New Balance 574",
            "category" => "Casual",
            "price" => 1199000,
            "image" => "https://images.unsplash.com/photo-1553062407-98eeb64c6a62?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60",
            "badge" => "Classic"
        ),
        array(
            "id" => 6,
            "name" => "Vans Old Skool",
            "category" => "Skateboarding",
            "price" => 749000,
            "image" => "https://images.unsplash.com/photo-1535043934128-cf0b28d52f95?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60",
            "badge" => "Trending"
        ),
        array(
            "id" => 7,
            "name" => "Reebok Classic Leather",
            "category" => "Lifestyle",
            "price" => 999000,
            "image" => "https://images.unsplash.com/photo-1556906781-2a4125d63b27?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60",
            "badge" => "Vintage"
        ),
        array(
            "id" => 8,
            "name" => "Asics Gel-Kayano 27",
            "category" => "Running",
            "price" => 1899000,
            "image" => "https://images.unsplash.com/photo-1560769629-975ec94e6a86?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60",
            "badge" => "Premium"
        )
    );

    // Fungsi untuk format harga
    function formatPrice($price) {
        return "Rp " . number_format($price, 0, ',', '.');
    }

    // Filter produk berdasarkan kategori (jika ada)
    $categoryFilter = isset($_GET['category']) ? $_GET['category'] : '';
    $priceFilter = isset($_GET['price']) ? $_GET['price'] : '';
    
    $filteredProducts = $products;
    
    if (!empty($categoryFilter) && $categoryFilter !== 'all') {
        $filteredProducts = array_filter($products, function($product) use ($categoryFilter) {
            return $product['category'] === $categoryFilter;
        });
    }
    
    if (!empty($priceFilter)) {
        if ($priceFilter === 'low') {
            usort($filteredProducts, function($a, $b) {
                return $a['price'] - $b['price'];
            });
        } elseif ($priceFilter === 'high') {
            usort($filteredProducts, function($a, $b) {
                return $b['price'] - $a['price'];
            });
        }
    }
    ?>

    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-shoe-prints"></i>
                    <span>ShoeCatalog</span>
                </div>
                <nav>
                    <ul>
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#products">Produk</a></li>
                        <li><a href="#about">Tentang</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <section class="hero" id="home">
        <div class="container">
            <h1>Temukan Sepatu Impian Anda</h1>
            <p>Koleksi sepatu terbaru dengan kualitas terbaik dan harga terjangkau. Tersedia berbagai merek terkenal
                untuk gaya hidup aktif Anda.</p>
            <a href="#products" class="btn">Jelajahi Koleksi</a>
        </div>
    </section>

    <section class="container" id="products">
        <div class="filters">
            <form method="GET" action="">
                <div class="filter-group">
                    <div>
                        <label for="category">Kategori:</label>
                        <select name="category" id="category" onchange="this.form.submit()">
                            <option value="all"
                                <?php echo $categoryFilter === 'all' || empty($categoryFilter) ? 'selected' : ''; ?>>
                                Semua Kategori</option>
                            <option value="Lifestyle" <?php echo $categoryFilter === 'Lifestyle' ? 'selected' : ''; ?>>
                                Lifestyle</option>
                            <option value="Running" <?php echo $categoryFilter === 'Running' ? 'selected' : ''; ?>>
                                Running</option>
                            <option value="Casual" <?php echo $categoryFilter === 'Casual' ? 'selected' : ''; ?>>Casual
                            </option>
                            <option value="Skateboarding"
                                <?php echo $categoryFilter === 'Skateboarding' ? 'selected' : ''; ?>>Skateboarding
                            </option>
                        </select>
                    </div>
                    <div>
                        <label for="price">Urutkan Harga:</label>
                        <select name="price" id="price" onchange="this.form.submit()">
                            <option value="" <?php echo empty($priceFilter) ? 'selected' : ''; ?>>Default</option>
                            <option value="low" <?php echo $priceFilter === 'low' ? 'selected' : ''; ?>>Termurah
                            </option>
                            <option value="high" <?php echo $priceFilter === 'high' ? 'selected' : ''; ?>>Termahal
                            </option>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <div class="products-grid">
            <?php foreach($filteredProducts as $index => $product): ?>
            <div class="product-card" style="animation-delay: <?php echo $index * 0.1; ?>s">
                <div class="product-image">
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    <?php if(!empty($product['badge'])): ?>
                    <span class="product-badge"><?php echo $product['badge']; ?></span>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <div class="product-category"><?php echo $product['category']; ?></div>
                    <h3 class="product-title"><?php echo $product['name']; ?></h3>
                    <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                    <div class="product-actions">
                        <button class="btn-cart">
                            <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                        </button>
                        <button class="btn-wishlist">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Tentang Kami</h3>
                    <p>ShoeCatalog adalah destinasi utama untuk menemukan sepatu berkualitas dengan desain terkini. Kami
                        berkomitmen memberikan pengalaman berbelanja yang terbaik.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Link Cepat</h3>
                    <ul>
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#products">Produk</a></li>
                        <li><a href="#about">Tentang Kami</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Kontak</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Jl. Contoh No. 123, Jakarta</p>
                    <p><i class="fas fa-phone"></i> +62 812-3456-7890</p>
                    <p><i class="fas fa-envelope"></i> info@shoecatalog.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 ShoeCatalog. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
    // Smooth scroll untuk navigasi
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Animasi saat scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = 1;
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observasi elemen product card
    document.querySelectorAll('.product-card').forEach(card => {
        observer.observe(card);
    });

    // Wishlist functionality
    document.querySelectorAll('.btn-wishlist').forEach(button => {
        button.addEventListener('click', function() {
            this.classList.toggle('fas');
            this.classList.toggle('far');
            if (this.classList.contains('fas')) {
                this.style.color = '#ff4757';
            } else {
                this.style.color = '';
            }
        });
    });

    // Add to cart functionality
    document.querySelectorAll('.btn-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productName = this.closest('.product-card').querySelector('.product-title')
                .textContent;

            // Animasi feedback
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check"></i> Ditambahkan';
            this.style.backgroundColor = '#28a745';

            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.backgroundColor = '';
            }, 2000);

            // Bisa ditambahkan logika untuk menyimpan ke session/cart di sini
            console.log(`Produk "${productName}" ditambahkan ke keranjang`);
        });
    });
    </script>
</body>

</html>