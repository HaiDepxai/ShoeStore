<?php

namespace App\Controllers;

use App\Controller;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        // Session is auto-started via config/session.php
        $productModel = new Product();
        $categoryModel = new Category();

        $newArrivals = $productModel->getAll(null, null, true, 8);
        $categories = $categoryModel->getAll();

        $this->render('home\index', [
            'newArrivals' => $newArrivals,
            'categories' => $categories,
        ]);
    }
}

