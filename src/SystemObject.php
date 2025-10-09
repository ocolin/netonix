<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

class SystemObject
{
    /**
     * @var string Description of device.
     */
    public string $descr;

    /**
     * @var string SNMP Object ID.
     */
    public string $id;

    /**
     * @var int How long device has been up.
     */
    public int $uptime;

    /**
     * @var string Contact information.
     */
    public string $contact;

    /**
     * @var string Name of device.
     */
    public string $name;

    /**
     * @var string Location of device.
     */
    public string $location;

    /**
     * @var int When last changes were made.
     */
    public int $lastchange;
}