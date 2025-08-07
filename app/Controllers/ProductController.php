<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use CodeIgniter\Controller;

class ProductController extends Controller
{
    protected $productModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $products = $this->productModel->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->findAll();

        return view('products/index', ['products' => $products]);
    }

    public function create()
    {
        $categories = $this->categoryModel->findAll();
        return view('products/create', ['categories' => $categories]);
    }

    public function store()
    {
        $data = $this->request->getPost();

        $this->productModel->insert([
            'name'        => $data['name'],
            'price'       => $data['price'],
            'stock'       => $data['stock'],
            'category_id' => $data['category_id'],
        ]);

        return redirect()->to('/products');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);
        $categories = $this->categoryModel->findAll();

        return view('products/edit', ['product' => $product, 'categories' => $categories]);
    }

    public function update($id)
    {
        $data = $this->request->getPost();

        $this->productModel->update($id, [
            'name'        => $data['name'],
            'price'       => $data['price'],
            'stock'       => $data['stock'],
            'category_id' => $data['category_id'],
        ]);

        return redirect()->to('/products');
    }

    public function delete($id)
    {
        $this->productModel->delete($id);
        return redirect()->to('/products');
    }
}
