"use client";

import React, { useState, useEffect } from "react";
import Link from "next/link";
import Image from "next/image";
import { usePathname } from "next/navigation";
import { Search, Heart, ShoppingBag, User, Menu, X, ChevronDown, Percent, Truck, Tag, HelpCircle, MapPin } from "lucide-react";
import { useCartStore } from "../../store/cartStore";
import { useWishlistStore } from "../../store/wishlistStore";
import { useAuthStore } from "../../store/authStore";

export default function Navbar() {
  const pathname = usePathname();
  const [isScrolled, setIsScrolled] = useState(false);
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [activeMegaMenu, setActiveMegaMenu] = useState<string | null>(null);
  const [isSearchOpen, setIsSearchOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState("");
  const [announcementIndex, setAnnouncementIndex] = useState(0);

  const cartCount = useCartStore((state) => state.getCartCount());
  const wishlistCount = useWishlistStore((state) => state.items.length);
  const { isAuthenticated, user, initialize } = useAuthStore();
  const setCartIsOpen = useCartStore((state) => state.setIsOpen);

  const announcements = [
    "✨ FREE SHIPPING ON ALL ORDERS ABOVE ₹999",
    "🎟️ USE CODE: VELORA20 FOR EXTRA 20% OFF ON LUXE COLLECTION",
    "🌿 100% ORGANIC COMBED COTTON LEGGINGS - SUPER STRETCH COMFORT",
  ];

  useEffect(() => {
    initialize();

    const handleScroll = () => {
      if (window.scrollY > 40) {
        setIsScrolled(true);
      } else {
        setIsScrolled(false);
      }
    };

    window.addEventListener("scroll", handleScroll);

    // Announcement bar rotator
    const timer = setInterval(() => {
      setAnnouncementIndex((prev) => (prev + 1) % announcements.length);
    }, 4000);

    return () => {
      window.removeEventListener("scroll", handleScroll);
      clearInterval(timer);
    };
  }, [initialize]);

  // If path is admin, do not show standard store navbar
  if (pathname?.startsWith("/admin")) {
    return null;
  }

  const megaMenuData = {
    leggings: {
      title: "Leggings & Bottomwear",
      categories: [
        {
          name: "By Style",
          links: [
            { name: "Cotton Leggings", href: "/products?category=cotton-leggings" },
            { name: "Ankle Leggings", href: "/products?category=ankle-leggings" },
            { name: "Churidar Leggings", href: "/products?category=churidar-leggings" },
            { name: "Premium Leggings", href: "/products?category=premium-leggings" },
            { name: "High Waist Leggings", href: "/products?category=high-waist-leggings" },
          ],
        },
        {
          name: "By Use Case",
          links: [
            { name: "Sports Leggings", href: "/products?category=sports-leggings" },
            { name: "Gym Leggings", href: "/products?category=gym-leggings" },
            { name: "Maternity Leggings", href: "/products?category=maternity-leggings" },
            { name: "Jeggings (New)", href: "/products?category=jeggings" },
          ],
        },
        {
          name: "Trending Collections",
          links: [
            { name: "New Arrivals", href: "/products?filter=new" },
            { name: "Best Sellers", href: "/products?filter=bestseller" },
            { name: "Trending Now", href: "/products?filter=trending" },
          ],
        },
      ],
      featured: {
        title: "The Ultimate Cotton Leggings",
        description: "Experience 4-way stretch combed cotton designed for everyday lifestyle and fitness.",
        image: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80",
        href: "/products/velora-luxe-cotton-leggings",
      },
    },
    offers: {
      title: "Exclusive Offers",
      categories: [
        {
          name: "Active Deals",
          links: [
            { name: "Flat 20% Off - Code VELORA20", href: "/products?filter=offer" },
            { name: "Buy 2 Get 1 Free - Cotton Pack", href: "/products?filter=bestseller" },
            { name: "Clearence Sale - Up to 50% Off", href: "/products?filter=offer" },
          ],
        },
      ],
      featured: {
        title: "Gym Pro Series Deal",
        description: "Flat 40% Off on our Squat-Proof Gym Pro athletic leggings collection.",
        image: "https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=300&q=80",
        href: "/products/velora-gym-pro-squat-proof-leggings",
      },
    },
  };

  const popularSearches = [
    "High Waist Leggings",
    "Cotton Leggings Black",
    "Maternity Leggings",
    "Churidar Leggings",
    "Gym Squat Proof",
  ];

  return (
    <>
      {/* Announcement Bar */}
      <div className="bg-burgundy text-cream text-[10px] sm:text-xs font-semibold tracking-widest text-center py-2.5 px-4 transition-all duration-500 flex justify-center items-center h-[36px] overflow-hidden">
        <span className="animate-fade-in-out select-none">
          {announcements[announcementIndex]}
        </span>
      </div>

      {/* Header Container */}
      <header
        className={`fixed ${
          isScrolled ? "top-0 py-2.5 bg-[#FCF7F2]/95 backdrop-blur-md shadow-md border-b border-gold/15" : "top-[36px] py-4 bg-[#FCF7F2] border-b border-gold/5"
        } left-0 right-0 z-40 transition-all duration-300`}
      >
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
          
          {/* Left: Brand Logo & Mobile Menu Toggle */}
          <div className="flex items-center gap-4">
            <button
              onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
              className="md:hidden text-charcoal hover:text-burgundy transition-colors duration-200"
              aria-label="Toggle Mobile Menu"
            >
              {isMobileMenuOpen ? <X size={22} /> : <Menu size={22} />}
            </button>

            <Link href="/" className="flex items-center gap-2.5 active:scale-95 transition-transform duration-200">
              <div className="relative w-8 h-8 rounded-full overflow-hidden border border-gold/30">
                <Image
                  src="/logo.jpg"
                  alt="Velora Logo"
                  fill
                  className="object-cover"
                  sizes="32px"
                  priority
                />
              </div>
              <span className="font-display text-lg sm:text-2xl font-bold tracking-[0.1em] sm:tracking-[0.2em] text-burgundy">
                VELORA
              </span>
            </Link>
          </div>

          {/* Middle: Desktop Navigation (Mega Menu Trigger) */}
          <nav className="hidden md:flex items-center gap-8">
            <Link
              href="/"
              className="text-[11px] font-bold uppercase tracking-widest text-charcoal/80 hover:text-burgundy transition-colors duration-200"
            >
              Home
            </Link>

            {/* Mega Menu Trigger: Leggings */}
            <div
              className="relative"
              onMouseEnter={() => setActiveMegaMenu("leggings")}
              onMouseLeave={() => setActiveMegaMenu(null)}
            >
              <button
                className={`text-[11px] font-bold uppercase tracking-widest flex items-center gap-1 transition-colors duration-200 ${
                  activeMegaMenu === "leggings" ? "text-burgundy" : "text-charcoal/80 hover:text-burgundy"
                }`}
              >
                Leggings & Bottoms <ChevronDown size={12} />
              </button>

              {activeMegaMenu === "leggings" && (
                <div className="absolute top-[20px] left-1/2 -translate-x-[20%] pt-4 w-[600px] z-50">
                  <div className="bg-white border border-gold/15 p-6 shadow-xl grid grid-cols-4 gap-6 animate-fade-in-down rounded-sm">
                    {megaMenuData.leggings.categories.map((cat) => (
                      <div key={cat.name}>
                        <h4 className="text-[10px] uppercase font-bold tracking-wider text-burgundy border-b border-gold/10 pb-1.5 mb-3">
                          {cat.name}
                        </h4>
                        <ul className="flex flex-col gap-2">
                          {cat.links.map((link) => (
                            <li key={link.name}>
                              <Link
                                href={link.href}
                                className="text-xs text-neutral-500 hover:text-burgundy font-light transition-colors duration-150 block"
                              >
                                {link.name}
                              </Link>
                            </li>
                          ))}
                        </ul>
                      </div>
                    ))}
                    <div className="col-span-1 bg-cream/35 border border-gold/5 p-3 flex flex-col justify-between">
                      <div>
                        <h5 className="text-[10px] uppercase font-bold text-charcoal tracking-wide mb-1">
                          {megaMenuData.leggings.featured.title}
                        </h5>
                        <p className="text-[9px] text-neutral-500 font-light leading-relaxed">
                          {megaMenuData.leggings.featured.description}
                        </p>
                      </div>
                      <Link
                        href={megaMenuData.leggings.featured.href}
                        className="text-[9px] uppercase font-bold text-burgundy hover:underline mt-2 inline-block"
                      >
                        Shop Now &rarr;
                      </Link>
                    </div>
                  </div>
                </div>
              )}
            </div>

            {/* Mega Menu Trigger: Offers */}
            <div
              className="relative"
              onMouseEnter={() => setActiveMegaMenu("offers")}
              onMouseLeave={() => setActiveMegaMenu(null)}
            >
              <button
                className={`text-[11px] font-bold uppercase tracking-widest flex items-center gap-1 transition-colors duration-200 ${
                  activeMegaMenu === "offers" ? "text-burgundy" : "text-charcoal/80 hover:text-burgundy"
                }`}
              >
                Offers & Deals <ChevronDown size={12} />
              </button>

              {activeMegaMenu === "offers" && (
                <div className="absolute top-[20px] left-1/2 -translate-x-[40%] pt-4 w-[450px] z-50">
                  <div className="bg-white border border-gold/15 p-5 shadow-xl grid grid-cols-2 gap-6 animate-fade-in-down rounded-sm">
                    {megaMenuData.offers.categories.map((cat) => (
                      <div key={cat.name}>
                        <h4 className="text-[10px] uppercase font-bold tracking-wider text-burgundy border-b border-gold/10 pb-1.5 mb-3">
                          {cat.name}
                        </h4>
                        <ul className="flex flex-col gap-2">
                          {cat.links.map((link) => (
                            <li key={link.name}>
                              <Link
                                href={link.href}
                                className="text-xs text-neutral-500 hover:text-burgundy font-light transition-colors duration-150 block"
                              >
                                {link.name}
                              </Link>
                            </li>
                          ))}
                        </ul>
                      </div>
                    ))}
                    <div className="col-span-1 bg-cream/35 border border-gold/5 p-3 flex flex-col justify-between">
                      <div>
                        <h5 className="text-[10px] uppercase font-bold text-charcoal tracking-wide mb-1">
                          {megaMenuData.offers.featured.title}
                        </h5>
                        <p className="text-[9px] text-neutral-500 font-light leading-relaxed">
                          {megaMenuData.offers.featured.description}
                        </p>
                      </div>
                      <Link
                        href={megaMenuData.offers.featured.href}
                        className="text-[9px] uppercase font-bold text-burgundy hover:underline mt-2 inline-block"
                      >
                        View Deal &rarr;
                      </Link>
                    </div>
                  </div>
                </div>
              )}
            </div>

            <Link
              href="/products?filter=trending"
              className="text-[11px] font-bold uppercase tracking-widest text-charcoal/80 hover:text-burgundy transition-colors duration-200"
            >
              Trending
            </Link>

            <Link
              href="/checkout"
              onClick={(e) => {
                // Easy way to link Track Order
                e.preventDefault();
                window.location.href = "/account/orders";
              }}
              className="text-[11px] font-bold uppercase tracking-widest text-charcoal/80 hover:text-burgundy transition-colors duration-200 flex items-center gap-1"
            >
              <MapPin size={12} className="text-gold" /> Track Order
            </Link>
          </nav>

          {/* Right: Actions Icons */}
          <div className="flex items-center gap-2.5 sm:gap-5">
            {/* Search Button */}
            <button
              onClick={() => setIsSearchOpen(!isSearchOpen)}
              className="text-charcoal hover:text-burgundy hover:scale-105 transition-all duration-200"
              aria-label="Toggle Search Panel"
            >
              <Search size={19} />
            </button>

            {/* Profile Dropdown */}
            <Link
              href={isAuthenticated ? "/account/profile" : "/auth/login"}
              className="hidden sm:flex text-charcoal hover:text-burgundy hover:scale-105 transition-all duration-200 items-center gap-1"
            >
              <User size={19} />
              {isAuthenticated && user && (
                <span className="hidden lg:inline text-[9px] uppercase font-bold tracking-wider text-charcoal/70">
                  {user.name.split(" ")[0]}
                </span>
              )}
            </Link>

            {/* Wishlist */}
            <Link
              href="/wishlist"
              className="text-charcoal hover:text-burgundy hover:scale-105 transition-all duration-200 relative"
            >
              <Heart size={19} />
              {wishlistCount > 0 && (
                <span className="absolute -top-1.5 -right-1.5 bg-gold text-charcoal text-[8px] font-bold w-4 h-4 rounded-full flex items-center justify-center animate-pulse">
                  {wishlistCount}
                </span>
              )}
            </Link>

            {/* Cart Icon */}
            <button
              onClick={() => setCartIsOpen(true)}
              className="text-charcoal hover:text-burgundy hover:scale-105 transition-all duration-200 relative"
              aria-label="Open Cart"
            >
              <ShoppingBag size={19} />
              {cartCount > 0 && (
                <span className="absolute -top-1.5 -right-1.5 bg-burgundy text-white text-[8px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                  {cartCount}
                </span>
              )}
            </button>
          </div>
        </div>

        {/* Expandable Instant Search Panel */}
        {isSearchOpen && (
          <div className="absolute top-[100%] left-0 right-0 bg-white border-b border-gold/15 p-6 shadow-lg animate-fade-in-down z-50">
            <div className="max-w-3xl mx-auto flex flex-col gap-4">
              <div className="flex items-center gap-3 border-b border-charcoal/10 pb-2">
                <Search size={20} className="text-neutral-400" />
                <input
                  type="text"
                  placeholder="Search premium leggings, size, cotton, gym wear..."
                  value={searchQuery}
                  onChange={(e) => setSearchQuery(e.target.value)}
                  className="w-full text-sm outline-none text-charcoal placeholder-neutral-400 font-light"
                  autoFocus
                  onKeyDown={(e) => {
                    if (e.key === "Enter") {
                      window.location.href = `/products?search=${encodeURIComponent(searchQuery)}`;
                    }
                  }}
                />
                <button
                  onClick={() => setIsSearchOpen(false)}
                  className="text-xs font-bold uppercase tracking-wider text-neutral-400 hover:text-burgundy"
                >
                  Close
                </button>
              </div>

              {/* Suggestions */}
              <div>
                <h5 className="text-[10px] uppercase font-bold tracking-wider text-neutral-400 mb-2">
                  Popular Searches
                </h5>
                <div className="flex flex-wrap gap-2">
                  {popularSearches.map((term) => (
                    <button
                      key={term}
                      onClick={() => {
                        setSearchQuery(term);
                        window.location.href = `/products?search=${encodeURIComponent(term)}`;
                      }}
                      className="text-xs bg-cream/40 border border-gold/10 hover:border-burgundy px-3 py-1.5 rounded-full transition-colors duration-200 text-charcoal font-light"
                    >
                      {term}
                    </button>
                  ))}
                </div>
              </div>
            </div>
          </div>
        )}

        {/* Mobile Navigation Drawer */}
        {isMobileMenuOpen && (
          <div
            className={`md:hidden fixed inset-0 ${
              isScrolled ? "top-[64px]" : "top-[96px]"
            } z-30 bg-[#FCF7F2] overflow-y-auto transition-all duration-300 animate-fade-in`}
          >
            <nav className="flex flex-col p-6 gap-5 border-t border-gold/10 h-full">
              <Link
                href="/"
                onClick={() => setIsMobileMenuOpen(false)}
                className="text-xs font-bold uppercase tracking-widest text-charcoal py-2.5 border-b border-charcoal/5 block"
              >
                Home
              </Link>
              
              <div>
                <span className="text-[10px] uppercase font-bold text-burgundy block mb-2 tracking-widest">
                  Leggings Categories
                </span>
                <div className="flex flex-col gap-2.5 pl-3 border-l border-gold/15">
                  <Link
                    href="/products?category=cotton-leggings"
                    onClick={() => setIsMobileMenuOpen(false)}
                    className="text-xs font-light text-neutral-600 block py-1"
                  >
                    Cotton Leggings
                  </Link>
                  <Link
                    href="/products?category=ankle-leggings"
                    onClick={() => setIsMobileMenuOpen(false)}
                    className="text-xs font-light text-neutral-600 block py-1"
                  >
                    Ankle Leggings
                  </Link>
                  <Link
                    href="/products?category=churidar-leggings"
                    onClick={() => setIsMobileMenuOpen(false)}
                    className="text-xs font-light text-neutral-600 block py-1"
                  >
                    Churidar Leggings
                  </Link>
                  <Link
                    href="/products?category=premium-leggings"
                    onClick={() => setIsMobileMenuOpen(false)}
                    className="text-xs font-light text-neutral-600 block py-1"
                  >
                    Premium Leggings
                  </Link>
                  <Link
                    href="/products?category=high-waist-leggings"
                    onClick={() => setIsMobileMenuOpen(false)}
                    className="text-xs font-light text-neutral-600 block py-1"
                  >
                    High Waist Leggings
                  </Link>
                  <Link
                    href="/products?category=sports-leggings"
                    onClick={() => setIsMobileMenuOpen(false)}
                    className="text-xs font-light text-neutral-600 block py-1"
                  >
                    Sports Leggings
                  </Link>
                  <Link
                    href="/products?category=maternity-leggings"
                    onClick={() => setIsMobileMenuOpen(false)}
                    className="text-xs font-light text-neutral-600 block py-1"
                  >
                    Maternity Leggings
                  </Link>
                </div>
              </div>

              <Link
                href="/products?filter=trending"
                onClick={() => setIsMobileMenuOpen(false)}
                className="text-xs font-bold uppercase tracking-widest text-charcoal py-2.5 border-b border-charcoal/5 block"
              >
                Trending Shop
              </Link>

              <Link
                href="/account/orders"
                onClick={() => setIsMobileMenuOpen(false)}
                className="text-xs font-bold uppercase tracking-widest text-burgundy py-2.5 block flex items-center gap-1"
              >
                <MapPin size={13} className="text-gold" /> Track Order
              </Link>

              {isAuthenticated ? (
                <Link
                  href="/account/profile"
                  onClick={() => setIsMobileMenuOpen(false)}
                  className="text-xs font-bold uppercase tracking-widest text-burgundy py-2.5 block"
                >
                  My Profile
                </Link>
              ) : (
                <Link
                  href="/auth/login"
                  onClick={() => setIsMobileMenuOpen(false)}
                  className="text-xs font-bold uppercase tracking-widest text-burgundy py-2.5 block"
                >
                  Login / Register
                </Link>
              )}
            </nav>
          </div>
        )}
      </header>

      {/* Spacer to prevent content from going behind navbar */}
      <div className="h-[96px]" />
    </>
  );
}
