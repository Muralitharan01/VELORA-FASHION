"use client";

import React, { useState, useEffect } from "react";
import Image from "next/image";
import Link from "next/link";
import Navbar from "../../components/store/Navbar";
import Footer from "../../components/store/Footer";
import CartDrawer from "../../components/store/CartDrawer";
import Button from "../../components/ui/Button";
import Input from "../../components/ui/Input";
import { useCartStore } from "../../store/cartStore";
import { formatPrice } from "../../lib/utils";
import api from "../../lib/api";
import { Toaster, toast } from "react-hot-toast";
import { ShoppingBag, Trash2, Plus, Minus, ArrowRight, ArrowLeft, Tag } from "lucide-react";

export default function CartPage() {
  const { items, fetchCart, updateQuantity, removeItem, getCartTotal, clearCart } = useCartStore();
  const [couponCode, setCouponCode] = useState("");
  const [appliedCoupon, setAppliedCoupon] = useState<any>(null);
  const [discountAmount, setDiscountAmount] = useState(0);

  useEffect(() => {
    fetchCart();
  }, [fetchCart]);

  const handleApplyCoupon = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!couponCode.trim()) return;

    try {
      const response = await api.post("/coupons/apply", {
        code: couponCode,
        subtotal: getCartTotal(),
      });
      
      const { coupon, discount } = response.data;
      setAppliedCoupon(coupon);
      setDiscountAmount(parseFloat(discount));
      toast.success(`Coupon ${coupon.code} applied successfully!`);
    } catch (err: any) {
      toast.error(err.response?.data?.message || "Invalid coupon code");
      setAppliedCoupon(null);
      setDiscountAmount(0);
    }
  };

  const removeCoupon = () => {
    setAppliedCoupon(null);
    setDiscountAmount(0);
    setCouponCode("");
    toast.success("Coupon removed.");
  };

  const subtotal = getCartTotal();
  const shippingCharge = subtotal >= 3000 || subtotal === 0 ? 0 : 150;
  const estimatedTax = subtotal * 0.12; // 12% GST estimate
  const finalTotal = subtotal - discountAmount + shippingCharge;

  return (
    <>
      <Toaster position="top-right" toastOptions={{ style: { fontFamily: "var(--font-inter)" } }} />
      <Navbar />
      <CartDrawer />

      <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full flex-1">
        <h1 className="font-display text-3xl font-light text-burgundy uppercase tracking-wide mb-10 border-b border-gold/10 pb-4">
          Shopping Bag
        </h1>

        {items.length === 0 ? (
          <div className="flex flex-col items-center justify-center py-20 gap-4 text-center bg-white border border-gold/5">
            <ShoppingBag size={64} className="text-neutral-300 stroke-1" />
            <h2 className="font-display text-xl uppercase tracking-wider text-charcoal/80">
              Your bag is currently empty
            </h2>
            <p className="text-xs text-neutral-400 font-light max-w-[280px]">
              Discover premium linen coord sets and mulberry silk slip dresses to add to your collection.
            </p>
            <Link href="/products" className="mt-2">
              <Button variant="primary">Shop Apparel</Button>
            </Link>
          </div>
        ) : (
          <div className="grid grid-cols-1 lg:grid-cols-3 gap-10">
            {/* Items Table/List */}
            <div className="lg:col-span-2 flex flex-col gap-6">
              {items.map((item) => {
                const product = item.product;
                const variant = item.variant;
                const thumbnail = product?.thumbnail_url || product?.thumbnail || "/logo.jpg";
                const title = product?.name || "Premium Style";
                const itemTotal = parseFloat(item.price) * item.quantity;

                return (
                  <div
                    key={item.id}
                    className="flex flex-col sm:flex-row items-start sm:items-center justify-between border-b border-charcoal/5 pb-6 last:border-b-0 last:pb-0 gap-4"
                  >
                    {/* Details block */}
                    <div className="flex gap-4">
                      <div className="relative w-20 aspect-[3/4] bg-cream-light overflow-hidden border border-gold/5 flex-shrink-0">
                        <Image
                          src={thumbnail}
                          alt={title}
                          fill
                          className="object-cover"
                          sizes="80px"
                        />
                      </div>
                      <div className="flex flex-col justify-center">
                        <h3 className="text-xs font-semibold tracking-wide text-charcoal hover:text-burgundy transition-colors duration-200">
                          <Link href={`/products/${product?.slug}`}>{title}</Link>
                        </h3>
                        {variant && (
                          <span className="text-[10px] uppercase text-neutral-400 font-semibold mt-1">
                            Size: {variant.size} {variant.color && `| Color: ${variant.color}`}
                          </span>
                        )}
                        <span className="text-xs font-bold text-burgundy mt-1.5">
                          {formatPrice(item.price)}
                        </span>
                      </div>
                    </div>

                    {/* Quantity Picker & Pricing */}
                    <div className="flex items-center justify-between sm:justify-end w-full sm:w-auto gap-8">
                      <div className="flex items-center border border-charcoal/10 bg-white">
                        <button
                          onClick={() => updateQuantity(item.id, item.quantity - 1)}
                          className="p-1.5 hover:bg-cream/40 text-charcoal transition-colors duration-200"
                        >
                          <Minus size={12} />
                        </button>
                        <span className="text-xs font-semibold px-3 py-0.5 text-charcoal">
                          {item.quantity}
                        </span>
                        <button
                          onClick={() => updateQuantity(item.id, item.quantity + 1)}
                          className="p-1.5 hover:bg-cream/40 text-charcoal transition-colors duration-200"
                        >
                          <Plus size={12} />
                        </button>
                      </div>

                      <div className="flex items-center gap-6">
                        <span className="text-sm font-bold text-charcoal min-w-[70px] text-right">
                          {formatPrice(itemTotal)}
                        </span>
                        <button
                          onClick={() => removeItem(item.id)}
                          className="text-neutral-400 hover:text-red-600 p-1.5 transition-colors duration-200"
                        >
                          <Trash2 size={14} />
                        </button>
                      </div>
                    </div>
                  </div>
                );
              })}

              {/* Actions */}
              <div className="flex justify-between items-center border-t border-gold/10 pt-6 mt-4">
                <Link
                  href="/products"
                  className="inline-flex items-center gap-2 text-xs uppercase tracking-wider text-charcoal/70 hover:text-burgundy transition-colors duration-200 font-semibold"
                >
                  <ArrowLeft size={14} />
                  Continue Shopping
                </Link>
                <button
                  onClick={() => {
                    clearCart();
                    toast.success("Bag cleared");
                  }}
                  className="text-xs uppercase font-bold text-neutral-400 hover:text-red-600 transition-colors duration-200"
                >
                  Clear Bag
                </button>
              </div>
            </div>

            {/* Summarized Checkout Card */}
            <div className="flex flex-col gap-6">
              <div className="bg-white border border-gold/10 p-6 flex flex-col gap-5">
                <h2 className="font-display text-lg uppercase tracking-wider font-semibold text-burgundy border-b border-gold/5 pb-3">
                  Order Summary
                </h2>

                {/* Subtotal */}
                <div className="flex justify-between text-xs text-neutral-500 font-light">
                  <span>Bag Subtotal</span>
                  <span className="font-semibold text-charcoal">{formatPrice(subtotal)}</span>
                </div>

                {/* Applied Coupon */}
                {appliedCoupon && (
                  <div className="flex justify-between text-xs text-neutral-500 font-light">
                    <span className="flex items-center gap-1.5 text-gold font-medium">
                      <Tag size={12} />
                      Coupon ({appliedCoupon.code})
                    </span>
                    <span className="font-semibold text-gold">-{formatPrice(discountAmount)}</span>
                  </div>
                )}

                {/* Shipping */}
                <div className="flex justify-between text-xs text-neutral-500 font-light">
                  <span>Estimated Shipping</span>
                  <span className="font-semibold text-charcoal">
                    {shippingCharge === 0 ? "FREE" : formatPrice(shippingCharge)}
                  </span>
                </div>

                {/* Taxes */}
                <div className="flex justify-between text-xs text-neutral-500 font-light border-b border-gold/5 pb-4">
                  <span>Estimated GST (12%)</span>
                  <span className="font-semibold text-charcoal">{formatPrice(estimatedTax)}</span>
                </div>

                {/* Total */}
                <div className="flex justify-between items-baseline">
                  <span className="text-xs uppercase tracking-wider text-charcoal font-semibold">
                    Total
                  </span>
                  <span className="text-xl font-bold text-burgundy">{formatPrice(finalTotal)}</span>
                </div>

                {/* Coupon Code Entry Form */}
                <form onSubmit={handleApplyCoupon} className="flex gap-2 border-t border-gold/5 pt-5 mt-2">
                  {appliedCoupon ? (
                    <div className="w-full flex items-center justify-between bg-gold/5 border border-gold/30 px-3 py-2 text-xs text-gold-dark font-medium">
                      <span>Applied: {appliedCoupon.code}</span>
                      <button type="button" onClick={removeCoupon} className="text-red-500">
                        Remove
                      </button>
                    </div>
                  ) : (
                    <>
                      <Input
                        placeholder="PROMO CODE"
                        value={couponCode}
                        onChange={(e) => setCouponCode(e.target.value.toUpperCase())}
                        className="py-2.5 px-3 text-xs placeholder:text-neutral-400 border-neutral-200"
                      />
                      <Button variant="gold" size="sm" type="submit">
                        APPLY
                      </Button>
                    </>
                  )}
                </form>

                {/* Checkout CTA */}
                <Link href="/checkout" className="w-full mt-4">
                  <Button variant="primary" className="w-full justify-center gap-2">
                    Secure Checkout
                    <ArrowRight size={16} />
                  </Button>
                </Link>
              </div>

              {/* Secure Checkout Trust badge */}
              <div className="flex flex-col items-center gap-1.5 p-4 bg-cream/35 border border-gold/5 text-center text-[10px] text-neutral-400">
                <p className="font-semibold uppercase tracking-wider text-neutral-500">
                  Guaranteed Safe Checkout
                </p>
                <div className="flex gap-4 mt-1 opacity-70">
                  <span>UPI</span>
                  <span>Credit Card</span>
                  <span>NetBanking</span>
                  <span>COD</span>
                </div>
              </div>
            </div>
          </div>
        )}
      </main>

      <Footer />
    </>
  );
}
