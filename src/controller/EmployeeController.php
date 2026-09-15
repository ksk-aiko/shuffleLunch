<?php

class EmployeeController extends Controller
{
    public function index()
    {
        $employeeRepository = new EmployeeRepository();
        $employees = $employeeRepository->findAll();

        $error = '';

        include __DIR__ . '/../views/employee.php';
    }

    public function create()
    {
        $employeeRepository = new EmployeeRepository();
        $employees = $employeeRepository->findAll();

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name']);

            if (empty($name)) {
                $error = '社員名を入力してください。';
            } elseif (strlen($name) > 255) {
                $error = '社員名は255文字以内で入力してください。';
            } else {
                $employeeRepository->create($name);
                header('Location:/employee/create');
                exit;
            }
        }

        include __DIR__ . '/../views/employee.php';
    }
}
