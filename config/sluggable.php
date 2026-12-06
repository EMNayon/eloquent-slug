<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Columns
    |--------------------------------------------------------------------------
    |
    | The slug is made from the "source" column and saved in the "column"
    | column. A model can override these with $slugFrom and $slugColumn.
    |
    */

    'source' => 'title',

    'column' => 'slug',

    'separator' => '-',

    /*
    |--------------------------------------------------------------------------
    | Regenerate on update
    |--------------------------------------------------------------------------
    |
    | When true, changing the title also changes the slug. Keep it false
    | if old URLs must keep working.
    |
    */

    'regenerate_on_update' => false,

    /*
    |--------------------------------------------------------------------------
    | Keep Unicode
    |--------------------------------------------------------------------------
    |
    | When true, Bangla and other non-Latin letters stay in the slug:
    | "আমার সোনার বাংলা" => "আমার-সোনার-বাংলা".
    |
    */

    'keep_unicode' => false,

];
