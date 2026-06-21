"use client";

import React, { useState, useEffect } from "react";
import { Plus, Edit, Trash2, Check, X, Tag, Star } from "lucide-react";
import Button from "../../../../components/ui/Button";
import Input from "../../../../components/ui/Input";
import Modal from "../../../../components/ui/Modal";
import Badge from "../../../../components/ui/Badge";
import { Product } from "../../../../types";
import { formatPrice } from "../../../../lib/utils";
import api from "../../../../lib/api";
import { toast } from "react-hot-toast";

const MOCK_PRODUCTS: Product[] = [
  {
    id: 1,
    category_id: 1,
    name: "Classic Linen Co-ord Set",
    slug: "classic-linen-co-ord-set",
    sku: "VLR-LN-001",
    brand: "Velora",
    short_description: "Relaxed fit linen co-ord set featuring a classic notch collar shirt and drawstring trousers.",
    mrp: "4999.00",
    selling_price: "3499.00",
    discount_percentage: "30.00",
    discount_amount: "1500.00",
    stock: 25,
    thumbnail: "https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80",
    is_active: true,
    is_featured: true,
    is_new_arrival: true,
    is_trending: false,
    is_best_seller: true,
    rating_average: "4.80",
    rating_count: 12,
    view_count: 154,
    created_at: new Date().toISOString(),
    updated_at: new Date().toISOString(),
    category: { id: 1, name: "Co-ord Sets", slug: "co-ord-sets", sort_order: 0, is_active: true, created_at: "", updated_at: "" }
  },
  {
    id: 2,
    category_id: 2,
    name: "Mulberry Silk Slip Dress",
    slug: "mulberry-silk-slip-dress",
    sku: "VLR-SL-002",
    brand: "Velora",
    short_description: "Premium pure silk slip dress with delicate adjustable straps and a fluid cowl neckline.",
    mrp: "7999.00",
    selling_price: "5999.00",
    discount_percentage: "25.00",
    discount_amount: "2000.00",
    stock: 15,
    thumbnail: "https://images.unsplash.com/photo-1485968579580-b6d095142e6e?auto=format&fit=crop&w=600&q=80",
    is_active: true,
    is_featured: true,
    is_new_arrival: false,
    is_trending: true,
    is_best_seller: false,
    rating_average: "4.90",
    rating_count: 8,
    view_count: 243,
    created_at: new Date().toISOString(),
    updated_at: new Date().toISOString(),
    category: { id: 2, name: "Dresses", slug: "dresses", sort_order: 0, is_active: true, created_at: "", updated_at: "" }
  }
];

export default function AdminProductsPage() {
  const [products, setProducts] = useState<Product[]>(MOCK_PRODUCTS);
  const [loading, setLoading] = useState(true);
  
  // Modal states
  const [modalOpen, setModalOpen] = useState(false);
  const [editingProduct, setEditingProduct] = useState<Product | null>(null);
  
  // Form values
  const [name, setName] = useState("");
  const [sku, setSku] = useState("");
  const [mrp, setMrp] = useState("");
  const [sellingPrice, setSellingPrice] = useState("");
  const [stock, setStock] = useState("");
  const [thumbnail, setThumbnail] = useState("");
  const [shortDesc, setShortDesc] = useState("");

  const fetchProducts = async () => {
    try {
      setLoading(true);
      const response = await api.get("/admin/products");
      if (response.data && response.data.products) {
        setProducts(response.data.products);
      }
    } catch (err) {
      console.log("Using local mock products list");
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchProducts();
  }, []);

  const openCreateModal = () => {
    setEditingProduct(null);
    setName("");
    setSku("");
    setMrp("");
    setSellingPrice("");
    setStock("");
    setThumbnail("");
    setShortDesc("");
    setModalOpen(true);
  };

  const openEditModal = (product: Product) => {
    setEditingProduct(product);
    setName(product.name);
    setSku(product.sku);
    setMrp(product.mrp);
    setSellingPrice(product.selling_price);
    setStock(product.stock.toString());
    setThumbnail(product.thumbnail_url || product.thumbnail || "");
    setShortDesc(product.short_description || "");
    setModalOpen(true);
  };

  const handleSaveProduct = async (e: React.FormEvent) => {
    e.preventDefault();

    const discountPercentage = mrp && sellingPrice 
      ? ((parseFloat(mrp) - parseFloat(sellingPrice)) / parseFloat(mrp)) * 100 
      : 0;

    const payload = {
      name,
      slug: name.toLowerCase().replace(/[^a-z0-9]+/g, "-"),
      sku,
      mrp,
      selling_price: sellingPrice,
      discount_percentage: discountPercentage.toFixed(2),
      discount_amount: (parseFloat(mrp) - parseFloat(sellingPrice)).toFixed(2),
      stock: parseInt(stock),
      thumbnail,
      short_description: shortDesc,
      category_id: 1, // default
    };

    try {
      if (editingProduct) {
        await api.put(`/admin/products/${editingProduct.id}`, payload);
        toast.success("Product updated successfully!");
      } else {
        await api.post("/admin/products", payload);
        toast.success("Product created successfully!");
      }
      fetchProducts();
      setModalOpen(false);
    } catch (err) {
      // Offline local simulation
      if (editingProduct) {
        setProducts(prev => prev.map(p => p.id === editingProduct.id ? { ...p, ...payload, stock: parseInt(stock) } : p));
        toast.success("Updated product locally (Simulation)");
      } else {
        const newProduct: Product = {
          id: Math.floor(Math.random() * 100000),
          category_id: 1,
          name,
          slug: payload.slug,
          sku,
          brand: "Velora",
          mrp,
          selling_price: sellingPrice,
          discount_percentage: payload.discount_percentage,
          discount_amount: payload.discount_amount,
          stock: parseInt(stock),
          thumbnail,
          is_active: true,
          is_featured: false,
          is_new_arrival: true,
          is_trending: false,
          is_best_seller: false,
          rating_average: "0.00",
          rating_count: 0,
          view_count: 0,
          created_at: new Date().toISOString(),
          updated_at: new Date().toISOString(),
        };
        setProducts(prev => [newProduct, ...prev]);
        toast.success("Created product locally (Simulation)");
      }
      setModalOpen(false);
    }
  };

  const handleDeleteProduct = async (id: number) => {
    if (!confirm("Are you sure you want to delete this product?")) return;
    
    try {
      await api.delete(`/admin/products/${id}`);
      toast.success("Product deleted!");
      fetchProducts();
    } catch (err) {
      // Local simulation
      setProducts(prev => prev.filter(p => p.id !== id));
      toast.success("Product deleted locally (Simulation)");
    }
  };

  return (
    <div className="flex flex-col gap-8 w-full flex-1">
      {/* Header */}
      <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gold/10 pb-4 gap-4">
        <div>
          <h1 className="font-display text-3xl font-light text-burgundy uppercase tracking-wide">
            Product Management
          </h1>
          <p className="text-xs text-neutral-400 font-light mt-1">
            Create, update, and manage your inventory details.
          </p>
        </div>
        <Button variant="primary" onClick={openCreateModal} className="flex items-center gap-1.5">
          <Plus size={16} />
          Add Product
        </Button>
      </div>

      {/* Table grid */}
      <div className="bg-white border border-gold/10 p-6 shadow-sm overflow-hidden">
        <div className="overflow-x-auto w-full">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="border-b border-gold/10 text-[10px] uppercase tracking-widest text-neutral-400 font-bold">
                <th className="pb-3.5 pl-2">Product Details</th>
                <th className="pb-3.5">SKU</th>
                <th className="pb-3.5">Stock</th>
                <th className="pb-3.5 text-right">MRP</th>
                <th className="pb-3.5 text-right">Selling Price</th>
                <th className="pb-3.5 pr-2 text-right">Actions</th>
              </tr>
            </thead>
            <tbody>
              {loading ? (
                <tr>
                  <td colSpan={6} className="py-8 text-center text-xs text-neutral-400">
                    Loading inventory...
                  </td>
                </tr>
              ) : products.length === 0 ? (
                <tr>
                  <td colSpan={6} className="py-8 text-center text-xs text-neutral-400">
                    No products found.
                  </td>
                </tr>
              ) : (
                products.map((prod) => {
                  const hasDiscount = parseFloat(prod.discount_percentage) > 0;
                  const thumb = prod.thumbnail_url || prod.thumbnail || "/logo.jpg";
                  return (
                    <tr key={prod.id} className="border-b border-charcoal/5 last:border-b-0 hover:bg-neutral-50 transition-colors">
                      {/* Image & Title */}
                      <td className="py-4 pl-2">
                        <div className="flex items-center gap-3">
                          <div className="relative w-10 aspect-[3/4] bg-cream-light border border-gold/5 flex-shrink-0">
                            <img src={thumb} alt={prod.name} className="object-cover w-full h-full" />
                          </div>
                          <div className="flex flex-col">
                            <span className="text-xs font-semibold text-charcoal">{prod.name}</span>
                            <span className="text-[10px] text-neutral-400 font-light mt-0.5 uppercase">
                              {prod.category?.name || "Apparel"}
                            </span>
                          </div>
                        </div>
                      </td>

                      {/* SKU */}
                      <td className="py-4 text-xs font-light text-neutral-600">{prod.sku}</td>

                      {/* Stock */}
                      <td className="py-4 text-xs">
                        <span className={`font-semibold ${prod.stock <= 5 ? "text-red-600" : "text-neutral-700"}`}>
                          {prod.stock} Units
                        </span>
                      </td>

                      {/* MRP */}
                      <td className="py-4 text-xs text-neutral-400 text-right">{formatPrice(prod.mrp)}</td>

                      {/* Selling Price */}
                      <td className="py-4 text-xs font-bold text-burgundy text-right">{formatPrice(prod.selling_price)}</td>

                      {/* Actions */}
                      <td className="py-4 pr-2 text-right">
                        <div className="flex items-center justify-end gap-2">
                          <button
                            onClick={() => openEditModal(prod)}
                            className="p-1.5 hover:bg-gold/10 text-neutral-500 hover:text-gold transition-colors"
                          >
                            <Edit size={14} />
                          </button>
                          <button
                            onClick={() => handleDeleteProduct(prod.id)}
                            className="p-1.5 hover:bg-red-50 text-neutral-400 hover:text-red-600 transition-colors"
                          >
                            <Trash2 size={14} />
                          </button>
                        </div>
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
      </div>

      {/* Create / Edit Modal Form */}
      <Modal
        isOpen={modalOpen}
        onClose={() => setModalOpen(false)}
        title={editingProduct ? "Edit Product details" : "Create New Product"}
        size="lg"
      >
        <form onSubmit={handleSaveProduct} className="flex flex-col gap-5">
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <Input
              label="Product Name"
              placeholder="E.g. Mulberry Silk Slip Dress"
              value={name}
              onChange={(e) => setName(e.target.value)}
              required
            />
            <Input
              label="SKU Code"
              placeholder="E.g. VLR-SL-002"
              value={sku}
              onChange={(e) => setSku(e.target.value)}
              required
            />
          </div>

          <div className="grid grid-cols-3 gap-4">
            <Input
              label="MRP Price (INR)"
              type="number"
              placeholder="MRP amount"
              value={mrp}
              onChange={(e) => setMrp(e.target.value)}
              required
            />
            <Input
              label="Selling Price (INR)"
              type="number"
              placeholder="Selling amount"
              value={sellingPrice}
              onChange={(e) => setSellingPrice(e.target.value)}
              required
            />
            <Input
              label="Stock Inventory"
              type="number"
              placeholder="Units count"
              value={stock}
              onChange={(e) => setStock(e.target.value)}
              required
            />
          </div>

          <Input
            label="Image URL/Path"
            placeholder="E.g. https://images.unsplash.com/..."
            value={thumbnail}
            onChange={(e) => setThumbnail(e.target.value)}
            required
          />

          <div className="flex flex-col gap-1.5">
            <label className="text-xs uppercase tracking-wider text-charcoal/80 font-medium">
              Short Description
            </label>
            <textarea
              placeholder="Brief description about fit and fabric..."
              value={shortDesc}
              onChange={(e) => setShortDesc(e.target.value)}
              rows={3}
              className="w-full bg-cream-light/60 border border-charcoal/10 px-4 py-3 text-sm transition-all focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold"
            />
          </div>

          <div className="flex justify-end gap-3 mt-4 border-t border-gold/10 pt-5">
            <Button variant="ghost" size="sm" type="button" onClick={() => setModalOpen(false)}>
              Cancel
            </Button>
            <Button variant="primary" size="sm" type="submit">
              Save changes
            </Button>
          </div>
        </form>
      </Modal>
    </div>
  );
}
