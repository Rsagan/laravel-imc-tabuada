<!-- resources/views/imc.blade.php -->
<h1>Cálculo do IMC</h1>
<p>Peso: {{ $peso }} kg</p>
<p>Altura: {{ $altura }} m</p>
<p>IMC: <strong>{{ $imc }}</strong></p>

@if ($imc < 18.5)
    <p>Classificação: Abaixo do peso</p>
@elseif ($imc < 25)
    <p>Classificação: Peso normal</p>
@elseif ($imc < 30)
    <p>Classificação: Sobrepeso</p>
@else
    <p>Classificação: Obesidade</p>
@endif
<h1>View IMC carregada!</h1>
