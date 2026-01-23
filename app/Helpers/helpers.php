<?php

if (!function_exists('fechaActual')) {
    function fechaActual($formato)
    {
        return date($formato);
    }
}
?>