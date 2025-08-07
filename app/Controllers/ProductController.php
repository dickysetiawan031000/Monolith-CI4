<?php

namespace App\Controllers;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $categoryModel = new CategoryModel();

        $products = $productModel->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->findAll();

        $categories = $categoryModel->findAll();

        return view('products/index', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    public function list()
    {
        $productModel = new ProductModel();

        $products = $productModel->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->findAll();

        return $this->response->setJSON(['data' => $products]);
    }


    public function create()
    {
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->findAll();

        return view('products/create', ['categories' => $categories]);
    }

    public function store()
    {
        $model = new ProductModel();
        $model->insert($this->request->getPost());

        return redirect()->to('/products');
    }

    public function edit($id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if (!$product) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Product not found'
            ]);
        }

        return $this->response->setJSON($product);
    }

    public function update($id)
    {
        $model = new ProductModel();
        $model->update($id, $this->request->getPost());

        return redirect()->to('/products');
    }

    public function delete($id)
    {
        $model = new ProductModel();
        $deleted = $model->delete($id);

        return $this->response->setJSON([
            'status' => $deleted,
            'message' => $deleted ? 'Product deleted successfully' : 'Failed to delete product'
        ]);
    }
}
