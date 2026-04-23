<?php
declare(strict_types=1);

$employees = [
    ['name' => 'Alice', 'department' => 'Engineering', 'salary' => 75000],
    ['name' => 'Bob', 'department' => 'Marketing', 'salary' => 55000],
    ['name' => 'Charlie', 'department' => 'Engineering', 'salary' => 92000],
    ['name' => 'Diana', 'department' => 'Marketing', 'salary' => 48000],
    ['name' => 'Eve', 'department' => 'Engineering', 'salary' => 110000],
    ['name' => 'Frank', 'department' => 'HR', 'salary' => 62000],
];

// filtering only engineering employees
$engineers = array_filter($employees, fn(array $e) : bool => $e['department'] === 'Engineering');
echo 'Engineers:' . PHP_EOL;
var_dump($engineers);

// extract names only
$employeeNames = array_map(fn(array $e) : string => $e['name'], $employees);
echo 'Employee names:' . PHP_EOL;
var_dump($employeeNames);

// calculate total salaries of engineering employees
$totalSalary = array_reduce(
    array_map(
        fn(array $e) : int => $e['salary'], 
        array_filter(
            $employees, 
            fn(array $e) : bool => $e['department'] === 'Engineering'
        )
    ), 
    fn(int $carry, int $s) : int => $carry + $s,
    0
);
echo 'Total Engineering Salary: ' . $totalSalary . PHP_EOL;

// sort by salary desc, print name: salary
usort($employees, fn(array $a, array $b) : int => $b['salary'] <=> $a['salary']);
echo 'Employee: Salary' . PHP_EOL;
foreach ($employees as $employee) {
    echo "{$employee['name']}: {$employee['salary']}" . PHP_EOL;
}