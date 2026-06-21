"use client";

import React from "react";
import Navbar from "../../components/store/Navbar";
import Footer from "../../components/store/Footer";
import { ArrowLeftRight, CheckCircle2, ShieldCheck, HelpCircle } from "lucide-react";

export default function ReturnsPage() {
  return (
    <>
      <Navbar />
      <main className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div className="text-center border-b border-gold/15 pb-8 mb-12">
          <span className="text-[10px] uppercase font-bold tracking-[0.25em] text-gold">CUSTOMER SERVICE</span>
          <h1 className="font-display text-3xl sm:text-4xl font-light text-burgundy uppercase tracking-wide mt-1">
            Returns & Exchanges
          </h1>
          <p className="text-xs text-neutral-400 font-light mt-1.5">
            Hassle-free 7-day policy for exchanges and returns.
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
          <div className="bg-white border border-gold/10 p-5 rounded-sm text-center flex flex-col items-center">
            <div className="w-10 h-10 rounded-full bg-cream/50 flex items-center justify-center text-burgundy mb-3 border border-gold/10">
              <ArrowLeftRight size={18} />
            </div>
            <h3 className="text-xs uppercase font-bold text-charcoal mb-2">7-Day Return</h3>
            <p className="text-[11px] text-neutral-400 font-light leading-relaxed">
              Submit your request within 7 days of receiving the item.
            </p>
          </div>
          <div className="bg-white border border-gold/10 p-5 rounded-sm text-center flex flex-col items-center">
            <div className="w-10 h-10 rounded-full bg-cream/50 flex items-center justify-center text-burgundy mb-3 border border-gold/10">
              <ShieldCheck size={18} />
            </div>
            <h3 className="text-xs uppercase font-bold text-charcoal mb-2">Quality Check</h3>
            <p className="text-[11px] text-neutral-400 font-light leading-relaxed">
              Items must be unused, unwashed, and have original tags attached.
            </p>
          </div>
          <div className="bg-white border border-gold/10 p-5 rounded-sm text-center flex flex-col items-center">
            <div className="w-10 h-10 rounded-full bg-cream/50 flex items-center justify-center text-burgundy mb-3 border border-gold/10">
              <CheckCircle2 size={18} />
            </div>
            <h3 className="text-xs uppercase font-bold text-charcoal mb-2">Refund Processing</h3>
            <p className="text-[11px] text-neutral-400 font-light leading-relaxed">
              Refunds are initiated to the original payment source within 3 days.
            </p>
          </div>
        </div>

        <div className="bg-white border border-gold/15 p-6 sm:p-8 rounded-sm shadow-sm">
          <h2 className="font-display text-xl font-light text-burgundy uppercase tracking-wider mb-4 border-b border-neutral-100 pb-3">
            Initiate a Return
          </h2>
          <p className="text-xs text-neutral-500 font-light leading-relaxed mb-6">
            To start your request, please mail our logistics support desk at <strong className="text-burgundy">returns@velora.in</strong> with your **Order Number** and reason for exchange or return. Our logistics partner will schedule a complimentary pickup from your address within 24-48 hours.
          </p>
          <div className="bg-cream/25 border border-gold/10 p-4 rounded-sm flex items-start gap-3">
            <HelpCircle className="text-gold flex-shrink-0 mt-0.5" size={16} />
            <div className="text-[11px] text-neutral-500 leading-relaxed font-light">
              <span className="font-bold text-charcoal uppercase block mb-1">Exchange Note</span>
              If you require a different size or color variant, please mention the desired option in your email. We do not charge any additional shipping fee for exchanges!
            </div>
          </div>
        </div>
      </main>
      <Footer />
    </>
  );
}
