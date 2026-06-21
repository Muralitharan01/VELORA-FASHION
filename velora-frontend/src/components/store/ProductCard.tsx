"use client";

import React, { useState } from "react";
import Image from "next/image";
import Link from "next/link";
import { Heart, Eye, ShoppingBag, Star } from "lucide-react";
import { Product } from "../../types";
import { formatPrice, truncateText } from "../../lib/utils";
import { useCartStore } from "../../store/cartStore";
import { useWishlistStore } from "../../store/wishlistStore";
import Badge from "../ui/Badge";
import toast from "react-hot-toast";

interface ProductCardProps {
  product: Product;
  onQuickView?: (product: Product) => void;
}

export default function ProductCard({ product, onQuickView }: ProductCardProps) {
  const [isHovered, setIsHovered] = useState(false);
  const addItem = useCartStore((state) => state.addItem);
  const toggleWishlist = useWishlistStore((state) => state.toggleWishlist);
  const isWishlisted = useWishlistStore((state) => state.isWishlisted(product.id));

  const handleAddToCart = async (e: React.MouseEvent) => {
    e.preventDefault();
    e.stopPropagation();
    try {
      await addItem(product, 1);
      toast.success(`${product.name} added to cart!`);
    } catch (err) {
      toast.error("Failed to add to cart");
    }
  };

  const handleWishlistToggle = async (e: React.MouseEvent) => {
    e.preventDefault();
    e.stopPropagation();
    const added = await toggleWishlist(product);
    if (added) {
      toast.success("Added to wishlist!");
    } else {
      toast.success("Removed from wishlist.");
    }
  };

  const hasDiscount = parseFloat(product.discount_percentage) > 0;
  const thumbnail = product.thumbnail_url || product.thumbnail || "/logo.jpg";
  const hoverImage = product.images && product.images.length > 1 
    ? product.images[1].url 
    : thumbnail;

  return (
    <div
      className="group relative flex flex-col bg-white border border-gold/5 overflow-hidden transition-all duration-300 hover:shadow-lg"
      onMouseEnter={() => setIsHovered(true)}
      onMouseLeave={() => setIsHovered(false)}
    >
      {/* Product Image Section */}
      <div className="relative aspect-[3/4] w-full overflow-hidden bg-cream-light/50">
        <Link href={`/products/${product.slug}`} className="block w-full h-full">
          <Image
            src={isHovered ? hoverImage : thumbnail}
            alt={product.name}
            fill
            className="object-cover transition-transform duration-700 ease-out group-hover:scale-105"
            sizes="(max-width: 768px) 50vw, (max-width: 1200px) 33vw, 25vw"
          />
        </Link>

        {/* Wishlist Button */}
        <button
          onClick={handleWishlistToggle}
          className="absolute top-3 right-3 z-10 p-2 rounded-full bg-white/80 backdrop-blur-sm text-charcoal hover:text-burgundy hover:scale-110 active:scale-90 transition-all duration-200 shadow-sm"
        >
          <Heart
            size={16}
            className={isWishlisted ? "fill-burgundy text-burgundy" : "text-charcoal"}
          />
        </button>

        {/* Offer/Discount Badges */}
        <div className="absolute top-3 left-3 z-10 flex flex-col gap-1.5">
          {hasDiscount && (
            <Badge variant="gold">
              {Math.round(parseFloat(product.discount_percentage))}% OFF
            </Badge>
          )}
          {product.is_new_arrival && <Badge variant="primary">New</Badge>}
          {product.is_best_seller && <Badge variant="secondary">Bestseller</Badge>}
        </div>

        {/* Hover Action Overlay Overlay */}
        <div className="absolute inset-x-0 bottom-0 z-10 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 bg-gradient-to-t from-charcoal/80 to-transparent flex gap-2">
          <button
            onClick={handleAddToCart}
            className="flex-1 bg-white hover:bg-burgundy hover:text-white text-charcoal py-2 text-xs uppercase tracking-wider font-semibold transition-colors duration-300 flex items-center justify-center gap-1.5 shadow-md"
          >
            <ShoppingBag size={14} />
            Add to Cart
          </button>
          
          {onQuickView && (
            <button
              onClick={(e) => {
                e.preventDefault();
                e.stopPropagation();
                onQuickView(product);
              }}
              className="bg-white/80 hover:bg-white text-charcoal p-2 shadow-md transition-colors duration-300"
            >
              <Eye size={14} />
            </button>
          )}
        </div>
      </div>

      {/* Info Info Section */}
      <div className="flex flex-col flex-1 p-4 bg-[#FCF7F2]/20">
        {/* Category & Rating */}
        <div className="flex items-center justify-between mb-1.5">
          <span className="text-[10px] uppercase tracking-widest text-neutral-400 font-semibold">
            {product.category?.name || "Apparel"}
          </span>
          {parseFloat(product.rating_average) > 0 && (
            <div className="flex items-center gap-1 text-gold">
              <Star size={10} className="fill-gold" />
              <span className="text-[9px] font-bold text-charcoal/80">
                {parseFloat(product.rating_average).toFixed(1)}
              </span>
            </div>
          )}
        </div>

        {/* Title */}
        <Link href={`/products/${product.slug}`} className="mb-2">
          <h3 className="font-sans text-sm font-semibold tracking-wide text-charcoal hover:text-burgundy transition-colors duration-200 line-clamp-1">
            {product.name}
          </h3>
        </Link>

        {/* Pricing */}
        <div className="flex items-baseline gap-2 mt-auto">
          <span className="text-sm font-bold text-burgundy">
            {formatPrice(product.selling_price)}
          </span>
          {hasDiscount && (
            <span className="text-xs text-neutral-400 line-through">
              {formatPrice(product.mrp)}
            </span>
          )}
        </div>
      </div>
    </div>
  );
}
