<?php

namespace DualMedia\Common\Interface;

/**
 * Interface to enforce an id getter method.
 */
interface IdentifiableInterface
{
    public function getId(): string|int|null;
}
