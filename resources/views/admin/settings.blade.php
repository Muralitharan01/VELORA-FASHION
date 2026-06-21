@extends('layouts.admin')

@section('title', 'ERP Settings Configuration | Velora ERP')

@section('content')
<div class="row g-4" ng-controller="AdminSettingController" ng-init="settings = { 
    site_name: '{{ $settings['site_name'] ?? 'Velora Fashion' }}', 
    razorpay_key: '{{ $settings['razorpay_key'] ?? '' }}', 
    razorpay_secret: '{{ $settings['razorpay_secret'] ?? '' }}', 
    shiprocket_email: '{{ $settings['shiprocket_email'] ?? '' }}', 
    shiprocket_password: '{{ $settings['shiprocket_password'] ?? '' }}',
    whatsapp_api_token: '{{ $settings['whatsapp_api_token'] ?? '' }}',
    whatsapp_phone_number_id: '{{ $settings['whatsapp_phone_number_id'] ?? '' }}'
}">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <h5 class="font-heading fw-bold mb-4"><i class="bi bi-gear-fill text-gold me-2"></i>ERP Configuration Control Room</h5>
            
            <form ng-submit="updateSettings()">
                <!-- General Branding -->
                <div class="mb-4">
                    <h6 class="font-heading fw-bold text-dark border-bottom pb-2">1. Site Branding</h6>
                    <div class="mb-3 mt-3">
                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Store / Site Name</label>
                        <input type="text" class="form-control font-heading fs-7" ng-model="settings.site_name" required>
                    </div>
                </div>

                <!-- Payment Gateways -->
                <div class="mb-4">
                    <h6 class="font-heading fw-bold text-dark border-bottom pb-2">2. Payment Gateway Integration (Razorpay)</h6>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Razorpay API Key ID</label>
                            <input type="text" class="form-control font-heading fs-7" ng-model="settings.razorpay_key">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Razorpay Secret Key</label>
                            <input type="password" class="form-control font-heading fs-7" ng-model="settings.razorpay_secret">
                        </div>
                    </div>
                </div>

                <!-- Logistics Providers -->
                <div class="mb-4">
                    <h6 class="font-heading fw-bold text-dark border-bottom pb-2">3. Shipping Logistics Provider (Shiprocket)</h6>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Shiprocket Email Account</label>
                            <input type="email" class="form-control font-heading fs-7" ng-model="settings.shiprocket_email">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Shiprocket Account Password</label>
                            <input type="password" class="form-control font-heading fs-7" ng-model="settings.shiprocket_password">
                        </div>
                    </div>
                </div>

                <!-- Communication Channels -->
                <div class="mb-4">
                    <h6 class="font-heading fw-bold text-dark border-bottom pb-2">4. Communication Channels (WhatsApp Notifications)</h6>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Meta WhatsApp API Token</label>
                            <input type="text" class="form-control font-heading fs-7" ng-model="settings.whatsapp_api_token">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">WhatsApp Phone Number ID</label>
                            <input type="text" class="form-control font-heading fs-7" ng-model="settings.whatsapp_phone_number_id">
                        </div>
                    </div>
                </div>

                <!-- Save button -->
                <div class="mt-4 pt-2 border-top">
                    <button type="submit" class="btn btn-gold rounded-pill px-5 py-2.5 font-heading fs-7 uppercase tracking-wider shadow">
                        Save Configuration
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Info Box -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-dark text-white">
            <h5 class="font-heading fw-bold text-gold mb-3 uppercase tracking-wider">Help & Docs</h5>
            <p class="fs-8 text-light-muted" style="line-height: 1.6;">
                This settings module configures core API clients inside Velora ERP.
            </p>
            <hr class="border-secondary my-3">
            <div class="d-flex flex-column gap-2 fs-8">
                <div><i class="bi bi-info-circle text-gold me-2"></i><strong>Razorpay:</strong> API key and secret enables UPI & cards payment at checkout.</div>
                <div><i class="bi bi-info-circle text-gold me-2"></i><strong>Shiprocket:</strong> Configures automated label pushing and courier assignments.</div>
                <div><i class="bi bi-info-circle text-gold me-2"></i><strong>WhatsApp:</strong> Triggers order updates, invoice delivery, and OTP verifications.</div>
            </div>
        </div>
    </div>
</div>
@endsection
