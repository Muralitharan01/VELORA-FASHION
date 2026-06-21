"use client";

import React, { useEffect } from "react";
import Image from "next/image";
import Link from "next/link";
import { X, Plus, Minus, Trash2, ShoppingBag } from "lucide-react";
import { AnimatePresence, motion } from "framer-motion";
import { useCartStore } from "../../store/cartStore";
import { formatPrice } from "../../lib/utils";
import Button from "../ui/Button";

export default function CartDrawer() {
  const { items, isOpen, setIsOpen, fetchCart, updateQuantity, removeItem, getCartTotal } = useCartStore();

  useEffect(() => {
    fetchCart();
  }, [fetchCart]);

  return (
    <AnimatePresence>
      {isOpen && (
        <div className="fixed inset-0 z-50 overflow-hidden">
          {/* Backdrop */}
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            onClick={() => setIsOpen(false)}
            className="absolute inset-0 bg-charcoal/50 backdrop-blur-sm"
          />

          {/* Sliding Panel */}
          <div className="absolute inset-y-0 right-0 max-w-full flex">
            <motion.div
              initial={{ x: "100%" }}
              animate={{ x: 0 }}
              exit={{ x: "100%" }}
              transition={{ type: "tween", duration: 0.35 }}
              className="w-screen max-w-md bg-[#FCF7F2] shadow-2xl flex flex-col h-full border-l border-gold/10"
            >
              {/* Header */}
              <div className="px-6 py-5 border-b border-gold/10 flex items-center justify-between">
                <div className="flex items-center gap-2">
                  <ShoppingBag size={20} className="text-burgundy" />
                  <h2 className="text-lg font-display uppercase tracking-widest font-bold text-burgundy">
                    Shopping Bag
                  </h2>
                  <span className="text-xs bg-burgundy/10 text-burgundy font-bold px-2 py-0.5 rounded-full">
                    {items.reduce((count, item) => count + item.quantity, 0)}
                  </span>
                </div>
                <button
                  onClick={() => setIsOpen(false)}
                  className="text-neutral-500 hover:text-burgundy transition-colors duration-200"
                >
                  <X size={20} />
                </button>
              </div>

              {/* Items List */}
              <div className="flex-1 overflow-y-auto p-6 flex flex-col gap-6">
                {items.length === 0 ? (
                  <div className="flex flex-col items-center justify-center h-full gap-4 text-center">
                    <ShoppingBag size={48} className="text-neutral-300 stroke-1" />
                    <h3 className="font-display text-lg uppercase tracking-wider text-charcoal/80">
                      Your bag is empty
                    </h3>
                    <p className="text-xs text-neutral-400 font-light max-w-[240px]">
                      Add some elegant additions to your wardrobe to get started.
                    </p>
                    <Button
                      variant="primary"
                      size="sm"
                      className="mt-2"
                      onClick={() => setIsOpen(false)}
                    >
                      Shop Apparel
                    </Button>
                  </div>
                ) : (
                  items.map((item) => {
                    const product = item.product;
                    const variant = item.variant;
                    const thumbnail = product?.thumbnail_url || product?.thumbnail || "/logo.jpg";
                    const title = product?.name || "Premium Item";
                    
                    return (
                      <div
                        key={item.id}
                        className="flex gap-4 pb-6 border-b border-charcoal/5 last:border-b-0 last:pb-0"
                      >
                        {/* Thumbnail */}
                        <div className="relative w-20 aspect-[3/4] bg-cream-light overflow-hidden border border-gold/5 flex-shrink-0">
                          <Image
                            src={thumbnail}
                            alt={title}
                            fill
                            className="object-cover"
                            sizes="80px"
                          />
                        </div>

                        {/* Details */}
                        <div className="flex-1 flex flex-col justify-between py-0.5">
                          <div>
                            <h4 className="text-xs font-semibold tracking-wide text-charcoal hover:text-burgundy transition-colors duration-200 line-clamp-1">
                              <Link href={`/products/${product?.slug}`} onClick={() => setIsOpen(false)}>
                                {title}
                              </Link>
                            </h4>
                            {variant && (
                              <p className="text-[10px] uppercase text-neutral-400 font-medium mt-1">
                                Size: {variant.size} {variant.color && `| Color: ${variant.color}`}
                              </p>
                            )}
                            <p className="text-xs font-bold text-burgundy mt-1.5">
                              {formatPrice(item.price)}
                            </p>
                          </div>

                          {/* Quantity Picker & Delete */}
                          <div className="flex items-center justify-between mt-3">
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
                  })
                )}
              </div>

              {/* Footer Summary & CTA */}
              {items.length > 0 && (
                <div className="p-6 bg-white border-t border-gold/10 flex flex-col gap-4">
                  <div className="flex items-center justify-between">
                    <span className="text-xs uppercase tracking-wider text-charcoal/80 font-medium">
                      Subtotal
                    </span>
                    <span className="text-base font-bold text-burgundy">
                      {formatPrice(getCartTotal())}
                    </span>
                  </div>
                  <p className="text-[10px] text-neutral-400 font-light leading-relaxed">
                    Shipping & taxes calculated at checkout. Enjoy free shipping on prepaid orders!
                  </p>
                  <div className="flex flex-col gap-2.5 mt-2">
                    <Link href="/cart" onClick={() => setIsOpen(false)} className="w-full">
                      <Button variant="outline" className="w-full justify-center">
                        View Bag
                      </Button>
                    </Link>
                    <Link href="/checkout" onClick={() => setIsOpen(false)} className="w-full">
                      <Button variant="primary" className="w-full justify-center">
                        Secure Checkout
                      </Button>
                    </Link>
                  </div>
                </div>
              )}
            </motion.div>
          </div>
        </div>
      )}
    </AnimatePresence>
  );
}
