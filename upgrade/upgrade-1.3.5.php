<?php
/**
 * josraregenimages 1.3.5: solo se regeneran los tamaños marcados en cada tipo de imagen (no en todos los que compartan el tamaño).
 *
 * @author josra
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_3_5($module)
{
    return $module->getUpdater()->registerHooks();
}
