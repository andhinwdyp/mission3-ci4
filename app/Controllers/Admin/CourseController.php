<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CourseModel;

class CourseController extends BaseController
{
    protected $courseModel;

    public function __construct()
    {
        $this->courseModel = new CourseModel();
    }

    public function index()
    {
        $data['courses'] = $this->courseModel->orderBy('id', 'DESC')->findAll();
        echo view('layout/header');
        echo view('partials/nav');
        echo view('admin/courses/index', $data);
        echo view('layout/footer');
    }

    public function create()
    {
        echo view('layout/header');
        echo view('partials/nav');
        echo view('admin/courses/form');
        echo view('layout/footer');
    }

    public function store()
    {
        $post = $this->request->getPost();
        $this->courseModel->insert([
            'code' => $post['code'],
            'title' => $post['title'],
            'description' => $post['description'],
            'credits' => $post['credits'],
            'created_at' => date('Y-m-d H:i:s')
        ]);
        return redirect()->to('/admin/courses')->with('success', 'Mata kuliah berhasil ditambahkan');
    }

    public function edit($id = null)
    {
        $data['course'] = $this->courseModel->find($id);
        echo view('layout/header');
        echo view('partials/nav');
        echo view('admin/courses/form', $data);
        echo view('layout/footer');
    }

    public function update($id = null)
    {
        $post = $this->request->getPost();
        $this->courseModel->update($id, [
            'code' => $post['code'],
            'title' => $post['title'],
            'description' => $post['description'],
            'credits' => $post['credits'],
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        return redirect()->to('/admin/courses')->with('success', 'Mata kuliah berhasil diupdate');
    }

    public function delete($id = null)
    {
        $this->courseModel->delete($id);
        return redirect()->to('/admin/courses')->with('success', 'Mata kuliah berhasil dihapus');
    }
}
