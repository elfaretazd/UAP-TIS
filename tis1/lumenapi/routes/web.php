<?php

use Illuminate\Support\Str; 

$router->get('/key', function () {
return Str::random(32);
});