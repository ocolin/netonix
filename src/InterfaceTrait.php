<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

use Ocolin\EasySNMP\Errors\EasySnmpInvalidCmdError;
use Ocolin\EasySNMP\Errors\EasySnmpInvalidOidError;
use Ocolin\EasySNMP\SnmpObject;

trait InterfaceTrait
{

/* GET DEVICE INTERFACES
----------------------------------------------------------------------------- */

    /**
     * @return InterfaceObject[] List of Interfaces.
     * @throws EasySnmpInvalidCmdError
     * @throws EasySnmpInvalidOidError
     */
    public function get_Interfaces() : array
    {
        $data = $this->walk_Interface();

        return self::parse_Interface( data: $data );
    }



/* PARSE INTERFACES FROM SNMP OBJECTS
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject[] $data List of SNMP IF objects.
     * @return InterfaceObject[] List of formatted IF objects.
     */
    public static function parse_Interface( array $data ) : array
    {
        $output = [];
        foreach( $data as $entry )
        {
            $oid = str_replace(
                search: self::INTERFACE_OID . '.',
                replace: '',
                subject: $entry->oid
            );
            list( $col, $row ) = explode(
                separator: '.',
                string: $oid,
                limit: 2
            );
            $col = (int)$col;
            $row = (int)$row;

            switch( $col )
            {
                case 1:
                    $output[$row - 1] = new InterfaceObject();
                    $output[$row - 1]->index = $row;
                    break;
                case 2:
                    $output[$row - 1]->descr = trim( (string)$entry->value );
                    break;
                case 3:
                    $output[$row - 1]->type = (int)$entry->value;
                    break;
                case 4:
                    $output[$row - 1]->mtu = (int)$entry->value;
                    break;
                case 5:
                    $output[$row - 1]->speed = (int)$entry->value;
                    break;
                case 7:
                    $output[$row - 1]->adminstatus = (int)$entry->value;
                    break;
                case 8:
                    $output[$row - 1]->operstatus = (int)$entry->value;
                    break;
                case 10:
                    $output[$row - 1]->inoctets = (int)$entry->value;
                    break;
                case 11:
                    $output[$row - 1]->inucastpkts = (int)$entry->value;
                    break;
                case 12:
                    $output[$row - 1]->innucastpkts = (int)$entry->value;
                    break;
                case 13:
                    $output[$row - 1]->indiscards = (int)$entry->value;
                    break;
                case 14:
                    $output[$row - 1]->inerrors = (int)$entry->value;
                    break;
                case 16:
                    $output[$row - 1]->outoctets = (int)$entry->value;
                    break;
                case 17:
                    $output[$row - 1]->outucastpkts = (int)$entry->value;
                    break;
                case 18:
                    $output[$row - 1]->outnucastpkts = (int)$entry->value;
                    break;
                case 19:
                    $output[$row - 1]->outdiscards = (int)$entry->value;
                    break;
                case 20:
                    $output[$row - 1]->outerrors = (int)$entry->value;
                    break;
            }
        }

        return $output;
    }



/* SNMP WALK INTERFACES
----------------------------------------------------------------------------- */

    /**
     * @return SnmpObject[] List of Interface SNMP objects.
     * @throws EasySnmpInvalidCmdError
     * @throws EasySnmpInvalidOidError
     */
    public function walk_interface() : array
    {
        return $this->walk( oid: self::INTERFACE_OID );
    }
}