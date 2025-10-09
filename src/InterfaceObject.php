<?php

declare( strict_types = 1 );

namespace Ocolin\Netonix;

class InterfaceObject
{
    /**
     * ID: 1 - INTEGER32
     * @var int Index number of interface.
     */
    public int $index;

    /**
     * ID: 2 - OCTETSTR
     * @var string Description of interface.
     */
    public string $descr;

    /**
     * ID: 3 - INTEGER
     * @var int Type of interface. See IF-MIB for ENUM list
     * of values. 6 = ethernetCsmacd.
     */
    public int $type;

    /**
     * ID: 4 - INTEGER32
     * @var int Maximum Transmission Unit.
     */
    public int $mtu;

    /**
     * ID: 5 - GAUGE
     * @var int Port speed of interface.
     */
    public int $speed;

    /**
     * ID: 7 - INTEGER
     * @var int Administrative status of interface.
     * 1 - Up, 2 - Down, 3 - Testing.
     */
    public int $adminstatus;

    /**
     * ID: 8 - INTEGER
     * @var int Operational status of interface.
     * 1 - Up, 2 - Down, 3 - Testing, 4 - Unknown,
     * 5 - Dormant, 6 - Not Present, 7 - Lower Layer Down
     */
    public int $operstatus;

    /**
     * ID: 10 - COUNTER
     * @var int The total number of octets received on the interface,
     * including framing characters.
     */
    public int $inoctets;

    /**
     * ID: 11 - COUNTER
     * @var int The number of packets, delivered by this sub-layer to a
     * higher (sub-)layer, which were not addressed to a multicast
     * or broadcast address at this sub-layer.
     */
    public int $inucastpkts;

    /**
     * ID: 12 - COUNTER (DEPRECIATED)
     * @var int ReadOnly
     * The number of packets, delivered by this sub-layer to a
     * higher (sub-)layer, which were addressed to a multicast or
     * broadcast address at this sub-layer.
     */
    public int $innucastpkts;

    /**
     * ID: 13 - COUNTER
     * @var int The number of inbound packets which were chosen to be
     * discarded even though no errors had been detected to prevent
     */
    public int $indiscards;

    /**
     * ID: 14 - COUNTER
     * @var int For packet-oriented interfaces, the number of inbound
     * packets that contained errors preventing them from being
     * deliverable to a higher-layer protocol.  For character-
     * oriented or fixed-length interfaces, the number of inbound
     * transmission units that contained errors preventing them
     * from being deliverable to a higher-layer protocol.
     */
    public int $inerrors;

    /**
     * ID: 16 - COUNTER
     * @var int The total number of octets transmitted out of the
     * interface, including framing characters.
     */
    public int $outoctets;

    /**
     * ID: 17 - COUNTER
     * @var int The total number of packets that higher-level protocols
     * requested be transmitted, and which were not addressed to a
     * multicast or broadcast address at this sub-layer, including
     * those that were discarded or not sent.
     */
    public int $outucastpkts;

    /**
     * ID: 18 - COUNTER (DEPRECATED)
     * @var int The total number of packets that higher-level protocols
     * requested be transmitted, and which were addressed to a
     * multicast or broadcast address at this sub-layer, including
     * those that were discarded or not sent.
     */
    public int $outnucastpkts;

    /**
     * ID: 19 - COUNTER
     * @var int The number of outbound packets which were chosen to be
     * discarded even though no errors had been detected to prevent
     * their being transmitted.  One possible reason for discarding
     * such a packet could be to free up buffer space.
     */
    public int $outdiscards;

    /**
     * ID: 20 - COUNTER
     * @var int For packet-oriented interfaces, the number of outbound
     * packets that could not be transmitted because of errors.
     * For character-oriented or fixed-length interfaces, the
     * number of outbound transmission units that could not be
     * transmitted because of errors.
     */
    public int $outerrors;
}