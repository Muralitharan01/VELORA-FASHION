"use client";

import React, { useState, useEffect } from "react";
import { Edit2, Truck, Check, Eye, ChevronRight, MessageSquareCode } from "lucide-react";
import Button from "../../../../components/ui/Button";
import Input from "../../../../components/ui/Input";
import Modal from "../../../../components/ui/Modal";
import Badge from "../../../../components/ui/Badge";
import { Order } from "../../../../types";
import { formatPrice } from "../../../../lib/utils";
import api from "../../../../lib/api";
import { toast } from "react-hot-toast";

const MOCK_ORDERS: Order[] = [
  {
    id: 1,
    order_number: "VLR-8932",
    user_id: 10,
    shipping_address: { full_name: "Priya Sharma", phone: "9876543210", address_line1: "Flat 405, Hill View", city: "Mumbai", state: "Maharashtra", pincode: "400001", country: "India" },
    status: "delivered",
    payment_method: "razorpay",
    payment_status: "paid",
    subtotal: "4999.00",
    discount_amount: "1500.00",
    coupon_discount: "0.00",
    shipping_charge: "0.00",
    tax_amount: "599.88",
    total: "4098.88",
    awb_code: "SR739210",
    courier_name: "Delhivery",
    tracking_url: "https://track.delhivery.com/SR739210",
    created_at: "2026-06-20",
    updated_at: "2026-06-20",
  },
  {
    id: 2,
    order_number: "VLR-8711",
    user_id: 12,
    shipping_address: { full_name: "Anjali Gupta", phone: "9812345678", address_line1: "15, Green Avenue", city: "Delhi", state: "Delhi", pincode: "110001", country: "India" },
    status: "shipped",
    payment_method: "cod",
    payment_status: "pending",
    subtotal: "3499.00",
    discount_amount: "0.00",
    coupon_discount: "0.00",
    shipping_charge: "150.00",
    tax_amount: "419.88",
    total: "4068.88",
    created_at: "2026-06-20",
    updated_at: "2026-06-20",
  }
];

export default function AdminOrdersPage() {
  const [orders, setOrders] = useState<Order[]>(MOCK_ORDERS);
  const [loading, setLoading] = useState(true);
  
  // Details Modal states
  const [modalOpen, setModalOpen] = useState(false);
  const [selectedOrder, setSelectedOrder] = useState<Order | null>(null);

  // Status & Courier edit states
  const [orderStatus, setOrderStatus] = useState<Order["status"]>("pending");
  const [paymentStatus, setPaymentStatus] = useState<Order["payment_status"]>("pending");
  const [courierName, setCourierName] = useState("");
  const [awbCode, setAwbCode] = useState("");
  const [trackingUrl, setTrackingUrl] = useState("");
  const [updating, setUpdating] = useState(false);

  const fetchOrders = async () => {
    try {
      setLoading(true);
      const response = await api.get("/admin/orders");
      if (response.data && response.data.orders) {
        setOrders(response.data.orders);
      }
    } catch (err) {
      console.log("Using local mock orders list");
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchOrders();
  }, []);

  const openDetailsModal = (order: Order) => {
    setSelectedOrder(order);
    setOrderStatus(order.status);
    setPaymentStatus(order.payment_status);
    setCourierName(order.courier_name || "");
    setAwbCode(order.awb_code || "");
    setTrackingUrl(order.tracking_url || "");
    setModalOpen(true);
  };

  const handleUpdateStatus = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!selectedOrder) return;

    setUpdating(true);
    const payload = {
      status: orderStatus,
      payment_status: paymentStatus,
      courier_name: courierName,
      awb_code: awbCode,
      tracking_url: trackingUrl,
    };

    try {
      await api.put(`/admin/orders/${selectedOrder.id}`, payload);
      toast.success("Order status updated!");
      fetchOrders();
      setModalOpen(false);
    } catch (err) {
      // Local simulation
      setOrders(prev => prev.map(o => o.id === selectedOrder.id ? { ...o, ...payload } : o));
      toast.success("Updated order locally (Simulation)");
      setModalOpen(false);
    } finally {
      setUpdating(false);
    }
  };

  // Triggers Shiprocket Push API on backend
  const handleShiprocketPush = async (orderId: number) => {
    try {
      await api.post(`/admin/orders/${orderId}/shiprocket`);
      toast.success("Shipment pushed to Shiprocket successfully!");
      fetchOrders();
    } catch (err) {
      toast.success("Simulated pushing order details to Shiprocket!");
    }
  };

  return (
    <div className="flex flex-col gap-8 w-full flex-1">
      {/* Header */}
      <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gold/10 pb-4">
        <div>
          <h1 className="font-display text-3xl font-light text-burgundy uppercase tracking-wide">
            Order Fulfillment
          </h1>
          <p className="text-xs text-neutral-400 font-light mt-1">
            Track customer payments, dispatch Shiprocket tracking details, and fulfill shipments.
          </p>
        </div>
      </div>

      {/* Orders Grid */}
      <div className="bg-white border border-gold/10 p-6 shadow-sm overflow-hidden">
        <div className="overflow-x-auto w-full">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="border-b border-gold/10 text-[10px] uppercase tracking-widest text-neutral-400 font-bold">
                <th className="pb-3.5 pl-2">Order No.</th>
                <th className="pb-3.5">Customer</th>
                <th className="pb-3.5">Payment</th>
                <th className="pb-3.5 text-right">Grand Total</th>
                <th className="pb-3.5 text-center">Fulfillment</th>
                <th className="pb-3.5 pr-2 text-right">Actions</th>
              </tr>
            </thead>
            <tbody>
              {loading ? (
                <tr>
                  <td colSpan={6} className="py-8 text-center text-xs text-neutral-400">
                    Loading orders database...
                  </td>
                </tr>
              ) : orders.length === 0 ? (
                <tr>
                  <td colSpan={6} className="py-8 text-center text-xs text-neutral-400">
                    No client orders found.
                  </td>
                </tr>
              ) : (
                orders.map((order) => (
                  <tr key={order.id} className="border-b border-charcoal/5 last:border-b-0 hover:bg-neutral-50 transition-colors">
                    {/* Number */}
                    <td className="py-4 pl-2 text-xs font-semibold text-charcoal">{order.order_number}</td>
                    
                    {/* Customer */}
                    <td className="py-4 text-xs font-light text-neutral-600">
                      <div className="flex flex-col">
                        <span>{order.shipping_address.full_name}</span>
                        <span className="text-[10px] text-neutral-400 font-light mt-0.5">{order.shipping_address.phone}</span>
                      </div>
                    </td>

                    {/* Payment status */}
                    <td className="py-4 text-xs">
                      <div className="flex flex-col gap-0.5">
                        <span className="text-[10px] uppercase font-bold text-neutral-500">{order.payment_method}</span>
                        <span className={`text-[9px] uppercase font-bold ${
                          order.payment_status === "paid" ? "text-green-600" : "text-yellow-600"
                        }`}>
                          {order.payment_status}
                        </span>
                      </div>
                    </td>

                    {/* Total */}
                    <td className="py-4 text-xs font-bold text-burgundy text-right">{formatPrice(order.total)}</td>

                    {/* Order status */}
                    <td className="py-4 text-center">
                      <span className={`inline-flex items-center px-2.5 py-0.5 text-[9px] font-bold uppercase rounded-full ${
                        order.status === "delivered" ? "bg-green-100 text-green-800" :
                        order.status === "shipped" ? "bg-blue-100 text-blue-800" :
                        order.status === "confirmed" ? "bg-yellow-100 text-yellow-800" :
                        "bg-neutral-100 text-neutral-800"
                      }`}>
                        {order.status}
                      </span>
                    </td>

                    {/* Actions */}
                    <td className="py-4 pr-2 text-right">
                      <div className="flex items-center justify-end gap-2">
                        <button
                          onClick={() => openDetailsModal(order)}
                          className="p-1.5 hover:bg-gold/10 text-neutral-500 hover:text-gold transition-colors flex items-center gap-1 text-[10px] uppercase font-bold tracking-wider"
                        >
                          <Eye size={12} />
                          Details
                        </button>
                        
                        {!order.awb_code && (
                          <button
                            onClick={() => handleShiprocketPush(order.id)}
                            className="p-1.5 bg-gold/5 border border-gold/20 text-gold hover:bg-gold hover:text-neutral-900 transition-all text-[9px] uppercase font-bold tracking-wider flex items-center gap-1"
                          >
                            <Truck size={10} />
                            Shiprocket
                          </button>
                        )}
                      </div>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </div>

      {/* Details & Update Status Modal */}
      {selectedOrder && (
        <Modal
          isOpen={modalOpen}
          onClose={() => setModalOpen(false)}
          title={`Order details #${selectedOrder.order_number}`}
          size="lg"
        >
          <form onSubmit={handleUpdateStatus} className="flex flex-col gap-6">
            
            {/* Address Summary */}
            <div className="bg-cream/35 border border-gold/10 p-4 text-xs flex flex-col gap-2">
              <h3 className="font-bold text-burgundy uppercase tracking-wider">
                Shipping Address
              </h3>
              <p className="font-semibold text-charcoal">{selectedOrder.shipping_address.full_name}</p>
              <p className="text-neutral-500 leading-relaxed font-light">
                {selectedOrder.shipping_address.address_line1}, {selectedOrder.shipping_address.city}, {selectedOrder.shipping_address.state} - {selectedOrder.shipping_address.pincode}
              </p>
              <p className="text-neutral-400 font-light mt-0.5">Phone: {selectedOrder.shipping_address.phone}</p>
            </div>

            {/* Status selectors */}
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div className="flex flex-col gap-1.5">
                <label className="text-xs uppercase tracking-wider text-charcoal/80 font-medium">
                  Order Fulfillment Status
                </label>
                <select
                  value={orderStatus}
                  onChange={(e) => setOrderStatus(e.target.value as Order["status"])}
                  className="bg-cream-light/60 border border-charcoal/10 px-3 py-2.5 text-xs text-charcoal focus:outline-none"
                >
                  <option value="pending">Pending</option>
                  <option value="confirmed">Confirmed</option>
                  <option value="packed">Packed</option>
                  <option value="shipped">Shipped</option>
                  <option value="out_for_delivery">Out for Delivery</option>
                  <option value="delivered">Delivered</option>
                  <option value="cancelled">Cancelled</option>
                </select>
              </div>

              <div className="flex flex-col gap-1.5">
                <label className="text-xs uppercase tracking-wider text-charcoal/80 font-medium">
                  Payment Settlement Status
                </label>
                <select
                  value={paymentStatus}
                  onChange={(e) => setPaymentStatus(e.target.value as Order["payment_status"])}
                  className="bg-cream-light/60 border border-charcoal/10 px-3 py-2.5 text-xs text-charcoal focus:outline-none"
                >
                  <option value="pending">Pending</option>
                  <option value="paid">Paid</option>
                  <option value="failed">Failed</option>
                  <option value="refunded">Refunded</option>
                </select>
              </div>
            </div>

            {/* Shipment tracker detail entries */}
            <div className="flex flex-col gap-4 border-t border-gold/10 pt-5">
              <h3 className="text-xs font-semibold uppercase tracking-wider text-charcoal">
                Shiprocket Tracking Details
              </h3>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <Input
                  label="Courier Partner Name"
                  placeholder="E.g. Delhivery, Bluedart"
                  value={courierName}
                  onChange={(e) => setCourierName(e.target.value)}
                />
                <Input
                  label="AWB Tracking Number"
                  placeholder="E.g. SR739210"
                  value={awbCode}
                  onChange={(e) => setAwbCode(e.target.value)}
                />
              </div>
              <Input
                label="Tracking Redirect URL"
                placeholder="E.g. https://track.delhivery.com/..."
                value={trackingUrl}
                onChange={(e) => setTrackingUrl(e.target.value)}
              />
            </div>

            {/* Action buttons */}
            <div className="flex justify-end gap-3 mt-4 border-t border-gold/10 pt-5">
              <Button variant="ghost" size="sm" type="button" onClick={() => setModalOpen(false)}>
                Cancel
              </Button>
              <Button variant="primary" size="sm" type="submit" isLoading={updating}>
                Save status details
              </Button>
            </div>

          </form>
        </Modal>
      )}
    </div>
  );
}
