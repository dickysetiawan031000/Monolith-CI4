<?php

namespace App\Controllers;
use App\Models\CategoryModel;
use CodeIgniter\HTTP\ResponseInterface;

class CategoryController extends BaseController
{
    public function index()
    {
        return view('categories/index');
    }

    public function list()
    {
        $model = new CategoryModel();
        $data = $model->findAll();

        return $this->response->setJSON([
            'data' => $data
        ]);
    }

    public function store()
    {
        $model = new CategoryModel();
        $data = $this->request->getPost();

        if ($model->insert($data)) {
            return $this->response->setJSON(['status' => true, 'message' => 'Data inserted']);
        }

        return $this->response->setJSON(['status' => false, 'message' => 'Insert failed']);
    }

    public function edit($id)
    {
        $model = new CategoryModel();
        $data = $model->find($id);
        return $this->response->setJSON($data);
    }

    public function update($id)
    {
        $model = new CategoryModel();
        $data = $this->request->getPost();

        if ($model->update($id, $data)) {
            return $this->response->setJSON(['status' => true, 'message' => 'Data updated']);
        }

        return $this->response->setJSON(['status' => false, 'message' => 'Update failed']);
    }

    public function delete($id)
    {
        $model = new CategoryModel();

        if ($model->delete($id)) {
            return $this->response->setJSON(['status' => true, 'message' => 'Data deleted']);
        }

        return $this->response->setJSON(['status' => false, 'message' => 'Delete failed']);
    }
}
