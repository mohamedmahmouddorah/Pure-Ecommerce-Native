</div>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-5">
            <!-- Brand & About -->
            <div class="col-lg-4 col-md-6 mb-4 mb-md-0 animate-fadeInUp">
                <a href="index.php" class="footer-brand text-decoration-none">
                    <i class="bi bi-cart3 brand-icon"></i>
                    <span>PureSoft</span>
                </a>
                <p class="footer-text mt-3">
                    Your premium destination for buying and selling quality products. We focus on visual excellence, security, and a seamless shopping experience for all our customers and sellers.
                </p>
                <div class="social-links mt-4">
                    <a href="#" class="social-link" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-link" title="Twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-link" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-link" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4 mb-md-0 animate-fadeInUp" style="animation-delay: 0.1s;">
                <h5 class="footer-heading">Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="index.php"><i class="bi bi-chevron-right small"></i> Shop</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="cart.php"><i class="bi bi-chevron-right small"></i> My Cart</a></li>
                        <li><a href="my_orders.php"><i class="bi bi-chevron-right small"></i> Order History</a></li>
                        <li><a href="my_products.php"><i class="bi bi-chevron-right small"></i> Seller Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="login.php"><i class="bi bi-chevron-right small"></i> Login</a></li>
                        <li><a href="register.php"><i class="bi bi-chevron-right small"></i> Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Customer Service -->
            <div class="col-lg-3 col-md-6 mb-4 mb-md-0 animate-fadeInUp" style="animation-delay: 0.2s;">
                <h5 class="footer-heading">Customer Service</h5>
                <ul class="footer-links">
                    <li><a href="#"><i class="bi bi-chevron-right small"></i> Help Center</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right small"></i> Track Your Order</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right small"></i> Return Policy</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right small"></i> Delivery Info</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right small"></i> Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6 animate-fadeInUp" style="animation-delay: 0.3s;">
                <h5 class="footer-heading">Contact Us</h5>
                <ul class="footer-links">
                    <li class="text-white-50 mb-3 d-flex gap-2">
                        <i class="bi bi-geo-alt text-primary mt-1"></i>
                        <span>123 Technology Park,<br>Cairo, Egypt.</span>
                    </li>
                    <li class="text-white-50 mb-3 d-flex gap-2">
                        <i class="bi bi-envelope text-primary mt-1"></i>
                        <span>support@puresoft.com</span>
                    </li>
                    <li class="text-white-50 d-flex gap-2">
                        <i class="bi bi-telephone text-primary mt-1"></i>
                        <span>+20 100 123 4567</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div>
                &copy; <?php echo date('Y'); ?> PureSoft E-commerce. Built with <i class="bi bi-heart-fill text-danger mx-1"></i> for visual excellence.
            </div>
            <div class="payment-icons">
                <i class="bi bi-credit-card-2-front" title="Credit Card"></i>
                <i class="bi bi-cash-stack" title="Cash on Delivery"></i>
                <i class="bi bi-phone-vibrate" title="Digital Wallets"></i>
                <i class="bi bi-paypal" title="PayPal"></i>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<!-- Custom JS for 3D Animations -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 3D Tilt Effect
    const cards = document.querySelectorAll('.product-card');
    
    cards.forEach(card => {
        // Prepare elements for 3D transform
        card.style.transformStyle = 'preserve-3d';
        const img = card.querySelector('.product-image-wrapper');
        const body = card.querySelector('.product-body');
        
        if(img) img.style.transform = 'translateZ(30px)';
        if(body) body.style.transform = 'translateZ(20px)';
        
        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            // Calculate rotation (max rotation ~8 degrees)
            const rotateX = ((y - centerY) / centerY) * -8;
            const rotateY = ((x - centerX) / centerX) * 8;
            
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
            card.style.transition = 'none'; 
            card.style.zIndex = '10';
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
            card.style.transition = 'transform 0.5s ease-out, box-shadow 0.5s ease-out';
            card.style.zIndex = '1';
        });
        
        card.addEventListener('mouseenter', () => {
            card.style.transition = 'transform 0.1s ease-out, box-shadow 0.1s ease-out';
        });
    });
});
</script>
</body>
</html>
