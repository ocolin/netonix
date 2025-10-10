<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

class BridgeObject
{
    /**
     * @var int Index ID of object.
     */
    public int $index;

    /**
     * @var string MAC address.
     */
    public string $address;

    /**
     * @var int Port number MAC is on.
     */
    public int $port;

    /**
     * @var int Status of MAC entry.
    */
    public int $status;

    /**
     * @var string Optional storage of MAC vendor name.
     */
    public string $vendor;
}