<!DOCTYPE html> 
<html> 
<head> 
<title>My view</title> 
</head> 
<body>
@forelse($arr as $elem)
	<p>{{ $elem }}</p>
@empty
	<p>В массиве нет элементов</p>
@endforelse
</body> 
</html>
