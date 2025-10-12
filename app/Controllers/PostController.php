<?php
namespace App\Controllers;
use App\Models\PostinganModel;
use App\Models\TanamanModel;
defined('PROTECT') || exit('No direct script access allowed');

class PostController extends BaseController
{
    public function index()
    {
        $model = new PostinganModel();
        $tanamanModel = new TanamanModel();

        helper('text');
        $data = [
            'post' => $model->findAll(),
            'semua_tanaman' => $tanamanModel->getTanamanWithPostingan() // <-- Tambahkan ini
        ];
        return view('post/index', $data);
    }


}

?>