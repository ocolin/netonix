<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

use Ocolin\EasySNMP\Errors\EasySnmpInvalidCmdError;
use Ocolin\EasySNMP\Errors\EasySnmpInvalidOidError;
use Ocolin\EasySNMP\SnmpObject;

trait NetonixTrait
{

/* GET NETONIX CUSTOM DATA
----------------------------------------------------------------------------- */

    public function get_Netonix() : NetonixObject
    {
        $data = $this->walk_Netonix();

        return self::parse_Netonix( data: $data );
    }



/* PARSE NETONIX DATA
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject[] $data List of SNMP objects
     * @return NetonixObject Netonix custom data object.
     */
    public static function parse_Netonix( array $data ) : NetonixObject
    {
        $obj = new NetonixObject();
        $obj->firmware = self::parse_Firmware(
            array_shift( array: $data )
        );
        $obj->efficiency = self::parse_Efficiency(
            array_pop( array: $data )
        );
        $obj->inputCurrent = self::parse_InputCurrent(
            array_pop( array: $data )
        );
        $obj->powerConsumption = self::parse_PowerConsumption(
            array_pop( array: $data )
        );

        $fan = [];
        $temp = [];
        $voltage = [];
        $poestatus = [];

        foreach( $data as $entry )
        {
            $oid = str_replace(
                 search: self::NETRONIX_OID . '.',
                replace: '',
                subject: $entry->oid
            );

            $parts = explode( separator: '.', string: $oid );
            $section = array_shift( array: $parts );

            switch( $section )
            {
                case 2:
                    $fan[] = $entry;
                    break;
                case 3:
                    $temp[] = $entry;
                    break;
                case 4:
                    $voltage[] = $entry;
                    break;
                case 5:
                    $poestatus[] = $entry;
                    break;
            }
        }

        $obj->fans    = self::parse_Fans( data: $fan );
        $obj->temps   = self::parse_Temps( data: $temp );
        $obj->voltage = self::parse_Voltage( data: $voltage );
        $obj->poe     = self::parse_Poestatus( data: $poestatus );

        return $obj;
    }



/* PARSE SNMP FIRMWARE DATA
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject|null $data SNMP object
     * @return string Firmware version string.
     */
    public static function parse_Firmware( ?SnmpObject $data ) : string
    {
        if( $data === null ) { return ''; }
        return (string)$data->value;
    }



/* PARSE SNMP EFFICIENCY DATA
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject|null $data SNMP Object
     * @return int Percentage of efficiency.
     */
    public static function parse_Efficiency( ?SnmpObject $data ) : int
    {
        if( $data === null ) { return 0; }
        return (int)$data->value;
    }



/* PARSE SNMP POWER CONSUMPTION
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject|null $data SNMP data object.
     * @return int Power consumption value.
     */
    public static function parse_PowerConsumption( ?SnmpObject $data ) : int
    {
        if( $data === null ) { return 0; }
        return (int)$data->value;
    }



/* PARSE SNMP INPUT CURRENT DATA
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject|null $data SNMP object for input current.
     * @return int Input current.
     */
    public static function parse_InputCurrent( ?SnmpObject $data ) : int
    {
        if( $data === null ) { return 0; }
        return (int)$data->value;
    }



/* PARSE SNMP POE STATUS DATA
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject[] $data
     * @return string[]
     */
    public static function parse_PoeStatus( array $data ) : array
    {
        $output = [];
        foreach( $data as $entry )
        {
            $output[] = (string)$entry->value;
        }

        return $output;
    }



/* PARSE SNMP VOLTAGE DATA
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject[] $data
     * @return VoltageObject[]
     */
    public static function parse_Voltage( array $data ) : array
    {
        $output = [];
        foreach( $data as $entry )
        {
            $oid = str_replace(
                search: self::NETRONIX_OID . '.4.1.',
                replace: '',
                subject: $entry->oid
            );
            list( $col, $row ) = explode( separator: '.', string: $oid );
            $col = (int)$col;
            $row = (int)$row;

            switch( $col )
            {
                case 1:
                    $output[$row - 1] = new VoltageObject();
                    $output[$row - 1]->index = $row;
                    break;
                case 2:
                    $output[$row - 1]->descr = (string)$entry->value;
                    break;
                case 3:
                    $output[$row - 1]->voltage = (int)$entry->value;
                    break;
            }
        }

        return $output;
    }



/* PARSE SNMP DATA FOR TEMPERATURE
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject[] $data
     * @return TempObject[]
     */
    public static function parse_Temps( array $data ) : array
    {
        $output = [];
        foreach( $data as $entry )
        {
            $oid = str_replace(
                search: self::NETRONIX_OID . '.3.1.',
                replace: '',
                subject: $entry->oid
            );
            list( $col, $row ) = explode( separator: '.', string: $oid );
            $col = (int)$col;
            $row = (int)$row;

            switch( $col )
            {
                case 1:
                    $output[ $row -1 ] = new TempObject();
                    $output[ $row -1 ]->index = $row;
                    break;
                case 2:
                    $output[ $row -1 ]->descr = (string)$entry->value;
                    break;
                case 3:
                    $output[ $row -1 ]->temp = (int)$entry->value;
                    break;
            }
        }

        return $output;
    }



/* PARSE SNMP DATA FOR FANS
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject[] $data List of SNMP Objects.
     * @return FanObject[] List of Fan objects.
     */
    public static function parse_Fans( array $data ) : array
    {
        $output = [];
        foreach( $data as $entry )
        {
            $oid = str_replace(
                search: self::NETRONIX_OID . '.2.1.',
                replace: '',
                subject: $entry->oid
            );
            list( $col, $row ) = explode( separator: '.', string: $oid );
            $col = (int)$col;
            $row = (int)$row;

            if( empty( $output[ $row - 1 ])) {
                $output[ $row - 1 ] = new FanObject();
                $output[ $row - 1 ]->index =$row;
            }

            if( $col === 2 ) {
                $output[ $row - 1 ]->speed = (int)$entry->value;
            }
        }

        return $output;
    }



/* SNMP WALK OF NETRONIX DATA
----------------------------------------------------------------------------- */

    /**
     * @return SnmpObject[] List of SNMP Objects.
     * @throws EasySnmpInvalidCmdError
     * @throws EasySnmpInvalidOidError
     */
    public function walk_Netonix() : array
    {
        return $this->walk( oid: self::NETRONIX_OID );
    }
}