<!DOCTYPE html> 
<html> 
<head> 
<title>My view</title> 
</head> 
<body>
<ul>
  <ul>
   <ul>
    @foreach ($arr as $elem)
        @if ($elem % 2 == 0)
            <li>{{ $elem }}</li>
        @endif
    @endforeach
</ul>
</ul>
</ul>
</body> 
</html>
