<footer class="text-light pt-5 pb-4 border-top" style="background-color: var(--color-primary); border-color: rgba(194, 159, 76, 0.2) !important;">
    <div class="container">
        <div class="row g-4 mb-5">
            <!-- Brand Column -->
            <div class="col-lg-4 col-md-6">
                <span class="fs-4 fw-bold text-white font-heading uppercase tracking-widest d-block mb-1" style="font-weight: 800;">Velora</span>
                <span class="text-gold uppercase fw-semibold tracking-wider d-block mb-3" style="font-size: 0.65rem; letter-spacing: 0.22em; color: var(--color-gold) !important;">Style Meets Comfort</span>
                <p class="fs-8 font-body mb-4" style="line-height: 1.65; color: var(--color-gold-light); opacity: 0.85;">
                    Velora is a luxury fashion brand dedicated to active lifestyle bottomwear. Spun from double-combed premium organic fibers, our signature leggings blend second-skin comfort, compression-fit, and 4-way stretch styling.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-white fs-5 hover-gold"><i class="bi bi-instagram text-gold"></i></a>
                    <a href="#" class="text-white fs-5 hover-gold"><i class="bi bi-facebook text-gold"></i></a>
                    <a href="#" class="text-white fs-5 hover-gold"><i class="bi bi-twitter-x text-gold"></i></a>
                    <a href="#" class="text-white fs-5 hover-gold"><i class="bi bi-pinterest text-gold"></i></a>
                </div>
            </div>

            <!-- Shop Collections Link Grid -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="text-uppercase font-heading fw-bold mb-3 tracking-wider fs-8" style="color: var(--color-gold);">Shop Collections</h6>
                <ul class="list-unstyled d-flex flex-column gap-2.5 fs-8 font-heading">
                    <li><a href="{{ route('shop', ['category_id' => 5]) }}" class="text-decoration-none hover-white" style="color: var(--color-gold-light); opacity: 0.9;">Cotton Leggings</a></li>
                    <li><a href="{{ route('shop', ['category_id' => 7]) }}" class="text-decoration-none hover-white" style="color: var(--color-gold-light); opacity: 0.9;">High Waist Leggings</a></li>
                    <li><a href="{{ route('shop', ['category_id' => 9]) }}" class="text-decoration-none hover-white" style="color: var(--color-gold-light); opacity: 0.9;">Gym Pro Activewear</a></li>
                    <li><a href="{{ route('shop', ['category_id' => 10]) }}" class="text-decoration-none hover-white" style="color: var(--color-gold-light); opacity: 0.9;">Maternity Support</a></li>
                    <li><a href="{{ route('shop', ['category_id' => 3]) }}" class="text-decoration-none hover-white" style="color: var(--color-gold-light); opacity: 0.9;">Ethnic Churidars</a></li>
                </ul>
            </div>

            <!-- Customer Care Link Grid -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="text-uppercase font-heading fw-bold mb-3 tracking-wider fs-8" style="color: var(--color-gold);">Customer Care</h6>
                <ul class="list-unstyled d-flex flex-column gap-2.5 fs-8 font-heading">
                    <li><a href="{{ route('faq') }}" class="text-decoration-none hover-white" style="color: var(--color-gold-light); opacity: 0.9;">FAQ & Help Center</a></li>
                    <li><a href="{{ route('shipping') }}" class="text-decoration-none hover-white" style="color: var(--color-gold-light); opacity: 0.9;">Shipping & Delivery</a></li>
                    <li><a href="{{ route('shipping') }}#returns" class="text-decoration-none hover-white" style="color: var(--color-gold-light); opacity: 0.9;">Returns & Exchanges</a></li>
                    <li><a href="{{ route('privacy') }}" class="text-decoration-none hover-white" style="color: var(--color-gold-light); opacity: 0.9;">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="text-decoration-none hover-white" style="color: var(--color-gold-light); opacity: 0.9;">Terms of Use</a></li>
                </ul>
            </div>

            <!-- Newsletter Subscription -->
            <div class="col-lg-4 col-md-6">
                <h6 class="text-uppercase font-heading fw-bold mb-3 tracking-wider fs-8" style="color: var(--color-gold);">Subscribe & Save</h6>
                <p class="fs-8 mb-3.5" style="line-height: 1.5; color: var(--color-gold-light); opacity: 0.85;">Join the Velora Club. Get early access to new releases, limited-edition colors, and 10% off your first purchase.</p>
                <form class="input-group">
                    <input type="email" class="form-control bg-transparent border-secondary text-white font-heading fs-8" placeholder="Your Email Address" required style="border-radius: 50px 0 0 50px; padding: 12px 18px; border-color: rgba(194, 159, 76, 0.4) !important; color: #fff !important; outline: none;">
                    <button class="btn btn-gold text-white font-heading fw-bold fs-8 px-4" type="submit" style="border-radius: 0 50px 50px 0; background-color: var(--color-gold) !important; border-color: var(--color-gold) !important;">Subscribe</button>
                </form>
            </div>
        </div>

        <!-- Divider -->
        <hr class="border-secondary mb-4 opacity-25" style="border-color: rgba(194, 159, 76, 0.3) !important;">

        <!-- Copyrights & Payments -->
        <div class="row align-items-center g-3">
            <div class="col-md-6 text-center text-md-start fs-8 font-body" style="color: var(--color-gold-light); opacity: 0.8;">
                &copy; {{ date('Y') }} Velora Premium Leggings India. All rights reserved. Designed for shape, stretch, and comfort.
            </div>
            <div class="col-md-6 text-center text-md-end">
                <span class="fs-8 me-3 font-heading" style="color: var(--color-gold-light); opacity: 0.8;">Secure Payments via Razorpay:</span>
                <div class="d-inline-flex gap-2 align-middle">
                    <span class="badge bg-secondary text-light fs-9 px-2.5 py-1.5 font-heading" style="background-color: rgba(255, 255, 255, 0.1) !important;"><i class="bi bi-wallet2 me-1 text-gold"></i>UPI</span>
                    <span class="badge bg-secondary text-light fs-9 px-2.5 py-1.5 font-heading" style="background-color: rgba(255, 255, 255, 0.1) !important;"><i class="bi bi-credit-card me-1 text-gold"></i>Cards</span>
                    <span class="badge bg-secondary text-light fs-9 px-2.5 py-1.5 font-heading" style="background-color: rgba(255, 255, 255, 0.1) !important;"><i class="bi bi-cash me-1 text-gold"></i>COD</span>
                </div>
            </div>
        </div>
    </div>
</footer>
