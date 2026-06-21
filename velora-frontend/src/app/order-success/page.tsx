"use client";

import React, { useEffect, Suspense } from "react";
import Link from "next/link";
import { useSearchParams } from "next/navigation";
import Navbar from "../../components/store/Navbar";
import Footer from "../../components/store/Footer";
import Button from "../../components/ui/Button";
import { CheckCircle2, ShoppingBag, ArrowRight, MessageSquareCode } from "lucide-react";
import { Toaster, toast } from "react-hot-toast";

function OrderSuccessContent() {
  const searchParams = useSearchParams();
  const orderNumber = searchParams ? searchParams.get("order_number") || "VLR" + Math.floor(Math.random() * 1000000) : "VLR" + Math.floor(Math.random() * 1000000);

  useEffect(() => {
    // Notify user of order confirmation via toast
    toast.success("Order confirmation sent!");
  }, []);

  return (
    <div className="max-w-xl mx-auto px-4 py-20 text-center flex flex-col items-center gap-6">
      <CheckCircle2 size={64} className="text-gold animate-bounce" />
      
      <div className="flex flex-col gap-2">
        <span className="text-[10px] uppercase tracking-[0.25em] text-gold font-bold">
          Order Confirmed
        </span>
        <h1 className="font-display text-3xl sm:text-4xl font-light text-burgundy uppercase tracking-wide">
          Thank you for your order
        </h1>
        <p className="text-xs text-neutral-400 font-light max-w-sm mt-2">
          Your order has been received and is being curated with care by our workshop.
        </p>
      </div>

      {/* Order Info Card */}
      <div className="w-full bg-white border border-gold/10 p-6 flex flex-col gap-4 shadow-sm text-xs mt-2">
        <div className="flex justify-between items-center border-b border-gold/5 pb-3">
          <span className="text-neutral-500">Order Number</span>
          <span className="font-bold text-burgundy">{orderNumber}</span>
        </div>
        <div className="flex justify-between items-center text-neutral-500 font-light text-left leading-relaxed">
          <span>Confirmation message sent to</span>
          <span className="font-semibold text-charcoal">Your phone & email</span>
        </div>
        <div className="flex justify-between items-center text-neutral-500 font-light">
          <span>Expected Delivery</span>
          <span className="font-semibold text-charcoal">Within 4-5 business days</span>
        </div>
      </div>

      {/* WhatsApp updates notice */}
      <div className="flex items-start gap-3 bg-green-50/50 border border-green-600/10 p-4 text-left text-xs leading-relaxed text-neutral-600">
        <MessageSquareCode size={18} className="text-green-600 flex-shrink-0 mt-0.5" />
        <div>
          <p className="font-bold text-neutral-700">Real-time WhatsApp Updates Enabled</p>
          <p className="text-[10px] text-neutral-500 font-light mt-0.5">
            We will send order tracking details, Shiprocket shipping alerts, and delivery timelines directly to your mobile number.
          </p>
        </div>
      </div>

      {/* CTA Redirection buttons */}
      <div className="flex flex-col sm:flex-row gap-3 w-full mt-4">
        <Link href="/products" className="flex-1">
          <Button variant="outline" className="w-full justify-center gap-1.5">
            <ShoppingBag size={14} />
            Continue Shopping
          </Button>
        </Link>
        <Link href="/account/orders" className="flex-1">
          <Button variant="primary" className="w-full justify-center gap-1.5">
            Track Order
            <ArrowRight size={14} />
          </Button>
        </Link>
      </div>
    </div>
  );
}

export default function OrderSuccessPage() {
  return (
    <>
      <Toaster position="top-right" toastOptions={{ style: { fontFamily: "var(--font-inter)" } }} />
      <Navbar />
      <Suspense fallback={
        <div className="flex-1 flex justify-center items-center py-20 text-neutral-400">
          Loading order details...
        </div>
      }>
        <OrderSuccessContent />
      </Suspense>
      <Footer />
    </>
  );
}
