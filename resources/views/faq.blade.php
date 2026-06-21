@extends('layouts.app')

@section('title', 'Frequently Asked Questions | Velora Support')

@section('content')
<section class="py-5 bg-light">
    <div class="container py-4">
        
        <div class="text-center mb-5">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase">Help Center</span>
            <h1 class="font-heading display-6 fw-bold mt-2 uppercase">FAQ & Support</h1>
            <div class="bg-gold mx-auto mt-2" style="width: 60px; height: 3px;"></div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-flush shadow-sm bg-white p-4 rounded-3 border" id="faqAccordion">
                    
                    <!-- Q1 -->
                    <div class="accordion-item border-bottom py-2">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button collapsed font-heading fw-bold fs-6 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                What fabric is used in Velora leggings?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted fs-7" style="line-height: 1.6;">
                                Velora leggings are crafted using our proprietary blend of 95% Organic Combed Cotton and 5% Spandex. This combination delivers exceptional softness, breathability, and 4-way stretch recovery that retains its shape even after multiple washes.
                            </div>
                        </div>
                    </div>

                    <!-- Q2 -->
                    <div class="accordion-item border-bottom py-2">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed font-heading fw-bold fs-6 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                How do I select the right size?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted fs-7" style="line-height: 1.6;">
                                We offer sizing from XS to 3XL. Please refer to our detailed size guide on the product page. If you are between sizes, we recommend sizing down for a supportive compression fit, or sizing up for relaxed comfort.
                            </div>
                        </div>
                    </div>

                    <!-- Q3 -->
                    <div class="accordion-item border-bottom py-2">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed font-heading fw-bold fs-6 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                Are Velora leggings squat-proof?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted fs-7" style="line-height: 1.6;">
                                Yes! Our Gym Pro and Elite collections are explicitly engineered with dense, high-grade knit styling that ensures absolute opacity and squat-proof security during heavy training or casual wear.
                            </div>
                        </div>
                    </div>

                    <!-- Q4 -->
                    <div class="accordion-item border-0 py-2">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed font-heading fw-bold fs-6 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                What is your return and exchange policy?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted fs-7" style="line-height: 1.6;">
                                We provide a 7-day hassle-free return and exchange window. You can easily file a return request directly from your Account Dashboard under the "Returns & Exchanges" tab. Once approved, our courier partner will pick up the item.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>
@endsection
