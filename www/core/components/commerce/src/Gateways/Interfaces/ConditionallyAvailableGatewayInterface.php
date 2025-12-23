<?php

namespace modmore\Commerce\Gateways\Interfaces;

interface ConditionallyAvailableGatewayInterface extends GatewayInterface
{
    public function isAvailableFor(\comOrder $order): bool;
}
