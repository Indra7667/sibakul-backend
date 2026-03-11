<?php
namespace App\Common;
use Carbon\Carbon;

class TypeHandler
{
    /**
     * [verbose => normalType]
     * @var array
     */
    private static array $alias = [
        "int"       => "integer",
        "integer"   => "integer",
        "str"       => "string", // common string
        "string"    => "string", // common string
        "wys"       => "wysiwyg", // wysiwyg string
        "wysiwyg"   => "wysiwyg", // wysiwyg string
        "bool"      => "boolean",
        "boolean"   => "boolean",
        "empty"     => "null",
        "null"      => "null",
        "date"      => "date",
    ];

    /**
     * check if a type is sanitable
     * @param string $value // input type name
     * @return bool
     */
    final public static function typeValid(string $value): bool
    {
        return \array_key_exists($value, self::$alias);
    }

    /**
     * get all valid types
     * @return array
     */
    final public static function getValid(): array
    {
        return self::$alias;
    }

    /**
     * change verbose type to normalType based on self::alias
     * @param string $type verboseType
     * @return string normalType
     */
    final public static function normalizeType(string $type): string
    {
        return \array_key_exists($type, self::$alias) ? self::$alias[$type] : 'null';
    }

    /**
     * get the default empty-equivalent value for each sanitable data types
     * @param string $type that you need the default value of
     * @return bool|int|string|null the default value of the type
     */
    final public static function getDefault(string $type) {
        $normal = self::normalizeType($type);
        $default = match ($normal) {
            'wysiwyg'=> '',
            'string' => '',
            'integer' => 0,
            'boolean' => false,
            'null' => null,
            'date' => Carbon::now()->format('Y-m-d H:i:s'),
            // 'date' => date("Y-m-d H:i:s"),
            default => null
        };
        return $default;
    }
}
