<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();

        $data['users'] =
            $userModel->findAll();

        return view(
            'user/index',
            $data
        );
    }

    public function edit($id)
    {
        $userModel = new UserModel();

        $data['user'] =
            $userModel->find($id);

        return view(
            'user/edit',
            $data
        );
    }

    public function update($id)
    {
        $userModel = new UserModel();

        $userModel->update($id, [

            'role' =>
                $this->request->getPost('role'),

            'status' =>
                $this->request->getPost('status')

        ]);

        return redirect()->to('/user');
    }

    public function hapus($id)
    {
        $userModel = new UserModel();

        $userModel->delete($id);

        return redirect()->to('/user');
    }
}