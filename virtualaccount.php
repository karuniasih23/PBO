<?php

namespace Pbo\Marketplace;
require_once('./payment.php');

use Pbo\Marketplace\Payment;

class VirtualAccount extends Payment {

    public function pay() {
        return "bayar via va";
    }
}