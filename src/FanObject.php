<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

class FanObject
{
    /**
     * @var int Index of fan.
     */
    public int $index;

    /**
     * @var int RPM speed of fan.
     */
    public int $speed;
}