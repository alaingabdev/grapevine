<?php

namespace modmore\Commerce\Frontend\Requirements;

abstract class Requirement
{
    abstract public function isMet(\comOrder $order);
}
