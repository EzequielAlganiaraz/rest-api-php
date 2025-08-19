<?php

namespace App\Http\Response;

use Illuminate\Contracts\Support\Jsonable;

class InternalTokenResponse implements Jsonable{

    private $token_id;
    private $brand;
    private $card_type;
    private $last_four_digits;
    private $trace_id;
    private $span_id;


    public function toJson($options = 0){
        $arr = array('token_id'=>$this->token_id,
                    'brand'=>$this->brand,
                    'card_type'=>$this->card_type,
                    'last_four_digits'=>$this->last_four_digits,
                    'trace_id'=>$this->trace_id,
                    'span_id'=>$this->span_id,
                );

        return json_encode($arr);
    }

    public function setTokenId($tokenId){
        $this->token_id = $tokenId;
    }

    public function setBrand($brand){
        $this->brand = $brand;
    }
    
    public function setCardType($cardType){
        $this->card_type = $cardType;
    }

    public function setLastFourDigits($lastFourDigits){
        $this->last_four_digits = $lastFourDigits;
    }

    public function setTraceId($traceId){
        $this->trace_id = $traceId;
    }

    public function setSpanId($spanId){
        $this->span_id = $spanId;
    }

}