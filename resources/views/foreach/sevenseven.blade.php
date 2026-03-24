<!DOCTYPE html> 
<html> 
<head> 
<title>My view</title> 
</head> 
<body>
 @if (is_array($data))
    <ul>
        @foreach ($data as $elem)
            <li>{{ $elem }}</li>
        @endforeach
    </ul>
@else
    <p>{{ $data }}</p>
@endif
</body> 
</html>
