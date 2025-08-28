<!-- resources/views/tabuada.blade.php -->
<h1>Tabuada do {{ $n }}</h1>
<ul>
    @for ($i = 1; $i <= 10; $i++)
        <li>{{ $n }} x {{ $i }} = {{ $n * $i }}</li>
    @endfor
</ul>
<h1>View Tabuada carregada!</h1>