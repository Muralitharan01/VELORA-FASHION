<footer class="bg-dark text-light pt-5 pb-4 border-top border-secondary">
    <div class="container">
        <div class="row g-4 mb-5">
            <!-- Brand Section -->
            <div class="col-lg-4 col-md-6">
                <h4 class="font-heading fw-bold tracking-widest text-white mb-3">Velora</h4>
                <p class="text-muted fs-6">
                    Velora is a premium women's leggings brand dedicated to creating high-performance, ultra-soft combed organic cotton and activewear leggings. Engineered for comfort, style, and durability.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#" class="text-white fs-5 hover-gold"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white fs-5 hover-gold"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-5 hover-gold"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-white fs-5 hover-gold"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <!-- Customer Service Link Grid -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="text-uppercase text-white font-heading fw-bold mb-3 tracking-wider">Quick Links</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 fs-7">
                    <li><a href="{{ route('shop') }}" class="text-muted text-decoration-none hover-white">Shop Catalog</a></li>
                    <li><a href="{{ route('faq') }}" class="text-muted text-decoration-none hover-white">FAQ & Support</a></li>
                    <li><a href="{{ route('shipping') }}" class="text-muted text-decoration-none hover-white">Shipping Details</a></li>
                    <li><a href="{{ route('account') }}" class="text-muted text-decoration-none hover-white">My Account</a></li>
                </ul>
            </div>

            <!-- Legal Policies Grid -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="text-uppercase text-white font-heading fw-bold mb-3 tracking-wider">Policies</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 fs-7">
                    <li><a href="{{ route('privacy') }}" class="text-muted text-decoration-none hover-white">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="text-muted text-decoration-none hover-white">Terms of Use</a></li>
                    <li><a href="{{ route('shipping') }}" class="text-muted text-decoration-none hover-white">Returns & Exchanges</a></li>
                    <li><a href="/admin/login" class="text-muted text-decoration-none hover-white"><i class="bi bi-shield-lock me-1"></i>Admin Portal</a></li>
                </ul>
            </div>

            <!-- Newsletter Form -->
            <div class="col-lg-4 col-md-6">
                <h6 class="text-uppercase text-white font-heading fw-bold mb-3 tracking-wider">Subscribe & Save</h6>
                <p class="text-muted fs-7 mb-3">Subscribe to get notifications about new releases, special offers, and a 10% discount on your first order.</p>
                <form class="input-group">
                    <input type="email" class="form-control bg-transparent border-secondary text-white font-heading fs-7" placeholder="Your Email Address" required>
                    <button class="btn btn-gold text-dark font-heading fw-medium fs-7" type="submit">Join</button>
                </form>
            </div>
        </div>

        <!-- Divider -->
        <hr class="border-secondary mb-4">

        <!-- Copyrights & Payments -->
        <div class="row align-items-center g-3">
            <div class="col-md-6 text-center text-md-start text-muted fs-7">
                &copy; {{ date('Y') }} Velora Fashion India. All rights reserved. Designed for premium comfort.
            </div>
            <div class="col-md-6 text-center text-md-end">
                <span class="text-muted fs-7 me-3">Secure Payments via Razorpay & Cash on Delivery:</span>
                <div class="d-inline-flex gap-2 align-middle">
                    <span class="badge bg-secondary text-light fs-9 px-2 py-1"><i class="bi bi-wallet2 me-1"></i>UPI</span>
                    <span class="badge bg-secondary text-light fs-9 px-2 py-1"><i class="bi bi-credit-card me-1"></i>Cards</span>
                    <span class="badge bg-secondary text-light fs-9 px-2 py-1"><i class="bi bi-cash me-1"></i>COD</span>
                </div>
            </div>
        </div>
    </div>
</footer>
