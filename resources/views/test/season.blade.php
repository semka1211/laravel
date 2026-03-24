<!DOCTYPE html> 
<html> 
<head> 
<title>My view</title> 
</head> 
<body>
@if($month == 12 || $month == 1 || $month == 2)
    <p>Зима</p>
@elseif($month >= 3 && $month <= 5)
    <p>Весна</p>
@elseif($month >= 6 && $month <= 8)
    <p>Лето</p>
@elseif($month >= 9 && $month <= 11)
    <p>Осень</p>
@else
    <p>Неверный номер месяца</p>
@endif
</body> 
</html>
