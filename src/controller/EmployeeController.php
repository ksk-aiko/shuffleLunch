<?php

class EmployeeController extends Controller
{
    private EmployeeRepository $employees;

    public function __construct()
    {
        $this->employees = new EmployeeRepository(new Database());
    }

    public function index(): string
    {
        return $this->renderEmployeeForm();
    }

    public function create(): string
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            return $this->renderEmployeeForm();
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $error = $this->validateName($name);

        if ($error === '') {
            $this->employees->create($name);
            header('Location: /employee/create');
            exit;
        }

        return $this->renderEmployeeForm($name, $error);
    }

    private function renderEmployeeForm(string $name = '', string $error = ''): string
    {
        return $this->render('employee', [
            'employees' => $this->employees->all(),
            'error' => $error,
            'name' => $name,
        ]);
    }

    private function validateName(string $name): string
    {
        if ($name === '') {
            return '社員名を入力してください。';
        }

        if (mb_strlen($name) > 255) {
            return '社員名は255文字以内で入力してください。';
        }

        return '';
    }
}
