"use client";

import React, { useState } from "react";
import Link from "next/link";
import { useRouter } from "next/navigation";
import Navbar from "../../../components/store/Navbar";
import Footer from "../../../components/store/Footer";
import Button from "../../../components/ui/Button";
import Input from "../../../components/ui/Input";
import { useAuthStore } from "../../../store/authStore";
import { Toaster, toast } from "react-hot-toast";

export default function RegisterPage() {
  const router = useRouter();
  const { register, sendOtp, isLoading } = useAuthStore();

  const [name, setName] = useState("");
  const [email, setEmail] = useState("");
  const [phone, setPhone] = useState("");
  const [password, setPassword] = useState("");
  const [otp, setOtp] = useState("");
  
  // OTP phase states
  const [otpSent, setOtpSent] = useState(false);
  const [resendCooldown, setResendCooldown] = useState(0);

  const handleRequestOtp = async (e: React.FormEvent) => {
    e.preventDefault();

    if (!name || !phone || !password) {
      toast.error("Please fill in the Name, Phone, and Password fields.");
      return;
    }

    if (phone.length !== 10) {
      toast.error("Please enter a valid 10-digit mobile number.");
      return;
    }

    if (password.length < 8) {
      toast.error("Password must be at least 8 characters long.");
      return;
    }

    // Trigger OTP sending for register action
    const { success, message } = await sendOtp(phone);
    if (success) {
      setOtpSent(true);
      setResendCooldown(60);
      const interval = setInterval(() => {
        setResendCooldown((prev) => {
          if (prev <= 1) {
            clearInterval(interval);
            return 0;
          }
          return prev - 1;
        });
      }, 1000);
      toast.success(message || "Registration OTP sent successfully!");
    } else {
      toast.error(message || "Failed to send registration OTP.");
    }
  };

  const handleFinalRegister = async (e: React.FormEvent) => {
    e.preventDefault();

    if (!otp || otp.length !== 6) {
      toast.error("Please enter the 6-digit OTP sent to your phone.");
      return;
    }

    // Submit user details along with the verification OTP
    // Our authStore register action is wired up to submit name, email, phone, password.
    // Let's call the API register endpoint!
    setOtpSent(false); // reset state if needed
    
    // Note: The backend register method validates name, phone, password, and OTP!
    // Let's make sure the store supports submitting the OTP as well, or call the API directly.
    // In our authStore.ts, register takes name, email, phone, password, and can be updated to include otp or we can use custom axios call.
    // Wait, let's see how our register action inside authStore.ts can be used:
    // It calls `api.post("/auth/register", { name, email, phone, password, otp })`! 
    // Yes! Let's pass otp in the payload. We will update the store call to support OTP.
    try {
      const response = await register(name, email, phone, password, otp);
      if (response.success) {
        toast.success("Welcome to VELORA! Account created successfully.");
        router.push("/");
      } else {
        toast.error("Registration failed. Please check the OTP or try again.");
      }
    } catch (err) {
      toast.error("An error occurred during registration.");
    }
  };

  return (
    <>
      <Toaster position="top-right" toastOptions={{ style: { fontFamily: "var(--font-inter)" } }} />
      <Navbar />

      <main className="min-h-[80vh] flex flex-col md:flex-row bg-[#FAFAFA] border-y border-gold/10">
        
        {/* Left Side: Editorial Banner */}
        <div className="hidden md:flex md:w-1/2 relative bg-charcoal text-white flex-col justify-between p-12 overflow-hidden min-h-[550px]">
          <div className="absolute inset-0 bg-gradient-to-t from-charcoal/90 via-charcoal/40 to-transparent z-10" />
          <img
            src="https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=800&q=80"
            alt="Velora Leggings Editorial"
            className="absolute inset-0 w-full h-full object-cover opacity-85 scale-105 hover:scale-100 transition-transform duration-700 ease-out"
          />
          <div className="z-20">
            <span className="text-[10px] uppercase font-bold tracking-[0.3em] text-gold">VELORA MEMBER</span>
          </div>
          
          <div className="z-20 max-w-md">
            <h2 className="font-display text-4xl lg:text-5xl font-light tracking-wide uppercase leading-tight mb-4">
              Join the <br /> Luxe Movement
            </h2>
            <p className="text-sm font-light text-neutral-300 leading-relaxed">
              Unlock exclusive member collections, early sale access, personalized sizing advice, and track your orders in one click.
            </p>
          </div>

          <div className="z-20 text-[9px] uppercase tracking-widest text-neutral-400">
            &copy; {new Date().getFullYear()} VELORA Couture.
          </div>
        </div>

        {/* Right Side: Form Block */}
        <div className="w-full md:w-1/2 flex flex-col justify-center py-12 px-6 sm:px-12 lg:px-20 bg-white">
          <div className="max-w-md w-full mx-auto">
            
            {/* Header */}
            <div className="mb-8">
              <span className="text-[10px] uppercase tracking-[0.25em] text-gold font-bold mb-1.5 block">
                Create Membership
              </span>
              <h1 className="font-display text-3xl font-light text-burgundy uppercase tracking-wider">
                Register Member
              </h1>
              <p className="text-xs text-neutral-400 font-light mt-1.5">
                Input your details below to activate your premium membership.
              </p>
            </div>

            {!otpSent ? (
              /* Step 1: Input Profile Details */
              <form onSubmit={handleRequestOtp} className="flex flex-col gap-4">
                <Input
                  label="Full Name *"
                  placeholder="Jane Doe"
                  value={name}
                  onChange={(e) => setName(e.target.value)}
                  required
                />
                
                <Input
                  label="Mobile Number (For OTP Verification) *"
                  type="tel"
                  placeholder="10-digit mobile number"
                  value={phone}
                  onChange={(e) => setPhone(e.target.value.replace(/\D/g, "").slice(0, 10))}
                  required
                />

                <Input
                  label="Email Address (Optional)"
                  type="email"
                  placeholder="jane@example.com"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                />

                <Input
                  label="Password *"
                  type="password"
                  placeholder="Minimum 8 characters"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  required
                />

                <p className="text-[10px] text-neutral-400 font-light leading-relaxed mt-1">
                  By registering, you consent to receive order updates, shipment tracking, and receipt notifications on WhatsApp.
                </p>

                <Button
                  variant="primary"
                  type="submit"
                  isLoading={isLoading}
                  className="w-full justify-center mt-2 uppercase tracking-wider text-xs py-3"
                >
                  Send Verification OTP
                </Button>
              </form>
            ) : (
              /* Step 2: Verify OTP and Register */
              <form onSubmit={handleFinalRegister} className="flex flex-col gap-4">
                <div className="text-center p-3 bg-cream/40 border border-gold/10 text-xs text-neutral-500 font-light rounded-sm mb-2">
                  To complete registration, please verify the 6-digit OTP code sent to <strong className="text-charcoal">{phone}</strong>.
                </div>
                
                <Input
                  label="Verification Code (OTP) *"
                  type="text"
                  maxLength={6}
                  placeholder="Enter 6-digit OTP"
                  value={otp}
                  onChange={(e) => setOtp(e.target.value.replace(/\D/g, "").slice(0, 6))}
                  required
                />

                <div className="flex justify-between items-center mt-1">
                  <button
                    type="button"
                    onClick={() => setOtpSent(false)}
                    className="text-[9px] uppercase font-bold text-neutral-400 hover:text-burgundy tracking-wider"
                  >
                    Modify Details
                  </button>
                  
                  <button
                    type="button"
                    disabled={resendCooldown > 0}
                    onClick={handleRequestOtp}
                    className={`text-[9px] uppercase font-bold tracking-wider ${
                      resendCooldown > 0 ? "text-neutral-300" : "text-neutral-400 hover:text-burgundy"
                    }`}
                  >
                    {resendCooldown > 0 ? `Resend in ${resendCooldown}s` : "Resend OTP"}
                  </button>
                </div>

                <Button
                  variant="primary"
                  type="submit"
                  isLoading={isLoading}
                  className="w-full justify-center mt-2 uppercase tracking-wider text-xs py-3"
                >
                  Verify & Register Account
                </Button>
              </form>
            )}

            {/* Login redirection */}
            <div className="text-center mt-8 pt-6 border-t border-neutral-100">
              <p className="text-xs text-neutral-500 font-light">
                Already registered?{" "}
                <Link href="/auth/login" className="font-bold text-burgundy hover:underline">
                  Login Here
                </Link>
              </p>
            </div>

          </div>
        </div>

      </main>

      <Footer />
    </>
  );
}
