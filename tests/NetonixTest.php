<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix\Tests;

use PHPUnit\Framework\TestCase;
use Ocolin\Netonix\Netonix;
use Ocolin\Netonix\InterfaceObject;
use Ocolin\Netonix\SystemObject;
use Ocolin\Netonix\BridgeObject;

class NetonixTest extends TestCase
{
    public static Netonix $netonix;


/* TEST GET SYSTEM FUNCTION
----------------------------------------------------------------------------- */

    public function testGetSystem() : void
    {
        $output = self::$netonix->get_System();
        self::assertIsObject( $output );
        self::assertInstanceOf( SystemObject::class, $output );
        self::assertObjectHasProperty( 'descr', $output );
        self::assertObjectHasProperty( 'id', $output );
        self::assertObjectHasProperty( 'uptime', $output );
        self::assertObjectHasProperty( 'contact', $output );
        self::assertObjectHasProperty( 'name', $output );
        self::assertObjectHasProperty( 'location', $output );
        self::assertObjectHasProperty( 'lastchange', $output );
    }


/* TEST GET INTERFACES FUNCTION
----------------------------------------------------------------------------- */

    public function testGetInterfaces() : void
    {
        $output = self::$netonix->get_Interfaces();
        self::assertIsArray( $output );
        self::assertIsObject( $output[0] );
        self::assertInstanceOf( InterfaceObject::class, $output[0] );
    }


/* TEST GET BRIDGE FUNCTION
----------------------------------------------------------------------------- */

    public function testGetBridge() : void
    {
        $output = self::$netonix->get_Bridge_Table();
        self::assertIsArray( $output );
        self::assertIsObject( $output[0] );
        self::assertInstanceOf( BridgeObject::class, $output[0] );
    }


/* TEST GET ALIASES FUNCTION
----------------------------------------------------------------------------- */

    public function testGetAliases() : void
    {
        $output = self::$netonix->get_Aliases();
        self::assertIsArray( $output );
        self::assertIsString( $output[0] );
    }


/* TEST CUSTOM NETONIX FUNCTION
----------------------------------------------------------------------------- */

    public function testGetNetonix() : void
    {
        $output = self::$netonix->get_Netonix();
        self::assertIsObject($output);
        self::assertObjectHasProperty( 'firmware', $output );
        self::assertObjectHasProperty( 'fans', $output );
        self::assertObjectHasProperty( 'temps', $output );
        self::assertObjectHasProperty( 'voltage', $output );
        self::assertObjectHasProperty( 'poe', $output );
        self::assertObjectHasProperty( 'powerConsumption', $output );
        self::assertObjectHasProperty( 'inputCurrent', $output );
        self::assertObjectHasProperty( 'efficiency', $output );
    }


/* CREATE CLASS OBJECT BEFORE TESTS
----------------------------------------------------------------------------- */

    public static function setUpBeforeClass(): void {
        self::$netonix = new Netonix(
                 host: $_ENV['TEST_IP'],
            community: $_ENV['TEST_SNMP_COMMUNITY']
        );
    }

}