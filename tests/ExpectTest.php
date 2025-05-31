<?php

declare(strict_types=1);

namespace Aedon\Test;

use Aedon\Expect;
use ArrayIterator;
use BadFunctionCallException;
use InvalidArgumentException;
use org\bovigo\vfs\vfsStream;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RangeException;
use RuntimeException;
use SplFileInfo;
use stdClass;
use UnexpectedValueException;

use function gettype;

final class ExpectTest extends TestCase
{
    #[Override]
    protected function setUp(): void
    {
        Expect::resetCustomExceptions();
    }

    public function testShouldUseProvidedCustomException(): void
    {
        Expect::registerCustomException('isTrue', InvalidArgumentException::class);

        self::expectException(InvalidArgumentException::class);

        Expect::isTrue(false);
    }

    public function testShouldUseProvidedCustomExceptionCallableWithException(): void
    {
        $value = false;

        Expect::registerCustomException('isTrue', function () use (&$value) {
            $value = true;
        });

        self::expectException(RuntimeException::class);

        Expect::isTrue(false);
        self::assertTrue($value);
    }

    public function testShouldUseProvidedCustomExceptionCallableWithoutException(): void
    {
        $value = false;

        Expect::registerCustomException('isTrue', function () use (&$value) {
            $value = true;
            return false;
        });

        Expect::isTrue(false);
        self::assertTrue($value);
    }

    public function testShouldResetCustomsExceptions(): void
    {
        Expect::registerCustomException('isTrue', InvalidArgumentException::class);

        self::expectException(InvalidArgumentException::class);

        Expect::isTrue(false);

        Expect::resetCustomExceptions();

        self::expectException(RuntimeException::class);

        Expect::isTrue(false);
    }

    static public function provideIsTrueData(): array
    {
        return [
            [true, false],
            [false, true],
        ];
    }

    #[DataProvider('provideIsTrueData')]
    public function testIsTrueShouldThrowException(bool $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(RuntimeException::class);
        }

        Expect::isTrue($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsFalseData(): array
    {
        return [
            [true, true],
            [false, false],
        ];
    }

    #[DataProvider('provideIsFalseData')]
    public function testIsFalseShouldThrowException(bool $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(RuntimeException::class);
        }

        Expect::isFalse($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsNotEmptyData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], false],
            [0, true],
            [5, false],
            ['', true],
            ['test', false],
            ['0', true],
            ['0.0', true],
            ['5', false],
            ['5.5', false],
            [0.0, true],
            [5.5, false],
            [true, false],
            [false, true],
            [new stdClass(), false],
            [function () {}, false],
        ];
    }

    #[DataProvider('provideIsNotEmptyData')]
    public function testIsNotEmptyShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isNotEmpty($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsNumericData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, false],
            [5, false],
            ['', true],
            ['test', true],
            ['0', false],
            ['0.0', false],
            ['5', false],
            ['5.5', false],
            [0.0, false],
            [5.5, false],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, true],
        ];
    }

    #[DataProvider('provideIsNumericData')]
    public function testIsNumericShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isNumeric($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsIntData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, false],
            [5, false],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, true],
        ];
    }

    #[DataProvider('provideIsIntData')]
    public function testIsIntShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isInt($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsFloatData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, false],
            [5.5, false],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, true],
        ];
    }

    #[DataProvider('provideIsFloatData')]
    public function testIsFloatShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isFloat($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsBoolData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, false],
            [false, false],
            [new stdClass(), true],
            [function () {}, true],
        ];
    }

    #[DataProvider('provideIsBoolData')]
    public function testIsBoolShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isBool($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsObjectData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), false],
            [function () {}, true],
        ];
    }

    #[DataProvider('provideIsObjectData')]
    public function testIsObjectShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isObject($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsStringData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, true],
            [5, true],
            ['', false],
            ['test', false],
            ['0', false],
            ['0.0', false],
            ['5', false],
            ['5.5', false],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, true],
        ];
    }

    #[DataProvider('provideIsStringData')]
    public function testIsStringShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isString($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsArrayData(): array
    {
        return [
            [null, true],
            [[], false],
            [[1, 2, 3], false],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, true],
        ];
    }

    #[DataProvider('provideIsArrayData')]
    public function testIsArrayShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isArray($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsInstanceOfData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), false],
            [function () {}, true],
        ];
    }

    #[DataProvider('provideIsInstanceOfData')]
    public function testIsInstanceOfShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(UnexpectedValueException::class);
        }

        Expect::isInstanceOf($value, stdClass::class);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsNullData(): array
    {
        return [
            [null, false],
            [[], true],
            [[1, 2, 3], true],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, true],
        ];
    }

    #[DataProvider('provideIsNullData')]
    public function testIsNullShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isNull($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsNotNullData(): array
    {
        return [
            [null, true],
            [[], false],
            [[1, 2, 3], false],
            [0, false],
            [5, false],
            ['', false],
            ['test', false],
            ['0', false],
            ['0.0', false],
            ['5', false],
            ['5.5', false],
            [0.0, false],
            [5.5, false],
            [false, false],
            [false, false],
            [new stdClass(), false],
            [function () {}, false],
        ];
    }

    #[DataProvider('provideIsNotNullData')]
    public function testIsNotNullShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isNotNull($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsLowerThanData(): array
    {
        return [
            [null, 5, true],
            [[], 5, true],
            [[1, 2, 3], 5, true],
            [0, 5, false],
            [5, 5, true],
            ['', 5, true],
            ['test', 5, true],
            ['0', 5, true],
            ['0.0', 5, true],
            ['5', 5, true],
            ['5.5', 5, true],
            [0.0, 5, false],
            [5.5, 5, true],
            [true, 5, true],
            [false, 5, true],
            [new stdClass(), 5, true],
            [function () {}, 5, true],
            [5.0, 5.1, false],
        ];
    }

    #[DataProvider('provideIsLowerThanData')]
    public function testIsLowerThanShouldThrowException(mixed $value, int|float $maxValue, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(RangeException::class);
        }

        Expect::isLowerThan($value, $maxValue);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsLowerThanOrEqualData(): array
    {
        return [
            [null, 5, true],
            [[], 5, true],
            [[1, 2, 3], 5, true],
            [0, 5, false],
            [5, 5, false],
            ['', 5, true],
            ['test', 5, true],
            ['0', 5, true],
            ['0.0', 5, true],
            ['5', 5, true],
            ['5.5', 5, true],
            [0.0, 5, false],
            [5.5, 5, true],
            [true, 5, true],
            [false, 5, true],
            [new stdClass(), 5, true],
            [function () {}, 5, true],
            [5.1, 5.1, false],
        ];
    }

    #[DataProvider('provideIsLowerThanOrEqualData')]
    public function testIsLowerThanOrEqualShouldThrowException(mixed $value, int|float $maxValue, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(RangeException::class);
        }

        Expect::isLowerThanOrEqual($value, $maxValue);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsGreaterThanData(): array
    {
        return [
            [null, 5, true],
            [[], 5, true],
            [[1, 2, 3], 5, true],
            [0, 5, true],
            [5, 5, true],
            ['', 5, true],
            ['test', 5, true],
            ['0', 5, true],
            ['0.0', 5, true],
            ['5', 5, true],
            ['5.5', 5, true],
            [0.0, 5, true],
            [5.5, 5, false],
            [true, 5, true],
            [false, 5, true],
            [new stdClass(), 5, true],
            [function () {}, 5, true],
            [5.1, 5.0, false],
        ];
    }

    #[DataProvider('provideIsGreaterThanData')]
    public function testIsGreaterThanOShouldThrowException(mixed $value, int|float $minValue, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(RangeException::class);
        }

        Expect::isGreaterThan($value, $minValue);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsGreaterThanOrEqualData(): array
    {
        return [
            [null, 5, true],
            [[], 5, true],
            [[1, 2, 3], 5, true],
            [0, 5, true],
            [5, 5, false],
            ['', 5, true],
            ['test', 5, true],
            ['0', 5, true],
            ['0.0', 5, true],
            ['5', 5, true],
            ['5.5', 5, true],
            [0.0, 5, true],
            [5.5, 5, false],
            [true, 5, true],
            [false, 5, true],
            [new stdClass(), 5, true],
            [function () {}, 5, true],
            [5.1, 5.1, false],
        ];
    }

    #[DataProvider('provideIsGreaterThanOrEqualData')]
    public function testIsGreaterThanOrEqualShouldThrowException(mixed $value, int|float $minValue, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(RangeException::class);
        }

        Expect::isGreaterThanOrEqual($value, $minValue);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsCallableData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, false],
        ];
    }

    #[DataProvider('provideIsCallableData')]
    public function testIsCallableShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(BadFunctionCallException::class);
        }

        Expect::isCallable($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsInvokableData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, false],
        ];
    }

    #[DataProvider('provideIsInvokableData')]
    public function testIsInvokableShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(BadFunctionCallException::class);
        }

        Expect::isInvokable($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideHasArrayValueData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, true],
            [1, false],
            [2, false],
            [3, false],
        ];
    }

    #[DataProvider('provideHasArrayValueData')]
    public function testHasArrayValueShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(UnexpectedValueException::class);
        }

        $testArray = [1, 2, 3];

        Expect::hasArrayValue($value, $testArray);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideHasArrayKeyData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, true],
            [1, false],
            [2, false],
            [3, false],
        ];
    }

    #[DataProvider('provideHasArrayKeyData')]
    public function testHasArrayKeyShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(UnexpectedValueException::class);
        }

        $testArray = [1 => 1, 2 => 2, 3 => 3];

        Expect::hasArrayKey($value, $testArray);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    public function testIsFileShouldThrowException(): void
    {
        $vfs = vfsStream::setup('var', null, [
            'test.log' => '',
        ]);

        $value = $vfs->getChild('var/test.log')->url();
        Expect::isFile($value);

        $value = $vfs->url();
        self::expectException(InvalidArgumentException::class);
        Expect::isFile($value);
    }

    public function testIsReadableFileShouldThrowException(): void
    {
        $vfs = vfsStream::setup('var', null, [
            'test.log' => '',
        ]);

        $value = $vfs->getChild('var/test.log')->url();
        Expect::isReadableFile($value);

        $value = $vfs->url();
        self::expectException(InvalidArgumentException::class);
        Expect::isReadableFile($value);
    }

    public function testIsWritableFileShouldThrowException(): void
    {
        $vfs = vfsStream::setup('var', null, [
            'test.log' => '',
        ]);

        $value = $vfs->getChild('var/test.log')->url();
        Expect::isWritableFile($value);

        $value = $vfs->url();
        self::expectException(InvalidArgumentException::class);
        Expect::isWritableFile($value);
    }

    public function testIsPathShouldThrowException(): void
    {
        $vfs = vfsStream::setup('var', null, [
            'test.log' => '',
        ]);

        $value = $vfs->url();
        Expect::isPath($value);

        $value = $vfs->getChild('var/test.log')->url();
        self::expectException(InvalidArgumentException::class);
        Expect::isPath($value);
    }

    public function testIsReadablePathShouldThrowException(): void
    {
        $vfs = vfsStream::setup('var', null, [
            'test.log' => '',
        ]);

        $value = $vfs->url();
        Expect::isReadablePath($value);

        $value = $vfs->getChild('var/test.log')->url();
        self::expectException(InvalidArgumentException::class);
        Expect::isReadablePath($value);
    }

    public function testIsWritablePathShouldThrowException(): void
    {
        $vfs = vfsStream::setup('var', null, [
            'test.log' => '',
        ]);

        $value = $vfs->url();
        Expect::isWritablePath($value);

        $value = $vfs->getChild('var/test.log')->url();
        self::expectException(InvalidArgumentException::class);
        Expect::isWritablePath($value);
    }

    static public function provideIsCountableData(): array
    {
        return [
            [null, true],
            [[], false],
            [[1, 2, 3], false],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, true],
        ];
    }

    #[DataProvider('provideIsCountableData')]
    public function testIsCountableShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(UnexpectedValueException::class);
        }

        Expect::isCountable($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsIterableData(): array
    {
        return [
            [null, true],
            [[], false],
            [[1, 2, 3], false],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, true],
        ];
    }

    #[DataProvider('provideIsIterableData')]
    public function testIsIterableShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(UnexpectedValueException::class);
        }

        Expect::isIterable($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsResourceData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, true],
        ];
    }

    #[DataProvider('provideIsResourceData')]
    public function testIsResourceShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(UnexpectedValueException::class);
        }

        Expect::isResource($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsSubclassOfData(): array
    {
        return [
            [null, true],
            [[], true],
            [[1, 2, 3], true],
            [0, true],
            [5, true],
            ['', true],
            ['test', true],
            ['0', true],
            ['0.0', true],
            ['5', true],
            ['5.5', true],
            [0.0, true],
            [5.5, true],
            [true, true],
            [false, true],
            [new stdClass(), true],
            [function () {}, true],
            [new class extends stdClass {}, false],
        ];
    }

    #[DataProvider('provideIsSubclassOfData')]
    public function testIsSubclassOfShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(UnexpectedValueException::class);
        }

        Expect::isSubClassOf($value, stdClass::class);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsNotFalseData(): array
    {
        return [
            [null, false],
            [[], false],
            [[1, 2, 3], false],
            [0, false],
            [5, false],
            ['', false],
            ['test', false],
            ['0', false],
            ['0.0', false],
            ['5', false],
            ['5.5', false],
            [0.0, false],
            [5.5, false],
            [true, false],
            [false, true],
            [new stdClass(), false],
            [function () {}, false],
        ];
    }

    #[DataProvider('provideIsNotFalseData')]
    public function testIsNotFalseShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isNotFalse($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static public function provideIsNotTrueData(): array
    {
        return [
            [null, false],
            [[], false],
            [[1, 2, 3], false],
            [0, false],
            [5, false],
            ['', false],
            ['test', false],
            ['0', false],
            ['0.0', false],
            ['5', false],
            ['5.5', false],
            [0.0, false],
            [5.5, false],
            [false, false],
            [true, true],
            [new stdClass(), false],
            [function () {}, false],
        ];
    }

    #[DataProvider('provideIsNotTrueData')]
    public function testIsNotTrueShouldThrowException(mixed $value, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isNotTrue($value);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }

    static  public function provideIsIterableOfData(): array
    {
        return [
            [[new stdClass()], stdClass::class, false],
            [[1, 2, 3], stdClass::class, true],
            [new ArrayIterator([new stdClass(), new stdClass()]), stdClass::class, false],
            [new ArrayIterator([1, 2, 3]), SplFileInfo::class, true],
            [
                [1, 2, 3],
                /** @param mixed $item */
                function ($item) {
                    return gettype($item) === 'integer';
                },
                false
            ],
            [
                ['1', '2', 3],
                /** @param mixed $item */
                function ($item) {
                    return gettype($item) === 'string';
                },
                true
            ],
        ];
    }

    #[DataProvider('provideIsIterableOfData')]
    public function testIsIterableOfShouldThrowException(iterable $iterable, string|callable $type, bool $expectException): void
    {
        if ($expectException) {
            self::expectException(InvalidArgumentException::class);
        }

        Expect::isIterableOf($iterable, $type);

        if (!$expectException) {
            self::assertTrue(true);
        }
    }
}
