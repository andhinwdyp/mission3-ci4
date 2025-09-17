<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StudentModel;
use App\Models\UserModel;

class StudentController extends BaseController
{
    protected $studentModel;
    protected $userModel;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // join users and students (simple way)
        $students = $this->studentModel->findAll();
        foreach ($students as &$s) {
            $user = $this->userModel->find($s['user_id']);
            $s['email'] = $user['email'] ?? '-';
        }
        $data['students'] = $students;

        echo view('layout/header');
        echo view('partials/nav');
        echo view('admin/students/index', $data);
        echo view('layout/footer');
    }

    public function create()
    {
        echo view('layout/header');
        echo view('partials/nav');
        echo view('admin/students/form');
        echo view('layout/footer');
    }

    public function store()
    {
        $post = $this->request->getPost();
        // first create user
        $userId = $this->userModel->insert([
            'name' => $post['full_name'],
            'email' => $post['email'],
            'password' => password_hash($post['password'], PASSWORD_DEFAULT),
            'role' => 'student',
            'created_at' => date('Y-m-d H:i:s')
        ], true);

        // then create student record
        $this->studentModel->insert([
            'user_id' => $userId,
            'nim' => $post['nim'],
            'full_name' => $post['full_name'],
            'major' => $post['major'],
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/admin/students')->with('success', 'Mahasiswa berhasil ditambahkan');
    }

    public function edit($id = null)
    {
        $data['student'] = $this->studentModel->find($id);
        $data['user'] = $this->userModel->find($data['student']['user_id']);
        echo view('layout/header');
        echo view('partials/nav');
        echo view('admin/students/form', $data);
        echo view('layout/footer');
    }

    public function update($id = null)
    {
        $post = $this->request->getPost();
        $student = $this->studentModel->find($id);
        $this->studentModel->update($id, [
            'nim' => $post['nim'],
            'full_name' => $post['full_name'],
            'major' => $post['major'],
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // update user info
        $userData = [
            'name' => $post['full_name'],
            'email' => $post['email']
        ];
        if (!empty($post['password'])) {
            $userData['password'] = password_hash($post['password'], PASSWORD_DEFAULT);
        }
        $this->userModel->update($student['user_id'], $userData);

        return redirect()->to('/admin/students')->with('success', 'Mahasiswa berhasil diupdate');
    }

    public function delete($id = null)
    {
        $student = $this->studentModel->find($id);
        if ($student) {
            // delete user will cascade if FK ON DELETE CASCADE set
            $this->userModel->delete($student['user_id']);
        }
        return redirect()->to('/admin/students')->with('success', 'Mahasiswa berhasil dihapus');
    }
}
