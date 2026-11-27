<?php

namespace backend\assets;

use common\assets\BaseThemeAsset;

/**
 * Backend application asset bundle.
 */
class AppAsset extends BaseThemeAsset
{
    public function init()
    {
        parent::init();

        $this->css[] = 'css/inventario-modulos.css';

        // Agregar JS específico de backend si es necesario
        // $this->js[] = 'js/backend-specific.js';
    }
}
