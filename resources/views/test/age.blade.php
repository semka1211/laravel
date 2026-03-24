<!DOCTYPE html> 
<html> 
<head> 
<title>My view</title> 
</head> 
<body>
@unless($age >= 18)
    <p>Пользователь несовершеннолетний</p>
@endunless
</body> 
</html>
