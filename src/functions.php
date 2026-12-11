<?php
declare(strict_types=1);
function textLength(string $value): int { $count = preg_match_all('/./us', $value); return $count === false ? strlen($value) : $count; }
function e(string|int|float|null $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
/** @return list<array{id:int,name:string,department:string,experience:int,email:string}> */
function loadEmployees(string $path): array {
    if (!is_file($path) || !is_readable($path)) throw new RuntimeException('Файл сотрудников недоступен.');
    $handle = fopen($path, 'rb');
    if ($handle === false) throw new RuntimeException('Не удалось открыть файл сотрудников.');
    try {
        $header = fgetcsv($handle, 0, ';');
        if ($header === false) return [];
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string)$header[0]);
        $rows = [];
        while (($values = fgetcsv($handle, 0, ';')) !== false) {
            if ($values === [null] || count($values) !== count($header)) continue;
            $row = array_combine($header, $values);
            if ($row === false) continue;
            $rows[] = ['id'=>(int)$row['id'],'name'=>trim((string)$row['name']),'department'=>trim((string)$row['department']),'experience'=>(int)$row['experience'],'email'=>trim((string)$row['email'])];
        }
        return $rows;
    } finally { fclose($handle); }
}
/** @return array{values:array<string,string>,errors:array<string,string>} */
function validateEmployeeInput(array $input): array {
    $values = ['name'=>trim((string)($input['name']??'')),'email'=>trim((string)($input['email']??'')),'department'=>trim((string)($input['department']??'')),'experience'=>trim((string)($input['experience']??''))];
    $errors = [];
    if ($values['name']==='') $errors['name']='Укажите имя сотрудника.';
    elseif (textLength($values['name'])>80) $errors['name']='Имя должно быть не длиннее 80 символов.';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors['email']='Введите корректный email.';
    if ($values['department']==='') $errors['department']='Выберите подразделение.';
    elseif (textLength($values['department'])>60) $errors['department']='Название подразделения слишком длинное.';
    $experience=filter_var($values['experience'], FILTER_VALIDATE_INT);
    if ($experience===false || $experience<0 || $experience>50) $errors['experience']='Стаж должен быть целым числом от 0 до 50.';
    return ['values'=>$values,'errors'=>$errors];
}
function filterEmployees(array $employees,string $department): array {
    if ($department==='') return $employees;
    return array_values(array_filter($employees,static fn(array $employee):bool=>$employee['department']===$department));
}
