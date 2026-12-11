<?php

namespace Pbo\Marketplace;

require_once('./property-constant.php');
require_once('./Payment.php');

use Pbo\Marketplace\Produk;

class Jasa {

    use Produk;

    public function payment(payment $payment) {
        return $payment-> pay();
        

    }

}