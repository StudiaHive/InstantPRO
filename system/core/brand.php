<?php

/**
 * Показываемая версия продукта из system/config/brand.ini.
 * Внутренняя версия ядра (system/config/version.ini) не меняется.
 */
class cmsBrand {

    private static $brand = null;

    public static function version($fallback = '') {

        if (self::$brand === null) {
            $file = cmsConfig::get('root_path') . ltrim(ICMS_CONFIG_DIR, '/') . 'brand.ini';
            self::$brand = is_readable($file) ? (parse_ini_file($file) ?: []) : [];
        }

        return !empty(self::$brand['product_version']) ? self::$brand['product_version'] : $fallback;
    }
}
