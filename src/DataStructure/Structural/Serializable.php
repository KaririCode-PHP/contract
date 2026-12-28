<?php

declare(strict_types=1);

namespace KaririCode\Contract\DataStructure\Structural;

/**
 * Preserves the legacy 2.x serialization and reconstitution port.
 * Defines the contract for serializing and deserializing data.
 * Preconditions: Deserialize only a representation accepted by the implementing type; trust, parsing and validation belong to the implementation.
 * Thread-safety: Deserialization changes state; coordinate it with readers.
 * Side effects: serialize() returns a representation; deserialize() updates object state.
 * Example: `$representation = $object->serialize();`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * $value = new class implements \KaririCode\Contract\DataStructure\Structural\Serializable {
 *     private string $text = 'before';
 *     public function serialize(): mixed { return $this->text; }
 *     public function deserialize(mixed $data): void { $this->text = (string) $data; }
 * };
 * assert($value->serialize() === 'before');
 * $value->deserialize('after');
 * assert($value->serialize() === 'after');
 * ```
 *
 * References: Contract ADR-002; Specification §9.2 for the replacement reconstitution model.
 * @category  Interfaces
 * @api
 * @see       https://kariricode.org/
 */
interface Serializable
{
    /**
     * Serializes the object.
     *
     * @return mixed The serialized representation of the object
     */
    public function serialize(): mixed;

    /**
     * Unserializes the object.
     *
     * @param mixed $data The serialized representation of the object
     */
    public function deserialize(mixed $data): void;
}
