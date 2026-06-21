"use client";

import React, { useState, useEffect } from "react";
import Image from "next/image";
import Link from "next/link";
import { useParams, useRouter } from "next/navigation";
import Navbar from "../../../components/store/Navbar";
import Footer from "../../../components/store/Footer";
import ProductCard from "../../../components/store/ProductCard";
import CartDrawer from "../../../components/store/CartDrawer";
import Button from "../../../components/ui/Button";
import Badge from "../../../components/ui/Badge";
import { Product, ProductVariant } from "../../../types";
import { formatPrice } from "../../../lib/utils";
import { useCartStore } from "../../../store/cartStore";
import { useWishlistStore } from "../../../store/wishlistStore";
import api from "../../../lib/api";
import { Toaster, toast } from "react-hot-toast";
import { Heart, Star, ShoppingBag, Truck, RotateCcw, ShieldCheck, Plus, Minus, ArrowLeft } from "lucide-react";

// fallback list if backend is not connected
const MOCK_PRODUCTS: Product[] = [
  {
    id: 1,
    category_id: 1,
    name: "Classic Linen Co-ord Set",
    slug: "classic-linen-co-ord-set",
    sku: "VLR-LN-001",
    brand: "Velora",
    short_description: "Relaxed fit linen co-ord set featuring a classic notch collar shirt and drawstring trousers.",
    description: "Indulge in absolute comfort and luxury with our Classic Linen Co-ord Set. Crafted from 100% pure organically-sourced flax, this set features a relaxed button-down notch collar shirt and matching loose-fit trousers with an elasticated waistband and side pockets. Perfect for airport styling, brunch getups, or resort lounging.\n\nMaterial: 100% Pure Organic Linen\nFit: Relaxed Silhouette\nModel Details: Height 5'8\", wearing size M",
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
      { id: 1, product_id: 1, path: "", url: "https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80", sort_order: 0, is_thumbnail: true },
      { id: 11, product_id: 1, path: "", url: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80", sort_order: 1, is_thumbnail: false }
    ],
    variants: [
      { id: 101, product_id: 1, size: "S", color: "Oatmeal Cream", color_hex: "#EAE6DF", sku: "VLR-LN-001-S", stock: 10, additional_price: "0.00", is_active: true },
      { id: 102, product_id: 1, size: "M", color: "Oatmeal Cream", color_hex: "#EAE6DF", sku: "VLR-LN-001-M", stock: 8, additional_price: "0.00", is_active: true },
      { id: 103, product_id: 1, size: "L", color: "Oatmeal Cream", color_hex: "#EAE6DF", sku: "VLR-LN-001-L", stock: 5, additional_price: "0.00", is_active: true }
    ],
    specifications: [
      { id: 1, product_id: 1, key: "Fabric", value: "100% Linen", sort_order: 0 },
      { id: 2, product_id: 1, key: "Country of Origin", value: "India", sort_order: 1 },
      { id: 3, product_id: 1, key: "Care", value: "Gentle cold machine wash, line dry", sort_order: 2 }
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
    description: "Embody minimal elegance with our Mulberry Silk Slip Dress. Cut on the bias for a beautiful drape, this dress is crafted from grade 6A pure mulberry silk. Perfect for sunset dinners or cocktails, it features adjustable cross-back straps, a cowl neckline, and a midi-length hem with a subtle side slit.\n\nMaterial: 100% Mulberry Silk (19 Momme)\nFit: Slinky Bias Cut\nModel Details: Height 5'9\", wearing size S",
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
      { id: 2, product_id: 2, path: "", url: "https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=600&q=80", sort_order: 0, is_thumbnail: true },
      { id: 22, product_id: 2, path: "", url: "https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80", sort_order: 1, is_thumbnail: false }
    ],
    variants: [
      { id: 201, product_id: 2, size: "S", color: "Mulberry Wine", color_hex: "#4D111A", sku: "VLR-SL-002-S", stock: 6, additional_price: "0.00", is_active: true },
      { id: 202, product_id: 2, size: "M", color: "Mulberry Wine", color_hex: "#4D111A", sku: "VLR-SL-002-M", stock: 5, additional_price: "0.00", is_active: true },
      { id: 203, product_id: 2, size: "L", color: "Mulberry Wine", color_hex: "#4D111A", sku: "VLR-SL-002-L", stock: 4, additional_price: "0.00", is_active: true }
    ],
    specifications: [
      { id: 4, product_id: 2, key: "Fabric", value: "100% Mulberry Silk", sort_order: 0 },
      { id: 5, product_id: 2, key: "Weight", value: "19 Momme", sort_order: 1 },
      { id: 6, product_id: 2, key: "Care", value: "Dry clean recommended, or mild silk-safe wash", sort_order: 2 }
    ],
    category: { id: 2, name: "Dresses", slug: "dresses", sort_order: 0, is_active: true, created_at: "", updated_at: "" }
  }
];

export default function ProductDetailPage() {
  const params = useParams();
  const router = useRouter();
  const slug = params ? (params.slug as string) : "";
  
  const [product, setProduct] = useState<Product | null>(null);
  const [activeImage, setActiveImage] = useState<string>("");
  const [selectedVariant, setSelectedVariant] = useState<ProductVariant | null>(null);
  const [quantity, setQuantity] = useState(1);
  const [loading, setLoading] = useState(true);
  const [activeTab, setActiveTab] = useState<"description" | "specs" | "reviews">("description");

  const addItem = useCartStore((state) => state.addItem);
  const toggleWishlist = useWishlistStore((state) => state.toggleWishlist);
  const isWishlisted = useWishlistStore((state) => (product ? state.isWishlisted(product.id) : false));

  useEffect(() => {
    const fetchProductDetails = async () => {
      try {
        setLoading(true);
        const response = await api.get(`/products/${slug}`);
        if (response.data && response.data.product) {
          const prod: Product = response.data.product;
          setProduct(prod);
          setActiveImage(prod.thumbnail_url || prod.thumbnail || "/logo.jpg");
          if (prod.variants && prod.variants.length > 0) {
            setSelectedVariant(prod.variants[0]);
          }
        }
      } catch (err) {
        // Fallback to local mock data matching slug
        const mockProd = MOCK_PRODUCTS.find((p) => p.slug === slug);
        if (mockProd) {
          setProduct(mockProd);
          setActiveImage(mockProd.thumbnail_url || mockProd.thumbnail || "/logo.jpg");
          if (mockProd.variants && mockProd.variants.length > 0) {
            setSelectedVariant(mockProd.variants[0]);
          }
        } else {
          toast.error("Product not found");
        }
      } finally {
        setLoading(false);
      }
    };

    if (slug) {
      fetchProductDetails();
    }
  }, [slug]);

  const handleAddToCart = async () => {
    if (!product) return;
    try {
      await addItem(product, quantity, selectedVariant || undefined);
      toast.success(`${product.name} added to cart!`);
    } catch (e) {
      toast.error("Failed to add to cart");
    }
  };

  const handleBuyNow = async () => {
    if (!product) return;
    try {
      await addItem(product, quantity, selectedVariant || undefined);
      router.push("/checkout");
    } catch (e) {
      toast.error("Error creating checkout item");
    }
  };

  const handleWishlistToggle = async () => {
    if (!product) return;
    const added = await toggleWishlist(product);
    if (added) {
      toast.success("Added to wishlist!");
    } else {
      toast.success("Removed from wishlist.");
    }
  };

  if (loading) {
    return (
      <>
        <Navbar />
        <div className="max-w-7xl mx-auto px-4 py-20 flex flex-col gap-6 animate-pulse">
          <div className="h-6 w-1/4 bg-neutral-200" />
          <div className="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div className="aspect-[3/4] bg-neutral-200" />
            <div className="flex flex-col gap-4">
              <div className="h-10 w-2/3 bg-neutral-200" />
              <div className="h-6 w-1/3 bg-neutral-200" />
              <div className="h-20 bg-neutral-200" />
            </div>
          </div>
        </div>
        <Footer />
      </>
    );
  }

  if (!product) {
    return (
      <>
        <Navbar />
        <div className="max-w-7xl mx-auto px-4 py-20 text-center flex flex-col items-center gap-4">
          <h2 className="font-display text-2xl text-burgundy uppercase font-semibold">
            Product Not Found
          </h2>
          <Link href="/products" className="text-xs uppercase tracking-widest font-bold text-burgundy border-b border-burgundy">
            Return to shop
          </Link>
        </div>
        <Footer />
      </>
    );
  }

  const hasDiscount = parseFloat(product.discount_percentage) > 0;
  const currentPrice = selectedVariant && selectedVariant.additional_price 
    ? parseFloat(product.selling_price) + parseFloat(selectedVariant.additional_price)
    : parseFloat(product.selling_price);

  return (
    <>
      <Toaster position="top-right" toastOptions={{ style: { fontFamily: "var(--font-inter)" } }} />
      <Navbar />
      <CartDrawer />

      <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full flex-1">
        {/* Back Link */}
        <div className="mb-6">
          <Link
            href="/products"
            className="inline-flex items-center gap-2 text-xs uppercase tracking-wider text-charcoal/70 hover:text-burgundy transition-colors duration-200 font-semibold"
          >
            <ArrowLeft size={14} />
            Back to Collection
          </Link>
        </div>

        {/* Product details split screen */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
          
          {/* Left: Image gallery */}
          <div className="flex flex-col sm:flex-row gap-4">
            {/* Thumbnails list */}
            {product.images && product.images.length > 0 && (
              <div className="flex sm:flex-col gap-2 order-2 sm:order-1 overflow-x-auto sm:overflow-x-visible">
                {product.images.map((img) => (
                  <button
                    key={img.id}
                    onClick={() => setActiveImage(img.url || img.path)}
                    className={`relative w-16 aspect-[3/4] border bg-white overflow-hidden transition-all duration-300 flex-shrink-0 ${
                      activeImage === (img.url || img.path)
                        ? "border-burgundy scale-105"
                        : "border-gold/15 hover:border-burgundy"
                    }`}
                  >
                    <Image
                      src={img.url || img.path}
                      alt={product.name}
                      fill
                      className="object-cover"
                      sizes="64px"
                    />
                  </button>
                ))}
              </div>
            )}

            {/* Main Image */}
            <div className="relative aspect-[3/4] flex-1 bg-cream-light border border-gold/10 overflow-hidden order-1 sm:order-2">
              <Image
                src={activeImage}
                alt={product.name}
                fill
                className="object-cover transition-all duration-300"
                sizes="(max-width: 768px) 100vw, 50vw"
                priority
              />
              {hasDiscount && (
                <div className="absolute top-4 left-4 z-10">
                  <Badge variant="gold">
                    {Math.round(parseFloat(product.discount_percentage))}% OFF
                  </Badge>
                </div>
              )}
            </div>
          </div>

          {/* Right: Details panel */}
          <div className="flex flex-col">
            <span className="text-xs uppercase tracking-widest text-neutral-400 font-bold mb-2">
              {product.category?.name || "Premium Capsule"}
            </span>
            <h1 className="font-display text-3xl sm:text-4xl font-light text-burgundy tracking-wide uppercase leading-tight mb-3">
              {product.name}
            </h1>
            <p className="text-[10px] text-neutral-400 font-semibold tracking-wider mb-4 uppercase">
              SKU: {selectedVariant?.sku || product.sku}
            </p>

            {/* Rating Average */}
            {parseFloat(product.rating_average) > 0 && (
              <div className="flex items-center gap-1 text-gold mb-6 pb-6 border-b border-gold/10">
                <div className="flex">
                  {[...Array(5)].map((_, i) => (
                    <Star
                      key={i}
                      size={14}
                      className={
                        i < Math.floor(parseFloat(product.rating_average))
                          ? "fill-gold"
                          : "text-neutral-300"
                      }
                    />
                  ))}
                </div>
                <span className="text-xs font-semibold text-charcoal/80 ml-1">
                  {parseFloat(product.rating_average).toFixed(1)} ({product.rating_count} Reviews)
                </span>
              </div>
            )}

            {/* Pricing details */}
            <div className="flex items-baseline gap-3.5 mb-6">
              <span className="text-2xl font-bold text-burgundy">
                {formatPrice(currentPrice)}
              </span>
              {hasDiscount && (
                <>
                  <span className="text-base text-neutral-400 line-through">
                    {formatPrice(product.mrp)}
                  </span>
                  <span className="text-xs uppercase font-bold tracking-widest text-gold">
                    Save {formatPrice(parseFloat(product.mrp) - currentPrice)}
                  </span>
                </>
              )}
            </div>

            {/* Short Description */}
            {product.short_description && (
              <p className="text-xs font-light text-neutral-600 leading-relaxed mb-6">
                {product.short_description}
              </p>
            )}

            {/* Variants Selectors */}
            {product.variants && product.variants.length > 0 && (
              <div className="mb-6 flex flex-col gap-4">
                <h3 className="text-xs uppercase tracking-widest text-charcoal font-bold">
                  Select Size
                </h3>
                <div className="flex gap-2">
                  {product.variants.map((v) => (
                    <button
                      key={v.id}
                      onClick={() => setSelectedVariant(v)}
                      className={`min-w-10 h-10 border text-xs font-semibold uppercase tracking-wider flex items-center justify-center transition-all duration-300 ${
                        selectedVariant?.id === v.id
                          ? "border-burgundy bg-burgundy text-white scale-105"
                          : "border-gold/15 text-charcoal bg-transparent hover:border-burgundy"
                      }`}
                    >
                      {v.size || "FREE"}
                    </button>
                  ))}
                </div>
              </div>
            )}

            {/* Quantity Picker */}
            <div className="flex items-center gap-6 mb-8">
              <span className="text-xs uppercase tracking-widest text-charcoal font-bold">
                Quantity
              </span>
              <div className="flex items-center border border-charcoal/10 bg-white">
                <button
                  onClick={() => setQuantity(Math.max(1, quantity - 1))}
                  className="p-2 hover:bg-cream/40 text-charcoal transition-colors duration-200"
                >
                  <Minus size={14} />
                </button>
                <span className="text-sm font-semibold px-4 py-0.5 text-charcoal min-w-6 text-center">
                  {quantity}
                </span>
                <button
                  onClick={() => setQuantity(quantity + 1)}
                  className="p-2 hover:bg-cream/40 text-charcoal transition-colors duration-200"
                >
                  <Plus size={14} />
                </button>
              </div>
            </div>

            {/* Buy / CTA buttons */}
            <div className="flex flex-col sm:flex-row gap-3.5 mb-8 pb-8 border-b border-gold/10">
              <Button
                variant="primary"
                size="lg"
                onClick={handleAddToCart}
                className="flex-1 justify-center gap-2"
              >
                <ShoppingBag size={18} />
                Add to Bag
              </Button>
              <Button
                variant="gold"
                size="lg"
                onClick={handleBuyNow}
                className="flex-1 justify-center"
              >
                Buy It Now
              </Button>
              <button
                onClick={handleWishlistToggle}
                className={`p-4 border transition-all duration-300 ${
                  isWishlisted
                    ? "border-burgundy text-burgundy bg-burgundy/5"
                    : "border-gold/15 text-charcoal bg-transparent hover:border-burgundy hover:text-burgundy"
                }`}
              >
                <Heart size={18} className={isWishlisted ? "fill-burgundy" : ""} />
              </button>
            </div>

            {/* Promises list */}
            <div className="flex flex-col gap-3.5 text-xs text-neutral-600 font-light">
              <div className="flex items-center gap-3">
                <Truck size={16} className="text-gold" />
                <span>Free express delivery on all prepaid orders</span>
              </div>
              <div className="flex items-center gap-3">
                <RotateCcw size={16} className="text-gold" />
                <span>Hassle-free 7-day returns & exchanges</span>
              </div>
              <div className="flex items-center gap-3">
                <ShieldCheck size={16} className="text-gold" />
                <span>100% original product guarantee</span>
              </div>
            </div>

          </div>
        </div>

        {/* Informational Tabs (Specs, Care, Reviews) */}
        <section className="mt-16 border-t border-gold/10 pt-10">
          <div className="flex border-b border-gold/10 gap-8 mb-8">
            <button
              onClick={() => setActiveTab("description")}
              className={`text-xs uppercase tracking-widest font-bold pb-3.5 border-b-2 transition-colors duration-300 ${
                activeTab === "description" ? "text-burgundy border-burgundy" : "text-neutral-400 border-transparent hover:text-charcoal"
              }`}
            >
              Description
            </button>
            <button
              onClick={() => setActiveTab("specs")}
              className={`text-xs uppercase tracking-widest font-bold pb-3.5 border-b-2 transition-colors duration-300 ${
                activeTab === "specs" ? "text-burgundy border-burgundy" : "text-neutral-400 border-transparent hover:text-charcoal"
              }`}
            >
              Specifications
            </button>
          </div>

          <div className="min-h-32 text-sm leading-relaxed text-neutral-600 font-light">
            {activeTab === "description" && (
              <div className="whitespace-pre-line max-w-3xl">
                {product.description || "No detailed description currently provided for this style."}
              </div>
            )}
            
            {activeTab === "specs" && (
              <div className="max-w-xl flex flex-col border border-gold/10 bg-white">
                {product.specifications && product.specifications.length > 0 ? (
                  product.specifications.map((spec) => (
                    <div
                      key={spec.id}
                      className="flex border-b border-gold/10 last:border-b-0 px-5 py-3 text-xs"
                    >
                      <span className="w-1/3 font-semibold uppercase text-charcoal/80">
                        {spec.key}
                      </span>
                      <span className="w-2/3 text-neutral-500">
                        {spec.value}
                      </span>
                    </div>
                  ))
                ) : (
                  <p className="p-4 text-xs text-neutral-400">
                    No specifications specified.
                  </p>
                )}
              </div>
            )}
          </div>
        </section>

        {/* Related Products Grid */}
        <section className="mt-24 border-t border-gold/10 pt-16">
          <div className="text-center mb-12">
            <span className="text-[10px] uppercase tracking-[0.2em] text-gold font-bold mb-2.5 block">Completing the Look</span>
            <h2 className="font-display text-3xl font-light text-burgundy tracking-wide uppercase">You May Also Like</h2>
          </div>

          <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
            {MOCK_PRODUCTS.filter((p) => p.id !== product.id).map((relatedProd) => (
              <ProductCard key={relatedProd.id} product={relatedProd} />
            ))}
          </div>
        </section>

      </main>
      <Footer />
    </>
  );
}
