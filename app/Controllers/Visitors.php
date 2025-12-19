<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\VisitorModel;

class Visitors extends ResourceController
{
    protected $modelName = 'App\Models\VisitorModel';
    protected $format = 'json';

    public function index()
    {
        $visitors = $this->model->orderBy('created_at', 'DESC')->findAll();
        return $this->respond($visitors);
    }

    public function show($id = null)
    {
        $visitor = $this->model->find($id);
        if (!$visitor) return $this->failNotFound('Visitor not found.');
        return $this->respond($visitor);
    }

    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        if (!$data) return $this->failValidationErrors('No input provided.');

        $data['created_at'] = date('Y-m-d H:i:s');
        $id = $this->model->insert($data);
        $visitor = $this->model->find($id);

        return $this->respondCreated($visitor);
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();
        if (!$data) return $this->failValidationErrors('No input provided.');

        $this->model->update($id, $data);
        $visitor = $this->model->find($id);

        return $this->respond($visitor);
    }

    public function delete($id = null)
    {
        $visitor = $this->model->find($id);
        if (!$visitor) return $this->failNotFound('Visitor not found.');

        $this->model->delete($id);
        return $this->respondDeleted(['id' => $id, 'message' => 'Visitor deleted.']);
    }
}
