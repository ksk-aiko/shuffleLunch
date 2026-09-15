<?php
require_once __DIR__ . '/../core/Controller.php';

class ShuffleController extends Controller
{
    public function index()
    {
        $employeeRepository = new EmployeeRepository();
        $employees = $employeeRepository->findAll();

        $error = '';
        $groups = [];

        include __DIR__ . '/../views/index.php';
    }

    public function create()
    {
        $employeeRepository = new EmployeeRepository();
        $employees = $employeeRepository->findAll();

        $error = '';
        $groups = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $groups = GroupShuffler::shuffleIntoGroups($employees);
        }

        include __DIR__ . '/../views/index.php';
    }
}
