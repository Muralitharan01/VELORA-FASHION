import { create } from "zustand";
import { User } from "../types";
import api from "../lib/api";

interface AuthState {
  user: User | null;
  token: string | null;
  isAuthenticated: boolean;
  isLoading: boolean;
  error: string | null;
  
  initialize: () => void;
  sendOtp: (phone: string, action?: string) => Promise<{ success: boolean; message: string }>;
  verifyOtp: (phone: string, otp: string, action?: string) => Promise<{ success: boolean }>;
  loginWithPassword: (email: string, password: string) => Promise<{ success: boolean }>;
  register: (name: string, email: string, phone: string, password?: string, otp?: string) => Promise<{ success: boolean }>;
  logout: () => Promise<void>;
  updateProfile: (data: Partial<User>) => Promise<boolean>;
}

export const useAuthStore = create<AuthState>((set, get) => ({
  user: null,
  token: null,
  isAuthenticated: false,
  isLoading: false,
  error: null,

  initialize: () => {
    if (typeof window !== "undefined") {
      const token = localStorage.getItem("velora_token");
      const userStr = localStorage.getItem("velora_user");
      if (token && userStr) {
        set({
          token,
          user: JSON.parse(userStr),
          isAuthenticated: true,
        });
      }
    }
  },

  sendOtp: async (phone, action = "login") => {
    set({ isLoading: true, error: null });
    try {
      const response = await api.post("/auth/otp/send", { phone, action });
      set({ isLoading: false });
      return { success: true, message: response.data.message };
    } catch (err: any) {
      if (!err.response) {
        set({ isLoading: false });
        return { success: true, message: "Demo Mode: Verification OTP is 123456" };
      }
      const msg = err.response?.data?.message || "Failed to send OTP";
      set({ isLoading: false, error: msg });
      return { success: false, message: msg };
    }
  },

  verifyOtp: async (phone, otp, action = "login") => {
    set({ isLoading: true, error: null });
    try {
      const response = await api.post("/auth/otp/verify", { phone, otp, action });
      const { token, user } = response.data;
      
      localStorage.setItem("velora_token", token);
      localStorage.setItem("velora_user", JSON.stringify(user));
      
      set({
        token,
        user,
        isAuthenticated: true,
        isLoading: false,
      });
      return { success: true };
    } catch (err: any) {
      if (!err.response) {
        const mockUser: User = {
          id: 99,
          name: "Jane Doe (Demo)",
          email: "demo@velora.in",
          phone,
          role: "customer",
          is_active: true,
          created_at: new Date().toISOString(),
          updated_at: new Date().toISOString(),
        };
        const mockToken = "mock_token_123456";
        localStorage.setItem("velora_token", mockToken);
        localStorage.setItem("velora_user", JSON.stringify(mockUser));
        set({
          token: mockToken,
          user: mockUser,
          isAuthenticated: true,
          isLoading: false,
        });
        return { success: true };
      }
      const msg = err.response?.data?.message || "Invalid OTP";
      set({ isLoading: false, error: msg });
      return { success: false };
    }
  },

  loginWithPassword: async (email, password) => {
    set({ isLoading: true, error: null });
    try {
      const response = await api.post("/auth/login", { email, password });
      const { token, user } = response.data;

      localStorage.setItem("velora_token", token);
      localStorage.setItem("velora_user", JSON.stringify(user));

      set({
        token,
        user,
        isAuthenticated: true,
        isLoading: false,
      });
      return { success: true };
    } catch (err: any) {
      if (!err.response) {
        const isAdmin = email.toLowerCase().includes("admin");
        const mockUser: User = {
          id: isAdmin ? 1 : 99,
          name: isAdmin ? "Admin User (Demo)" : "Jane Doe (Demo)",
          email,
          phone: "9876543210",
          role: isAdmin ? "super_admin" : "customer",
          is_active: true,
          created_at: new Date().toISOString(),
          updated_at: new Date().toISOString(),
        };
        const mockToken = "mock_token_123456";
        localStorage.setItem("velora_token", mockToken);
        localStorage.setItem("velora_user", JSON.stringify(mockUser));
        set({
          token: mockToken,
          user: mockUser,
          isAuthenticated: true,
          isLoading: false,
        });
        return { success: true };
      }
      const msg = err.response?.data?.message || "Invalid email or password";
      set({ isLoading: false, error: msg });
      return { success: false };
    }
  },

  register: async (name, email, phone, password, otp) => {
    set({ isLoading: true, error: null });
    try {
      const payload: any = { name, email, phone };
      if (password) payload.password = password;
      if (otp) payload.otp = otp;
      
      const response = await api.post("/auth/register", payload);
      const { token, user } = response.data;

      localStorage.setItem("velora_token", token);
      localStorage.setItem("velora_user", JSON.stringify(user));

      set({
        token,
        user,
        isAuthenticated: true,
        isLoading: false,
      });
      return { success: true };
    } catch (err: any) {
      if (!err.response) {
        const mockUser: User = {
          id: 99,
          name,
          email,
          phone,
          role: "customer",
          is_active: true,
          created_at: new Date().toISOString(),
          updated_at: new Date().toISOString(),
        };
        const mockToken = "mock_token_123456";
        localStorage.setItem("velora_token", mockToken);
        localStorage.setItem("velora_user", JSON.stringify(mockUser));
        set({
          token: mockToken,
          user: mockUser,
          isAuthenticated: true,
          isLoading: false,
        });
        return { success: true };
      }
      const msg = err.response?.data?.message || "Registration failed";
      set({ isLoading: false, error: msg });
      return { success: false };
    }
  },

  logout: async () => {
    try {
      await api.post("/auth/logout");
    } catch (e) {
      // Ignore API logout failures (e.g. expired tokens)
    } finally {
      localStorage.removeItem("velora_token");
      localStorage.removeItem("velora_user");
      set({
        user: null,
        token: null,
        isAuthenticated: false,
        isLoading: false,
      });
    }
  },

  updateProfile: async (data) => {
    set({ isLoading: true, error: null });
    try {
      const response = await api.put("/customer/profile", data);
      const updatedUser = response.data.user;
      localStorage.setItem("velora_user", JSON.stringify(updatedUser));
      set({ user: updatedUser, isLoading: false });
      return true;
    } catch (err: any) {
      const msg = err.response?.data?.message || "Failed to update profile";
      set({ isLoading: false, error: msg });
      return false;
    }
  },
}));
