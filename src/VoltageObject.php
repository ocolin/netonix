<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

class VoltageObject
{
    /**
     * @var int Index of voltage reading.
     */
    public int $index;

    /**
     * @var string Description of voltage reading.
     */
    public string $descr;

    /**
     * @var float Voltage reading.
     */
    public float $voltage;
}