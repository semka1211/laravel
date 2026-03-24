<!DOCTYPE html> 
<html> 
<head> 
<title>My view</title> 
</head> 
<body>
@if(count($arr) > 0)
    <p>Сумма: {{ array_sum($arr) }}</p>
@else
    <p>Массив пуст</p>
@endif
</body> 
</html>
