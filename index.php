<?php

/*
|--------------------------------------------------------------------------
| Reenvío a public/ (respaldo para hosting compartido como Hostinger)
|--------------------------------------------------------------------------
|
| Si el .htaccess de la raíz no está activo (mod_rewrite deshabilitado),
| este archivo asegura que la aplicación arranque desde public/index.php.
| El index "real" de Laravel sigue viviendo en public/index.php.
|
*/

require __DIR__.'/public/index.php';
