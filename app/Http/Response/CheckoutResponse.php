<?php

namespace App\Http\Response;

use Illuminate\Contracts\Support\Jsonable;

class CheckoutResponse implements Jsonable{
    private $payment_id;
    private $status;

    public function toJson($options = 0){
        $arr = array('payment_id'=>$this->payment_id,
                    'status'=>$this->status,); 

        return json_encode($arr);
    }

    public function setPaymentId($paymentId){
        $this->payment_id = $paymentId;
    }

    public function setStatus($status){
        $this->status = $status;
    }

   
}