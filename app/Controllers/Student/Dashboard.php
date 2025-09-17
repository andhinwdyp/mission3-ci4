<?php namespace App\Controllers\Student;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        echo view('layout/header');
        echo view('partials/nav');
        echo view('student/dashboard');
        echo view('layout/footer');
    }
}
