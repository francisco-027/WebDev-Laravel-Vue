<h1>Welcome to the Students Page</h1>
{{$name}}
{{$course}}
{{$section}}

@if($name == 'admin')
    <p>Welcome Admin!</p>
@else
    <p>Welcome Guest!</p>
@endif