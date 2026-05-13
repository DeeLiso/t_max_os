<?php require 'auth.php'; require 'config.php';
$products = $conn->query("SELECT * FROM products ORDER BY id")->fetch_all(MYSQLI_ASSOC);
$banners = $conn->query("SELECT * FROM banners ORDER BY id")->fetch_all(MYSQLI_ASSOC);
$catsRes = $conn->query("SELECT name FROM categories ORDER BY id");
$categories = [];
while ($r = $catsRes->fetch_row()) $categories[] = $r[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>T-MAX | OS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="style.css">
     <link rel="shortcut icon" href="favicon-32x32.png" type="favicon-32x32.png">
</head>
<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="pl-logo"><i class="fa-solid fa-dragon"></i> T-MAX-OS</div>
        <div class="pl-bar-wrap"><div class="pl-bar"></div></div>
    </div>

    <!-- Header & Navigation -->
    <header>
        <div class="container nav-container">
            <a href="#" class="logo">
                <i class="fa-solid fa-dragon"></i> T-MAX
            </a>
            
            <div class="hamburger">
                <i class="fas fa-bars"></i>
            </div>
            
            <nav>
                <ul class="nav-links">
                    <li><a href="#"><i class="fas fa-home"></i> Home</a></li>
                    <li class="dropdown">
                        <a href="#products" class="dropdown-toggle"><i class="fas fa-box"></i> Products <i class="fas fa-chevron-down drop-icon"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="#products"><i class="fas fa-laptop"></i> Laptops</a></li>
                            <li><a href="#products"><i class="fas fa-mobile-alt"></i> Smartphones</a></li>
                            <li><a href="#products"><i class="fas fa-tablet-alt"></i> Tablets</a></li>
                            <li><a href="#products"><i class="fas fa-headphones"></i> Audio</a></li>
                            <li><a href="#products"><i class="fas fa-clock"></i> Wearables</a></li>
                        </ul>
                    </li>
                    <li><a href="#brands"><i class="fas fa-star"></i> Brands</a></li>
                    <li class="dropdown">
                        <a href="javascript:void(0)" class="dropdown-toggle"><i class="fas fa-bars"></i> Pages <i class="fas fa-chevron-down drop-icon"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="#"><i class="fas fa-info-circle"></i> About Us</a></li>
                            <li><a href="#"><i class="fas fa-question-circle"></i> FAQ</a></li>
                            <li><a href="#"><i class="fas fa-shipping-fast"></i> Shipping Policy</a></li>
                            <li><a href="#"><i class="fas fa-undo"></i> Returns & Refunds</a></li>
                            <li><a href="#"><i class="fas fa-shield-alt"></i> Privacy Policy</a></li>
                            <li><a href="#"><i class="fas fa-file-contract"></i> Terms of Service</a></li>
                        </ul>
                    </li>
                    <li><a href="#quote"><i class="fas fa-envelope"></i> Request Quote</a></li>
                    <li><a href="#contact"><i class="fas fa-phone-alt"></i> Contact</a></li>
                </ul>
            </nav>
        </div>
        <div class="nav-actions-bar">
            <div class="container nav-actions-inner">
                <div class="nav-actions-left">
                    <span class="nav-tagline"><i class="fas fa-bolt"></i> Premium Electronics Store</span>
                </div>
                <div class="nav-actions-right">
                    <div class="nav-icon-btn cart-icon" id="cartIcon" title="Cart">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count">0</span>
                    </div>
                    <button class="nav-icon-btn dark-mode-toggle" id="darkModeToggle" title="Dark Mode">
                        <i class="fas fa-moon"></i>
                    </button>
                    <?php if (isLoggedIn()): ?>
                        <a href="dashboard.php" class="nav-icon-btn" title="Dashboard"><i class="fas fa-tachometer-alt"></i></a>
                    <?php else: ?>
                        <a href="login.php" class="nav-icon-btn" title="Login"><i class="fas fa-sign-in-alt"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Banner Slideshow -->
    <section class="banner" id="bannerSlider">
        <?php foreach ($banners as $i => $b): ?>
        <div class="banner-slide <?= $i === 0 ? 'active' : '' ?>" style="background-image: url('<?= htmlspecialchars($b['image']) ?>')">
            <div class="banner-overlay"></div>
            <div class="container banner-content">
                <h1><?= htmlspecialchars($b['title']) ?></h1>
                <p><?= htmlspecialchars($b['subtitle']) ?></p>
                <a href="#products" class="btn"><?= htmlspecialchars($b['btnText']) ?></a>
            </div>
        </div>
        <?php endforeach; ?>
        <div class="banner-dots">
            <?php foreach ($banners as $i => $b): ?>
            <span class="banner-dot <?= $i === 0 ? 'active' : '' ?>" data-slide="<?= $i ?>"></span>
            <?php endforeach; ?>
        </div>
        <button class="banner-arrow banner-prev"><i class="fas fa-chevron-left"></i></button>
        <button class="banner-arrow banner-next"><i class="fas fa-chevron-right"></i></button>
        <div class="mouse-trap-area" id="mouseTrap"></div>
    </section>

    <!-- Products Section -->
    <section id="products" class="container">
        <h2 class="section-title">Featured Products</h2>
        <div class="filter-btns">
            <button class="filter-btn active" data-filter="all">All</button>
            <?php foreach ($categories as $cat): ?>
                <button class="filter-btn" data-filter="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="products-grid">
            <?php foreach ($products as $p): 
                $fullStars = floor($p['rating']);
                $hasHalf = ($p['rating'] - $fullStars) >= 0.5;
            ?>
                <div class="product-card" data-category="<?= htmlspecialchars($p['category']) ?>">
                    <div class="product-img">
                        <div class="product-badge"><?= htmlspecialchars($p['badge']) ?></div>
                        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='https://via.placeholder.com/300'">
                    </div>
                    <div class="product-info">
                        <h3 class="product-title"><?= htmlspecialchars($p['name']) ?></h3>
                        <div class="product-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?php if ($i <= $fullStars): ?>
                                    <i class="fas fa-star"></i>
                                <?php elseif ($hasHalf && $i === $fullStars + 1): ?>
                                    <i class="fas fa-star-half-alt"></i>
                                <?php else: ?>
                                    <i class="far fa-star"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                            <span>(<?= $p['rating'] ?>)</span>
                        </div>
                        <div class="product-price">$<?= number_format($p['price'], 2) ?> <span>$<?= number_format($p['oldPrice'], 2) ?></span></div>
                        <div class="product-actions">
                            <button class="add-to-cart" data-id="<?= $p['id'] ?>">Add to Cart</button>
                            <button class="wishlist-btn"><i class="far fa-heart"></i></button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Infinite Carousel -->
    <section id="brands" class="container">
        <h2 class="section-title">Our Brands</h2>
        <div class="carousel-container">
            <div class="carousel-track" id="carouselTrack">
                <!-- Carousel items will be generated by JavaScript -->
            </div>
        </div>
    </section>

    <!-- Request a Quote -->
    <section id="quote" class="quote-section">
        <div class="container">
            <div class="quote-container">
                <h2 class="section-title">Request a Quote</h2>
                <form id="quoteForm">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="number" id="phone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="product">Product of Interest</label>
                        <select id="product" class="form-control" required>
                            <option value="">Select a product</option>
                            <option value="laptop">Laptops</option>
                            <option value="phone">Smartphones</option>
                            <option value="tablet">Tablets</option>
                            <option value="accessory">Accessories</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Additional Details</label>
                        <textarea id="message" class="form-control" rows="4"></textarea>
                    </div>
                    <button type="submit" class="btn btn-secondary">Submit Request</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Support Our Work</h3>
                    <p>Our work relies on you! Help us keep the Internet free and open.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#products">Products</a></li>
                        <li><a href="#brands">Brands</a></li>
                        <li><a href="#quote">Request Quote</a></li>
                        <li><a href="#">About Us</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Customer Service</h3>
                    <ul class="footer-links">
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Shipping Policy</a></li>
                        <li><a href="#">Returns & Refunds</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Us</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt"></i> 123 Tech Street, San Francisco, CA</li>
                        <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope"></i> info@techgadget.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 9am-6pm PST</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2026 T-MAX. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Up Arrow Button -->
    <div class="up-arrow" id="upArrow">
        <i class="fas fa-chevron-up"></i>
    </div>

    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-sidebar-header">
            <h3><i class="fas fa-shopping-cart"></i> Your Cart</h3>
            <button class="cart-close" id="cartClose"><i class="fas fa-times"></i></button>
        </div>
        <div class="cart-sidebar-body" id="cartBody">
            <div class="cart-empty">
                <i class="fas fa-shopping-basket"></i>
                <p>Your cart is empty</p>
            </div>
        </div>
        <div class="cart-sidebar-footer" id="cartFooter" style="display:none">
            <div class="cart-total">
                <span>Total:</span>
                <strong id="cartTotal">$0.00</strong>
            </div>
            <button class="btn btn-checkout"><i class="fas fa-credit-card"></i> Checkout</button>
        </div>
    </div>
    <div class="cart-overlay" id="cartOverlay"></div>

    <script>
        let cart = [];

        // Dark Mode Toggle
        const darkModeToggle = document.getElementById('darkModeToggle');
        const body = document.body;
        
        darkModeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            const icon = darkModeToggle.querySelector('i');
            if (body.classList.contains('dark-mode')) {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
                localStorage.setItem('darkMode', 'enabled');
            } else {
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
                localStorage.setItem('darkMode', 'disabled');
            }
        });

        if (localStorage.getItem('darkMode') === 'enabled') {
            body.classList.add('dark-mode');
            const icon = darkModeToggle.querySelector('i');
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
        }

        // Mobile Navigation Toggle
        const hamburger = document.querySelector('.hamburger');
        const navLinks = document.querySelector('.nav-links');
        
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            const icon = hamburger.querySelector('i');
            if (navLinks.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Mobile dropdown toggle
        document.querySelectorAll('.dropdown > .dropdown-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    this.parentElement.classList.toggle('open');
                }
            });
        });

        // Banner Slideshow
        (function() {
            const slides = document.querySelectorAll('.banner-slide');
            const dots = document.querySelectorAll('.banner-dot');
            const prevBtn = document.querySelector('.banner-prev');
            const nextBtn = document.querySelector('.banner-next');
            if (!slides.length) return;
            let current = 0, interval;

            function goTo(index) {
                slides.forEach(s => s.classList.remove('active'));
                dots.forEach(d => d.classList.remove('active'));
                current = (index + slides.length) % slides.length;
                slides[current].classList.add('active');
                dots[current].classList.add('active');
            }
            function next() { goTo(current + 1); resetInterval(); }
            function prev() { goTo(current - 1); resetInterval(); }
            function resetInterval() {
                clearInterval(interval);
                interval = setInterval(next, 5000);
            }

            dots.forEach(d => d.addEventListener('click', () => goTo(parseInt(d.dataset.slide))));
            if (prevBtn) prevBtn.addEventListener('click', prev);
            if (nextBtn) nextBtn.addEventListener('click', next);
            interval = setInterval(next, 5000);
        })();

        // Mouse Trap Effect
        const mouseTrap = document.getElementById('mouseTrap');
        const banner = document.querySelector('.banner');
        
        banner.addEventListener('mousemove', (e) => {
            const x = e.clientX;
            const y = e.clientY - banner.offsetTop;
            const element = document.createElement('div');
            element.classList.add('mouse-trap-element');
            element.style.left = `${x}px`;
            element.style.top = `${y}px`;
            const size = Math.random() * 30 + 10;
            element.style.width = `${size}px`;
            element.style.height = `${size}px`;
            element.style.opacity = Math.random() * 0.3 + 0.1;
            mouseTrap.appendChild(element);
            setTimeout(() => element.remove(), 1000);
        });

        // Up Arrow
        const upArrow = document.getElementById('upArrow');
        window.addEventListener('scroll', () => upArrow.classList.toggle('active', window.scrollY > 300));
        upArrow.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

        // Product Filter
        (function() {
            const btns = document.querySelectorAll('.filter-btn');
            const cards = document.querySelectorAll('.product-card');
            if (!btns.length) return;
            btns.forEach(btn => {
                btn.addEventListener('click', function() {
                    btns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    const filter = this.dataset.filter;
                    cards.forEach(card => {
                        if (filter === 'all' || card.dataset.category === filter) {
                            card.style.display = '';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
        })();

        // Generate Carousel
        const carouselTrack = document.getElementById('carouselTrack');
        const brands = [
            { name: "Apple", icon: "fab fa-apple", desc: "Innovative technology" },
            { name: "Samsung", icon: "fas fa-mobile-alt", desc: "Leading electronics" },
            { name: "Sony", icon: "fas fa-tv", desc: "Premium audio & video" },
            { name: "Microsoft", icon: "fab fa-microsoft", desc: "Software & hardware" },
            { name: "Dell", icon: "fas fa-laptop", desc: "Business computing" },
            { name: "HP", icon: "fas fa-desktop", desc: "Computers & printers" },
            { name: "LG", icon: "fas fa-expand-alt", desc: "Home appliances" },
            { name: "Bose", icon: "fas fa-headphones", desc: "Audio excellence" },
            { name: "GoPro", icon: "fas fa-camera", desc: "Action cameras" },
            { name: "Logitech", icon: "fas fa-keyboard", desc: "Computer peripherals" }
        ];
        [...brands, ...brands, ...brands].forEach(b => {
            const s = document.createElement('div');
            s.classList.add('carousel-slide');
            s.innerHTML = `<div class="brand-logo"><i class="${b.icon}"></i></div><h3 class="brand-name">${b.name}</h3><p class="brand-desc">${b.desc}</p>`;
            carouselTrack.appendChild(s);
        });

        // Cart Sidebar
        const cartSidebar = document.getElementById('cartSidebar');
        const cartOverlay = document.getElementById('cartOverlay');
        const cartBody = document.getElementById('cartBody');
        const cartFooter = document.getElementById('cartFooter');
        const cartTotal = document.getElementById('cartTotal');
        const cartCount = document.querySelector('.cart-count');

        document.getElementById('cartIcon').addEventListener('click', () => openCart());
        document.getElementById('cartClose').addEventListener('click', () => closeCart());
        cartOverlay.addEventListener('click', () => closeCart());

        function openCart() { cartSidebar.classList.add('open'); cartOverlay.classList.add('show'); }
        function closeCart() { cartSidebar.classList.remove('open'); cartOverlay.classList.remove('show'); }

        function renderCart() {
            if (cart.length === 0) {
                cartBody.innerHTML = '<div class="cart-empty"><i class="fas fa-shopping-basket"></i><p>Your cart is empty</p></div>';
                cartFooter.style.display = 'none';
                cartCount.textContent = '0';
                return;
            }
            let html = '';
            let total = 0;
            cart.forEach((item, i) => {
                total += item.price * item.qty;
                html += `
                    <div class="cart-item">
                        <img src="${item.image}" alt="${item.name}">
                        <div class="cart-item-info">
                            <h4>${item.name}</h4>
                            <div class="cart-item-price">$${item.price.toFixed(2)}</div>
                            <div class="cart-item-qty">
                                <button class="qty-btn" onclick="changeQty(${i}, -1)">-</button>
                                <span>${item.qty}</span>
                                <button class="qty-btn" onclick="changeQty(${i}, 1)">+</button>
                                <button class="qty-remove" onclick="removeItem(${i})"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                `;
            });
            cartBody.innerHTML = html;
            cartFooter.style.display = 'block';
            cartTotal.textContent = '$' + total.toFixed(2);
            cartCount.textContent = cart.reduce((s, i) => s + i.qty, 0);
        }

        function changeQty(index, delta) {
            cart[index].qty += delta;
            if (cart[index].qty <= 0) cart.splice(index, 1);
            renderCart();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            renderCart();
        }

        // Star Rating
        document.querySelectorAll('.product-rating').forEach(el => {
            const stars = el.querySelectorAll('.fa-star, .fa-star-half-alt, .far.fa-star');
            stars.forEach((star, i) => {
                star.style.cursor = 'pointer';
                star.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const card = el.closest('.product-card');
                    const name = card ? card.querySelector('.product-title').textContent : '';
                    const rating = i + 1;
                    stars.forEach((s, j) => {
                        s.className = j < rating ? 'fas fa-star' : 'far fa-star';
                    });
                    const span = el.querySelector('span');
                    if (span) span.textContent = `(${rating}.0)`;
                    alert('You rated "' + name + '" ' + rating + ' stars!');
                });
                star.addEventListener('mouseenter', function() {
                    stars.forEach((s, j) => {
                        if (j <= i) s.style.color = '#ffc107';
                    });
                });
                star.addEventListener('mouseleave', function() {
                    stars.forEach(s => s.style.color = '');
                });
            });
        });

        // Main click handler
        document.addEventListener('click', function(e) {
            // Add to cart
            const btn = e.target.closest('.add-to-cart');
            if (btn) {
                const card = btn.closest('.product-card');
                const name = card.querySelector('.product-title').textContent;
                const price = parseFloat(card.querySelector('.product-price').textContent.replace('$', ''));
                const image = card.querySelector('.product-img img').src;
                const existing = cart.find(i => i.name === name);
                if (existing) { existing.qty++; }
                else { cart.push({ name, price, image, qty: 1 }); }
                renderCart();
                cartCount.style.transform = 'scale(1.3)';
                setTimeout(() => cartCount.style.transform = 'scale(1)', 300);
                btn.textContent = 'Added!';
                btn.style.backgroundColor = 'var(--accent-color)';
                setTimeout(() => { btn.textContent = 'Add to Cart'; btn.style.backgroundColor = ''; }, 1500);
                openCart();
                return;
            }
            
            // Wishlist
            const wlBtn = e.target.closest('.wishlist-btn');
            if (wlBtn) {
                const icon = wlBtn.querySelector('i');
                if (icon.classList.contains('far')) {
                    icon.classList.remove('far'); icon.classList.add('fas'); icon.style.color = 'var(--accent-color)';
                } else {
                    icon.classList.remove('fas'); icon.classList.add('far'); icon.style.color = '';
                }
                return;
            }
        });

        // Quote Form
        document.getElementById('quoteForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('button[type="submit"]');
            btn.textContent = 'Request Sent!';
            btn.style.backgroundColor = '#28a745';
            this.reset();
            setTimeout(() => { btn.textContent = 'Submit Request'; btn.style.backgroundColor = ''; }, 3000);
        });

        // Close mobile menu on link click
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                const icon = hamburger.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            });
        });

        // Preloader – hide after everything loads
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('preloader').classList.add('hidden');
            }, 400);
        });
    </script>
</body>
</html>