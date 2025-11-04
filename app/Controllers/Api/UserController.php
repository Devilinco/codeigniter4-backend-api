<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class UserController extends BaseController
{
    public function index()
    {
        $model = new UserModel();
        return $this->response->setJSON($model->findAll(), ResponseInterface::HTTP_OK);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        $model = new UserModel();

        if (!$model->insert($data)) {
            return $this->response->setJSON(['errors' => $model->errors()], ResponseInterface::HTTP_BAD_REQUEST);
        }

        return $this->response->setJSON(['message' => 'User created successfully'], ResponseInterface::HTTP_CREATED);
    }
}
