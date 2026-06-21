"use client";

import React from "react";
import Navbar from "../../components/store/Navbar";
import Footer from "../../components/store/Footer";

export default function TermsPage() {
  return (
    <>
      <Navbar />
      <main className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div className="text-center border-b border-gold/15 pb-8 mb-12">
          <span className="text-[10px] uppercase font-bold tracking-[0.25em] text-gold">LEGAL TERMS</span>
          <h1 className="font-display text-3xl sm:text-4xl font-light text-burgundy uppercase tracking-wide mt-1">
            Terms of Service
          </h1>
          <p className="text-xs text-neutral-400 font-light mt-1.5">
            Agreement governing user access to the Velora store.
          </p>
        </div>

        <div className="bg-white border border-gold/15 p-6 sm:p-8 rounded-sm shadow-sm flex flex-col gap-6 text-xs text-neutral-500 font-light leading-relaxed">
          <div>
            <h3 className="font-display text-base font-bold text-burgundy uppercase tracking-wide mb-2">1. User Account Registration</h3>
            <p>
              By creating a member account on Velora, you agree to supply authentic, updated, and accurate name, phone, and address details. You are solely responsible for maintaining the confidentiality of your login passwords and OTP verifications.
            </p>
          </div>

          <div>
            <h3 className="font-display text-base font-bold text-burgundy uppercase tracking-wide mb-2">2. Product Pricing & Stock Availability</h3>
            <p>
              We strive to display accurate pricing, specifications, and inventory availability on our website. In the rare event of a technical calculation error or inventory discrepancy, we reserve the right to cancel placed orders and initiate a full refund to the customer.
            </p>
          </div>

          <div>
            <h3 className="font-display text-base font-bold text-burgundy uppercase tracking-wide mb-2">3. Intellectual Property</h3>
            <p>
              All visual assets, styling guides, text content, brand graphics, and logos displayed on this site are the exclusive intellectual property of Velora. Reproduction, copying, or exploitation of materials without explicit written consent is strictly prohibited.
            </p>
          </div>

          <div>
            <h3 className="font-display text-base font-bold text-burgundy uppercase tracking-wide mb-2">4. Jurisdiction & Governing Law</h3>
            <p>
              These Terms of Service are governed by and construed in accordance with the laws of India. Any disputes arising from transactions or usage of this website will be subject to the exclusive jurisdiction of the competent courts in Mumbai, Maharashtra.
            </p>
          </div>
        </div>
      </main>
      <Footer />
    </>
  );
}
