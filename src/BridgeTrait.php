<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

use Ocolin\EasySNMP\Errors\EasySnmpInvalidCmdError;
use Ocolin\EasySNMP\Errors\EasySnmpInvalidOidError;
use Ocolin\EasySNMP\SnmpObject;

trait BridgeTrait
{

/* GET BRIDGE TABLE FROM DEVICE
----------------------------------------------------------------------------- */

    /**
     * @return BridgeObject[] List of Bridge objects.
     * @throws EasySnmpInvalidCmdError
     * @throws EasySnmpInvalidOidError
     */
    public function get_Bridge_Table(): array
    {
        $data = $this->walk_Bridge();

        return self::parse_Bridge(data: $data);
    }



/* PARSE BRIDGE DATA FROM SNMP OBJECTS
----------------------------------------------------------------------------- */

    /**
     * @param SnmpObject[] $data List of SNMP objects.
     * @return BridgeObject[] List of Bridge objects.
     */
    public static function parse_Bridge(array $data): array
    {
        $output = [];
        foreach ($data as $entry) {
            $oid = str_replace(
                search: self::BRIDGE_OID . '.',
                replace: '',
                subject: $entry->oid
            );
            list($col, $row) = explode(separator: '.', string: $oid, limit: 2);
            $col = (int)$col;
            $row = (int)$row;

            if (empty($output[$row - 1])) {
                $output[$row - 1] = new BridgeObject();
                $output[$row - 1]->index = $row;
            }

            if ($col === 1) {
                $output[$row - 1]->address = str_replace(
                    search: ' ',
                    replace: ':',
                    subject: (string)$entry->value
                );
            }

            if ($col === 2) {
                $output[$row - 1]->port = (int)$entry->value;
            }

            if ($col === 3) {
                $output[$row - 1]->status = (int)$entry->value;
            }

        }

        return $output;
    }



/* SNMP WALK BRIDGE TABLE
----------------------------------------------------------------------------- */

    /**
     * @return SnmpObject[] List of Bridge SNMP objects.
     * @throws EasySnmpInvalidCmdError
     * @throws EasySnmpInvalidOidError
     */
    public function walk_bridge(): array
    {
        return $this->walk(oid: self::BRIDGE_OID);
    }

}