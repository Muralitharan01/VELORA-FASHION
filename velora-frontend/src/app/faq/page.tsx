"use client";

import React, { useState } from "react";
import Navbar from "../../components/store/Navbar";
import Footer from "../../components/store/Footer";
import { ChevronDown, ChevronUp } from "lucide-react";

export default function FaqPage() {
  const faqs = [
    {
      q: "What is your sizing guide for Velora leggings?",
      a: "Our leggings are designed with a premium 4-way stretch combed cotton. We recommend picking your standard jeans waist size. S fits 26-28 inches, M fits 28-30 inches, L fits 30-32 inches, XL fits 32-34 inches, and XXL fits 34-36 inches. Please check individual product specifications for more detailed measurement metrics."
    },
    {
      q: "Are the gym/sports leggings completely squat-proof?",
      a: "Yes! Our Gym Pro and Sports Leggings collection features high-gsm thick organic cotton-spandex blend that ensures zero transparency and maximum confidence during workout sessions, squats, and stretches."
    },
    {
      q: "How long does shipping take?",
      a: "Standard shipping takes 3-5 business days across Metro cities in India, and 5-7 days for other regions. Express shipping options are available at checkout. All orders are shipped within 24 hours of placement."
    },
    {
      q: "What is your exchange and return policy?",
      a: "We offer a hassle-free 7-day return and exchange policy for unused items with original tags intact. You can initiate a request from the 'Returns & Exchanges' link in our footer."
    },
    {
      q: "How should I wash and care for my leggings?",
      a: "We recommend machine washing in cold water with similar colors. Tumble dry low or air dry in shade. Avoid bleaching or hot ironing directly on stretch seams to prolong the life of the combed cotton fabric."
    }
  ];

  const [openIndex, setOpenIndex] = useState<number | null>(null);

  return (
    <>
      <Navbar />
      <main className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div className="text-center border-b border-gold/15 pb-8 mb-12">
          <span className="text-[10px] uppercase font-bold tracking-[0.25em] text-gold">SUPPORT CENTRE</span>
          <h1 className="font-display text-3xl sm:text-4xl font-light text-burgundy uppercase tracking-wide mt-1">
            Frequently Asked Questions
          </h1>
          <p className="text-xs text-neutral-400 font-light mt-1.5">
            Quick answers about shipping, sizing guides, return policies, and product care.
          </p>
        </div>

        <div className="flex flex-col gap-4">
          {faqs.map((faq, index) => {
            const isOpen = openIndex === index;
            return (
              <div key={index} className="bg-white border border-gold/10 rounded-sm hover:border-gold/30 transition-all duration-200">
                <button
                  onClick={() => setOpenIndex(isOpen ? null : index)}
                  className="w-full flex justify-between items-center p-5 text-left text-xs uppercase font-bold tracking-wider text-charcoal"
                >
                  <span>{faq.q}</span>
                  {isOpen ? <ChevronUp size={15} className="text-burgundy" /> : <ChevronDown size={15} className="text-neutral-400" />}
                </button>
                {isOpen && (
                  <div className="px-5 pb-5 pt-1 text-xs text-neutral-500 font-light leading-relaxed border-t border-neutral-50">
                    {faq.a}
                  </div>
                )}
              </div>
            );
          })}
        </div>
      </main>
      <Footer />
    </>
  );
}
