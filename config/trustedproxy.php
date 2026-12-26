<?php

// Quién puede decir cuál es la IP real y si la visita llegó por https.
// "*" confía solo en el equipo que se conecta directo (el proxy o el túnel), así que úsalo
// únicamente si la página no recibe visitas sin pasar por él.
return [

    'proxies' => env('TRUSTED_PROXIES'),

];
