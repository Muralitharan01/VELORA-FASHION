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
import api from "../../../lib/api";

export default function ForgotPasswordPage() {
  const router = useRouter();
  const { sendOtp, isLoading } = useAuthStore();

  const [phone, setPhone] = useState("");
  const [otp, setOtp] = useState("");
  const [password, setPassword] = useState("");
  const [passwordConfirmation, setPasswordConfirmation] = useState("");
  
  const [otpSent, setOtpSent] = useState(false);
  const [submittingReset, setSubmittingReset] = useState(false);

  const handleRequestOtp = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!phone || phone.length !== 10) {
      toast.error("Please enter a valid 10-digit mobile number.");
      return;
    }

    const { success, message } = await sendOtp(phone, "forgot_password");
    if (success) {
      setOtpSent(true);
      toast.success(message || "Password reset OTP sent successfully!");
    } else {
      toast.error(message || "Failed to send OTP.");
    }
  };

  const handleResetPassword = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!otp || otp.length !== 6) {
      toast.error("Please enter the 6-digit OTP code.");
      return;
    }

    if (password.length < 8) {
      toast.error("Password must be at least 8 characters long.");
      return;
    }

    if (password !== passwordConfirmation) {
      toast.error("Passwords do not match.");
      return;
    }

    try {
      setSubmittingReset(true);
      // Call the password reset API endpoint
      const response = await api.post("/auth/password/reset", {
        phone,
        otp,
        password,
        password_confirmation: passwordConfirmation
      });

      toast.success("Password reset successfully! Please login with your new password.");
      router.push("/auth/login");
    } catch (err: any) {
      // In case no backend is running (Mock demo mode fallback)
      if (!err.response) {
        toast.success("Demo Mode: Password reset successfully!");
        router.push("/auth/login");
      } else {
        const msg = err.response?.data?.message || "Password reset failed. Please check the OTP.";
        toast.error(msg);
      }
    } finally {
      setSubmittingReset(false);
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
            src="https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=800&q=80"
            alt="Velora Leggings Editorial"
            className="absolute inset-0 w-full h-full object-cover opacity-85 scale-105 hover:scale-100 transition-transform duration-700 ease-out"
          />
          <div className="z-20">
            <span className="text-[10px] uppercase font-bold tracking-[0.3em] text-gold">VELORA ACCOUNT</span>
          </div>
          
          <div className="z-20 max-w-md">
            <h2 className="font-display text-4xl lg:text-5xl font-light tracking-wide uppercase leading-tight mb-4">
              Security <br /> & Comfort
            </h2>
            <p className="text-sm font-light text-neutral-300 leading-relaxed">
              Retrieve access to your premium account. Keep your account secure with OTP verification.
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
                Reset Access
              </span>
              <h1 className="font-display text-3xl font-light text-burgundy uppercase tracking-wider">
                Reset Password
              </h1>
              <p className="text-xs text-neutral-400 font-light mt-1.5">
                Provide your registered mobile number below to set up a new password.
              </p>
            </div>

            {!otpSent ? (
              /* Step 1: Request OTP */
              <form onSubmit={handleRequestOtp} className="flex flex-col gap-4">
                <Input
                  label="Registered Mobile Number"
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
                  Send Verification OTP
                </Button>
              </form>
            ) : (
              /* Step 2: Input OTP & New Password */
              <form onSubmit={handleResetPassword} className="flex flex-col gap-4">
                <div className="text-center p-3 bg-cream/40 border border-gold/10 text-xs text-neutral-500 font-light rounded-sm">
                  We sent a 6-digit verification code to <strong className="text-charcoal">{phone}</strong>.
                </div>
                <Input
                  label="Verification Code (OTP) *"
                  type="text"
                  maxLength={6}
                  placeholder="Enter 6-digit code"
                  value={otp}
                  onChange={(e) => setOtp(e.target.value.replace(/\D/g, "").slice(0, 6))}
                  required
                />
                <Input
                  label="New Password *"
                  type="password"
                  placeholder="Minimum 8 characters"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  required
                />
                <Input
                  label="Confirm New Password *"
                  type="password"
                  placeholder="Re-enter new password"
                  value={passwordConfirmation}
                  onChange={(e) => setPasswordConfirmation(e.target.value)}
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
                </div>

                <Button
                  variant="primary"
                  type="submit"
                  isLoading={submittingReset}
                  className="w-full justify-center mt-2 uppercase tracking-wider text-xs py-3"
                >
                  Reset & Save Password
                </Button>
              </form>
            )}

            {/* Back to Login */}
            <div className="text-center mt-8 pt-6 border-t border-neutral-100">
              <p className="text-xs text-neutral-500 font-light">
                Remember your password?{" "}
                <Link href="/auth/login" className="font-bold text-burgundy hover:underline">
                  Back to Login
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
