<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

use Ocolin\EasySNMP\Errors\EasySnmpInvalidCmdError;
use Ocolin\EasySNMP\Errors\EasySnmpInvalidOidError;
use Ocolin\EasySNMP\SnmpObject;

trait SystemTrait
{

/* GET SYSTEM DATA FROM DEVICE
----------------------------------------------------------------------------- */

    public function get_System() : SystemObject
    {
        $data = $this->walk_System();

        return self::parse_System( data: $data );
    }



/* PARSE SYSTEM DATA FROM SNMP OBJECTS
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject[] $data List of System SNMP objects
     * @return SystemObject Netonix System data object.
     */
    public static function parse_System( array $data ) : SystemObject
    {
        $obj = new SystemObject();

        if( isset( $data[0]->value )) {
            $obj->descr = trim((string)array_shift(array: $data)->value);
        }
        if( isset( $data[0]->value )) {
            $obj->id = (string)array_shift(array: $data)->value;
        }
        if( isset( $data[0]->value )) {
            $obj->uptime = (int)array_shift(array: $data)->value;
        }
        if( isset( $data[0]->value )) {
            $obj->contact = (string)array_shift(array: $data)->value;
        }
        if( isset( $data[0]->value )) {
            $obj->name = trim((string)array_shift(array: $data)->value);
        }
        if( isset( $data[0]->value )) {
            $obj->location = trim((string)array_shift(array: $data)->value);
        }
        if( isset( $data[0]->value )) {
            $obj->lastchange = (int)array_shift(array: $data)->value;
        }

        return $obj;
    }



/* SNMP WALK OF SYSTEM DATA
----------------------------------------------------------------------------- */

    /**
     * @return SnmpObject[] List of System SNMP objects.
     * @throws EasySnmpInvalidCmdError
     * @throws EasySnmpInvalidOidError
     */
    public function walk_System() : array
    {
        return $this->walk( oid: self::SYSTEM_OID );
    }

}
