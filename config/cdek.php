<?php

return [
    'app_upl'               => env('CDEK_APP_URL'),
    'grant_type'            => 'client_credentials',
    'client_id'             => env('CDEK_CLIENT_ID'),
    'client_secret'         => env('CDEK_CLIENT_SECRET'),
    'from_location'         => [
        'city'    => env('CDEK_FROM_LOCATION_CITY'),
        'address' => env('CDEK_FROM_LOCATION_ADDRESS'),
    ],
    'warehouse_uuid'        => env('CDEK_WAREHOUSE_UUID'),
    'shipment_template'     => "LRVL-HPRM-{order_id}-{delivery_id}",
    'shipment_box_template' => "LRVL-HPRM-BOX-{order_id}-{delivery_id}",
];
