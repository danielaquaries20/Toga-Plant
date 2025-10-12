<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class DashboardController extends BaseController
{
     public function search()
    {
        return view('dashboard/search');
    }

    public function favorite()
    {
        return view('dashboard/favorite');
    }

    public function addPost()
    {
        return view('dashboard/add_post');
    }

    public function profile()
    {
        return view('dashboard/profile');
    }

    public function settings()
    {
        return view('dashboard/settings');
    }
}
