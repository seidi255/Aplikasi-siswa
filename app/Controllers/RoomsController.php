<?php

namespace App\Controllers;

use App\Core\Controller;

class RoomsController extends Controller
{
    public function index()
    {
        $model = $this->model('RoomModel');
        $data = [
            'title' => 'Manajemen Ruangan',
            'rooms' => $model->getAll()
        ];
        $this->view('templates/header', $data);
        $this->view('rooms/index', $data);
        $this->view('templates/footer');
    }

    public function create()
    {
        $data = ['title' => 'Tambah Ruangan'];
        $this->view('templates/header', $data);
        $this->view('rooms/create', $data);
        $this->view('templates/footer');
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = $this->model('RoomModel');
            if ($model->add($_POST)) {
                $this->redirect('/rooms');
            }
        }
    }

    public function edit($id)
    {
        $model = $this->model('RoomModel');
        $data = [
            'title' => 'Edit Ruangan',
            'room' => $model->getById($id)
        ];
        $this->view('templates/header', $data);
        $this->view('rooms/edit', $data);
        $this->view('templates/footer');
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = $this->model('RoomModel');
            if ($model->update($id, $_POST)) {
                $this->redirect('/rooms');
            }
        }
    }

    public function delete($id)
    {
        $model = $this->model('RoomModel');
        $model->delete($id);
        $this->redirect('/rooms');
    }
}
