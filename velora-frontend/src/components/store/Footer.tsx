import React from "react";
import Link from "next/link";
import { MapPin, Phone, Mail } from "lucide-react";
import Button from "../ui/Button";

export default function Footer() {
  return (
    <footer className="bg-charcoal text-[#FCF7F2] border-t border-gold/10 pt-16 pb-8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-10">
        
        {/* Brand Details */}
        <div className="flex flex-col gap-4">
          <span className="font-display text-3xl font-light tracking-[0.25em] text-gold drop-shadow-[0_2px_4px_rgba(201,168,76,0.15)]">
            VELORA
          </span>
          <p className="text-xs text-neutral-400 font-light leading-relaxed max-w-sm">
            Experience the elegance of VELORA. Discover our premium collection of luxury women's wear, where style meets comfort.
          </p>
          <div className="flex items-center gap-4 mt-2">
            <a href="#" className="text-neutral-400 hover:text-gold transition-colors duration-200">
              <svg className="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path fillRule="evenodd" d="M12.315 2c2.43 0 2.784.008 3.752.052 9.633.433 12.15 4.967 12.459 12.482.04.961.048 1.285.048 3.71s-.007 2.78-.047 3.71c-.308 7.501-2.822 12.03-12.459 12.479-.969.043-1.283.051-3.752.051-2.43 0-2.784-.008-3.752-.052-9.64-.43-12.156-4.963-12.458-12.479-.04-.96-.048-1.285-.048-3.71s.008-2.78.048-3.71c.307-7.509 2.824-12.03 12.458-12.48 1.018-.046 1.332-.052 3.752-.052zm0 1.998c-2.407 0-2.685.009-3.633.053-6.955.318-8.561 1.916-8.879 8.878-.044.948-.052 1.217-.052 3.631 0 2.414.008 2.684.052 3.632.317 6.959 1.923 8.563 8.879 8.88.948.043 1.217.051 3.633.051 2.414 0 2.684-.008 3.633-.051 6.955-.317 8.563-1.921 8.879-8.88.044-.948.052-1.217.052-3.632 0-2.414-.008-2.684-.052-3.631-.319-6.963-1.924-8.562-8.879-8.88-.948-.044-1.217-.052-3.633-.052zm0 5.862a5.05 5.05 0 110 10.1 5.05 5.05 0 010-10.1zm0 1.998a3.05 3.05 0 100 6.1 3.05 3.05 0 000-6.1zm5.281-2.913a1.18 1.18 0 11-2.36 0 1.18 1.18 0 012.36 0z" clipRule="evenodd" />
              </svg>
            </a>
            <a href="#" className="text-neutral-400 hover:text-gold transition-colors duration-200">
              <svg className="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path fillRule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clipRule="evenodd" />
              </svg>
            </a>
            <a href="#" className="text-neutral-400 hover:text-gold transition-colors duration-200">
              <svg className="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
              </svg>
            </a>
          </div>
        </div>

        {/* Shop Categories */}
        <div className="flex flex-col gap-4">
          <h4 className="text-xs uppercase tracking-widest text-gold font-bold">Collections</h4>
          <nav className="flex flex-col gap-2.5 text-xs text-neutral-400 font-light">
            <Link href="/products" className="hover:text-gold transition-colors duration-200">All Apparel</Link>
            <Link href="/products?filter=new" className="hover:text-gold transition-colors duration-200">New Arrivals</Link>
            <Link href="/products?filter=trending" className="hover:text-gold transition-colors duration-200">Trending Now</Link>
            <Link href="/products?filter=bestseller" className="hover:text-gold transition-colors duration-200">Best Sellers</Link>
          </nav>
        </div>

        {/* Customer Care */}
        <div className="flex flex-col gap-4">
          <h4 className="text-xs uppercase tracking-widest text-gold font-bold">Customer Care</h4>
          <nav className="flex flex-col gap-2.5 text-xs text-neutral-400 font-light">
            <Link href="/account/orders" className="hover:text-gold transition-colors duration-200">Track Order</Link>
            <Link href="/shipping" className="hover:text-gold transition-colors duration-200">Shipping Info</Link>
            <Link href="/returns" className="hover:text-gold transition-colors duration-200">Returns & Exchanges</Link>
            <Link href="/faq" className="hover:text-gold transition-colors duration-200">FAQs</Link>
          </nav>
        </div>

        {/* Contact & Newsletter */}
        <div className="flex flex-col gap-4">
          <h4 className="text-xs uppercase tracking-widest text-gold font-bold">Join the Club</h4>
          <p className="text-xs text-neutral-400 font-light leading-relaxed">
            Subscribe to receive updates, access to exclusive deals, and more.
          </p>
          <form className="flex mt-2 overflow-hidden rounded-sm border border-gold/20 focus-within:border-gold transition-all duration-300 shadow-sm" onSubmit={(e) => e.preventDefault()}>
            <input
              type="email"
              placeholder="YOUR EMAIL"
              className="bg-[#222] text-[#FCF7F2] text-[10px] tracking-widest px-4 py-3 placeholder:text-neutral-500 focus:outline-none flex-1 transition-all duration-300"
            />
            <Button variant="gold" size="sm" className="px-5 py-3 rounded-none uppercase tracking-widest text-[10px]">
              JOIN
            </Button>
          </form>
        </div>
      </div>

      {/* Lower Footer */}
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 pt-8 border-t border-neutral-800 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div className="flex flex-col gap-1 text-[10px] text-neutral-500 font-light text-center sm:text-left">
          <span>&copy; {new Date().getFullYear()} VELORA Fashion. All Rights Reserved.</span>
          <span>GSTIN: 27AAAAA1111A1Z1 | Mumbai, India</span>
        </div>
        <div className="flex items-center gap-6 text-[10px] text-neutral-500 font-light">
          <Link href="/privacy" className="hover:text-gold transition-colors duration-200">Privacy Policy</Link>
          <Link href="/terms" className="hover:text-gold transition-colors duration-200">Terms of Service</Link>
        </div>
      </div>
    </footer>
  );
}
