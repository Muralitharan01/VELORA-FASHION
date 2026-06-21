import { create } from "zustand";
import { Product } from "../types";
import api from "../lib/api";
import { useAuthStore } from "./authStore";

interface WishlistState {
  items: { id: number; product: Product }[];
  isLoading: boolean;
  
  fetchWishlist: () => Promise<void>;
  toggleWishlist: (product: Product) => Promise<boolean>;
  isWishlisted: (productId: number) => boolean;
}

export const useWishlistStore = create<WishlistState>((set, get) => ({
  items: [],
  isLoading: false,

  fetchWishlist: async () => {
    const isAuthenticated = useAuthStore.getState().isAuthenticated;
    if (!isAuthenticated) {
      // For guest, keep empty or load from localStorage if desired
      if (typeof window !== "undefined") {
        const guestWishlist = localStorage.getItem("velora_wishlist");
        set({ items: guestWishlist ? JSON.parse(guestWishlist) : [] });
      }
      return;
    }

    set({ isLoading: true });
    try {
      const response = await api.get("/wishlist");
      // The backend returns user's wishlist items
      set({ items: response.data.wishlist || [], isLoading: false });
    } catch (err) {
      console.error("Failed to fetch wishlist", err);
      set({ isLoading: false });
    }
  },

  toggleWishlist: async (product) => {
    const isAuthenticated = useAuthStore.getState().isAuthenticated;

    if (!isAuthenticated) {
      // Handle local guest wishlist toggle
      const currentItems = [...get().items];
      const index = currentItems.findIndex((item) => item.product.id === product.id);
      let added = false;

      if (index > -1) {
        currentItems.splice(index, 1);
      } else {
        currentItems.push({ id: Math.floor(Math.random() * 100000), product });
        added = true;
      }

      if (typeof window !== "undefined") {
        localStorage.setItem("velora_wishlist", JSON.stringify(currentItems));
      }
      set({ items: currentItems });
      return added;
    }

    set({ isLoading: true });
    try {
      const response = await api.post(`/wishlist/toggle`, { product_id: product.id });
      // The API returns whether it was added or removed
      const { status } = response.data; // e.g. 'added' or 'removed'
      
      // Re-fetch or update local state
      await get().fetchWishlist();
      set({ isLoading: false });
      return status === "added";
    } catch (err) {
      console.error("Failed to toggle wishlist", err);
      set({ isLoading: false });
      return false;
    }
  },

  isWishlisted: (productId) => {
    return get().items.some((item) => item.product && item.product.id === productId);
  },
}));
