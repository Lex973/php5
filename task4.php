<?php
class BaseModel {
    protected static string $table = 'base';

    public static function getTable(): string {
        return static::$table;
    }

    public static function getTableSelf(): string {
        return self::$table;
    }
}

class User extends BaseModel {
    protected static string $table = 'users';
}

class Order extends BaseModel {
    protected static string $table = 'orders';
}

echo '<h2>4. Наследование и статика</h2>';
echo 'static:: User — ' . User::getTable() . '<br>';
echo 'static:: Order — ' . Order::getTable() . '<br>';
echo 'self:: User — ' . User::getTableSelf() . '<br>';
echo 'self:: Order — ' . Order::getTableSelf();
