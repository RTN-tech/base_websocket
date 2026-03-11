<?php

// app/Helpers/helpers.php

foreach (glob(__DIR__ . '/*_helpers.php') as $filename) {
    require_once($filename);
}



