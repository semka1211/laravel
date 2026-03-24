<!DOCTYPE html> 
<html> 
<head> 
<title>My view</title> 
</head> 
<body>
@for ($i = 1; $i <= 10; $i++)
    <p>{{ $i }}</p>
@endfor
</body> 
</html>
