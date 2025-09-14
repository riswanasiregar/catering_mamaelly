<?php

namespace App\Controllers;

use App\Models\MenuModel;

class MenuKasir extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new MenuModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $menu = $keyword
            ? $this->model->like('nama_item', $keyword)->orLike('deskripsi', $keyword)->findAll()
            : $this->model->findAll();

        return view('menuKasir', [
            'menu' => $menu,
            'keyword' => $keyword
        ]);
    }

    public function edit($id)
    {
        return view('menuKasir', [
            'edit' => $this->model->find($id),
            'menu' => $this->model->findAll()
        ]);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        $data = [
            'nama_item' => $this->request->getPost('nama_item'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'harga'     => $this->request->getPost('harga'),
        ];

        if ($id) {
            $this->model->update($id, $data);
            session()->setFlashdata('pesan', 'Menu berhasil diperbarui');
        } else {
            $this->model->insert($data);
            session()->setFlashdata('pesan', 'Menu berhasil ditambahkan');
        }

        return redirect()->to('/menuKasir');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        session()->setFlashdata('pesan', 'Menu berhasil dihapus');
        return redirect()->to('/menuKasir');
    }
}
