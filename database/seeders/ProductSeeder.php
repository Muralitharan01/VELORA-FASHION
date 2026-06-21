<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\ProductSpecification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Get categories
        $cottonLeggings = Category::where('slug', 'cotton-leggings')->first();
        $premiumLeggings = Category::where('slug', 'premium-leggings')->first();
        $highWaistLeggings = Category::where('slug', 'high-waist-leggings')->first();
        $sportsLeggings = Category::where('slug', 'sports-leggings')->first();
        $gymLeggings = Category::where('slug', 'gym-leggings')->first();
        $maternityLeggings = Category::where('slug', 'maternity-leggings')->first();
        $churidarLeggings = Category::where('slug', 'churidar-leggings')->first();
        $ankleLeggings = Category::where('slug', 'ankle-leggings')->first();

        // Fallbacks if categories don't exist
        $catId1 = $cottonLeggings ? $cottonLeggings->id : 1;
        $catId2 = $premiumLeggings ? $premiumLeggings->id : 1;
        $catId3 = $highWaistLeggings ? $highWaistLeggings->id : 1;
        $catId4 = $gymLeggings ? $gymLeggings->id : 1;
        $catId5 = $maternityLeggings ? $maternityLeggings->id : 1;
        $catId6 = $churidarLeggings ? $churidarLeggings->id : 1;
        $catId7 = $ankleLeggings ? $ankleLeggings->id : 1;

        // Sub and main category helper
        $bottomwearMain = Category::where('slug', 'womens-bottomwear')->first();
        $leggingsSub = Category::where('slug', 'leggings')->first();
        $churidarSub = Category::where('slug', 'churidar-ankle-leggings')->first();

        $mainId = $bottomwearMain ? $bottomwearMain->id : 1;
        $subLeggingsId = $leggingsSub ? $leggingsSub->id : 1;
        $subChuridarId = $churidarSub ? $churidarSub->id : 1;

        $productsData = [
            [
                'category_id' => $mainId,
                'sub_category_id' => $subLeggingsId,
                'child_category_id' => $catId1,
                'name' => 'Velora Luxe Cotton Leggings',
                'slug' => 'velora-luxe-cotton-leggings',
                'sku' => 'VLR-CL-001',
                'barcode' => '8901234560012',
                'hsn_code' => '61152100',
                'gst_percentage' => 5.00,
                'short_description' => 'Ultra-soft combed organic cotton leggings with 4-way stretch comfort.',
                'description' => 'Crafted from the finest combed organic cotton blended with premium elastane, our Luxe Cotton Leggings offer a second-skin feel. Perfect for daily wear, these leggings feature an anti-chafing flatlock stitch and a comfortable elasticated waistband that does not roll down. Experience premium softness that lasts wash after wash.',
                'mrp' => 1299.00,
                'selling_price' => 799.00,
                'discount_percentage' => 38.00,
                'discount_amount' => 500.00,
                'stock' => 120,
                'weight' => 0.22,
                'length' => 28.00,
                'width' => 20.00,
                'height' => 2.00,
                'thumbnail' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
                'is_new_arrival' => true,
                'is_trending' => true,
                'is_best_seller' => true,
                'is_offer_product' => false,
                'is_recommended' => true,
                'is_cod_available' => true,
                'is_pre_order' => false,
                'offer_badge' => 'BESTSELLER',
                'specs' => [
                    'Fabric' => '95% Organic Combed Cotton, 5% Spandex',
                    'Waistband' => 'Comfort Elastic Mid-Rise',
                    'Stretch' => '4-Way Super Stretch',
                    'Fit' => 'Ankle Length Slim Fit'
                ],
                'gallery' => [
                    'https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80',
                ]
            ],
            [
                'category_id' => $mainId,
                'sub_category_id' => $subLeggingsId,
                'child_category_id' => $catId3,
                'name' => 'Velora Elite High Waist Leggings',
                'slug' => 'velora-elite-high-waist-leggings',
                'sku' => 'VLR-HW-002',
                'barcode' => '8901234560029',
                'hsn_code' => '61152100',
                'gst_percentage' => 12.00, // Above Rs. 1000
                'short_description' => 'Premium high-waist leggings with tummy control and dual side pockets.',
                'description' => 'Engineered for fashion and function, the Velora Elite High Waist Leggings feature a double-layered waistband for optimal compression and tummy control. Made from our signature interlocked nylon-spandex fabric, they are 100% squat-proof and feature sleek side pockets to carry your phone or keys on the go.',
                'mrp' => 1999.00,
                'selling_price' => 1299.00,
                'discount_percentage' => 35.00,
                'discount_amount' => 700.00,
                'stock' => 80,
                'weight' => 0.25,
                'length' => 30.00,
                'width' => 20.00,
                'height' => 2.50,
                'thumbnail' => 'https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
                'is_new_arrival' => true,
                'is_trending' => false,
                'is_best_seller' => true,
                'is_offer_product' => true,
                'is_recommended' => true,
                'is_cod_available' => true,
                'is_pre_order' => false,
                'offer_badge' => 'TUMMY CONTROL',
                'specs' => [
                    'Fabric' => '82% Nylon, 18% Spandex Interlocked',
                    'Waistband' => '4.5 Inch High-Rise Compression Waistband',
                    'Pockets' => 'Dual Secure Side Pockets',
                    'Stretch' => 'Squat-Proof 4-Way Stretch'
                ],
                'gallery' => [
                    'https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=600&q=80'
                ]
            ],
            [
                'category_id' => $mainId,
                'sub_category_id' => $subChuridarId,
                'child_category_id' => $catId6,
                'name' => 'Velora Classic Churidar Leggings',
                'slug' => 'velora-classic-churidar-leggings',
                'sku' => 'VLR-CH-003',
                'barcode' => '8901234560036',
                'hsn_code' => '61152100',
                'gst_percentage' => 5.00,
                'short_description' => 'Traditional ethnic churidar leggings with multiple gatherings at ankle.',
                'description' => 'Accentuate your ethnic look with the Velora Classic Churidar Leggings. Made from premium combed cotton, they feature extra length to create elegant folds (churis) at the ankles. Soft, breathable, and designed with a comfortable drawstring/elastic mix waist to complement your daily kurtis and anarkalis.',
                'mrp' => 899.00,
                'selling_price' => 549.00,
                'discount_percentage' => 39.00,
                'discount_amount' => 350.00,
                'stock' => 150,
                'weight' => 0.24,
                'length' => 32.00,
                'width' => 18.00,
                'height' => 1.80,
                'thumbnail' => 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=600&q=80',
                'is_featured' => false,
                'is_new_arrival' => false,
                'is_trending' => true,
                'is_best_seller' => true,
                'is_offer_product' => false,
                'is_recommended' => false,
                'is_cod_available' => true,
                'is_pre_order' => false,
                'offer_badge' => 'ETHIC STYLE',
                'specs' => [
                    'Fabric' => '95% Super-combed Cotton, 5% Spandex',
                    'Length' => 'Extra-long (44 inches) for Churi folds',
                    'Waistband' => 'Drawstring + Elastic hybrid waist',
                    'Fit' => 'Traditional Churidar Fit'
                ],
                'gallery' => [
                    'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=600&q=80'
                ]
            ],
            [
                'category_id' => $mainId,
                'sub_category_id' => $subLeggingsId,
                'child_category_id' => $catId4,
                'name' => 'Velora Gym Pro Squat-Proof Leggings',
                'slug' => 'velora-gym-pro-squat-proof-leggings',
                'sku' => 'VLR-GY-004',
                'barcode' => '8901234560043',
                'hsn_code' => '61152100',
                'gst_percentage' => 12.00,
                'short_description' => 'Dry-fit performance athletic gym wear leggings for intensive training.',
                'description' => 'Unleash your potential with Gym Pro Leggings. Engineered specifically for high-intensity gym workouts, running, and heavy squat sessions. Features moisture-wicking quick-dry fabric, breathable mesh panelling behind the knees, and reinforced stitching for durability.',
                'mrp' => 2499.00,
                'selling_price' => 1499.00,
                'discount_percentage' => 40.00,
                'discount_amount' => 1000.00,
                'stock' => 90,
                'weight' => 0.28,
                'length' => 28.50,
                'width' => 20.00,
                'height' => 2.00,
                'thumbnail' => 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
                'is_new_arrival' => false,
                'is_trending' => true,
                'is_best_seller' => false,
                'is_offer_product' => false,
                'is_recommended' => true,
                'is_cod_available' => true,
                'is_pre_order' => false,
                'offer_badge' => 'ATHLETIC FIT',
                'specs' => [
                    'Fabric' => '78% Polyester, 22% Elastane Dry-Fit',
                    'Stitch' => 'Reinforced Interlock Flatlock',
                    'Feature' => 'Moisture-Wicking & Squat-Proof',
                    'Waist' => 'Wide Elastic High Rise'
                ],
                'gallery' => [
                    'https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80'
                ]
            ],
            [
                'category_id' => $mainId,
                'sub_category_id' => $subLeggingsId,
                'child_category_id' => $catId5,
                'name' => 'Velora Maternity Support Leggings',
                'slug' => 'velora-maternity-support-leggings',
                'sku' => 'VLR-ML-005',
                'barcode' => '8901234560050',
                'hsn_code' => '61152100',
                'gst_percentage' => 5.00,
                'short_description' => 'Over-the-belly super-elastic cotton leggings for absolute comfort during pregnancy.',
                'description' => 'Designed with your comfort in mind, our Maternity Leggings grow with your bump. Featuring an expandable, over-the-belly waistband made from hypoallergenic, breathable organic cotton. Offers gentle back and abdominal support to reduce pressure, making it your go-to everyday wear from first trimester to postpartum.',
                'mrp' => 1499.00,
                'selling_price' => 999.00,
                'discount_percentage' => 33.00,
                'discount_amount' => 500.00,
                'stock' => 50,
                'weight' => 0.27,
                'length' => 29.00,
                'width' => 22.00,
                'height' => 3.00,
                'thumbnail' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80',
                'is_featured' => false,
                'is_new_arrival' => true,
                'is_trending' => false,
                'is_best_seller' => false,
                'is_offer_product' => false,
                'is_recommended' => false,
                'is_cod_available' => true,
                'is_pre_order' => false,
                'offer_badge' => 'MATERNITY SPECIAL',
                'specs' => [
                    'Fabric' => '92% Organic Cotton, 8% Elastane Bump Panel',
                    'Support' => 'Built-in U-shaped belly support',
                    'Waistband' => 'Extra Stretchy Over-The-Belly Panel',
                    'Safety' => 'Oeko-Tex Certified Non-toxic Dyeing'
                ],
                'gallery' => [
                    'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=600&q=80'
                ]
            ],
            [
                'category_id' => $mainId,
                'sub_category_id' => $subChuridarId,
                'child_category_id' => $catId7,
                'name' => 'Velora Premium Ankle-Length Leggings',
                'slug' => 'velora-premium-ankle-length-leggings',
                'sku' => 'VLR-AL-006',
                'barcode' => '8901234560067',
                'hsn_code' => '61152100',
                'gst_percentage' => 5.00,
                'short_description' => 'Chic ankle-length leggings ideal for wearing under tunics, tees, and short kurtas.',
                'description' => 'The ultimate versatile piece in your wardrobe. The Velora Premium Ankle-Length Leggings end precisely at the ankle bone, providing a clean, modern silhouette. Tailored from high-grade cotton yarn that resists pilling and stays opaque. Features a mid-rise flat waistband that lies flat against your body.',
                'mrp' => 999.00,
                'selling_price' => 649.00,
                'discount_percentage' => 35.00,
                'discount_amount' => 350.00,
                'stock' => 200,
                'weight' => 0.20,
                'length' => 26.00,
                'width' => 18.00,
                'height' => 1.50,
                'thumbnail' => 'https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80',
                'is_featured' => true,
                'is_new_arrival' => false,
                'is_trending' => true,
                'is_best_seller' => true,
                'is_offer_product' => false,
                'is_recommended' => false,
                'is_cod_available' => true,
                'is_pre_order' => false,
                'offer_badge' => 'EVERYDAY ESSENTIAL',
                'specs' => [
                    'Fabric' => '95% Premium Combed Cotton, 5% Lycra',
                    'Length' => 'Ankle Length (26-inch inseam)',
                    'Opacity' => 'Guaranteed Non-Sheer (210 GSM fabric)',
                    'Waist' => 'Lycra-stretch Flat Waistband'
                ],
                'gallery' => [
                    'https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80',
                    'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80'
                ]
            ]
        ];

        $sizes = ['S', 'M', 'L', 'XL', 'XXL'];
        $colors = [
            ['name' => 'Burgundy', 'hex' => '#6B1A2A'],
            ['name' => 'Charcoal Black', 'hex' => '#1C1C1C'],
            ['name' => 'Navy Blue', 'hex' => '#1E2D4A'],
            ['name' => 'Olive Green', 'hex' => '#4E5A44'],
            ['name' => 'Classic White', 'hex' => '#FFFFFF'],
        ];

        foreach ($productsData as $prodData) {
            $specs = $prodData['specs'];
            $gallery = $prodData['gallery'];

            // Unset specs and gallery to create main product
            unset($prodData['specs'], $prodData['gallery']);

            $product = Product::updateOrCreate(
                ['slug' => $prodData['slug']],
                $prodData
            );

            // Seed specifications
            $order = 1;
            foreach ($specs as $key => $value) {
                ProductSpecification::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'key' => $key,
                    ],
                    [
                        'value' => $value,
                        'sort_order' => $order++,
                    ]
                );
            }

            // Seed primary gallery images
            foreach ($gallery as $index => $url) {
                ProductImage::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'path' => 'products/' . $product->slug . '_' . $index . '.jpg',
                    ],
                    [
                        'alt_text' => $product->name,
                        'sort_order' => $index,
                        'is_thumbnail' => $index === 0,
                    ]
                );
            }

            // Seed variants: combinations of colors and sizes
            foreach ($colors as $color) {
                foreach ($sizes as $size) {
                    $variantSku = $product->sku . '-' . strtoupper(substr($color['name'], 0, 2)) . '-' . $size;
                    $variantBarcode = $product->barcode . random_int(10, 99);

                    ProductVariant::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'sku' => $variantSku,
                        ],
                        [
                            'size' => $size,
                            'color' => $color['name'],
                            'color_hex' => $color['hex'],
                            'barcode' => $variantBarcode,
                            'stock' => random_int(10, 50),
                            'additional_price' => 0.00,
                            'weight' => $product->weight,
                            'length' => $product->length,
                            'width' => $product->width,
                            'height' => $product->height,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }
    }
}
