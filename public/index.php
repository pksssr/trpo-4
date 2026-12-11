<?php
declare(strict_types=1);
require_once __DIR__.'/../src/functions.php';
$version='1.0.0'; $today=date('d.m.Y');
$employees=loadEmployees(__DIR__.'/../data/employees.csv');
$departments=array_values(array_unique(array_column($employees,'department'))); sort($departments);
$selectedDepartment=trim((string)($_GET['department']??''));
if ($selectedDepartment!=='' && !in_array($selectedDepartment,$departments,true)) $selectedDepartment='';
$visibleEmployees=filterEmployees($employees,$selectedDepartment);
$formValues=['name'=>'','email'=>'','department'=>'','experience'=>'']; $errors=[]; $submitted=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $result=validateEmployeeInput($_POST); $formValues=$result['values']; $errors=$result['errors']; $submitted=$errors===[];
}
require __DIR__.'/../templates/page.php';
