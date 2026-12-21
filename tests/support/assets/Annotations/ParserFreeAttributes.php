<?php

/**
 * This file is part of the Phalcon Framework.
 *
 * (c) Phalcon Team <team@phalcon.io>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

/**
 * Reads a native attribute with the classes of Phalcon only, to prove that the
 * docblock parser (phalcon/annotations) is not needed. Run by
 * ParseWithoutParserTest in a new PHP process.
 *
 * Usage: php ParserFreeAttributes.php <path to src>
 */

use Phalcon\Annotations\Adapter\Memory;
use Phalcon\Annotations\AttributesReader;

#[Attribute]
final class ParserFreeLabel
{
    public function __construct(
        public string $text,
        public int $size = 0
    ) {
    }
}

#[ParserFreeLabel('Hello', size: 3)]
final class ParserFreeExample
{
}

$src = $argv[1];

spl_autoload_register(
    static function (string $class) use ($src): void {
        if (str_starts_with($class, 'Phalcon\\')) {
            $file = $src . '/' . str_replace('\\', '/', substr($class, 8)) . '.php';

            if (is_file($file)) {
                require $file;
            }
        }
    }
);

if (class_exists('Phalcon\\Annotations\\Docblock\\Scanner\\Opcode')) {
    echo 'PARSER-AVAILABLE', PHP_EOL;
    exit(2);
}

$adapter = new Memory();
$adapter->setReader(new AttributesReader());

$annotation = $adapter
    ->get(ParserFreeExample::class)
    ->getClassAnnotations()
    ->get(ParserFreeLabel::class)
;

echo json_encode(
    [
        $annotation->getArgument(0),
        $annotation->getNamedArgument('size'),
        $annotation->getArguments(),
    ]
), PHP_EOL;
