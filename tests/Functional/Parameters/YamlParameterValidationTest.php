<?php

/*
 * This file is part of the API Platform project.
 *
 * (c) Kévin Dunglas <dunglas@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace ApiPlatform\Tests\Functional\Parameters;

use ApiPlatform\Test\ApiTestCase;
use ApiPlatform\Tests\Fixtures\TestBundle\Model\YamlParameter;
use ApiPlatform\Tests\SetupClassResourcesTrait;
use PHPUnit\Framework\Attributes\DataProvider;

final class YamlParameterValidationTest extends ApiTestCase
{
    use SetupClassResourcesTrait;

    protected static ?bool $alwaysBootKernel = false;

    /**
     * @return class-string[]
     */
    public static function getResources(): array
    {
        return [YamlParameter::class];
    }

    public function testValidQuery(): void
    {
        self::createClient()->request('GET', 'yaml_parameters?search=a&pattern=1');
        $this->assertResponseIsSuccessful();
    }

    /**
     * @param array<int,array{propertyPath: string, message: string}> $expectedViolations
     */
    #[DataProvider('provideInvalidQueryStrings')]
    public function testInvalidQuery(string $queryString, array $expectedViolations): void
    {
        $response = self::createClient()->request('GET', 'yaml_parameters?'.$queryString);
        $this->assertResponseStatusCodeSame(422);
        $this->assertArraySubset(['violations' => $expectedViolations], $response->toArray(false));
    }

    public static function provideInvalidQueryStrings(): array
    {
        return [
            'missing required parameter' => ['pattern=1', [['propertyPath' => 'search', 'message' => 'This value should not be null.']]],
            'schema pattern mismatch' => ['search=a&pattern=no', [['propertyPath' => 'pattern', 'message' => 'This value is not valid.']]],
        ];
    }
}
