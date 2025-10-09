<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

class NetonixObject
{
    /**
     * @var string Firmware of device.
     */
    public string $firmware;

    /**
     * @var FanObject[] List of ran speeds.
     */
    public array $fans;

    /**
     * @var TempObject[] List of temperature readings.
     */
    public array $temps;

    /**
     * @var VoltageObject[] List of Voltage readings.
     */
    public array $voltage;

    /**
     * @var string[] List of POE status for each interface.
     */
    public array $poe;

    /**
     * @var int DCDC Input Current in amps.
     */
    public int $powerConsumption;

    /**
     * @var int DCDC Input Current in amps.
     */
    public int $inputCurrent;

    /**
     * @var int DCDC power supply efficiency, percentage.
     */
    public int $efficiency;
}