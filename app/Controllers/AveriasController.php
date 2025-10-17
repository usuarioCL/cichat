<?php

namespace App\Controllers;
use App\Models\AveriasModel;  

class AveriasController extends BaseController
{
    public function listar()
    {
        $model = new AveriasModel();
        $data['averias'] = $model->findAll();
        return view('averias/listar', $data);
    }
    public function registro()
    {
        return view('averias/registro');
    }
    public function guardar()
    {
        $model = new AveriasModel();
        $data = [
            'cliente' => $this->request->getPost('cliente'),
            'problema' => $this->request->getPost('problema'),
            'fechahora' => date('Y-m-d H:i:s'), // Fecha y hora actual automática
            'status' => 'Pendiente', // Status por defecto
        ];
        $model->insert($data);
        return redirect()->to('/averias');
    }
    public function eliminar($id)
    {
        $model = new AveriasModel();
        $model->delete($id);
        return redirect()->to('/averias');
    }
}