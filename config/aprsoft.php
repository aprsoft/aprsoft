<?php

return [

    'manual_password'=>false,

    // Control global: si true, todos los botones usan iconos; si false, todos usan texto
    'pdf_buttons_use_icons' => true,  


    'pdf_actions' => [
        'download' => [
            'route'  => 'pdf.generate',
            'label'  => 'Descargar',
            'color'  => 'bg-gray-400 hover:bg-gray-500',
            'icons'  => ['heroicon-o-arrow-down-tray'],
        ],
        'print' => [
            'route'  => 'pdf.generate',
            'label'  => 'Imprimir',
            'color'  => 'bg-gray-600 hover:bg-gray-700',
            'icons'  => ['heroicon-o-printer'],
        ],
        'mail' => [
            'route'  => 'mail.send',
            'label'  => 'Email',
            'color'  => 'bg-green-600 hover:bg-green-700',
            'icons'  => ['heroicon-o-envelope'],
        ],        
    ],

];
