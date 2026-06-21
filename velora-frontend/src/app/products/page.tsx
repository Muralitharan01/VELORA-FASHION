"use client";

import React, { useState, useEffect, Suspense } from "react";
import { useSearchParams } from "next/navigation";
import Navbar from "../../components/store/Navbar";
import Footer from "../../components/store/Footer";
import ProductCard from "../../components/store/ProductCard";
import CartDrawer from "../../components/store/CartDrawer";
import { Product } from "../../types";
import api from "../../lib/api";
import { Toaster } from "react-hot-toast";
import { SlidersHorizontal, ArrowUpDown, Grid, List } from "lucide-react";

const MOCK_PRODUCTS: Product[] = [
  {
    id: 1,
    category_id: 1,
    name: "Classic Linen Co-ord Set",
    slug: "classic-linen-co-ord-set",
    sku: "VLR-LN-001",
    brand: "Velora",
    short_description: "Relaxed fit linen co-ord set featuring a classic notch collar shirt and drawstring trousers.",
    mrp: "4999.00",
    selling_price: "3499.00",
    discount_percentage: "30.00",
    discount_amount: "1500.00",
    stock: 25,
    thumbnail: "https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80",
    thumbnail_url: "https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80",
    is_active: true,
    is_featured: true,
    is_new_arrival: true,
    is_trending: false,
    is_best_seller: true,
    offer_badge: "30% OFF",
    rating_average: "4.80",
    rating_count: 12,
    view_count: 154,
    created_at: new Date().toISOString(),
    updated_at: new Date().toISOString(),
    images: [
      { id: 1, product_id: 1, path: "", url: "https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80", sort_order: 0, is_thumbnail: true }
    ],
    category: { id: 1, name: "Co-ord Sets", slug: "co-ord-sets", sort_order: 0, is_active: true, created_at: "", updated_at: "" }
  },
  {
    id: 2,
    category_id: 2,
    name: "Mulberry Silk Slip Dress",
    slug: "mulberry-silk-slip-dress",
    sku: "VLR-SL-002",
    brand: "Velora",
    short_description: "Premium pure silk slip dress with delicate adjustable straps and a fluid cowl neckline.",
    mrp: "7999.00",
    selling_price: "5999.00",
    discount_percentage: "25.00",
    discount_amount: "2000.00",
    stock: 15,
    thumbnail: "https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=600&q=80",
    thumbnail_url: "https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=600&q=80",
    is_active: true,
    is_featured: true,
    is_new_arrival: false,
    is_trending: true,
    is_best_seller: false,
    rating_average: "4.90",
    rating_count: 8,
    view_count: 243,
    created_at: new Date().toISOString(),
    updated_at: new Date().toISOString(),
    images: [
      { id: 2, product_id: 2, path: "", url: "https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=600&q=80", sort_order: 0, is_thumbnail: true }
    ],
    category: { id: 2, name: "Dresses", slug: "dresses", sort_order: 0, is_active: true, created_at: "", updated_at: "" }
  },
  {
    id: 3,
    category_id: 1,
    name: "Linen Notch Collar Shirt",
    slug: "linen-notch-collar-shirt",
    sku: "VLR-LN-003",
    brand: "Velora",
    short_description: "Classic notch collar button down shirt in lightweight organic linen fabric.",
    mrp: "2499.00",
    selling_price: "1999.00",
    discount_percentage: "20.00",
    discount_amount: "500.00",
    stock: 30,
    thumbnail: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80",
    thumbnail_url: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80",
    is_active: true,
    is_featured: false,
    is_new_arrival: true,
    is_trending: false,
    is_best_seller: false,
    rating_average: "4.50",
    rating_count: 5,
    view_count: 98,
    created_at: new Date().toISOString(),
    updated_at: new Date().toISOString(),
    images: [
      { id: 3, product_id: 3, path: "", url: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80", sort_order: 0, is_thumbnail: true }
    ],
    category: { id: 1, name: "Tops", slug: "tops", sort_order: 0, is_active: true, created_at: "", updated_at: "" }
  },
  {
    id: 4,
    category_id: 3,
    name: "A-Line Cotton Midi Dress",
    slug: "a-line-cotton-midi-dress",
    sku: "VLR-CT-004",
    brand: "Velora",
    short_description: "Breathable A-line midi dress featuring soft gathers at the waist and functional side pockets.",
    mrp: "3999.00",
    selling_price: "2999.00",
    discount_percentage: "25.00",
    discount_amount: "1000.00",
    stock: 20,
    thumbnail: "https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80",
    thumbnail_url: "https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80",
    is_active: true,
    is_featured: false,
    is_new_arrival: false,
    is_trending: true,
    is_best_seller: true,
    rating_average: "4.70",
    rating_count: 14,
    view_count: 187,
    created_at: new Date().toISOString(),
    updated_at: new Date().toISOString(),
    images: [
      { id: 4, product_id: 4, path: "", url: "https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80", sort_order: 0, is_thumbnail: true }
    ],
    category: { id: 2, name: "Dresses", slug: "dresses", sort_order: 0, is_active: true, created_at: "", updated_at: "" }
  }
];

function ProductListingContent() {
  const searchParams = useSearchParams();
  const initialCategory = searchParams ? searchParams.get("category") || "" : "";
  const initialFilter = searchParams ? searchParams.get("filter") || "" : "";

  const [products, setProducts] = useState<Product[]>(MOCK_PRODUCTS);
  const [filteredProducts, setFilteredProducts] = useState<Product[]>(MOCK_PRODUCTS);
  const [loading, setLoading] = useState(false);
  
  // State variables for filter inputs
  const [selectedCategory, setSelectedCategory] = useState(initialCategory);
  const [selectedSort, setSelectedSort] = useState("default");
  const [priceRange, setPriceRange] = useState<number>(10000);

  // Sync category state with search query parameter changes
  useEffect(() => {
    if (initialCategory) setSelectedCategory(initialCategory);
  }, [initialCategory]);

  useEffect(() => {
    const fetchProducts = async () => {
      try {
        setLoading(true);
        const response = await api.get("/products");
        if (response.data && response.data.products) {
          setProducts(response.data.products);
        }
      } catch (err) {
        console.log("Using local mock products fallback for listing");
      } finally {
        setLoading(false);
      }
    };
    fetchProducts();
  }, []);

  // Filter and Sort Handler
  useEffect(() => {
    let result = [...products];

    // Filter by Category
    if (selectedCategory) {
      result = result.filter(
        (p) => p.category?.slug.toLowerCase() === selectedCategory.toLowerCase()
      );
    }

    // Filter by Query parameters
    if (initialFilter === "new") {
      result = result.filter((p) => p.is_new_arrival);
    } else if (initialFilter === "trending") {
      result = result.filter((p) => p.is_trending);
    } else if (initialFilter === "bestseller") {
      result = result.filter((p) => p.is_best_seller);
    }

    // Filter by Price Cap
    result = result.filter((p) => parseFloat(p.selling_price) <= priceRange);

    // Sorting
    if (selectedSort === "price-asc") {
      result.sort((a, b) => parseFloat(a.selling_price) - parseFloat(b.selling_price));
    } else if (selectedSort === "price-desc") {
      result.sort((a, b) => parseFloat(b.selling_price) - parseFloat(a.selling_price));
    } else if (selectedSort === "rating") {
      result.sort((a, b) => parseFloat(b.rating_average) - parseFloat(a.rating_average));
    }

    setFilteredProducts(result);
  }, [products, selectedCategory, selectedSort, priceRange, initialFilter]);

  const resetFilters = () => {
    setSelectedCategory("");
    setSelectedSort("default");
    setPriceRange(10000);
  };

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full flex-1">
      {/* Top Banner/Header */}
      <div className="border-b border-gold/10 pb-8 mb-10 text-center md:text-left">
        <h1 className="font-display text-4xl font-light text-burgundy uppercase tracking-wide">
          Shop Premium Bottomwear
        </h1>
        <p className="text-xs text-neutral-400 font-light tracking-wide mt-2">
          Experience ultimate comfort and elegance. Discover our premium organic cotton, high waist, and squat-proof gym leggings.
        </p>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
        {/* Sidebar Filters */}
        <aside className="flex flex-col gap-6">
          <div className="flex items-center justify-between border-b border-gold/10 pb-3">
            <span className="text-xs uppercase tracking-widest text-charcoal font-bold flex items-center gap-1.5">
              <SlidersHorizontal size={14} />
              Filters
            </span>
            <button
              onClick={resetFilters}
              className="text-[10px] uppercase font-bold tracking-wider text-burgundy/80 hover:text-burgundy transition-colors duration-200"
            >
              Reset All
            </button>
          </div>

          {/* Categories */}
          <div>
            <h3 className="text-xs uppercase tracking-widest font-semibold text-charcoal mb-3">
              Categories
            </h3>
            <div className="flex flex-col gap-2">
              {[
                { name: "All Bottomwear", value: "" },
                { name: "Cotton Leggings", value: "cotton-leggings" },
                { name: "Premium Leggings", value: "premium-leggings" },
                { name: "High Waist Leggings", value: "high-waist-leggings" },
                { name: "Sports Leggings", value: "sports-leggings" },
                { name: "Gym Leggings", value: "gym-leggings" },
                { name: "Maternity Leggings", value: "maternity-leggings" },
                { name: "Churidar Leggings", value: "churidar-leggings" },
                { name: "Ankle Leggings", value: "ankle-leggings" },
                { name: "Jeggings", value: "jeggings" }
              ].map((item) => (
                <button
                  key={item.name}
                  onClick={() => setSelectedCategory(item.value)}
                  className={`text-xs font-light text-left transition-colors duration-200 py-0.5 ${
                    selectedCategory === item.value
                      ? "text-burgundy font-medium"
                      : "text-neutral-500 hover:text-charcoal"
                  }`}
                >
                  {item.name}
                </button>
              ))}
            </div>
          </div>

          {/* Max Price Cap */}
          <div className="border-t border-gold/5 pt-5">
            <h3 className="text-xs uppercase tracking-widest font-semibold text-charcoal mb-3">
              Max Price: INR {priceRange}
            </h3>
            <input
              type="range"
              min="1000"
              max="10000"
              step="500"
              value={priceRange}
              onChange={(e) => setPriceRange(parseInt(e.target.value))}
              className="w-full accent-burgundy"
            />
            <div className="flex items-center justify-between text-[10px] text-neutral-400 mt-1">
              <span>INR 1,000</span>
              <span>INR 10,000</span>
            </div>
          </div>
        </aside>

        {/* Listings Content */}
        <section className="lg:col-span-3 flex flex-col gap-6">
          {/* Sorting / View controls */}
          <div className="flex flex-col sm:flex-row justify-between items-center bg-cream/40 border border-gold/10 px-4 py-3 gap-3">
            <span className="text-xs text-neutral-500 font-light">
              Showing {filteredProducts.length} premium pieces
            </span>
            <div className="flex items-center gap-4 w-full sm:w-auto">
              <div className="flex items-center gap-1.5 border-b border-charcoal/10 pb-0.5 w-full sm:w-44">
                <ArrowUpDown size={12} className="text-neutral-400" />
                <select
                  value={selectedSort}
                  onChange={(e) => setSelectedSort(e.target.value)}
                  className="bg-transparent text-xs text-charcoal focus:outline-none w-full cursor-pointer"
                >
                  <option value="default">Sort: Recommended</option>
                  <option value="price-asc">Price: Low to High</option>
                  <option value="price-desc">Price: High to Low</option>
                  <option value="rating">Top Rated</option>
                </select>
              </div>
            </div>
          </div>

          {/* Products Grid */}
          {loading ? (
            <div className="grid grid-cols-2 md:grid-cols-3 gap-6">
              {[1, 2, 3, 4, 5, 6].map((i) => (
                <div key={i} className="flex flex-col gap-3">
                  <div className="aspect-[3/4] w-full bg-neutral-200 animate-pulse" />
                  <div className="h-4 w-2/3 bg-neutral-200 animate-pulse" />
                  <div className="h-4 w-1/3 bg-neutral-200 animate-pulse" />
                </div>
              ))}
            </div>
          ) : filteredProducts.length === 0 ? (
            <div className="flex flex-col items-center justify-center py-20 gap-4 text-center border border-dashed border-gold/20 bg-white">
              <span className="text-sm font-display uppercase tracking-wider text-charcoal/70">
                No matching apparel found
              </span>
              <p className="text-xs text-neutral-400 font-light max-w-[280px]">
                Try adjusting your filter settings or search terms to uncover more styles.
              </p>
              <button
                onClick={resetFilters}
                className="text-xs uppercase font-bold text-burgundy border-b border-burgundy hover:border-transparent transition-all duration-200"
              >
                Clear All Filters
              </button>
            </div>
          ) : (
            <div className="grid grid-cols-2 md:grid-cols-3 gap-6">
              {filteredProducts.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>
          )}
        </section>
      </div>
    </div>
  );
}

export default function ProductListingPage() {
  return (
    <>
      <Toaster position="top-right" toastOptions={{ style: { fontFamily: "var(--font-inter)" } }} />
      <Navbar />
      <CartDrawer />
      <Suspense fallback={
        <div className="flex-1 flex justify-center items-center py-20 text-neutral-400">
          Loading catalog...
        </div>
      }>
        <ProductListingContent />
      </Suspense>
      <Footer />
    </>
  );
}
