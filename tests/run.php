<?php
declare(strict_types=1);
require_once __DIR__.'/../src/functions.php';
$cases=json_decode(file_get_contents(__DIR__.'/../data/form_cases.json'),true,flags:JSON_THROW_ON_ERROR);
$passed=0;
foreach($cases as $case){$result=validateEmployeeInput(['name'=>$case['name'],'email'=>'ivan@example.test','department'=>'Разработка','experience'=>(string)$case['experience']]);if(($result['errors']===[])!==$case['valid'])throw new RuntimeException('Не пройден сценарий: '.$case['case']);$passed++;}
$employees=loadEmployees(__DIR__.'/../data/employees.csv');
if(count($employees)!==5)throw new RuntimeException('Ожидалось 5 сотрудников.');
if(count(filterEmployees($employees,'Разработка'))!==2)throw new RuntimeException('Фильтр работает неверно.');
$attack=validateEmployeeInput(['name'=>'<script>alert(1)</script>','email'=>'bad','department'=>'X','experience'=>'-1']);
if($attack['errors']===[])throw new RuntimeException('Негативный ввод принят.');
if(e('<script>')!=='&lt;script&gt;')throw new RuntimeException('HTML-экранирование работает неверно.');
echo "OK: {$passed} form_cases, CSV loading, GET filter, invalid input and HTML escaping.\n";
