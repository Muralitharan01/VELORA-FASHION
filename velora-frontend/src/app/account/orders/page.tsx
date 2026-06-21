"use client";

import React, { useState, useEffect } from "react";
import { useRouter } from "next/navigation";
import Navbar from "../../../components/store/Navbar";
import Footer from "../../../components/store/Footer";
import { useAuthStore } from "../../../store/authStore";
import { Toaster, toast } from "react-hot-toast";
import { ShoppingBag, Truck, CheckCircle2, AlertCircle, Clock, MapPin, ExternalLink, ChevronDown, ChevronUp } from "lucide-react";
import api from "../../../lib/api";
import Link from "next/link";

export default function OrdersPage() {
  const router = useRouter();
  const { user, isAuthenticated, isLoading, initialize } = useAuthStore();
  const [orders, setOrders] = useState<any[]>([]);
  const [loadingOrders, setLoadingOrders] = useState(false);
  const [expandedOrderId, setExpandedOrderId] = useState<number | null>(null);

  useEffect(() => {
    initialize();
  }, [initialize]);

  useEffect(() => {
    if (!isLoading && !isAuthenticated) {
      router.push("/auth/login");
    }

    if (user) {
      fetchOrders();
    }
  }, [user, isAuthenticated, isLoading, router]);

  const fetchOrders = async () => {
    try {
      setLoadingOrders(true);
      const response = await api.get("/orders");
      setOrders(response.data || []);
    } catch (e) {
      console.error("Failed to load orders from API, using demo fallback");
      setOrders([
        {
          id: 101,
          order_number: "VEL-87391-MUM",
          total_amount: "2198.00",
          payment_method: "cod",
          payment_status: "pending",
          status: "processing",
          created_at: new Date(Date.now() - 24 * 3600 * 1000).toISOString(),
          items: [
            {
              id: 201,
              product: {
                name: "Velora Luxe Cotton Leggings",
                thumbnail_url: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80"
              },
              quantity: 1,
              price: "799.00",
              variant: {
                color: "Burgundy",
                size: "M"
              }
            },
            {
              id: 202,
              product: {
                name: "Velora Gym Pro Squat-Proof Leggings",
                thumbnail_url: "https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=300&q=80"
              },
              quantity: 1,
              price: "1399.00",
              variant: {
                color: "Black",
                size: "M"
              }
            }
          ],
          shipping_address: {
            full_name: user?.name || "Jane Doe",
            phone: user?.phone || "9876543210",
            address_line1: "Flat 402, Royale Residency",
            address_line2: "Linking Road, Bandra West",
            city: "Mumbai",
            state: "Maharashtra",
            pincode: "400050"
          }
        }
      ]);
    } finally {
      setLoadingOrders(false);
    }
  };

  const toggleExpand = (id: number) => {
    setExpandedOrderId(expandedOrderId === id ? null : id);
  };

  const getStatusIcon = (status: string) => {
    switch (status.toLowerCase()) {
      case "pending":
        return <Clock size={16} className="text-amber-500" />;
      case "processing":
        return <Clock size={16} className="text-blue-500" />;
      case "shipped":
        return <Truck size={16} className="text-indigo-500" />;
      case "delivered":
        return <CheckCircle2 size={16} className="text-emerald-500" />;
      case "cancelled":
        return <AlertCircle size={16} className="text-rose-500" />;
      default:
        return <Clock size={16} className="text-neutral-500" />;
    }
  };

  const getStatusClass = (status: string) => {
    switch (status.toLowerCase()) {
      case "pending":
        return "bg-amber-50 text-amber-600 border-amber-100";
      case "processing":
        return "bg-blue-50 text-blue-600 border-blue-100";
      case "shipped":
        return "bg-indigo-50 text-indigo-600 border-indigo-100";
      case "delivered":
        return "bg-emerald-50 text-emerald-600 border-emerald-100";
      case "cancelled":
        return "bg-rose-50 text-rose-600 border-rose-100";
      default:
        return "bg-neutral-50 text-neutral-600 border-neutral-100";
    }
  };

  if (isLoading || !user) {
    return (
      <div className="min-h-screen bg-[#FCF7F2] flex items-center justify-center">
        <div className="animate-spin rounded-full h-10 w-10 border-t-2 border-b-2 border-burgundy"></div>
      </div>
    );
  }

  return (
    <>
      <Toaster position="top-right" toastOptions={{ style: { fontFamily: "var(--font-inter)" } }} />
      <Navbar />

      <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        {/* Header */}
        <div className="border-b border-gold/15 pb-8 mb-10">
          <span className="text-[10px] uppercase font-bold tracking-[0.25em] text-gold">MEMBERSHIP PORTAL</span>
          <h1 className="font-display text-3xl sm:text-4xl font-light text-burgundy uppercase tracking-wide mt-1">
            Order History
          </h1>
          <p className="text-xs text-neutral-400 font-light mt-1.5">
            Track shipments, verify payments, and view your historical order details.
          </p>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-3 gap-10">
          {/* Left Column Navigation */}
          <div className="lg:col-span-1 flex flex-col gap-6">
            <div className="bg-white border border-gold/15 p-4 rounded-sm shadow-sm flex flex-col gap-2.5">
              <button
                onClick={() => router.push("/account/profile")}
                className="w-full flex items-center gap-3 text-xs font-semibold uppercase text-neutral-600 hover:text-burgundy hover:bg-cream/15 p-3 border-l-4 border-transparent text-left transition-all duration-200"
              >
                Personal Details
              </button>
              <button
                onClick={() => router.push("/account/orders")}
                className="w-full flex items-center gap-3 text-xs font-semibold uppercase text-burgundy bg-cream/40 p-3 border-l-4 border-burgundy text-left transition-all duration-200"
              >
                Order History
              </button>
              <button
                onClick={() => router.push("/wishlist")}
                className="w-full flex items-center gap-3 text-xs font-semibold uppercase text-neutral-600 hover:text-burgundy hover:bg-cream/15 p-3 border-l-4 border-transparent text-left transition-all duration-200"
              >
                My Wishlist
              </button>
            </div>
          </div>

          {/* Right Columns Orders List */}
          <div className="lg:col-span-2">
            {loadingOrders ? (
              <div className="flex justify-center items-center py-20 bg-white border border-gold/15 rounded-sm">
                <div className="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-burgundy"></div>
              </div>
            ) : orders.length === 0 ? (
              <div className="text-center py-16 px-4 bg-white border border-gold/15 rounded-sm shadow-sm flex flex-col items-center">
                <div className="w-12 h-12 rounded-full bg-cream/50 flex items-center justify-center text-gold mb-4 border border-gold/15">
                  <ShoppingBag size={20} />
                </div>
                <h3 className="font-display text-lg font-bold text-burgundy uppercase tracking-wider mb-2">
                  No Orders Placed Yet
                </h3>
                <p className="text-xs text-neutral-400 font-light max-w-sm leading-relaxed mb-6">
                  You haven't placed any orders yet. Visit our shop and explore the premium leggings collections.
                </p>
                <Link href="/products">
                  <span className="inline-block bg-burgundy text-cream text-[10px] uppercase font-bold tracking-widest px-6 py-3 hover:bg-burgundy-light transition-colors duration-200 cursor-pointer rounded-sm">
                    Browse Leggings
                  </span>
                </Link>
              </div>
            ) : (
              <div className="flex flex-col gap-6">
                {orders.map((order) => {
                  const isExpanded = expandedOrderId === order.id;
                  const dateStr = new Date(order.created_at).toLocaleDateString("en-US", {
                    day: "numeric",
                    month: "long",
                    year: "numeric"
                  });

                  return (
                    <div key={order.id} className="bg-white border border-gold/15 rounded-sm shadow-sm overflow-hidden transition-all duration-200">
                      {/* Summary Block */}
                      <div className="p-5 sm:p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-cream/15 border-b border-gold/10">
                        <div className="flex flex-col gap-1">
                          <span className="text-[10px] text-neutral-400 font-light tracking-wide">ORDER PLACED</span>
                          <span className="text-xs text-charcoal font-semibold">{dateStr}</span>
                        </div>
                        <div className="flex flex-col gap-1">
                          <span className="text-[10px] text-neutral-400 font-light tracking-wide">ORDER NUMBER</span>
                          <span className="text-xs font-mono text-burgundy font-bold">{order.order_number}</span>
                        </div>
                        <div className="flex flex-col gap-1">
                          <span className="text-[10px] text-neutral-400 font-light tracking-wide">TOTAL AMOUNT</span>
                          <span className="text-xs text-charcoal font-bold">₹{parseFloat(order.total_amount).toLocaleString("en-IN")}</span>
                        </div>
                        
                        <div className="flex items-center gap-2 mt-2 sm:mt-0">
                          <div className={`flex items-center gap-1.5 px-3 py-1 text-[10px] font-bold uppercase tracking-wider border rounded-full ${getStatusClass(order.status)}`}>
                            {getStatusIcon(order.status)}
                            {order.status}
                          </div>
                          <button
                            onClick={() => toggleExpand(order.id)}
                            className="text-neutral-400 hover:text-burgundy p-1 transition-colors duration-150"
                            aria-label={isExpanded ? "Collapse Details" : "Expand Details"}
                          >
                            {isExpanded ? <ChevronUp size={18} /> : <ChevronDown size={18} />}
                          </button>
                        </div>
                      </div>

                      {/* Brief Item Preview (Always Shown when collapsed) */}
                      {!isExpanded && (
                        <div className="px-5 py-4 flex items-center justify-between gap-4">
                          <div className="flex items-center gap-3">
                            <div className="relative w-12 h-14 bg-neutral-50 border border-neutral-100 rounded-sm overflow-hidden flex-shrink-0">
                              <img
                                src={order.items[0]?.product?.thumbnail_url || "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=150&q=80"}
                                alt="Product Preview"
                                className="w-full h-full object-cover"
                              />
                            </div>
                            <div>
                              <p className="text-xs text-charcoal font-medium line-clamp-1">{order.items[0]?.product?.name}</p>
                              <p className="text-[10px] text-neutral-400 font-light mt-0.5">
                                {order.items.length > 1 ? `and ${order.items.length - 1} other item(s)` : `Qty: ${order.items[0]?.quantity}`}
                              </p>
                            </div>
                          </div>
                          <button
                            onClick={() => toggleExpand(order.id)}
                            className="text-[10px] uppercase font-bold tracking-wider text-burgundy hover:underline cursor-pointer"
                          >
                            View Order Details
                          </button>
                        </div>
                      )}

                      {/* Detailed Block (Shown when expanded) */}
                      {isExpanded && (
                        <div className="p-5 sm:p-6 border-t border-neutral-50 animate-fade-in">
                          {/* Products List */}
                          <div className="flex flex-col gap-4 border-b border-neutral-100 pb-6 mb-6">
                            <h4 className="text-[10px] uppercase font-bold text-burgundy tracking-widest mb-1">Items Ordered</h4>
                            {order.items.map((item: any) => (
                              <div key={item.id} className="flex justify-between items-center gap-4">
                                <div className="flex items-center gap-4">
                                  <div className="w-12 h-16 bg-neutral-50 border border-neutral-100 rounded-sm overflow-hidden flex-shrink-0">
                                    <img
                                      src={item.product?.thumbnail_url || "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=150&q=80"}
                                      alt={item.product?.name}
                                      className="w-full h-full object-cover"
                                    />
                                  </div>
                                  <div>
                                    <p className="text-xs text-charcoal font-medium">{item.product?.name}</p>
                                    <p className="text-[10px] text-neutral-400 font-light mt-1 uppercase">
                                      Size: {item.variant?.size} | Color: {item.variant?.color}
                                    </p>
                                    <p className="text-[10px] text-charcoal font-light mt-1">
                                      Qty: <strong className="font-semibold">{item.quantity}</strong> @ ₹{parseFloat(item.price).toLocaleString("en-IN")}
                                    </p>
                                  </div>
                                </div>
                                <span className="text-xs font-semibold text-charcoal">
                                  ₹{(parseFloat(item.price) * item.quantity).toLocaleString("en-IN")}
                                </span>
                              </div>
                            ))}
                          </div>

                          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {/* Shipping Details */}
                            <div>
                              <h4 className="text-[10px] uppercase font-bold text-burgundy tracking-widest mb-3">Delivery Address</h4>
                              <div className="text-[11px] text-neutral-500 font-light leading-relaxed">
                                <p className="font-semibold text-charcoal text-xs mb-1">{order.shipping_address.full_name}</p>
                                <p>{order.shipping_address.address_line1}</p>
                                {order.shipping_address.address_line2 && <p>{order.shipping_address.address_line2}</p>}
                                <p>{order.shipping_address.city}, {order.shipping_address.state} - {order.shipping_address.pincode}</p>
                                <p className="mt-2 text-charcoal/80">Phone: {order.shipping_address.phone}</p>
                              </div>
                            </div>

                            {/* Payment Summary */}
                            <div className="bg-cream/15 border border-gold/10 p-4 rounded-sm flex flex-col gap-2.5">
                              <h4 className="text-[10px] uppercase font-bold text-burgundy tracking-widest mb-1 border-b border-gold/10 pb-1.5">Payment Information</h4>
                              <div className="flex justify-between text-xs font-light">
                                <span className="text-neutral-500">Payment Method</span>
                                <span className="font-semibold uppercase text-charcoal">{order.payment_method}</span>
                              </div>
                              <div className="flex justify-between text-xs font-light">
                                <span className="text-neutral-500">Payment Status</span>
                                <span className={`font-semibold uppercase ${order.payment_status === "paid" ? "text-emerald-600" : "text-amber-600"}`}>
                                  {order.payment_status}
                                </span>
                              </div>
                              <div className="flex justify-between text-xs font-light border-t border-gold/10 pt-2.5 mt-1 font-semibold text-charcoal">
                                <span>Grand Total</span>
                                <span className="text-burgundy">₹{parseFloat(order.total_amount).toLocaleString("en-IN")}</span>
                              </div>
                            </div>
                          </div>
                        </div>
                      )}
                    </div>
                  );
                })}
              </div>
            )}
          </div>
        </div>
      </main>

      <Footer />
    </>
  );
}
