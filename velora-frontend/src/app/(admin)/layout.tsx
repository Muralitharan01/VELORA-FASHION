"use client";

import React, { useState, useEffect } from "react";
import Link from "next/link";
import { usePathname, useRouter } from "next/navigation";
import {
  LayoutDashboard,
  ShoppingBag,
  FolderTree,
  FileSpreadsheet,
  Users,
  Ticket,
  MessageSquare,
  Settings,
  LogOut,
  Menu,
  X,
  UserCheck
} from "lucide-react";
import { useAuthStore } from "../../store/authStore";
import { Toaster, toast } from "react-hot-toast";

export default function AdminLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  const router = useRouter();
  const pathname = usePathname();
  const { user, isAuthenticated, logout, initialize } = useAuthStore();
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const [checkingAuth, setCheckingAuth] = useState(true);

  useEffect(() => {
    initialize();
  }, [initialize]);

  useEffect(() => {
    // Basic auth check: redirect to /admin/login if not logged in
    // or if the logged-in user is not an admin/staff
    if (pathname !== "/admin/login") {
      const token = localStorage.getItem("velora_token");
      const userStr = localStorage.getItem("velora_user");
      
      if (!token || !userStr) {
        router.push("/admin/login");
      } else {
        const parsedUser = JSON.parse(userStr);
        // Roles allowed: super_admin, admin, manager, staff
        const isStaff = ["super_admin", "admin", "manager", "staff"].includes(parsedUser.role);
        if (!isStaff) {
          toast.error("Access denied. Admin credentials required.");
          router.push("/");
        } else {
          setCheckingAuth(false);
        }
      }
    } else {
      setCheckingAuth(false);
    }
  }, [pathname, isAuthenticated, user, router]);

  const handleLogout = async () => {
    await logout();
    toast.success("Logged out successfully");
    router.push("/admin/login");
  };

  if (checkingAuth) {
    return (
      <div className="min-h-screen bg-neutral-900 flex items-center justify-center text-gold font-display text-lg uppercase tracking-widest animate-pulse">
        Initializing Secure Panel...
      </div>
    );
  }

  // If path is login, don't show the dashboard shell sidebar
  if (pathname === "/admin/login") {
    return (
      <div className="min-h-screen bg-neutral-950 flex flex-col justify-center">
        {children}
      </div>
    );
  }

  const menuItems = [
    { name: "Dashboard", href: "/admin/dashboard", icon: LayoutDashboard },
    { name: "Products", href: "/admin/products", icon: ShoppingBag },
    { name: "Categories", href: "/admin/categories", icon: FolderTree },
    { name: "Orders", href: "/admin/orders", icon: FileSpreadsheet },
    { name: "Customers", href: "/admin/customers", icon: Users },
    { name: "Coupons", href: "/admin/coupons", icon: Ticket },
    { name: "Reviews", href: "/admin/reviews", icon: MessageSquare },
    { name: "Settings", href: "/admin/settings", icon: Settings },
  ];

  return (
    <>
      <Toaster position="top-right" toastOptions={{ style: { fontFamily: "var(--font-inter)" } }} />
      
      <div className="min-h-screen bg-neutral-100 flex flex-col md:flex-row">
        {/* Mobile Header */}
        <header className="md:hidden bg-neutral-900 text-white border-b border-gold/10 px-4 py-3 flex items-center justify-between">
          <Link href="/admin/dashboard" className="flex items-center gap-2">
            <span className="font-display text-xl font-bold tracking-widest text-gold">
              VELORA ADMIN
            </span>
          </Link>
          <button
            onClick={() => setSidebarOpen(!sidebarOpen)}
            className="text-white hover:text-gold transition-colors"
          >
            {sidebarOpen ? <X size={20} /> : <Menu size={20} />}
          </button>
        </header>

        {/* Sidebar Navigation */}
        <aside
          className={`fixed inset-y-0 left-0 z-30 w-64 bg-neutral-900 text-white transform md:translate-x-0 transition-transform duration-300 ease-in-out border-r border-gold/10 flex flex-col ${
            sidebarOpen ? "translate-x-0" : "-translate-x-full"
          } md:relative`}
        >
          {/* Sidebar Brand Logo */}
          <div className="px-6 py-6 border-b border-neutral-800 flex items-center justify-between">
            <span className="font-display text-2xl font-bold tracking-widest text-gold">
              VELORA
            </span>
            <span className="text-[9px] bg-gold/10 text-gold border border-gold/20 font-bold px-2 py-0.5 rounded uppercase">
              Control
            </span>
          </div>

          {/* Navigation Links */}
          <nav className="flex-1 px-4 py-6 flex flex-col gap-1.5 overflow-y-auto">
            {menuItems.map((item) => {
              const Icon = item.icon;
              const isActive = pathname === item.href;
              
              return (
                <Link
                  key={item.name}
                  href={item.href}
                  onClick={() => setSidebarOpen(false)}
                  className={`flex items-center gap-3.5 px-4 py-3 text-xs uppercase tracking-widest font-semibold transition-all duration-300 rounded ${
                    isActive
                      ? "bg-gold text-neutral-900"
                      : "text-neutral-400 hover:bg-neutral-800 hover:text-white"
                  }`}
                >
                  <Icon size={16} />
                  {item.name}
                </Link>
              );
            })}
          </nav>

          {/* Admin Details & Logout */}
          <div className="p-4 border-t border-neutral-800 flex flex-col gap-3">
            {user && (
              <div className="flex items-center gap-3 px-2 py-1.5">
                <UserCheck size={18} className="text-gold" />
                <div className="flex flex-col">
                  <span className="text-xs font-bold text-neutral-200 line-clamp-1">{user.name}</span>
                  <span className="text-[9px] uppercase tracking-wider text-neutral-400 font-semibold mt-0.5">
                    {user.role?.replace("_", " ") || "Staff"}
                  </span>
                </div>
              </div>
            )}
            
            <button
              onClick={handleLogout}
              className="flex items-center justify-center gap-2 w-full py-2.5 bg-red-950/20 border border-red-900/30 text-red-400 text-xs font-semibold uppercase tracking-widest hover:bg-red-900/20 hover:text-red-300 transition-all duration-300"
            >
              <LogOut size={14} />
              Logout
            </button>
          </div>
        </aside>

        {/* Backdrop for mobile navigation */}
        {sidebarOpen && (
          <div
            onClick={() => setSidebarOpen(false)}
            className="md:hidden fixed inset-0 z-20 bg-neutral-950/40 backdrop-blur-xs"
          />
        )}

        {/* Dashboard Content Container */}
        <main className="flex-1 flex flex-col p-6 lg:p-8 min-w-0">
          {children}
        </main>
      </div>
    </>
  );
}
