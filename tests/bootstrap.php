<?php

declare( strict_types = 1 );

require_once __DIR__ . '/../vendor/autoload.php';

use Ocolin\EasyEnv\LoadEnv;

try {
    new LoadEnv( files: __DIR__ . '/../.env', append: true );
}
catch( Throwable $e ) {
    echo $e->getMessage();
}