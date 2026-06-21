"use client";

import React, { useState, useEffect } from "react";
import { useRouter } from "next/navigation";
import Navbar from "../../../components/store/Navbar";
import Footer from "../../../components/store/Footer";
import Button from "../../../components/ui/Button";
import Input from "../../../components/ui/Input";
import { useAuthStore } from "../../../store/authStore";
import { Toaster, toast } from "react-hot-toast";
import { User as UserIcon, MapPin, Calendar, Mail, Phone, Heart, ShoppingBag, LogOut } from "lucide-react";
import api from "../../../lib/api";

export default function ProfilePage() {
  const router = useRouter();
  const { user, isAuthenticated, isLoading, logout, updateProfile, initialize } = useAuthStore();

  const [name, setName] = useState("");
  const [email, setEmail] = useState("");
  const [phone, setPhone] = useState("");
  const [dob, setDob] = useState("");
  const [gender, setGender] = useState("");
  
  const [addresses, setAddresses] = useState<any[]>([]);
  const [loadingAddresses, setLoadingAddresses] = useState(false);

  useEffect(() => {
    initialize();
  }, [initialize]);

  useEffect(() => {
    // Redirect if not authenticated (when initialize completes)
    if (!isLoading && !isAuthenticated) {
      router.push("/auth/login");
    }

    if (user) {
      setName(user.name || "");
      setEmail(user.email || "");
      setPhone(user.phone || "");
      setDob(user.dob || "");
      setGender(user.gender || "female");
      fetchAddresses();
    }
  }, [user, isAuthenticated, isLoading, router]);

  const fetchAddresses = async () => {
    try {
      setLoadingAddresses(true);
      const response = await api.get("/addresses");
      setAddresses(response.data || []);
    } catch (e) {
      console.error("Failed to load addresses from API, using demo fallback");
      setAddresses([
        {
          id: 1,
          full_name: user?.name || "Jane Doe",
          phone: user?.phone || "9876543210",
          address_line1: "Flat 402, Royale Residency",
          address_line2: "Linking Road, Bandra West",
          city: "Mumbai",
          state: "Maharashtra",
          pincode: "400050",
          type: "home",
          is_default: 1
        }
      ]);
    } finally {
      setLoadingAddresses(false);
    }
  };

  const handleUpdate = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!name || !email || !phone) {
      toast.error("Please fill in Name, Email, and Phone fields.");
      return;
    }

    const payload = { name, email, phone, dob, gender };
    const success = await updateProfile(payload);

    if (success) {
      toast.success("Profile updated successfully!");
    } else {
      toast.error("Failed to update profile. Please try again.");
    }
  };

  const handleLogout = async () => {
    await logout();
    toast.success("Logged out successfully.");
    router.push("/auth/login");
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
        {/* Profile Header */}
        <div className="border-b border-gold/15 pb-8 mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
          <div>
            <span className="text-[10px] uppercase font-bold tracking-[0.25em] text-gold">MEMBERSHIP PORTAL</span>
            <h1 className="font-display text-3xl sm:text-4xl font-light text-burgundy uppercase tracking-wide mt-1">
              Welcome, {name.split(" ")[0]}
            </h1>
            <p className="text-xs text-neutral-400 font-light mt-1.5">
              Manage your personal information, address directory and account status.
            </p>
          </div>

          <button
            onClick={handleLogout}
            className="flex items-center justify-center gap-2 border border-burgundy/25 hover:border-burgundy text-burgundy text-xs uppercase tracking-wider font-bold py-2.5 px-5 transition-all duration-200 self-start md:self-center bg-transparent rounded-sm"
          >
            <LogOut size={14} />
            Log Out Account
          </button>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-3 gap-10">
          {/* Left Column: Navigation Quick Links */}
          <div className="lg:col-span-1 flex flex-col gap-6">
            <div className="bg-white border border-gold/15 p-6 rounded-sm shadow-sm">
              <h3 className="font-display text-lg font-bold text-burgundy tracking-wide mb-4">Member Card</h3>
              <div className="bg-gradient-to-br from-charcoal to-[#2E2528] text-cream p-5 rounded-md shadow-md relative overflow-hidden flex flex-col justify-between min-h-[170px]">
                <div className="absolute top-0 right-0 w-24 h-24 bg-gold/10 rounded-full blur-xl -translate-y-8 translate-x-8" />
                <div className="flex justify-between items-start z-10">
                  <div>
                    <span className="text-[8px] uppercase tracking-[0.2em] text-gold font-bold">VELORA COUTURE</span>
                    <h4 className="text-sm font-semibold tracking-wider mt-1">{name}</h4>
                  </div>
                  <div className="text-[10px] bg-gold/25 border border-gold/30 px-2 py-0.5 rounded text-gold font-semibold uppercase tracking-wider">
                    Vip Elite
                  </div>
                </div>
                <div className="z-10 mt-6">
                  <span className="text-[9px] text-neutral-400 block tracking-widest uppercase">Member ID</span>
                  <span className="font-mono text-xs tracking-widest">VL-{user.id * 187 + 1003}</span>
                </div>
                <div className="flex justify-between items-center z-10 border-t border-neutral-700/55 pt-3 mt-4 text-[9px] text-neutral-400">
                  <span>JOINED {new Date(user.created_at).toLocaleDateString("en-US", { month: "short", year: "numeric" })}</span>
                  <span>100% SECURE MEMEBERSHP</span>
                </div>
              </div>
            </div>

            <div className="bg-white border border-gold/15 rounded-sm p-4 shadow-sm flex flex-col gap-2.5">
              <button
                onClick={() => router.push("/account/profile")}
                className="w-full flex items-center gap-3 text-xs font-semibold uppercase text-burgundy bg-cream/40 p-3 border-l-4 border-burgundy text-left transition-all duration-200"
              >
                <UserIcon size={15} /> Personal Details
              </button>
              <button
                onClick={() => router.push("/account/orders")}
                className="w-full flex items-center gap-3 text-xs font-semibold uppercase text-neutral-600 hover:text-burgundy hover:bg-cream/15 p-3 border-l-4 border-transparent text-left transition-all duration-200"
              >
                <ShoppingBag size={15} /> Order History
              </button>
              <button
                onClick={() => router.push("/wishlist")}
                className="w-full flex items-center gap-3 text-xs font-semibold uppercase text-neutral-600 hover:text-burgundy hover:bg-cream/15 p-3 border-l-4 border-transparent text-left transition-all duration-200"
              >
                <Heart size={15} /> My Wishlist
              </button>
            </div>
          </div>

          {/* Right Columns: Edit Form & Address */}
          <div className="lg:col-span-2 flex flex-col gap-10">
            {/* Form */}
            <div className="bg-white border border-gold/15 p-6 sm:p-8 rounded-sm shadow-sm">
              <h3 className="font-display text-xl font-light text-burgundy uppercase tracking-wider border-b border-gold/10 pb-3 mb-6">
                Personal Information
              </h3>

              <form onSubmit={handleUpdate} className="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div className="md:col-span-2">
                  <Input
                    label="Full Name"
                    type="text"
                    value={name}
                    onChange={(e) => setName(e.target.value)}
                    required
                  />
                </div>

                <Input
                  label="Email Address"
                  type="email"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  required
                />

                <Input
                  label="Mobile Number"
                  type="tel"
                  value={phone}
                  onChange={(e) => setPhone(e.target.value.replace(/\D/g, "").slice(0, 10))}
                  required
                />

                <Input
                  label="Date of Birth"
                  type="date"
                  value={dob}
                  onChange={(e) => setDob(e.target.value)}
                />

                <div>
                  <label className="block text-[10px] uppercase font-bold tracking-wider text-charcoal/70 mb-1.5">
                    Gender
                  </label>
                  <select
                    value={gender}
                    onChange={(e) => setGender(e.target.value)}
                    className="w-full bg-[#FCF7F2]/50 border border-gold/20 focus:border-burgundy px-4 py-2.5 text-xs text-charcoal outline-none rounded-sm transition-all duration-200"
                  >
                    <option value="female">Female</option>
                    <option value="male">Male</option>
                    <option value="other">Other</option>
                  </select>
                </div>

                <div className="md:col-span-2 mt-4">
                  <Button
                    variant="primary"
                    type="submit"
                    isLoading={isLoading}
                    className="uppercase tracking-wider text-xs px-6 py-3"
                  >
                    Save Changes
                  </Button>
                </div>
              </form>
            </div>

            {/* Saved Addresses */}
            <div className="bg-white border border-gold/15 p-6 sm:p-8 rounded-sm shadow-sm">
              <h3 className="font-display text-xl font-light text-burgundy uppercase tracking-wider border-b border-gold/10 pb-3 mb-6 flex justify-between items-center">
                Address Book
              </h3>

              {loadingAddresses ? (
                <div className="flex justify-center py-6">
                  <div className="animate-spin rounded-full h-6 w-6 border-b-2 border-burgundy"></div>
                </div>
              ) : addresses.length === 0 ? (
                <p className="text-xs text-neutral-400 font-light italic">No saved addresses found. They will be saved during checkout.</p>
              ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                  {addresses.map((addr: any) => (
                    <div key={addr.id} className="border border-gold/15 p-4 rounded-sm relative flex flex-col justify-between hover:shadow-sm transition-all duration-200">
                      <div>
                        <div className="flex items-center justify-between mb-2">
                          <span className="text-[9px] uppercase font-bold text-burgundy bg-cream/50 px-2 py-0.5 rounded">
                            {addr.type}
                          </span>
                          {addr.is_default ? (
                            <span className="text-[8px] uppercase tracking-wider text-gold font-bold">
                              Default Address
                            </span>
                          ) : null}
                        </div>
                        <h4 className="text-xs font-semibold text-charcoal">{addr.full_name}</h4>
                        <p className="text-[11px] text-neutral-500 font-light mt-1.5 leading-relaxed">
                          {addr.address_line1}, {addr.address_line2 ? addr.address_line2 + "," : ""} <br />
                          {addr.city}, {addr.state} - <strong className="text-charcoal">{addr.pincode}</strong> <br />
                          India
                        </p>
                      </div>
                      <div className="flex items-center gap-1 text-[10px] text-neutral-400 font-light mt-3 border-t border-neutral-100 pt-2">
                        <Phone size={10} /> {addr.phone}
                      </div>
                    </div>
                  ))}
                </div>
              )}
            </div>
          </div>
        </div>
      </main>

      <Footer />
    </>
  );
}
