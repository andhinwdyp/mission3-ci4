<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        echo view('layout/header');
        echo view('partials/nav');
        echo view('admin/dashboard');
        echo view('layout/footer');
    }
}
