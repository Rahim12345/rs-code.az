<?php

/*
| RS-CODE AI — şirkət / müəssisə → layihələr
| Tapşırığın "company" sahəsi layihə adı və ya şirkət adı ola bilər; burada hansı şirkətə aid olduğu yazılır.
| Layihə adı şirkət adı ilə eynidirsə, panel onu "Ümumi" (layihə qeyd olunmayıb) kimi göstərir.
| Yeni müştəri və ya layihə gələndə buraya əlavə et (siyahıda olmayanlar "Digər" altında görünür).
*/
return [
    'RS-CODE (öz məhsullar)' => ['RS-CODE', 'rs-code.az', 'RS POS', 'Kursometr', 'Dovrun', 'vuvaz.com', 'Smart Universitet'],
    'ADPK'                   => ['ADPK', 'my.adpk.edu.az', 'adpk.edu.az'],
    'ADPU'                   => ['ADPU', 'adpu.edu.az', 'Fakültə saytları'],
    'Corn'                   => ['Corn', 'corn.az', 'mmlogistics.az', 'cornadvertising.uz', 'corngroup.az'],
    'TİS'                    => ['TİS', 'ptim'],
    'Sənan Süleymanlı'       => ['Sənan layihələri', 'AFFIDACONS', 'BasicDemy LMS', 'basicdemy.com'],
    'Fərid İsmayılov'        => ['farid-ismayilov.com'],
    'IYS'                    => ['IYS'],

    // Köhnə / alternativ adlar → əsas layihə adı
    '_aliases' => [
        'vuvaz.com'        => ['vuvaz', 'Gab', 'vuvaz/Gab'],          // Gab layihəsi vuvaz.com-a çevrilib
        'BasicDemy LMS'    => ['BasicDemy', 'erp.basicdemy.com'],
        'Sənan layihələri' => ['Sənan Süleymanlı'],
        'AFFIDACONS'       => ['affidacons.com', 'affidacon'],
        'mmlogistics.az'   => ['mml.corn.az', 'MM Logistics'],   // mml.corn.az test ünvanı idi
        'Smart Universitet' => ['smartuniversitet.com', 'demo.edu.smartuniversitet.com', 'SmartUni'],
    ],
];
