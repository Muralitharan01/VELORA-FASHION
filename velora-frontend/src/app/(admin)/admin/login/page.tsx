"use client";

import React, { useState } from "react";
import { useRouter } from "next/navigation";
import Button from "../../../../components/ui/Button";
import Input from "../../../../components/ui/Input";
import { useAuthStore } from "../../../../store/authStore";
import { Toaster, toast } from "react-hot-toast";

export default function AdminLoginPage() {
  const router = useRouter();
  const { loginWithPassword, isLoading } = useAuthStore();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");

  const handleAdminLogin = async (e: React.FormEvent) => {
    e.preventDefault();

    if (!email || !password) {
      toast.error("Please enter email and password.");
      return;
    }

    try {
      const { success } = await loginWithPassword(email, password);
      if (success) {
        // Double check user role after login
        const userStr = localStorage.getItem("velora_user");
        const parsedUser = userStr ? JSON.parse(userStr) : null;
        
        const isStaff = parsedUser && ["super_admin", "admin", "manager", "staff"].includes(parsedUser.role);
        
        if (isStaff) {
          toast.success("Welcome to Velora Admin Console!");
          router.push("/admin/dashboard");
        } else {
          toast.error("Access denied. Admin privileges required.");
          // Clear credentials
          localStorage.removeItem("velora_token");
          localStorage.removeItem("velora_user");
        }
      } else {
        toast.error("Invalid email or password.");
      }
    } catch (err) {
      toast.error("An error occurred during admin authentication.");
    }
  };

  return (
    <>
      <Toaster position="top-right" toastOptions={{ style: { fontFamily: "var(--font-inter)" } }} />
      
      <div className="w-full max-w-md mx-auto px-4">
        <div className="bg-neutral-900 border border-gold/15 p-8 shadow-2xl flex flex-col">
          {/* Brand header */}
          <div className="text-center mb-8">
            <span className="text-[10px] uppercase tracking-[0.3em] text-gold font-bold mb-2 block">
              Velora Fashion
            </span>
            <h1 className="font-display text-3xl font-light text-white uppercase tracking-widest">
              Admin Console
            </h1>
            <p className="text-xs text-neutral-400 font-light mt-1">
              Enter your staff credentials to access administrative tools.
            </p>
          </div>

          {/* Form */}
          <form onSubmit={handleAdminLogin} className="flex flex-col gap-4">
            <Input
              label="Admin Email"
              type="email"
              placeholder="E.g. admin@velora.in"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              className="bg-neutral-800 border-neutral-700 text-white placeholder:text-neutral-500 focus:border-gold focus:ring-gold"
              required
            />
            
            <Input
              label="Password"
              type="password"
              placeholder="Enter admin password"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              className="bg-neutral-800 border-neutral-700 text-white placeholder:text-neutral-500 focus:border-gold focus:ring-gold"
              required
            />

            <Button
              variant="gold"
              type="submit"
              isLoading={isLoading}
              className="w-full justify-center mt-3 text-neutral-900"
            >
              Authenticate
            </Button>
          </form>

          {/* Security details */}
          <div className="text-center mt-8 text-[10px] text-neutral-500 font-light border-t border-neutral-800 pt-4">
            Authorized Personnel Only. All session activities are logged.
          </div>
        </div>
      </div>
    </>
  );
}
