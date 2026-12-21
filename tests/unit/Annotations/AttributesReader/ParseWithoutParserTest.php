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

namespace Phalcon\Tests\Unit\Annotations\AttributesReader;

use Phalcon\Talon\PHPUnit\AbstractUnitTestCase;
use Phalcon\Talon\Talon;

use function dirname;
use function escapeshellarg;
use function exec;
use function implode;

use const PHP_BINARY;

/**
 * Reading attributes must work when phalcon/annotations, the docblock parser,
 * is not installed. The package is a development dependency of the framework
 * and only a suggestion for users, so the test runs the reader in a new PHP
 * process that can load the classes of Phalcon only.
 */
final class ParseWithoutParserTest extends AbstractUnitTestCase
{
    /**
     * @issue  https://github.com/phalcon/phalcon/issues/938
     * @author Phalcon Team <team@phalcon.io>
     * @since  2026-12-21
     */
    public function testAttributesReadWithoutTheDocblockParser(): void
    {
        $script = Talon::settings()
                       ->supportPath('assets/Annotations/ParserFreeAttributes.php')
        ;
        $src    = dirname(__DIR__, 4) . '/src';

        $output   = [];
        $exitCode = 0;
        exec(
            escapeshellarg(PHP_BINARY) . ' -d display_errors=1 '
            . escapeshellarg($script) . ' ' . escapeshellarg($src) . ' 2>&1',
            $output,
            $exitCode
        );

        $this->assertSame(0, $exitCode, implode("\n", $output));
        $this->assertSame(
            ['["Hello",3,{"0":"Hello","size":3}]'],
            $output
        );
    }
}
