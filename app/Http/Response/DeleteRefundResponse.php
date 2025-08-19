<?php

namespace App\Http\Response;

use Illuminate\Contracts\Support\Jsonable;

class DeleteRefundResponse implements Jsonable{
    private $id;
    private $amount;
    private $status;
    private $error;
    private $status_details = array();

    public function toJson($options = 0){
        $arr = array('id'=>$this->id,
                    'amount'=>$this->amount,
                    'error'=>$this->error,
                    'status'=>$this->status,
                    'status_details'=>$this->status_details); 

        return json_encode($arr);
    }

    public function setId($id){
        $this->id = $id;
    }

    public function setAmount($amount){
        $this->amount = $amount;
    }

    public function setError($error = null){
        $this->error = $error;
    }

    public function setStatus($status){
        $this->status = $status;
    }

    public function setStatusDetails(array $status_details){
        $this->status_details = $status_details;
    }
}