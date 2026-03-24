<!DOCTYPE html> 
<html> 
<head> 
<title>My view</title> 
</head> 
<body>
@if($day == 1)
    <p>Понедельник</p>
@endif
@if($day == 2)
    <p>вторник</p>
@endif
@if($day == 3)
    <p>среда</p>
@endif
@if($day == 4)
    <p>четверг</p>
@endif
@if($day == 5)
    <p>пятница</p>
@endif
@if($day == 6)
    <p>Суббота</p>
@endif
@if($day == 7)
    <p>Воскресенье</p>
@endif
@if($day == 6 || $day == 7)
    <p>Это выходной день</p>
@else
    <p>Это рабочий день</p>
@endif
</body> 
</html>
