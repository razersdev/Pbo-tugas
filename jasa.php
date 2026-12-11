<?php

namespace Pbo\Marketplace;

require_once('./sopwan.php');
require_once('./Payment.php');

use Pbo\Marketplace\produk;
use Pbo\Marketplace\Payment;

class jasa {

    use produk;

    public function payment (payment $payment) {
        
        return $payment->pay();

        
    }

}