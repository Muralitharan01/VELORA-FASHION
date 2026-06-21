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
import { KeyRound, Smartphone, Mail, Lock, Sparkles } from "lucide-react";

export default function LoginPage() {
  const router = useRouter();
  const { loginWithPassword, sendOtp, verifyOtp, isLoading } = useAuthStore();

  const [loginMethod, setLoginMethod] = useState<"otp" | "password">("otp");
  
  // Password login states
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");

  // OTP login states
  const [phone, setPhone] = useState("");
  const [otp, setOtp] = useState("");
  const [otpSent, setOtpSent] = useState(false);
  const [resendCooldown, setResendCooldown] = useState(0);

  const handlePasswordLogin = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!email || !password) {
      toast.error("Please enter your email and password.");
      return;
    }

    const { success } = await loginWithPassword(email, password);
    if (success) {
      toast.success("Welcome back to VELORA!");
      router.push("/");
    } else {
      toast.error("Invalid email/phone or password.");
    }
  };

  const handleSendOtp = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!phone || phone.length !== 10) {
      toast.error("Please enter a valid 10-digit mobile number.");
      return;
    }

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
      toast.success(message || "Verification OTP sent successfully!");
    } else {
      toast.error(message || "Failed to send OTP.");
    }
  };

  const handleVerifyOtp = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!otp || otp.length !== 6) {
      toast.error("Please enter the 6-digit OTP code.");
      return;
    }

    const { success } = await verifyOtp(phone, otp);
    if (success) {
      toast.success("Logged in successfully!");
      router.push("/");
    } else {
      toast.error("Invalid or expired OTP code.");
    }
  };

  const handleGoogleLogin = () => {
    toast.success("Google Login Integration coming soon!");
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
            src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=800&q=80"
            alt="Velora Leggings Editorial"
            className="absolute inset-0 w-full h-full object-cover opacity-85 scale-105 hover:scale-100 transition-transform duration-700 ease-out"
          />
          <div className="z-20">
            <span className="text-[10px] uppercase font-bold tracking-[0.3em] text-gold">VELORA COUTURE</span>
          </div>
          
          <div className="z-20 max-w-md">
            <h2 className="font-display text-4xl lg:text-5xl font-light tracking-wide uppercase leading-tight mb-4">
              Elegance <br /> In Motion
            </h2>
            <p className="text-sm font-light text-neutral-300 leading-relaxed">
              Join the inner circle. Experience premium women's leggings engineered with organic combed cotton and zero friction comfort.
            </p>
          </div>

          <div className="z-20 text-[9px] uppercase tracking-widest text-neutral-400">
            &copy; {new Date().getFullYear()} VELORA Premium Leggings.
          </div>
        </div>

        {/* Right Side: Form Block */}
        <div className="w-full md:w-1/2 flex flex-col justify-center py-12 px-6 sm:px-12 lg:px-20 bg-white">
          <div className="max-w-md w-full mx-auto">
            
            {/* Header */}
            <div className="mb-8">
              <span className="text-[10px] uppercase tracking-[0.25em] text-gold font-bold mb-1.5 block">
                Member Entrance
              </span>
              <h1 className="font-display text-3xl font-light text-burgundy uppercase tracking-wider">
                Welcome Back
              </h1>
              <p className="text-xs text-neutral-400 font-light mt-1.5">
                Sign in to manage orders, track delivery and save items.
              </p>
            </div>

            {/* Toggle Tabs */}
            <div className="flex border-b border-gold/15 mb-6">
              <button
                onClick={() => {
                  setLoginMethod("otp");
                  setOtpSent(false);
                }}
                className={`flex-1 text-center text-xs uppercase tracking-widest font-bold pb-2.5 border-b-2 transition-all duration-300 ${
                  loginMethod === "otp"
                    ? "text-burgundy border-burgundy"
                    : "text-neutral-400 border-transparent hover:text-charcoal"
                }`}
              >
                Phone OTP
              </button>
              <button
                onClick={() => {
                  setLoginMethod("password");
                  setOtpSent(false);
                }}
                className={`flex-1 text-center text-xs uppercase tracking-widest font-bold pb-2.5 border-b-2 transition-all duration-300 ${
                  loginMethod === "password"
                    ? "text-burgundy border-burgundy"
                    : "text-neutral-400 border-transparent hover:text-charcoal"
                }`}
              >
                Password Login
              </button>
            </div>

            {/* Phone OTP Login */}
            {loginMethod === "otp" && (
              <div className="flex flex-col gap-4">
                {!otpSent ? (
                  <form onSubmit={handleSendOtp} className="flex flex-col gap-4">
                    <Input
                      label="Mobile Number"
                      type="tel"
                      placeholder="10-digit mobile number"
                      value={phone}
                      onChange={(e) => setPhone(e.target.value.replace(/\D/g, "").slice(0, 10))}
                      required
                    />
                    <Button
                      variant="primary"
                      type="submit"
                      isLoading={isLoading}
                      className="w-full justify-center mt-2 uppercase tracking-wider text-xs py-3"
                    >
                      Request OTP Code
                    </Button>
                  </form>
                ) : (
                  <form onSubmit={handleVerifyOtp} className="flex flex-col gap-4">
                    <div className="text-center p-3 bg-cream/40 border border-gold/10 text-xs text-neutral-500 font-light rounded-sm">
                      We sent a 6-digit OTP code to <strong className="text-charcoal">{phone}</strong>.
                    </div>
                    <Input
                      label="Verification Code (OTP)"
                      type="text"
                      maxLength={6}
                      placeholder="Enter 6-digit code"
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
                        Change Number
                      </button>
                      
                      <button
                        type="button"
                        disabled={resendCooldown > 0}
                        onClick={handleSendOtp}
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
                      Verify & Log In
                    </Button>
                  </form>
                )}
              </div>
            )}

            {/* Email/Password Login */}
            {loginMethod === "password" && (
              <form onSubmit={handlePasswordLogin} className="flex flex-col gap-4">
                <Input
                  label="Email or Mobile Number"
                  type="text"
                  placeholder="E.g. jane@example.com"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  required
                />
                <Input
                  label="Password"
                  type="password"
                  placeholder="Enter your password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  required
                />
                
                <Link
                  href="/auth/forgot-password"
                  className="text-[9px] uppercase font-bold tracking-widest text-neutral-400 hover:text-burgundy text-right self-end mt-1"
                >
                  Forgot Password?
                </Link>

                <Button
                  variant="primary"
                  type="submit"
                  isLoading={isLoading}
                  className="w-full justify-center mt-2 uppercase tracking-wider text-xs py-3"
                >
                  Log In
                </Button>
              </form>
            )}

            {/* Third Party Auth Section */}
            <div className="mt-6 flex flex-col gap-3">
              <div className="relative flex items-center justify-center my-3">
                <div className="absolute inset-0 flex items-center"><div className="w-full border-t border-neutral-100"></div></div>
                <span className="relative px-3 bg-white text-[9px] uppercase tracking-widest text-neutral-400">Or continue with</span>
              </div>

              <button
                type="button"
                onClick={handleGoogleLogin}
                className="w-full flex items-center justify-center gap-3 border border-neutral-200 hover:border-charcoal py-2.5 px-4 text-xs font-semibold text-charcoal hover:bg-neutral-50 transition-all duration-200 rounded-sm"
              >
                <svg className="h-4 w-4" viewBox="0 0 24 24">
                  <path fill="#EA4335" d="M12.24 10.285V14.4h6.887c-.648 2.41-2.519 4.114-5.123 4.114-3.5 0-6.337-2.87-6.337-6.4s2.837-6.4 6.337-6.4c1.5 0 2.87.514 3.96 1.4L21 4.22c-2.37-2.1-5.46-3.42-8.76-3.42C5.92 1 1 5.92 1 12s4.92 11 11.24 11c6.6 0 10.74-4.5 10.74-11 0-.771-.09-1.328-.214-1.715H12.24z"/>
                </svg>
                Google Authenticate
              </button>
            </div>

            {/* Register redirection */}
            <div className="text-center mt-8 pt-6 border-t border-neutral-100">
              <p className="text-xs text-neutral-500 font-light">
                New to VELORA?{" "}
                <Link href="/auth/register" className="font-bold text-burgundy hover:underline">
                  Create Member Account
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
