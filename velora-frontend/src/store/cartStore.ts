import { create } from "zustand";
import { CartItem, Product, ProductVariant } from "../types";
import api from "../lib/api";
import { useAuthStore } from "./authStore";

interface CartState {
  items: CartItem[];
  isLoading: boolean;
  isOpen: boolean; // Controls CartDrawer visibility
  
  setIsOpen: (isOpen: boolean) => void;
  fetchCart: () => Promise<void>;
  addItem: (product: Product, quantity: number, variant?: ProductVariant) => Promise<void>;
  updateQuantity: (itemId: number, quantity: number) => Promise<void>;
  removeItem: (itemId: number) => Promise<void>;
  clearCart: () => Promise<void>;
  syncLocalCart: () => Promise<void>;
  getCartTotal: () => number;
  getCartCount: () => number;
}

export const useCartStore = create<CartState>((set, get) => ({
  items: [],
  isLoading: false,
  isOpen: false,

  setIsOpen: (isOpen) => set({ isOpen }),

  fetchCart: async () => {
    const isAuthenticated = useAuthStore.getState().isAuthenticated;
    set({ isLoading: true });

    if (isAuthenticated) {
      try {
        const response = await api.get("/cart");
        set({ items: response.data.items || [], isLoading: false });
      } catch (err) {
        console.error("Failed to fetch cart from server:", err);
        set({ isLoading: false });
      }
    } else {
      // Fetch from local storage for guests
      if (typeof window !== "undefined") {
        const localCart = localStorage.getItem("velora_cart");
        set({ items: localCart ? JSON.parse(localCart) : [], isLoading: false });
      } else {
        set({ isLoading: false });
      }
    }
  },

  addItem: async (product, quantity, variant) => {
    const isAuthenticated = useAuthStore.getState().isAuthenticated;
    const price = variant && variant.additional_price 
      ? (parseFloat(product.selling_price) + parseFloat(variant.additional_price)).toString()
      : product.selling_price;

    if (isAuthenticated) {
      set({ isLoading: true });
      try {
        const response = await api.post("/cart/items", {
          product_id: product.id,
          variant_id: variant?.id,
          quantity,
          price,
        });
        set({ items: response.data.items, isLoading: false, isOpen: true });
      } catch (err) {
        console.error("Failed to add to server cart:", err);
        set({ isLoading: false });
      }
    } else {
      // Local guest cart
      const currentItems = [...get().items];
      const existingItemIndex = currentItems.findIndex(
        (item) => item.product_id === product.id && item.variant_id === variant?.id
      );

      if (existingItemIndex > -1) {
        currentItems[existingItemIndex].quantity += quantity;
        currentItems[existingItemIndex].subtotal = 
          currentItems[existingItemIndex].quantity * parseFloat(price);
      } else {
        const newItem: CartItem = {
          id: Math.floor(Math.random() * 100000), // temp local id
          cart_id: 0,
          product_id: product.id,
          variant_id: variant?.id,
          quantity,
          price,
          subtotal: quantity * parseFloat(price),
          product,
          variant,
        };
        currentItems.push(newItem);
      }

      if (typeof window !== "undefined") {
        localStorage.setItem("velora_cart", JSON.stringify(currentItems));
      }
      set({ items: currentItems, isOpen: true });
    }
  },

  updateQuantity: async (itemId, quantity) => {
    if (quantity <= 0) {
      await get().removeItem(itemId);
      return;
    }

    const isAuthenticated = useAuthStore.getState().isAuthenticated;

    if (isAuthenticated) {
      set({ isLoading: true });
      try {
        const response = await api.put(`/cart/items/${itemId}`, { quantity });
        set({ items: response.data.items, isLoading: false });
      } catch (err) {
        console.error("Failed to update server cart quantity:", err);
        set({ isLoading: false });
      }
    } else {
      const currentItems = get().items.map((item) => {
        if (item.id === itemId) {
          const updatedQty = quantity;
          return {
            ...item,
            quantity: updatedQty,
            subtotal: updatedQty * parseFloat(item.price),
          };
        }
        return item;
      });

      if (typeof window !== "undefined") {
        localStorage.setItem("velora_cart", JSON.stringify(currentItems));
      }
      set({ items: currentItems });
    }
  },

  removeItem: async (itemId) => {
    const isAuthenticated = useAuthStore.getState().isAuthenticated;

    if (isAuthenticated) {
      set({ isLoading: true });
      try {
        const response = await api.delete(`/cart/items/${itemId}`);
        set({ items: response.data.items, isLoading: false });
      } catch (err) {
        console.error("Failed to remove item from server cart:", err);
        set({ isLoading: false });
      }
    } else {
      const currentItems = get().items.filter((item) => item.id !== itemId);
      if (typeof window !== "undefined") {
        localStorage.setItem("velora_cart", JSON.stringify(currentItems));
      }
      set({ items: currentItems });
    }
  },

  clearCart: async () => {
    const isAuthenticated = useAuthStore.getState().isAuthenticated;

    if (isAuthenticated) {
      set({ isLoading: true });
      try {
        await api.delete("/cart");
        set({ items: [], isLoading: false });
      } catch (err) {
        console.error("Failed to clear server cart:", err);
        set({ isLoading: false });
      }
    } else {
      if (typeof window !== "undefined") {
        localStorage.removeItem("velora_cart");
      }
      set({ items: [] });
    }
  },

  syncLocalCart: async () => {
    const isAuthenticated = useAuthStore.getState().isAuthenticated;
    if (!isAuthenticated) return;

    if (typeof window !== "undefined") {
      const localCart = localStorage.getItem("velora_cart");
      if (localCart) {
        const parsedItems = JSON.parse(localCart);
        if (parsedItems.length > 0) {
          try {
            // Push local cart items to server in bulk or sequential
            // The backend /cart/sync endpoint can handle this or we send them
            await api.post("/cart/sync", {
              items: parsedItems.map((item: any) => ({
                product_id: item.product_id,
                variant_id: item.variant_id,
                quantity: item.quantity,
              })),
            });
            localStorage.removeItem("velora_cart");
            await get().fetchCart();
          } catch (e) {
            console.error("Failed to sync local cart with server", e);
          }
        }
      }
    }
  },

  getCartTotal: () => {
    return get().items.reduce((total, item) => total + (parseFloat(item.price) * item.quantity), 0);
  },

  getCartCount: () => {
    return get().items.reduce((count, item) => count + item.quantity, 0);
  },
}));
