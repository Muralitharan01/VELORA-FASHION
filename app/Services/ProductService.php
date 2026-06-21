<?php

namespace App\Services;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\ProductSpecification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private ImageService $imageService
    ) {
    }

    public function createProduct(array $data): Product
    {
        $data['slug'] = Str::slug($data['name']);
        $data['sku'] = $this->generateSku($data['name']);
        $data['discount_percentage'] = $this->calculateDiscountPercentage($data['mrp'], $data['selling_price']);
        $data['discount_amount'] = $data['mrp'] - $data['selling_price'];

        $product = $this->productRepository->create($data);

        if (!empty($data['images'])) {
            $this->handleImageUploads($product, $data['images']);
        }

        if (!empty($data['variants'])) {
            $this->syncVariants($product, $data['variants']);
        }

        if (!empty($data['specifications'])) {
            $this->syncSpecifications($product, $data['specifications']);
        }

        return $product->load(['images', 'variants', 'specifications']);
    }

    public function updateProduct(Product $product, array $data): Product
    {
        if (isset($data['name']) && $data['name'] !== $product->name) {
            $data['slug'] = Str::slug($data['name']);
        }

        if (isset($data['mrp'], $data['selling_price'])) {
            $data['discount_percentage'] = $this->calculateDiscountPercentage($data['mrp'], $data['selling_price']);
            $data['discount_amount'] = $data['mrp'] - $data['selling_price'];
        }

        $product = $this->productRepository->update($product, $data);

        if (!empty($data['images'])) {
            $this->handleImageUploads($product, $data['images']);
        }

        if (isset($data['variants'])) {
            $this->syncVariants($product, $data['variants']);
        }

        if (isset($data['specifications'])) {
            $this->syncSpecifications($product, $data['specifications']);
        }

        return $product->fresh(['images', 'variants', 'specifications']);
    }

    public function reorderImages(Product $product, array $imageOrder): void
    {
        foreach ($imageOrder as $index => $imageId) {
            ProductImage::where('id', $imageId)
                ->where('product_id', $product->id)
                ->update(['sort_order' => $index]);
        }
    }

    private function handleImageUploads(Product $product, array $images): void
    {
        $sortOrder = $product->images()->max('sort_order') + 1;

        foreach ($images as $index => $image) {
            if ($image instanceof UploadedFile) {
                $path = $this->imageService->store($image, 'products');
                $isThumbnail = $index === 0 && !$product->thumbnail;

                $product->images()->create([
                    'path' => $path,
                    'sort_order' => $sortOrder++,
                    'is_thumbnail' => $isThumbnail,
                ]);

                if ($isThumbnail) {
                    $product->update(['thumbnail' => $path]);
                }
            }
        }
    }

    private function syncVariants(Product $product, array $variants): void
    {
        $product->variants()->delete();

        foreach ($variants as $variant) {
            $variant['product_id'] = $product->id;
            $variant['sku'] = $product->sku . '-' . strtoupper(Str::random(4));
            ProductVariant::create($variant);
        }
    }

    private function syncSpecifications(Product $product, array $specs): void
    {
        $product->specifications()->delete();

        foreach ($specs as $index => $spec) {
            ProductSpecification::create([
                'product_id' => $product->id,
                'key' => $spec['key'],
                'value' => $spec['value'],
                'sort_order' => $index,
            ]);
        }
    }

    private function generateSku(string $name): string
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 4));
        return 'VLR-' . $prefix . '-' . strtoupper(Str::random(5));
    }

    private function calculateDiscountPercentage(float $mrp, float $sellingPrice): float
    {
        if ($mrp <= 0) return 0;
        return round((($mrp - $sellingPrice) / $mrp) * 100, 2);
    }
}