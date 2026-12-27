<?php

declare(strict_types=1);

namespace KaririCode\Contract\Serializer;

/**
 * Converts values between a supported representation and the component data model.
 * Defines the contract for a serializer that can convert data to and from specific formats.
 * Preconditions: Use the supported format; validation and bounded parsing of untrusted input belong to the implementation.
 * Thread-safety: Concurrent parser state and sharing depend on the implementation.
 * Side effects: serialize() encodes text; deserialize() parses and reconstructs an implementation-defined value.
 * Example: `$encoded = $serializer->serialize(['status' => 'ok']);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * $serializer = new class implements \KaririCode\Contract\Serializer\Serializer {
 *     public function serialize(mixed $input): string { return json_encode($input, JSON_THROW_ON_ERROR); }
 *     public function deserialize(string $data): mixed { return json_decode($data, true, flags: JSON_THROW_ON_ERROR); }
 * };
 * assert($serializer->deserialize($serializer->serialize(['status' => 'ok'])) === ['status' => 'ok']);
 * ```
 *
 * References: Contract ADR-002; Specification §9.2.
 * @category  Serializer
 * @api
 * @see       https://kariricode.org/
 */
interface Serializer
{
    /**
     * Serializes the provided input into a specific format.
     *
     * @param mixed $input The value to be serialized
     *
     * @return string The serialized data
     */
    public function serialize(mixed $input): string;

    /**
     * Deserializes the provided data from a specific format.
     *
     * @param string $data The serialized data
     *
     * @return mixed The deserialized value
     */
    public function deserialize(string $data): mixed;
}
