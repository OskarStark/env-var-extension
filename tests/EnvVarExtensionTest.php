<?php

declare(strict_types=1);

/*
 * This file is part of oskarstark/env-var-extension.
 *
 * (c) Oskar Stark <oskarstark@googlemail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace OskarStark\Twig\Tests;

use OskarStark\Twig\EnvVarExtension;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class EnvVarExtensionTest extends TestCase
{
    #[Test]
    public function extendAbstractExtension(): void
    {
        self::assertTrue((new \ReflectionClass(EnvVarExtension::class))->isSubclassOf(AbstractExtension::class));
    }

    #[Test]
    public function isFinal(): void
    {
        self::assertTrue((new \ReflectionClass(EnvVarExtension::class))->isFinal());
    }

    #[Test]
    public function numberOfFunctions(): void
    {
        $extension = new EnvVarExtension();

        self::assertCount(2, $extension->getFunctions());
    }

    #[Test]
    #[Depends('numberOfFunctions')]
    public function functions(): void
    {
        $extension = new EnvVarExtension();

        $functions = $extension->getFunctions();

        $function = $functions[0];
        self::assertInstanceOf(TwigFunction::class, $function);
        self::assertSame('env', $function->getName());

        $function = $functions[1];
        self::assertInstanceOf(TwigFunction::class, $function);
        self::assertSame('has_env', $function->getName());
    }

    #[Test]
    #[DataProvider('emptyOrBlankStrings')]
    public function getEnvThrowsExceptionOn(string $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('String must not be empty');

        $extension = new EnvVarExtension();
        $extension->getEnv($value);
    }

    #[Test]
    #[DataProvider('emptyOrBlankStrings')]
    public function hasEnvThrowsExceptionOn(string $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('String must not be empty');

        $extension = new EnvVarExtension();
        $extension->hasEnv($value);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function emptyOrBlankStrings(): iterable
    {
        yield 'empty' => [''];
        yield 'blank space' => [' '];
        yield 'blank spaces' => ['   '];
        yield 'blank tab' => ["\t"];
        yield 'blank newline' => ["\n"];
        yield 'blank carriage return' => ["\r"];
        yield 'blank mixed' => [" \t\n\r "];
    }
}
