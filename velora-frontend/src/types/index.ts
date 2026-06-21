export interface User {
  id: number;
  name: string;
  email: string;
  phone?: string;
  role?: string;
  avatar?: string;
  dob?: string;
  gender?: 'male' | 'female' | 'other';
  is_active: boolean;
  created_at: string;
  updated_at: string;
}

export interface Address {
  id: number;
  user_id: number;
  full_name: string;
  phone: string;
  address_line1: string;
  address_line2?: string;
  city: string;
  state: string;
  pincode: string;
  country: string;
  type: 'home' | 'work' | 'other';
  is_default: boolean;
}

export interface Category {
  id: number;
  parent_id?: number;
  name: string;
  slug: string;
  description?: string;
  image?: string;
  image_url?: string;
  sort_order: number;
  is_active: boolean;
  children?: Category[];
  created_at: string;
  updated_at: string;
}

export interface ProductImage {
  id: number;
  product_id: number;
  path: string;
  url: string;
  alt_text?: string;
  sort_order: number;
  is_thumbnail: boolean;
}

export interface ProductVariant {
  id: number;
  product_id: number;
  size?: string;
  color?: string;
  color_hex?: string;
  sku: string;
  stock: number;
  additional_price: string;
  is_active: boolean;
}

export interface ProductSpecification {
  id: number;
  product_id: number;
  key: string;
  value: string;
  sort_order: number;
}

export interface Product {
  id: number;
  category_id: number;
  sub_category_id?: number;
  name: string;
  slug: string;
  sku: string;
  brand: string;
  short_description?: string;
  description?: string;
  mrp: string;
  selling_price: string;
  discount_percentage: string;
  discount_amount: string;
  stock: number;
  weight?: string;
  thumbnail?: string;
  thumbnail_url?: string;
  is_active: boolean;
  is_featured: boolean;
  is_new_arrival: boolean;
  is_trending: boolean;
  is_best_seller: boolean;
  offer_badge?: string;
  rating_average: string;
  rating_count: number;
  view_count: number;
  category?: Category;
  sub_category?: Category;
  images?: ProductImage[];
  variants?: ProductVariant[];
  specifications?: ProductSpecification[];
  created_at: string;
  updated_at: string;
}

export interface CartItem {
  id: number;
  cart_id: number;
  product_id: number;
  variant_id?: number;
  quantity: number;
  price: string;
  subtotal: number;
  product: Product;
  variant?: ProductVariant;
}

export interface Cart {
  id: number;
  user_id?: number;
  session_id?: string;
  items: CartItem[];
  total: number;
}

export interface Coupon {
  id: number;
  code: string;
  description?: string;
  type: 'percentage' | 'flat';
  value: string;
  min_purchase: string;
  max_discount?: string;
  is_active: boolean;
  starts_at?: string;
  expires_at?: string;
}

export interface OrderItem {
  id: number;
  order_id: number;
  product_id: number;
  variant_id?: number;
  product_name: string;
  product_sku: string;
  variant_details?: string;
  thumbnail?: string;
  mrp: string;
  price: string;
  quantity: number;
  total: string;
}

export interface OrderTimeline {
  id: number;
  order_id: number;
  status: string;
  comment?: string;
  created_by?: string;
  created_at: string;
}

export interface Order {
  id: number;
  order_number: string;
  user_id?: number;
  coupon_id?: number;
  shipping_address: {
    full_name: string;
    phone: string;
    address_line1: string;
    address_line2?: string;
    city: string;
    state: string;
    pincode: string;
    country: string;
  };
  status: 'pending' | 'confirmed' | 'packed' | 'shipped' | 'out_for_delivery' | 'delivered' | 'returned' | 'refunded' | 'cancelled';
  payment_method: 'razorpay' | 'cod';
  payment_status: 'pending' | 'paid' | 'failed' | 'refunded';
  subtotal: string;
  discount_amount: string;
  coupon_discount: string;
  shipping_charge: string;
  tax_amount: string;
  total: string;
  notes?: string;
  shiprocket_order_id?: string;
  shiprocket_shipment_id?: string;
  awb_code?: string;
  courier_name?: string;
  tracking_url?: string;
  expected_delivery_date?: string;
  items?: OrderItem[];
  timelines?: OrderTimeline[];
  created_at: string;
  updated_at: string;
}

export interface Review {
  id: number;
  product_id: number;
  user_id: number;
  rating: number;
  title?: string;
  body: string;
  admin_reply?: string;
  is_verified_purchase: boolean;
  is_approved: boolean;
  user?: User;
  created_at: string;
}
