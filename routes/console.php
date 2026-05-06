<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:shop', function () {
    $this->info('Aroma Shop: дипломный интернет-магазин эфирных масел с API интеграции 1С.');
});
