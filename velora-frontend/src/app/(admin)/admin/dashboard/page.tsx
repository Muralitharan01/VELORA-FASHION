"use client";

import React, { useState, useEffect } from "react";
import {
  TrendingUp,
  ShoppingBag,
  Users,
  CreditCard,
  CheckCircle,
  Truck,
  RotateCcw,
  Sparkles
} from "lucide-react";
import {
  ResponsiveContainer,
  AreaChart,
  Area,
  XAxis,
  YAxis,
  Tooltip,
  CartesianGrid
} from "recharts";
import { formatPrice } from "../../../../lib/utils";
import api from "../../../../lib/api";

const MOCK_STATS = {
  salesTotal: 485900,
  ordersCount: 142,
  customersCount: 88,
  averageOrderValue: 3422,
};

const MOCK_CHART_DATA = [
  { day: "Mon", sales: 45000 },
  { day: "Tue", sales: 62000 },
  { day: "Wed", sales: 58000 },
  { day: "Thu", sales: 71000 },
  { day: "Fri", sales: 85000 },
  { day: "Sat", sales: 94000 },
  { day: "Sun", sales: 110000 },
];

const MOCK_RECENT_ORDERS = [
  { id: 1, order_number: "VLR-8932", customer: "Priya Sharma", total: "4999.00", status: "delivered", date: "2026-06-20" },
  { id: 2, order_number: "VLR-8711", customer: "Anjali Gupta", total: "3499.00", status: "shipped", date: "2026-06-20" },
  { id: 3, order_number: "VLR-8422", customer: "Rohan Mehta", total: "5999.00", status: "confirmed", date: "2026-06-19" },
  { id: 4, order_number: "VLR-8199", customer: "Sneha Nair", total: "7999.00", status: "pending", date: "2026-06-19" },
];

export default function AdminDashboardPage() {
  const [stats, setStats] = useState(MOCK_STATS);
  const [chartData, setChartData] = useState(MOCK_CHART_DATA);
  const [recentOrders, setRecentOrders] = useState(MOCK_RECENT_ORDERS);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchStats = async () => {
      try {
        setLoading(true);
        const response = await api.get("/admin/dashboard");
        if (response.data) {
          setStats(response.data.stats || MOCK_STATS);
          setChartData(response.data.chartData || MOCK_CHART_DATA);
          setRecentOrders(response.data.recentOrders || MOCK_RECENT_ORDERS);
        }
      } catch (err) {
        console.log("Using local mock dashboard metrics");
      } finally {
        setLoading(false);
      }
    };
    fetchStats();
  }, []);

  const statsCards = [
    { title: "Total Revenue", value: formatPrice(stats.salesTotal), icon: CreditCard, color: "text-green-600 bg-green-50" },
    { title: "Total Orders", value: stats.ordersCount, icon: ShoppingBag, color: "text-burgundy bg-burgundy/5" },
    { title: "Active Customers", value: stats.customersCount, icon: Users, color: "text-blue-600 bg-blue-50" },
    { title: "Avg Order Value", value: formatPrice(stats.averageOrderValue), icon: TrendingUp, color: "text-gold bg-gold/5" },
  ];

  return (
    <div className="flex flex-col gap-8 w-full flex-1">
      {/* Top Header */}
      <div className="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-gold/10 pb-4">
        <div>
          <h1 className="font-display text-3xl font-light text-burgundy uppercase tracking-wide">
            Dashboard
          </h1>
          <p className="text-xs text-neutral-400 font-light mt-1">
            Real-time sales performance, revenue metrics, and recent client activity.
          </p>
        </div>
      </div>

      {/* KPI Cards Grid */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        {statsCards.map((card) => {
          const Icon = card.icon;
          return (
            <div key={card.title} className="bg-white border border-gold/10 p-6 flex items-center justify-between shadow-sm">
              <div className="flex flex-col gap-1.5">
                <span className="text-[10px] uppercase tracking-widest text-neutral-400 font-bold">
                  {card.title}
                </span>
                <span className="text-2xl font-bold text-charcoal">{card.value}</span>
              </div>
              <div className={`p-3.5 rounded-full ${card.color}`}>
                <Icon size={20} />
              </div>
            </div>
          );
        })}
      </div>

      {/* Visual Chart Section */}
      <div className="bg-white border border-gold/10 p-6 shadow-sm flex flex-col gap-4">
        <div>
          <h2 className="font-display text-lg uppercase tracking-wider font-semibold text-burgundy">
            Revenue Trend (Last 7 Days)
          </h2>
          <p className="text-[10px] text-neutral-400 font-light mt-0.5">
            Daily gross sales totals in INR.
          </p>
        </div>
        
        <div className="h-80 w-full mt-4">
          <ResponsiveContainer width="100%" height="100%">
            <AreaChart data={chartData} margin={{ top: 10, right: 10, left: -20, bottom: 0 }}>
              <defs>
                <linearGradient id="colorSales" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="5%" stopColor="#6B1A2A" stopOpacity={0.2}/>
                  <stop offset="95%" stopColor="#6B1A2A" stopOpacity={0}/>
                </linearGradient>
              </defs>
              <CartesianGrid strokeDasharray="3 3" vertical={false} stroke="#f5f5f5" />
              <XAxis dataKey="day" tick={{ fontSize: 10, fill: "#888" }} tickLine={false} axisLine={false} />
              <YAxis tick={{ fontSize: 10, fill: "#888" }} tickLine={false} axisLine={false} />
              <Tooltip
                contentStyle={{ background: "#1C1C1C", border: "none", color: "#FFF", fontFamily: "var(--font-inter)", fontSize: 11 }}
                formatter={(value) => [formatPrice(value as number), "Revenue"]}
              />
              <Area type="monotone" dataKey="sales" stroke="#6B1A2A" strokeWidth={2} fillOpacity={1} fill="url(#colorSales)" />
            </AreaChart>
          </ResponsiveContainer>
        </div>
      </div>

      {/* Lower Section: Recent Orders */}
      <div className="bg-white border border-gold/10 p-6 shadow-sm flex flex-col gap-4">
        <div>
          <h2 className="font-display text-lg uppercase tracking-wider font-semibold text-burgundy">
            Recent Orders
          </h2>
          <p className="text-[10px] text-neutral-400 font-light mt-0.5">
            Latest customer orders awaiting fulfillment or updates.
          </p>
        </div>

        {/* Table */}
        <div className="overflow-x-auto w-full mt-2">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="border-b border-gold/10 text-[10px] uppercase tracking-widest text-neutral-400 font-bold">
                <th className="pb-3.5 pl-2">Order ID</th>
                <th className="pb-3.5">Customer</th>
                <th className="pb-3.5">Date</th>
                <th className="pb-3.5 text-right">Total</th>
                <th className="pb-3.5 pr-2 text-right">Status</th>
              </tr>
            </thead>
            <tbody>
              {recentOrders.map((order) => (
                <tr key={order.id} className="border-b border-charcoal/5 last:border-b-0 hover:bg-neutral-50 transition-colors">
                  <td className="py-4 pl-2 text-xs font-semibold text-charcoal">{order.order_number}</td>
                  <td className="py-4 text-xs font-light text-neutral-600">{order.customer}</td>
                  <td className="py-4 text-xs font-light text-neutral-500">{order.date}</td>
                  <td className="py-4 text-xs font-bold text-burgundy text-right">{formatPrice(order.total)}</td>
                  <td className="py-4 pr-2 text-right">
                    <span className={`inline-flex items-center px-2 py-0.5 text-[9px] font-bold uppercase rounded-full ${
                      order.status === "delivered" ? "bg-green-100 text-green-800" :
                      order.status === "shipped" ? "bg-blue-100 text-blue-800" :
                      order.status === "confirmed" ? "bg-yellow-100 text-yellow-800" :
                      "bg-neutral-100 text-neutral-800"
                    }`}>
                      {order.status}
                    </span>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
