"use client";

import React from "react";
import Navbar from "../../components/store/Navbar";
import Footer from "../../components/store/Footer";

export default function PrivacyPage() {
  return (
    <>
      <Navbar />
      <main className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div className="text-center border-b border-gold/15 pb-8 mb-12">
          <span className="text-[10px] uppercase font-bold tracking-[0.25em] text-gold">LEGAL POLICIES</span>
          <h1 className="font-display text-3xl sm:text-4xl font-light text-burgundy uppercase tracking-wide mt-1">
            Privacy Policy
          </h1>
          <p className="text-xs text-neutral-400 font-light mt-1.5">
            How we protect and manage your personal data.
          </p>
        </div>

        <div className="bg-white border border-gold/15 p-6 sm:p-8 rounded-sm shadow-sm flex flex-col gap-6 text-xs text-neutral-500 font-light leading-relaxed">
          <div>
            <h3 className="font-display text-base font-bold text-burgundy uppercase tracking-wide mb-2">1. Information Collection</h3>
            <p>
              We collect personal details that you provide directly, such as your full name, email address, shipping/billing address, and phone number when registering a member account, placing an order, or communicating with our support desk. We use industry-standard encryption protocols to store this information securely.
            </p>
          </div>

          <div>
            <h3 className="font-display text-base font-bold text-burgundy uppercase tracking-wide mb-2">2. How We Use Data</h3>
            <p>
              Your personal information is used exclusively to fulfill order placements, process secure payments, arrange courier logistics, send shipment updates on WhatsApp, and improve your navigation experience. We do not sell or lease customer database details to third-party advertisers.
            </p>
          </div>

          <div>
            <h3 className="font-display text-base font-bold text-burgundy uppercase tracking-wide mb-2">3. Payment & Security</h3>
            <p>
              Payment transactions are routed securely via PCI-DSS compliant third-party gateways (e.g. Razorpay). We do not record, store, or view credit/debit card numbers, CVVs, or internet banking passwords on our local servers.
            </p>
          </div>

          <div>
            <h3 className="font-display text-base font-bold text-burgundy uppercase tracking-wide mb-2">4. Policy Updates</h3>
            <p>
              We reserve the right to modify this Privacy Policy at any time. Changes take effect immediately upon their publication on this page. For queries regarding account deletion or data portability, please reach out to our privacy compliance officer at support@velora.in.
            </p>
          </div>
        </div>
      </main>
      <Footer />
    </>
  );
}
