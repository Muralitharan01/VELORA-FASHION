<footer class="bg-dark-gray text-light pt-5 pb-4 border-top border-secondary">
    <div class="container">
        <div class="row g-4 mb-5">
            <!-- Brand Column -->
            <div class="col-lg-4 col-md-6">
                <span class="fs-4 fw-bold text-white font-heading uppercase tracking-widest d-block mb-2">Velora</span>
                <span class="text-gold uppercase fw-semibold tracking-wider d-block mb-3" style="font-size: 0.65rem; letter-spacing: 0.2em;">Premium Leggings</span>
                <p class="text-muted fs-8 font-body mb-4" style="line-height: 1.6;">
                    Velora is a luxury fashion brand dedicated to active lifestyle bottomwear. Spun from double-combed premium organic fibers, our signature leggings blend second-skin comfort, compression-fit, and 4-way stretch styling.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-white fs-5 hover-gold"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-5 hover-gold"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white fs-5 hover-gold"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-white fs-5 hover-gold"><i class="bi bi-pinterest"></i></a>
                </div>
            </div>

            <!-- Shop Collections Link Grid -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="text-uppercase text-white font-heading fw-bold mb-3 tracking-wider fs-8">Shop Collections</h6>
                <ul class="list-unstyled d-flex flex-column gap-2.5 fs-8 font-heading">
                    <li><a href="{{ route('shop', ['category_id' => 5]) }}" class="text-muted text-decoration-none hover-gold">Cotton Leggings</a></li>
                    <li><a href="{{ route('shop', ['category_id' => 7]) }}" class="text-muted text-decoration-none hover-gold">High Waist Leggings</a></li>
                    <li><a href="{{ route('shop', ['category_id' => 9]) }}" class="text-muted text-decoration-none hover-gold">Gym Pro Activewear</a></li>
                    <li><a href="{{ route('shop', ['category_id' => 10]) }}" class="text-muted text-decoration-none hover-gold">Maternity Support</a></li>
                    <li><a href="{{ route('shop', ['category_id' => 3]) }}" class="text-muted text-decoration-none hover-gold">Ethnic Churidars</a></li>
                </ul>
            </div>

            <!-- Customer Care Link Grid -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="text-uppercase text-white font-heading fw-bold mb-3 tracking-wider fs-8">Customer Care</h6>
                <ul class="list-unstyled d-flex flex-column gap-2.5 fs-8 font-heading">
                    <li><a href="{{ route('faq') }}" class="text-muted text-decoration-none hover-gold">FAQ & Help Center</a></li>
                    <li><a href="{{ route('shipping') }}" class="text-muted text-decoration-none hover-gold">Shipping & Delivery</a></li>
                    <li><a href="{{ route('shipping') }}#returns" class="text-muted text-decoration-none hover-gold">Returns & Exchanges</a></li>
                    <li><a href="{{ route('privacy') }}" class="text-muted text-decoration-none hover-gold">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="text-muted text-decoration-none hover-gold">Terms of Use</a></li>
                </ul>
            </div>

            <!-- Newsletter Subscription -->
            <div class="col-lg-4 col-md-6">
                <h6 class="text-uppercase text-white font-heading fw-bold mb-3 tracking-wider fs-8">Subscribe & Save</h6>
                <p class="text-muted fs-8 mb-3" style="line-height: 1.5;">Join the Velora Club. Get early access to new releases, limited-edition colors, and 10% off your first purchase.</p>
                <form class="input-group">
                    <input type="email" class="form-control bg-transparent border-secondary text-white font-heading fs-8" placeholder="Your Email Address" required style="border-radius: 50px 0 0 50px; padding: 10px 18px;">
                    <button class="btn btn-gold text-dark font-heading fw-bold fs-8 px-4" type="submit" style="border-radius: 0 50px 50px 0;">Subscribe</button>
                </form>
            </div>
        </div>

        <!-- Divider -->
        <hr class="border-secondary mb-4 opacity-25">

        <!-- Copyrights & Payments -->
        <div class="row align-items-center g-3">
            <div class="col-md-6 text-center text-md-start text-muted fs-8 font-body">
                &copy; {{ date('Y') }} Velora Premium Leggings India. All rights reserved. Designed for shape, stretch, and comfort.
            </div>
            <div class="col-md-6 text-center text-md-end">
                <span class="text-muted fs-8 me-3 font-heading">Secure Payments via Razorpay:</span>
                <div class="d-inline-flex gap-2 align-middle">
                    <span class="badge bg-secondary text-light fs-9 px-2 py-1 font-heading"><i class="bi bi-wallet2 me-1"></i>UPI</span>
                    <span class="badge bg-secondary text-light fs-9 px-2 py-1 font-heading"><i class="bi bi-credit-card me-1"></i>Cards</span>
                    <span class="badge bg-secondary text-light fs-9 px-2 py-1 font-heading"><i class="bi bi-cash me-1"></i>COD</span>
                </div>
            </div>
        </div>
    </div>
</footer>
