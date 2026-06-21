"use client";

import React, { useState, useEffect } from "react";
import Image from "next/image";
import Link from "next/link";
import Navbar from "../components/store/Navbar";
import Footer from "../components/store/Footer";
import HeroBanner from "../components/store/HeroBanner";
import ProductCard from "../components/store/ProductCard";
import CartDrawer from "../components/store/CartDrawer";
import Button from "../components/ui/Button";
import { Product } from "../types";
import api from "../lib/api";
import { Toaster } from "react-hot-toast";
import { ArrowRight, Sparkles, ShieldCheck, Heart, Truck } from "lucide-react";

// Robust mock data matching the database seeders for instant preview
const MOCK_PRODUCTS: Product[] = [
  {
    id: 1,
    category_id: 1,
    name: "Velora Luxe Cotton Leggings",
    slug: "velora-luxe-cotton-leggings",
    sku: "VLR-CL-001",
    brand: "Velora",
    short_description: "Ultra-soft combed organic cotton leggings with 4-way stretch comfort.",
    mrp: "1299.00",
    selling_price: "799.00",
    discount_percentage: "38.00",
    discount_amount: "500.00",
    stock: 120,
    thumbnail: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80",
    thumbnail_url: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80",
    is_active: true,
    is_featured: true,
    is_new_arrival: true,
    is_trending: true,
    is_best_seller: true,
    offer_badge: "BESTSELLER",
    rating_average: "4.85",
    rating_count: 148,
    view_count: 1540,
    created_at: new Date().toISOString(),
    updated_at: new Date().toISOString(),
    images: [
      { id: 1, product_id: 1, path: "", url: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80", sort_order: 0, is_thumbnail: true }
    ],
    category: { id: 1, name: "Cotton Leggings", slug: "cotton-leggings", sort_order: 0, is_active: true, created_at: "", updated_at: "" }
  },
  {
    id: 2,
    category_id: 2,
    name: "Velora Elite High Waist Leggings",
    slug: "velora-elite-high-waist-leggings",
    sku: "VLR-HW-002",
    brand: "Velora",
    short_description: "Premium high-waist leggings with tummy control and dual side pockets.",
    mrp: "1999.00",
    selling_price: "1299.00",
    discount_percentage: "35.00",
    discount_amount: "700.00",
    stock: 80,
    thumbnail: "https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80",
    thumbnail_url: "https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80",
    is_active: true,
    is_featured: true,
    is_new_arrival: true,
    is_trending: true,
    is_best_seller: true,
    offer_badge: "TUMMY CONTROL",
    rating_average: "4.92",
    rating_count: 215,
    view_count: 3240,
    created_at: new Date().toISOString(),
    updated_at: new Date().toISOString(),
    images: [
      { id: 2, product_id: 2, path: "", url: "https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80", sort_order: 0, is_thumbnail: true }
    ],
    category: { id: 2, name: "High Waist Leggings", slug: "high-waist-leggings", sort_order: 0, is_active: true, created_at: "", updated_at: "" }
  },
  {
    id: 4,
    category_id: 4,
    name: "Velora Gym Pro Squat-Proof Leggings",
    slug: "velora-gym-pro-squat-proof-leggings",
    sku: "VLR-GY-004",
    brand: "Velora",
    short_description: "Dry-fit performance athletic gym wear leggings for intensive training.",
    mrp: "2499.00",
    selling_price: "1499.00",
    discount_percentage: "40.00",
    discount_amount: "1000.00",
    stock: 90,
    thumbnail: "https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=600&q=80",
    thumbnail_url: "https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=600&q=80",
    is_active: true,
    is_featured: true,
    is_new_arrival: false,
    is_trending: true,
    is_best_seller: false,
    rating_average: "4.78",
    rating_count: 94,
    view_count: 1240,
    created_at: new Date().toISOString(),
    updated_at: new Date().toISOString(),
    images: [
      { id: 4, product_id: 4, path: "", url: "https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=600&q=80", sort_order: 0, is_thumbnail: true }
    ],
    category: { id: 4, name: "Gym Leggings", slug: "gym-leggings", sort_order: 0, is_active: true, created_at: "", updated_at: "" }
  },
  {
    id: 5,
    category_id: 5,
    name: "Velora Maternity Support Leggings",
    slug: "velora-maternity-support-leggings",
    sku: "VLR-ML-005",
    brand: "Velora",
    short_description: "Over-the-belly super-elastic cotton leggings for absolute comfort during pregnancy.",
    mrp: "1499.00",
    selling_price: "999.00",
    discount_percentage: "33.00",
    discount_amount: "500.00",
    stock: 50,
    thumbnail: "https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80",
    thumbnail_url: "https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80",
    is_active: true,
    is_featured: true,
    is_new_arrival: true,
    is_trending: false,
    is_best_seller: false,
    rating_average: "4.80",
    rating_count: 42,
    view_count: 512,
    created_at: new Date().toISOString(),
    updated_at: new Date().toISOString(),
    images: [
      { id: 5, product_id: 5, path: "", url: "https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80", sort_order: 0, is_thumbnail: true }
    ],
    category: { id: 5, name: "Maternity Leggings", slug: "maternity-leggings", sort_order: 0, is_active: true, created_at: "", updated_at: "" }
  }
];

const MOCK_CATEGORIES = [
  {
    name: "Cotton Leggings",
    slug: "cotton-leggings",
    image: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=500&q=80",
    count: "6 Styles"
  },
  {
    name: "High Waist & Gym",
    slug: "high-waist-leggings",
    image: "https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=500&q=80",
    count: "12 Styles"
  },
  {
    name: "Churidar Leggings",
    slug: "churidar-leggings",
    image: "https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=500&q=80",
    count: "8 Styles"
  }
];

export default function Home() {
  const [activeTab, setActiveTab] = useState<"featured" | "new" | "trending">("featured");
  const [products, setProducts] = useState<Product[]>(MOCK_PRODUCTS);
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    const fetchLatestProducts = async () => {
      try {
        setLoading(true);
        const response = await api.get("/products?limit=8");
        if (response.data && response.data.products) {
          setProducts(response.data.products);
        }
      } catch (err) {
        console.log("Using local mock products fallback (backend not running)");
      } finally {
        setLoading(false);
      }
    };
    fetchLatestProducts();
  }, []);

  const filteredProducts = products.filter((p) => {
    if (activeTab === "featured") return p.is_featured;
    if (activeTab === "new") return p.is_new_arrival;
    if (activeTab === "trending") return p.is_trending;
    return true;
  });

  return (
    <>
      <Toaster position="top-right" toastOptions={{ style: { fontFamily: "var(--font-inter)" } }} />
      <Navbar />
      <CartDrawer />

      <main className="flex flex-col flex-1">
        {/* Hero Section */}
        <HeroBanner />

        {/* Brand Promises */}
        <section className="bg-cream border-y border-gold/15 py-8">
          <div className="max-w-7xl mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-8">
            <div className="flex flex-col items-center text-center gap-2">
              <Sparkles size={20} className="text-burgundy" />
              <h3 className="text-xs uppercase tracking-widest font-bold text-charcoal">Combed Organic Cotton</h3>
              <p className="text-[10px] text-neutral-500 font-light">Ethically sourced breathable combed yarns</p>
            </div>
            <div className="flex flex-col items-center text-center gap-2">
              <Truck size={20} className="text-burgundy" />
              <h3 className="text-xs uppercase tracking-widest font-bold text-charcoal">Free Shipping</h3>
              <p className="text-[10px] text-neutral-500 font-light">Free delivery on all prepaid orders</p>
            </div>
            <div className="flex flex-col items-center text-center gap-2">
              <ShieldCheck size={20} className="text-burgundy" />
              <h3 className="text-xs uppercase tracking-widest font-bold text-charcoal">Secure Payments</h3>
              <p className="text-[10px] text-neutral-500 font-light">UPI, NetBanking & COD supported</p>
            </div>
            <div className="flex flex-col items-center text-center gap-2">
              <Heart size={20} className="text-burgundy" />
              <h3 className="text-xs uppercase tracking-widest font-bold text-charcoal">4-Way Super Stretch</h3>
              <p className="text-[10px] text-neutral-500 font-light">Premium spandex blend for perfect body fit</p>
            </div>
          </div>
        </section>

        {/* Shop by Category */}
        <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
          <div className="text-center mb-12">
            <span className="text-[10px] uppercase tracking-[0.2em] text-gold font-bold mb-2.5 block">Curated Collections</span>
            <h2 className="font-display text-3xl sm:text-4xl font-light text-burgundy tracking-wide uppercase">Shop by Category</h2>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            {MOCK_CATEGORIES.map((cat) => (
              <Link
                href={`/products?category=${cat.slug}`}
                key={cat.name}
                className="group relative h-[360px] border border-gold/10 overflow-hidden"
              >
                <div className="absolute inset-0 bg-charcoal/30 z-10 transition-colors duration-300 group-hover:bg-charcoal/40" />
                <Image
                  src={cat.image}
                  alt={cat.name}
                  fill
                  className="object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                  sizes="(max-width: 768px) 100vw, 33vw"
                />
                <div className="absolute inset-0 z-20 flex flex-col justify-end p-6 text-white">
                  <span className="text-[10px] uppercase tracking-widest text-gold font-bold mb-1">
                    {cat.count}
                  </span>
                  <h3 className="font-display text-2xl font-light tracking-wide uppercase mb-3">
                    {cat.name}
                  </h3>
                  <div className="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider group-hover:translate-x-1.5 transition-transform duration-300">
                    Explore
                    <ArrowRight size={14} />
                  </div>
                </div>
              </Link>
            ))}
          </div>
        </section>

        {/* Editorial Section */}
        <section className="bg-cream/40 border-y border-gold/10 w-full py-20">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div className="relative aspect-[4/5] lg:aspect-[1.1] w-full border border-gold/10 overflow-hidden shadow-md">
              <Image
                src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?auto=format&fit=crop&w=900&q=80"
                alt="Velora Editorial Portrait"
                fill
                className="object-cover"
                sizes="(max-width: 1024px) 100vw, 50vw"
              />
            </div>
            <div className="flex flex-col items-start max-w-xl">
              <span className="text-[10px] uppercase tracking-[0.25em] text-gold font-bold mb-3">The Velora Philosophy</span>
              <h2 className="font-display text-4xl sm:text-5xl font-light text-burgundy tracking-wide uppercase leading-tight mb-6">
                Where Timeless Style Meets Luxury Comfort
              </h2>
              <p className="text-sm font-light text-neutral-600 leading-relaxed mb-6">
                VELORA was born from a desire to blend the comfort of pure, organic fibers with the elevated aesthetic of luxury high fashion. Each piece is designed in-house with an obsessive focus on drape, tailoring, and fit.
              </p>
              <p className="text-xs text-neutral-500 font-light italic border-l border-gold pl-4 py-1 mb-8">
                &ldquo;We don't create fast fashion. We craft timeless wardrobe additions that live beyond seasons, respecting the hands that weave them.&rdquo;
              </p>
              <Link href="/products">
                <Button variant="primary">Our Story & Collection</Button>
              </Link>
            </div>
          </div>
        </section>

        {/* Tabbed Product Grids */}
        <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
          <div className="text-center mb-10">
            <span className="text-[10px] uppercase tracking-[0.2em] text-gold font-bold mb-2.5 block">Discover The Best</span>
            <h2 className="font-display text-3xl sm:text-4xl font-light text-burgundy tracking-wide uppercase">Shop Our Collections</h2>
            
            {/* Filter Tabs */}
            <div className="flex justify-center items-center gap-6 mt-8">
              {(["featured", "new", "trending"] as const).map((tab) => (
                <button
                  key={tab}
                  onClick={() => setActiveTab(tab)}
                  className={`text-xs uppercase tracking-widest font-bold pb-2 transition-all duration-300 border-b-2 ${
                    activeTab === tab
                      ? "text-burgundy border-burgundy scale-105"
                      : "text-neutral-400 border-transparent hover:text-charcoal"
                  }`}
                >
                  {tab === "new" ? "New Arrivals" : tab}
                </button>
              ))}
            </div>
          </div>

          {/* Product Cards */}
          {loading ? (
            <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
              {[1, 2, 3, 4].map((i) => (
                <div key={i} className="flex flex-col gap-3">
                  <div className="aspect-[3/4] w-full bg-neutral-200 animate-pulse" />
                  <div className="h-4 w-2/3 bg-neutral-200 animate-pulse" />
                  <div className="h-4 w-1/3 bg-neutral-200 animate-pulse" />
                </div>
              ))}
            </div>
          ) : filteredProducts.length === 0 ? (
            <div className="text-center py-10 text-neutral-400 font-light">
              No products found in this category.
            </div>
          ) : (
            <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
              {filteredProducts.map((prod) => (
                <ProductCard key={prod.id} product={prod} />
              ))}
            </div>
          )}

          <div className="text-center mt-12">
            <Link href="/products">
              <Button variant="outline" size="lg">
                View All Apparel
              </Button>
            </Link>
          </div>
        </section>
      </main>

      <Footer />
    </>
  );
}
