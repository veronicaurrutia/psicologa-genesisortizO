<?php

// Datos de la página. Se envían completos al navegador: no pongas aquí nada privado.
return [

    'nombre' => 'Genesis',

    'whatsapp' => '56935608647',            // solo dígitos, con código de país
    'whatsappVisible' => '+56 9 3560 8647', // como se muestra en la página
    'correo' => 'ps.ortizchandia@gmail.com',

    // PENDIENTE: confirmar el horario con Genesis. Mientras sea false se muestra un aviso arriba.
    'horarioConfirmado' => false,

    // 1 = lunes … 7 = domingo. Un día que no aparece, no atiende.
    'horario' => [
        1 => ['09:00', '10:00', '11:00', '12:00', '15:00', '16:00', '17:00', '18:00'],
        2 => ['09:00', '10:00', '11:00', '12:00', '15:00', '16:00', '17:00', '18:00'],
        3 => ['09:00', '10:00', '11:00', '12:00', '15:00', '16:00', '17:00', '18:00'],
        4 => ['09:00', '10:00', '11:00', '12:00', '15:00', '16:00', '17:00', '18:00'],
        5 => ['09:00', '10:00', '11:00', '12:00', '15:00', '16:00'],
    ],

    // PENDIENTE: confirmar. Si queda una sola, la página no la pregunta.
    'modalidades' => ['Por videollamada', 'En la consulta'],

    // Hasta cuántos días hacia adelante se puede pedir. Siempre desde mañana.
    'diasHaciaAdelante' => 45,

    // Días sin atención: feriados, vacaciones. Formato AAAA-MM-DD.
    'diasCerrados' => ['2026-12-25', '2027-01-01'],

    // Horas ya tomadas. Formato 'AAAA-MM-DD HH:MM'.
    'horasTomadas' => [],

];
