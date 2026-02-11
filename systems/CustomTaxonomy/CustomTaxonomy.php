<?php

$current = __FILE__; // הקובץ שמריץ את הקוד הזה

foreach (glob(get_template_directory() . '/systems/CustomTaxonomy/*.php') as $file) {
    if (realpath($file) === realpath($current)) {
        continue; // לדלג על הקובץ הנוכחי
    }
    
    require_once $file;
}