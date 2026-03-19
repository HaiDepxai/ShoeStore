<?php

namespace App\Controllers;

use App\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductVariant;
use App\Models\ProductImage;

class ProductController extends Controller
{
    private $productModel;
    private $categoryModel;
    private $variantModel;
    private $imageModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->variantModel = new ProductVariant();
        $this->imageModel = new ProductImage();
    }

    public function index()
    {
        $categoryId = $_GET['category'] ?? null;
        $search = $_GET['search'] ?? null;
        
        $products = $this->productModel->getAll($categoryId, $search, true);
        $categories = $this->categoryModel->getAll();
        
        $this->render('products\index', [
            'products' => $products,
            'categories' => $categories,
            'selectedCategory' => $categoryId,
            'search' => $search
        ]);
    }

    public function show($slug)
    {
        $product = $this->productModel->getBySlug($slug);
        
        if (!$product) {
            http_response_code(404);
            echo '<h1>404 - Product Not Found</h1>';
            return;
        }

        $variants = $this->variantModel->getByProductId($product['id']);
        $images = $this->imageModel->getByProductId($product['id']);
        
        // Organize images by type
        $imagesByType = [];
        foreach ($images as $image) {
            $imagesByType[$image['image_type']] = $image;
        }
        
        $this->render('products\show', [
            'product' => $product,
            'variants' => $variants,
            'images' => $imagesByType
        ]);
    }
}

