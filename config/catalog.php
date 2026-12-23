<?php

/*
| Controles listos para comprar (catálogo de PS5).
| El precio se toma de aquí en el servidor al agregar al carrito.
| Imágenes en public/catalog/{slug}/front|angle|back|back-angle.webp
*/

$tmr      = ['es' => 'Joysticks TMR Hall-Effect (anti-drift)', 'en' => 'TMR Hall-Effect Joysticks'];
$clicky   = ['es' => 'Botones frontales tipo clic', 'en' => 'Clicky Face Buttons'];
$mouse    = ['es' => 'Gatillos tipo clic de mouse', 'en' => 'Mouse Click Triggers'];
$paddles  = ['es' => '4 botones traseros remapeables', 'en' => '4 Remappable Back Buttons'];
$antislip = ['es' => 'Carcasa trasera texturizada antideslizante', 'en' => 'Anti-Slip Textured Back Shell'];

return [
    'black-edition' => [
        'name' => 'Black Edition',
        'model' => 'ps5',
        'price' => 195.00,
        'features' => [$tmr, $clicky, $mouse, $antislip],
    ],
    'gray-edition' => [
        'name' => 'Gray Edition',
        'model' => 'ps5',
        'price' => 215.00,
        'features' => [$tmr, $clicky, $mouse, $antislip],
    ],
    'shadow-frost-pro' => [
        'name' => 'Shadow Frost Pro',
        'model' => 'ps5',
        'price' => 250.00,
        'features' => [$tmr, $clicky, $mouse, $paddles, $antislip,
            ['es' => 'Carcasa frontal toda negra', 'en' => 'All-Black Front Shell']],
    ],
    'carbon-pro' => [
        'name' => 'Carbon Pro',
        'model' => 'ps5',
        'price' => 280.00,
        'features' => [$tmr, $clicky, $mouse, $paddles],
    ],
    'neon-drift' => [
        'name' => 'Neon Drift',
        'model' => 'ps5',
        'price' => 280.00,
        'features' => [$tmr, $clicky, $mouse, $paddles, $antislip,
            ['es' => 'Carcasa frontal con diseño abstracto azul neón', 'en' => 'Neon Blue Abstract Design Front Shell']],
    ],
    'crimson-shadow' => [
        'name' => 'Crimson Shadow',
        'model' => 'ps5',
        'price' => 280.00,
        'features' => [$tmr, $clicky, $mouse, $paddles, $antislip],
    ],
    'blue-vortex' => [
        'name' => 'Blue Vortex',
        'model' => 'ps5',
        'price' => 280.00,
        'features' => [$tmr, $clicky, $mouse, $paddles, $antislip],
    ],
];
