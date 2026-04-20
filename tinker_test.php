<?php
$models = app('gemini')->models()->list()->models;
foreach($models as $m) {
    if (str_contains($m->name, 'gemini')) {
        echo $m->name . "\n";
    }
}
