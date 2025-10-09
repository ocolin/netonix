<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

use Ocolin\EasySNMP\Errors\EasySnmpInvalidCmdError;
use Ocolin\EasySNMP\Errors\EasySnmpInvalidIpError;
use Ocolin\EasySNMP\Errors\EasySnmpInvalidOidError;
use Ocolin\EasySNMP\Errors\EasySnmpMissingCommunityError;
use Ocolin\EasySNMP\SNMP;
use Ocolin\EasySNMP\SnmpObject;

class Netonix
{
    /**
     * SNMP OID for device system information.
     */
    const string SYSTEM_OID = '.1.3.6.1.2.1.1';

    /**
     * SNMP OID for interface data.
     */
    const string INTERFACE_OID = '.1.3.6.1.2.1.2.2.1';

    /**
     * SNMP OID for bridge data.
     */
    const string BRIDGE_OID = '.1.3.6.1.2.1.17.4.3.1';

    /**
     * SNMP OID for interface aliases.
     */
    const string ALIAS_OID = '.1.3.6.1.2.1.31.1.1.1.18';

    /**
     * SNMP OID for customer Netonix data.
     */
    const string NETRONIX_OID = '.1.3.6.1.4.1.46242';

    public SNMP $snmp;


/* CONSTRUCTOR
----------------------------------------------------------------------------- */

    /**
     * @param string $host
     * @param string $community
     * @throws EasySnmpInvalidIpError
     * @throws EasySnmpMissingCommunityError
     */
    public function __construct( string $host, string $community )
    {
        $this->snmp = new SNMP( ip: $host, community: $community );
    }

use SystemTrait;
use InterfaceTrait;
use BridgeTrait;
use AliasTrait;
use NetonixTrait;


/* SNMP WALK
----------------------------------------------------------------------------- */

    /**
     * @param string $oid SNMP OID to query.
     * @return SnmpObject[] List of SNMP objects.
     * @throws EasySnmpInvalidCmdError
     * @throws EasySnmpInvalidOidError
     */
    public function walk( string $oid ) : array
    {
        return $this->snmp->walk( oid: $oid, numeric: true );
    }
}