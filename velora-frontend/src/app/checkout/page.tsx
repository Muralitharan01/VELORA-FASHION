"use client";

import React, { useState, useEffect } from "react";
import Image from "next/image";
import Link from "next/link";
import { useRouter } from "next/navigation";
import Navbar from "../../components/store/Navbar";
import Footer from "../../components/store/Footer";
import Button from "../../components/ui/Button";
import Input from "../../components/ui/Input";
import { useCartStore } from "../../store/cartStore";
import { useAuthStore } from "../../store/authStore";
import { formatPrice } from "../../lib/utils";
import api from "../../lib/api";
import { Toaster, toast } from "react-hot-toast";
import { ShieldCheck, Truck, CreditCard, Landmark } from "lucide-react";

export default function CheckoutPage() {
  const router = useRouter();
  const { items, getCartTotal, clearCart } = useCartStore();
  const { user, isAuthenticated } = useAuthStore();

  // Address State
  const [fullName, setFullName] = useState(user?.name || "");
  const [phone, setPhone] = useState(user?.phone || "");
  const [addressLine1, setAddressLine1] = useState("");
  const [addressLine2, setAddressLine2] = useState("");
  const [city, setCity] = useState("");
  const [state, setState] = useState("");
  const [pincode, setPincode] = useState("");
  const [country, setCountry] = useState("India");

  // Payment Method
  const [paymentMethod, setPaymentMethod] = useState<"razorpay" | "cod">("cod");
  const [submitting, setSubmitting] = useState(false);

  useEffect(() => {
    if (items.length === 0) {
      router.push("/cart");
    }
  }, [items, router]);

  const handleSubmitOrder = async (e: React.FormEvent) => {
    e.preventDefault();

    if (!fullName || !phone || !addressLine1 || !city || !state || !pincode) {
      toast.error("Please fill in all required shipping address fields.");
      return;
    }

    setSubmitting(true);
    const orderData = {
      shipping_address: {
        full_name: fullName,
        phone,
        address_line1: addressLine1,
        address_line2: addressLine2,
        city,
        state,
        pincode,
        country,
      },
      payment_method: paymentMethod,
    };

    try {
      // 1. Create order on backend
      const response = await api.post("/orders", orderData);
      const { order, razorpay_order } = response.data;

      if (paymentMethod === "cod") {
        toast.success("Order placed successfully!");
        await clearCart();
        router.push(`/order-success?order_number=${order.order_number}`);
      } else {
        // Handle Razorpay checkout flow
        const options = {
          key: process.env.NEXT_PUBLIC_RAZORPAY_KEY_ID || "rzp_test_mockkey",
          amount: razorpay_order.amount,
          currency: "INR",
          name: "Velora Fashion",
          description: `Order Payment for #${order.order_number}`,
          order_id: razorpay_order.id,
          handler: async function (paymentResponse: any) {
            try {
              // Verify payment on backend
              const verification = await api.post("/payments/verify", {
                order_id: order.id,
                razorpay_order_id: paymentResponse.razorpay_order_id,
                razorpay_payment_id: paymentResponse.razorpay_payment_id,
                razorpay_signature: paymentResponse.razorpay_signature,
              });

              if (verification.data.success) {
                toast.success("Payment successful!");
                await clearCart();
                router.push(`/order-success?order_number=${order.order_number}`);
              } else {
                toast.error("Payment verification failed.");
              }
            } catch (err) {
              toast.error("Failed to verify payment with server.");
            }
          },
          prefill: {
            name: fullName,
            contact: phone,
            email: user?.email || "",
          },
          theme: {
            color: "#6B1A2A",
          },
        };

        // If Razorpay SDK is not loaded (like in local tests), simulate success
        if (typeof window !== "undefined" && !(window as any).Razorpay) {
          toast.success("Simulating successful Razorpay Checkout (Mock mode)...");
          setTimeout(async () => {
            await clearCart();
            router.push(`/order-success?order_number=${order.order_number}`);
          }, 1500);
        } else {
          const rzp = new (window as any).Razorpay(options);
          rzp.open();
        }
      }
    } catch (err: any) {
      toast.error(err.response?.data?.message || "Failed to place order. Try again.");
    } finally {
      setSubmitting(false);
    }
  };

  const subtotal = getCartTotal();
  const shippingCharge = subtotal >= 3000 ? 0 : 150;
  const finalTotal = subtotal + shippingCharge;

  return (
    <>
      <Toaster position="top-right" toastOptions={{ style: { fontFamily: "var(--font-inter)" } }} />
      <Navbar />

      <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full flex-1">
        <h1 className="font-display text-3xl font-light text-burgundy uppercase tracking-wide mb-10 border-b border-gold/10 pb-4">
          Checkout
        </h1>

        <form onSubmit={handleSubmitOrder} className="grid grid-cols-1 lg:grid-cols-12 gap-10">
          
          {/* Left Column: Details forms */}
          <div className="lg:col-span-7 flex flex-col gap-8">
            
            {/* Shipping Address */}
            <div className="flex flex-col gap-5">
              <h2 className="font-display text-xl uppercase tracking-wider font-semibold text-burgundy border-b border-gold/5 pb-2">
                Shipping Address
              </h2>
              
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <Input
                  label="Full Name *"
                  placeholder="E.g. Jane Doe"
                  value={fullName}
                  onChange={(e) => setFullName(e.target.value)}
                  required
                />
                <Input
                  label="Phone Number *"
                  placeholder="10-digit mobile number"
                  value={phone}
                  onChange={(e) => setPhone(e.target.value)}
                  required
                />
              </div>

              <Input
                label="Address Line 1 *"
                placeholder="Flat / House No. / Building, Street"
                value={addressLine1}
                onChange={(e) => setAddressLine1(e.target.value)}
                required
              />
              <Input
                label="Address Line 2 (Optional)"
                placeholder="Area, Colony, Landmark"
                value={addressLine2}
                onChange={(e) => setAddressLine2(e.target.value)}
              />

              <div className="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <Input
                  label="City *"
                  placeholder="City name"
                  value={city}
                  onChange={(e) => setCity(e.target.value)}
                  required
                />
                <Input
                  label="State *"
                  placeholder="State name"
                  value={state}
                  onChange={(e) => setState(e.target.value)}
                  required
                />
                <div className="col-span-2 sm:col-span-1">
                  <Input
                    label="Pincode *"
                    placeholder="6-digit PIN"
                    value={pincode}
                    onChange={(e) => setPincode(e.target.value)}
                    required
                  />
                </div>
              </div>
            </div>

            {/* Payment Method Selector */}
            <div className="flex flex-col gap-4 mt-4">
              <h2 className="font-display text-xl uppercase tracking-wider font-semibold text-burgundy border-b border-gold/5 pb-2">
                Payment Method
              </h2>
              
              <div className="flex flex-col gap-3">
                {/* Razorpay Option */}
                <label
                  className={`flex items-center justify-between border p-4 cursor-pointer transition-all duration-300 ${
                    paymentMethod === "razorpay"
                      ? "border-burgundy bg-burgundy/5"
                      : "border-gold/15 bg-white hover:border-burgundy/50"
                  }`}
                >
                  <div className="flex items-center gap-3">
                    <input
                      type="radio"
                      name="payment_method"
                      value="razorpay"
                      checked={paymentMethod === "razorpay"}
                      onChange={() => setPaymentMethod("razorpay")}
                      className="accent-burgundy"
                    />
                    <div className="flex flex-col">
                      <span className="text-xs font-semibold text-charcoal flex items-center gap-1.5">
                        <CreditCard size={14} />
                        Prepaid (Online Card / UPI / NetBanking)
                      </span>
                      <span className="text-[10px] text-neutral-400 font-light mt-0.5">
                        Enjoy free express delivery & faster processing!
                      </span>
                    </div>
                  </div>
                </label>

                {/* COD Option */}
                <label
                  className={`flex items-center justify-between border p-4 cursor-pointer transition-all duration-300 ${
                    paymentMethod === "cod"
                      ? "border-burgundy bg-burgundy/5"
                      : "border-gold/15 bg-white hover:border-burgundy/50"
                  }`}
                >
                  <div className="flex items-center gap-3">
                    <input
                      type="radio"
                      name="payment_method"
                      value="cod"
                      checked={paymentMethod === "cod"}
                      onChange={() => setPaymentMethod("cod")}
                      className="accent-burgundy"
                    />
                    <div className="flex flex-col">
                      <span className="text-xs font-semibold text-charcoal flex items-center gap-1.5">
                        <Landmark size={14} />
                        Cash on Delivery (COD)
                      </span>
                      <span className="text-[10px] text-neutral-400 font-light mt-0.5">
                        COD order processing has an additional courier fee of INR 150.
                      </span>
                    </div>
                  </div>
                </label>
              </div>
            </div>

            {/* Terms and Submit */}
            <div className="flex flex-col gap-4 mt-2">
              <p className="text-[10px] text-neutral-400 font-light leading-relaxed">
                By placing your order, you agree to VELORA's Terms of Use, Privacy Policy, and Return policies.
              </p>
              <Button
                variant="primary"
                size="lg"
                type="submit"
                isLoading={submitting}
                className="justify-center w-full sm:w-60"
              >
                Place Order
              </Button>
            </div>

          </div>

          {/* Right Column: Checkout Summary Sidebar */}
          <div className="lg:col-span-5 flex flex-col gap-6">
            <div className="bg-white border border-gold/10 p-6 flex flex-col gap-6">
              <h2 className="font-display text-lg uppercase tracking-wider font-semibold text-burgundy border-b border-gold/5 pb-3">
                Items in Order
              </h2>

              {/* Items List */}
              <div className="flex flex-col gap-4 max-h-[300px] overflow-y-auto pr-1">
                {items.map((item) => {
                  const product = item.product;
                  const variant = item.variant;
                  const thumbnail = product?.thumbnail_url || product?.thumbnail || "/logo.jpg";
                  const title = product?.name || "Premium Style";
                  const itemTotal = parseFloat(item.price) * item.quantity;

                  return (
                    <div key={item.id} className="flex gap-3.5 pb-4 border-b border-charcoal/5 last:border-b-0 last:pb-0">
                      <div className="relative w-12 aspect-[3/4] bg-cream-light overflow-hidden border border-gold/5 flex-shrink-0">
                        <Image
                          src={thumbnail}
                          alt={title}
                          fill
                          className="object-cover"
                          sizes="48px"
                        />
                        <span className="absolute -top-1.5 -right-1.5 bg-burgundy text-white text-[9px] font-bold w-4.5 h-4.5 rounded-full flex items-center justify-center">
                          {item.quantity}
                        </span>
                      </div>
                      <div className="flex-1 flex flex-col justify-center text-xs">
                        <span className="font-semibold text-charcoal line-clamp-1">{title}</span>
                        {variant && (
                          <span className="text-[9px] uppercase text-neutral-400 mt-0.5">
                            Size: {variant.size}
                          </span>
                        )}
                        <span className="text-burgundy font-bold mt-1">{formatPrice(itemTotal)}</span>
                      </div>
                    </div>
                  );
                })}
              </div>

              {/* Pricing Totals */}
              <div className="flex flex-col gap-3.5 border-t border-gold/5 pt-5 text-xs text-neutral-500 font-light">
                <div className="flex justify-between">
                  <span>Bag Subtotal</span>
                  <span className="font-semibold text-charcoal">{formatPrice(subtotal)}</span>
                </div>
                <div className="flex justify-between">
                  <span>Shipping & Handling</span>
                  <span className="font-semibold text-charcoal">
                    {shippingCharge === 0 ? "FREE" : formatPrice(shippingCharge)}
                  </span>
                </div>
                <div className="flex justify-between items-baseline border-t border-gold/5 pt-4 mt-1">
                  <span className="text-xs uppercase tracking-wider text-charcoal font-semibold">
                    Grand Total
                  </span>
                  <span className="text-lg font-bold text-burgundy">{formatPrice(finalTotal)}</span>
                </div>
              </div>
            </div>

            {/* Guarantees */}
            <div className="bg-cream/30 border border-gold/5 p-4 flex flex-col gap-3 text-xs text-neutral-600 font-light">
              <div className="flex items-center gap-2.5">
                <ShieldCheck size={14} className="text-gold" />
                <span>Secure SSL encrypted connection</span>
              </div>
              <div className="flex items-center gap-2.5">
                <Truck size={14} className="text-gold" />
                <span>Tracking code provided upon shipment dispatch</span>
              </div>
            </div>
          </div>

        </form>
      </main>

      <Footer />
    </>
  );
}
