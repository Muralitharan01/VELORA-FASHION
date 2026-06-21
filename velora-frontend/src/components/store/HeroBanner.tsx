"use client";

import React, { useState, useEffect } from "react";
import Link from "next/link";
import { motion, AnimatePresence } from "framer-motion";
import { ChevronRight, ChevronLeft } from "lucide-react";
import Button from "../ui/Button";

const slides = [
  {
    id: 1,
    image: "https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=1600&q=80",
    subtitle: "VELORA — Premium Women's Leggings",
    title: "THE PERFECT STRETCH & FIT",
    description: "Handcrafted with premium combed organic cotton and high-performance elastane. Opaque, durable, and designed to move with you.",
    cta: "Shop Luxe Leggings",
    link: "/products?category=leggings",
  },
  {
    id: 2,
    image: "https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=1600&q=80",
    subtitle: "Velora Athletic & Gym Pro",
    title: "SQUAT-PROOF PERFORMANCE",
    description: "Dry-fit moisture-wicking technology combined with double-layered compression waistbands. Engineered for gym workouts, yoga, and active life.",
    cta: "Explore Gym Wear",
    link: "/products?category=gym-leggings",
  },
  {
    id: 3,
    image: "https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1600&q=80",
    subtitle: "Velora Maternity & Comfort",
    title: "NURTURING COMFORT",
    description: "Super-elastic over-the-belly panel leggings that grow with your bump. Breathable, supportive, and completely non-toxic.",
    cta: "Shop Maternity Comfort",
    link: "/products?category=maternity-leggings",
  },
];

export default function HeroBanner() {
  const [currentSlide, setCurrentSlide] = useState(0);

  useEffect(() => {
    const timer = setInterval(() => {
      setCurrentSlide((prev) => (prev + 1) % slides.length);
    }, 6000);
    return () => clearInterval(timer);
  }, []);

  const nextSlide = () => {
    setCurrentSlide((prev) => (prev + 1) % slides.length);
  };

  const prevSlide = () => {
    setCurrentSlide((prev) => (prev - 1 + slides.length) % slides.length);
  };

  return (
    <div className="relative h-[85vh] w-full overflow-hidden bg-charcoal">
      <AnimatePresence mode="wait">
        <motion.div
          key={currentSlide}
          initial={{ opacity: 0 }}
          animate={{ opacity: 1 }}
          exit={{ opacity: 0 }}
          transition={{ duration: 1 }}
          className="absolute inset-0 w-full h-full"
        >
          {/* Overlay */}
          <div className="absolute inset-0 bg-gradient-to-r from-charcoal/70 via-charcoal/35 to-transparent z-10" />
          
          {/* Background Image */}
          <img
            src={slides[currentSlide].image}
            alt={slides[currentSlide].title}
            className="w-full h-full object-cover object-center scale-105 animate-[zoom_20s_infinite_alternate]"
          />

          {/* Text Content */}
          <div className="absolute inset-0 z-20 flex flex-col justify-center items-start px-6 sm:px-12 lg:px-24 max-w-3xl">
            <motion.p
              initial={{ y: 20, opacity: 0 }}
              animate={{ y: 0, opacity: 1 }}
              transition={{ delay: 0.3, duration: 0.6 }}
              className="text-xs uppercase tracking-[0.25em] text-gold font-bold mb-3"
            >
              {slides[currentSlide].subtitle}
            </motion.p>
            
            <motion.h1
              initial={{ y: 30, opacity: 0 }}
              animate={{ y: 0, opacity: 1 }}
              transition={{ delay: 0.5, duration: 0.8 }}
              className="font-display text-4xl sm:text-5xl lg:text-6xl font-light tracking-wide text-white leading-tight mb-5"
            >
              {slides[currentSlide].title}
            </motion.h1>
            
            <motion.p
              initial={{ y: 30, opacity: 0 }}
              animate={{ y: 0, opacity: 1 }}
              transition={{ delay: 0.7, duration: 0.8 }}
              className="text-sm font-light text-neutral-300 leading-relaxed mb-8 max-w-lg"
            >
              {slides[currentSlide].description}
            </motion.p>
            
            <motion.div
              initial={{ y: 20, opacity: 0 }}
              animate={{ y: 0, opacity: 1 }}
              transition={{ delay: 0.9, duration: 0.6 }}
            >
              <Link href={slides[currentSlide].link}>
                <Button variant="gold" size="lg" className="flex items-center gap-2">
                  {slides[currentSlide].cta}
                  <ChevronRight size={16} />
                </Button>
              </Link>
            </motion.div>
          </div>
        </motion.div>
      </AnimatePresence>

      {/* Nav Controls */}
      <button
        onClick={prevSlide}
        className="absolute left-4 top-1/2 -translate-y-1/2 z-20 p-2.5 rounded-full border border-white/20 text-white hover:bg-white/10 hover:border-white transition-colors duration-200"
      >
        <ChevronLeft size={20} />
      </button>
      <button
        onClick={nextSlide}
        className="absolute right-4 top-1/2 -translate-y-1/2 z-20 p-2.5 rounded-full border border-white/20 text-white hover:bg-white/10 hover:border-white transition-colors duration-200"
      >
        <ChevronRight size={20} />
      </button>

      {/* Slide Indicators */}
      <div className="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex gap-2.5">
        {slides.map((_, index) => (
          <button
            key={index}
            onClick={() => setCurrentSlide(index)}
            className={`w-2 h-2 rounded-full transition-all duration-300 ${
              index === currentSlide ? "bg-gold w-6" : "bg-white/40"
            }`}
          />
        ))}
      </div>
    </div>
  );
}
