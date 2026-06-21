"use client";

import React from "react";
import Navbar from "../../components/store/Navbar";
import Footer from "../../components/store/Footer";
import { Truck, Landmark, ShieldAlert, PackageOpen } from "lucide-react";

export default function ShippingPage() {
  return (
    <>
      <Navbar />
      <main className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div className="text-center border-b border-gold/15 pb-8 mb-12">
          <span className="text-[10px] uppercase font-bold tracking-[0.25em] text-gold">DELIVERY INFORMATION</span>
          <h1 className="font-display text-3xl sm:text-4xl font-light text-burgundy uppercase tracking-wide mt-1">
            Shipping & Logistics
          </h1>
          <p className="text-xs text-neutral-400 font-light mt-1.5">
            Transparent shipping, delivery timelines, and courier partners.
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
          <div className="bg-white border border-gold/10 p-6 rounded-sm">
            <h3 className="font-display text-lg font-bold text-burgundy uppercase tracking-wide flex items-center gap-2 mb-3">
              <Truck size={18} className="text-gold" /> Shipping Rates
            </h3>
            <p className="text-xs text-neutral-500 font-light leading-relaxed">
              We offer free standard shipping on all orders above ₹999 within India. For orders below ₹999, a flat shipping fee of ₹99 is applicable at checkout. Express delivery options (next-day/2-day shipping) are available at selected pincodes for an additional flat charge of ₹199.
            </p>
          </div>

          <div className="bg-white border border-gold/10 p-6 rounded-sm">
            <h3 className="font-display text-lg font-bold text-burgundy uppercase tracking-wide flex items-center gap-2 mb-3">
              <PackageOpen size={18} className="text-gold" /> Delivery Timelines
            </h3>
            <p className="text-xs text-neutral-500 font-light leading-relaxed">
              All orders are processed and dispatched within 24 hours from our warehouse in Mumbai. Metro cities (Delhi, Bangalore, Chennai, Kolkata, Pune, Hyderabad) receive delivery within 3-4 business days. Other cities and towns take 5-7 business days.
            </p>
          </div>
        </div>

        <div className="bg-white border border-gold/15 p-6 sm:p-8 rounded-sm shadow-sm flex flex-col gap-4">
          <h3 className="font-display text-xl font-light text-burgundy uppercase tracking-wider border-b border-neutral-100 pb-3 mb-2">
            Logistics & Tracking
          </h3>
          <p className="text-xs text-neutral-500 font-light leading-relaxed">
            Once dispatched, a shipping confirmation mail and WhatsApp message containing your unique tracking link (Delhivery, Bluedart, or Shiprocket) will be automatically sent to you. You can click on the tracking link in the notification, or navigate to our <strong>Track Order</strong> portal to monitor your delivery status in real-time.
          </p>
          <div className="bg-cream/25 border border-gold/10 p-4 rounded-sm flex items-start gap-3 mt-2">
            <ShieldAlert className="text-gold flex-shrink-0 mt-0.5" size={16} />
            <div className="text-[11px] text-neutral-500 leading-relaxed font-light">
              <span className="font-bold text-charcoal uppercase block mb-1">Delays & Support</span>
              Logistical delays might occur during peak festive seasons or extreme weather conditions. If your order status hasn't updated or has been delayed beyond 7 days, please contact our support desk directly at support@velora.in.
            </div>
          </div>
        </div>
      </main>
      <Footer />
    </>
  );
}
