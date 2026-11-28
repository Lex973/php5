<?php
class Config {
    private static array $settings = [];

    public static function set(string $key, mixed $value): void {
        self::$settings[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed {
        return array_key_exists($key, self::$settings) ? self::$settings[$key] : $default;
    }

    public static function all(): array {
        return self::$settings;
    }

    public static function remove(string $key): void {
        unset(self::$settings[$key]);
    }
}

Config::set('app_name', 'MyApp');
Config::set('language', 'ru');
Config::set('debug', true);
Config::set('version', '1.0');

echo '<h2>3. Хранилище настроек</h2>';
echo 'Язык: ' . Config::get('language') . '<br>';
echo 'Часовой пояс: ' . Config::get('timezone', 'UTC') . '<br>';
echo '<pre>' . print_r(Config::all(), true) . '</pre>';
Config::remove('debug');
echo 'После удаления debug:<pre>' . print_r(Config::all(), true) . '</pre>';
