"use client";

import React, { useEffect } from "react";
import Link from "next/link";
import Navbar from "../../components/store/Navbar";
import Footer from "../../components/store/Footer";
import ProductCard from "../../components/store/ProductCard";
import CartDrawer from "../../components/store/CartDrawer";
import Button from "../../components/ui/Button";
import { useWishlistStore } from "../../store/wishlistStore";
import { Heart, ShoppingBag } from "lucide-react";
import { Toaster } from "react-hot-toast";

export default function WishlistPage() {
  const { items, fetchWishlist, isLoading } = useWishlistStore();

  useEffect(() => {
    fetchWishlist();
  }, [fetchWishlist]);

  return (
    <>
      <Toaster position="top-right" toastOptions={{ style: { fontFamily: "var(--font-inter)" } }} />
      <Navbar />
      <CartDrawer />

      <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full flex-1">
        <h1 className="font-display text-3xl font-light text-burgundy uppercase tracking-wide mb-10 border-b border-gold/10 pb-4">
          My Wishlist
        </h1>

        {isLoading ? (
          <div className="grid grid-cols-2 md:grid-cols-4 gap-6 animate-pulse">
            {[1, 2, 3, 4].map((i) => (
              <div key={i} className="flex flex-col gap-3">
                <div className="aspect-[3/4] w-full bg-neutral-200" />
                <div className="h-4 w-2/3 bg-neutral-200" />
                <div className="h-4 w-1/3 bg-neutral-200" />
              </div>
            ))}
          </div>
        ) : items.length === 0 ? (
          <div className="flex flex-col items-center justify-center py-20 gap-4 text-center bg-white border border-gold/5">
            <Heart size={64} className="text-neutral-300 stroke-1" />
            <h2 className="font-display text-xl uppercase tracking-wider text-charcoal/80">
              Your wishlist is empty
            </h2>
            <p className="text-xs text-neutral-400 font-light max-w-[280px]">
              Tap the heart icon on any style to bookmark your favorite items here.
            </p>
            <Link href="/products" className="mt-2">
              <Button variant="primary">Shop Apparel</Button>
            </Link>
          </div>
        ) : (
          <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
            {items.map((item) => (
              <ProductCard key={item.id} product={item.product} />
            ))}
          </div>
        )}
      </main>

      <Footer />
    </>
  );
}
