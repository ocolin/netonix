<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

use Ocolin\EasySNMP\Errors\EasySnmpInvalidCmdError;
use Ocolin\EasySNMP\Errors\EasySnmpInvalidOidError;
use Ocolin\EasySNMP\SnmpObject;

trait AliasTrait
{

/* GET ALIASES FROM DEVICE
----------------------------------------------------------------------------- */

    /**
     * @return string[] List of interface aliases.
     * @throws EasySnmpInvalidCmdError
     * @throws EasySnmpInvalidOidError
     */
    public function get_Aliases() : array
    {
        $data = $this->walk_Aliases();

        return self::parse_Aliases( data: $data );
    }



/* PARSE ALIAS DATA FROM SNMP OBJECTS
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject[] $data List of SNMP objects.
     * @return string[] List of Interface aliases.
     */
    public static function parse_Aliases( array $data ) : array
    {
        $output = [];
        foreach( $data as $alias ) {
            $output[] = (string)$alias->value;
        }

        return $output;
    }



/* SNMP WALK ALIASES
----------------------------------------------------------------------------- */

    /**
     * @return SnmpObject[] List of Alias SNMP objects.
     * @throws EasySnmpInvalidCmdError
     * @throws EasySnmpInvalidOidError
     */
    public function walk_Aliases() : array
    {
        return $this->walk( oid: self::ALIAS_OID );
    }

}