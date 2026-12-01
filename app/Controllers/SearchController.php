<?php
// app/Controllers/SearchController.php
namespace App\Controllers;

use App\Models\UserModel;

class SearchController extends BaseController
{
    public function index()
    {
        $q = $this->request->getGet('q');

        $model = new UserModel();
        $data = $model->like('first_name', $q)->findAll();

        return $this->response->setJSON($data);
    }
}
