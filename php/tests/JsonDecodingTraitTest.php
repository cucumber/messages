<?php

namespace Cucumber\Messages;

use Cucumber\Messages\DecodingException\MalformedJsonException;
use Cucumber\Messages\JsonEncodingTrait;
use Cucumber\Messages\DecodingException\SchemaViolationException;
use Cucumber\Messages\DecodingException\UnexpectedDecodingException;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\TestCase;

final class JsonDecodingTraitTest extends TestCase
{
    #[DoesNotPerformAssertions]
    public function testItCanDecodeSomeJsonToAnObject(): void
    {
        JsonDecodingTraitTestImpl::fromJson('[]');
    }

    public function testItThrowsIfGivenInvalidJson(): void
    {
        $this->expectException(MalformedJsonException::class);

        JsonDecodingTraitTestImpl::fromJson('{');
    }

    public function testItThrowsIfGivenValidJsonThatIsNotArray(): void
    {
        $this->expectException(SchemaViolationException::class);

        JsonDecodingTraitTestImpl::fromJson('true');
    }

    public function testItRethrowsUnexpectedErrors(): void
    {
        $this->expectException(UnexpectedDecodingException::class);

        // 'oops' is hardcoded in BrokenJsonDecodingTraitTestImpl
        $this->expectExceptionMessageIs('Unexpected decoding error: "oops"');

        BrokenJsonDecodingTraitTestImpl::fromJson('[]');
    }
}

final class JsonDecodingTraitTestImpl implements \JsonSerializable
{
    use JsonEncodingTrait;

    public static function fromArray(array $arr): self
    {
        return new self();
    }
}

final class BrokenJsonDecodingTraitTestImpl implements \JsonSerializable
{
    use JsonEncodingTrait;

    public static function fromArray(array $arr): self
    {
        throw new \RuntimeException('oops');
    }
}
