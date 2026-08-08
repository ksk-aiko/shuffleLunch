<?php

class ShuffleController extends Controller
{
    private EmployeeRepository $employees;
    private LunchGrouper $grouper;

    public function __construct()
    {
        $this->employees = new EmployeeRepository(new Database());
        $this->grouper = new LunchGrouper();
    }

    public function index(): string
    {
        return $this->render('index', ['groups' => []]);
    }

    public function create(): string
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            return $this->render('index', ['groups' => []]);
        }

        return $this->render('index', [
            'groups' => $this->grouper->group($this->employees->all()),
        ]);
    }
}
