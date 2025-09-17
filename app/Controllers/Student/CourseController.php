<?php namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\CourseModel;
use App\Models\EnrollmentModel;

class CourseController extends BaseController
{
    protected $courseModel;
    protected $enrollmentModel;

    public function __construct()
    {
        $this->courseModel = new CourseModel();
        $this->enrollmentModel = new EnrollmentModel();
    }

    public function index()
    {
        $data['courses'] = $this->courseModel->findAll();
        echo view('layout/header');
        echo view('partials/nav');
        echo view('student/courses/index', $data);
        echo view('layout/footer');
    }

    public function enroll($courseId = null)
    {
        $session = session();
        $userId = $session->get('id');

        // cek duplicate
        $exists = $this->enrollmentModel->where(['user_id' => $userId, 'course_id' => $courseId])->first();
        if ($exists) {
            session()->setFlashdata('error', 'Sudah terdaftar pada mata kuliah ini.');
            return redirect()->back();
        }

        $this->enrollmentModel->insert([
            'user_id' => $userId,
            'course_id' => $courseId,
            'enrolled_at' => date('Y-m-d H:i:s'),
            'status' => 'active'
        ]);

        session()->setFlashdata('success', 'Berhasil ter-enroll.');
        return redirect()->back();
    }
}
