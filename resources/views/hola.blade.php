<h1>hola desde Vista y Controlador</h1>
@php
    $c = 1;
@endphp

@while ($c < 10)
    {{$c}},
    @php
        $c++;
    @endphp
@endwhile
