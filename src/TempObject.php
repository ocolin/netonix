<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

class TempObject
{
    /**
     * @var int SNMP Index of temperature.
     */
    public int $index;

    /**
     * @var string Description of temperature.
     */
    public string $descr;

    /**
     * @var int Temperature value.
     */
    public int $temp;
}