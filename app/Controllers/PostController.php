<?php
namespace App\Controllers;
use App\Models\PostinganModel;
defined('PROTECT') || exit('No direct script access allowed');

class PostController extends BaseController
{
    public function index()
    {
        $model = new PostinganModel();
        $data['post'] = $model->findAll();
        return view('post/index', $data);
    }

    
}

?>