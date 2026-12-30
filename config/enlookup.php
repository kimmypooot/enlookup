<?php

return [

    /*
    | The database connection that holds ERIS's `enlookup_schedules` and
    | `enlookup_examinees` tables (see the `eris` connection in database.php).
    | This app only reads them; give the connection a user that can only SELECT.
    | Unset means the default connection (used by the tests).
    */
    'connection' => env('ENLOOKUP_DB_CONNECTION') ?: null,

    /*
    | Where ratings are checked afterwards, and who to contact.
    */
    'ocsergs_url' => env('ENLOOKUP_OCSERGS_URL') ?: 'https://erpo.csc.gov.ph/ocsergs',
    'contact_email' => env('ENLOOKUP_CONTACT_EMAIL') ?: 'ro08.esd@csc.gov.ph',
    'contact_phone' => env('ENLOOKUP_CONTACT_PHONE') ?: '(053) 888-1811',

];
