<?php

/*
APIKEY (PRODUCCION)
$curlopt_url = 'https://api.haulmer.com/v2/dte/document';
apikey:1648a6daf01f462b9c3f63fcd7e4182a

APIKEY (DESARROLLO)
$curlopt_url = 'https://dev-api.haulmer.com/v2/dte/document';
apikey:928e15a2d14d4a6292345f04960f4bd3
*/

if (env('APP_DEBUG')) {

    // Desarrollo
    return [

        'curlopt_url'=> 'https://dev-api.haulmer.com/v2/dte/document',
        'curlopt_url_document_received' => 'https://dev-api.haulmer.com/v2/dte/document/received',
        'curlopt_url_document_detail' =>'https://dev-api.haulmer.com/v2/dte/document/',        
    ];
}
else {
    // Produccion
    return [

        'curlopt_url'=>'https://api.haulmer.com/v2/dte/document',
        'curlopt_url_document_received'=>'https://api.haulmer.com/v2/dte/document/received',
        'curlopt_url_document_detail'=>'https://api.haulmer.com/v2/dte/document/',
        
    ];
}




