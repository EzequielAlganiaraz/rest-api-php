<?php

namespace App\Http\Response;

use Illuminate\Contracts\Support\Jsonable;

class TokenResponse implements Jsonable{

    private $id;
    private $status;
    private $card_number_length;
    private $date_created;
    private $bin;
    private $last_four_digits;
    private $security_code_length;
    private $expiration_month;
    private $expiration_year;
    private $date_due;
    private $type;
    private $number;
    private $name;


    public function toJson($options = 0){
        $arr = array('id'=>$this->id,
                    'status'=>$this->status,
                    'card_number_length'=>$this->card_number_length,
                    'date_created'=>$this->date_created,
                    'bin'=>$this->bin,
                    'last_four_digits'=>$this->last_four_digits,
                    'security_code_length'=>$this->security_code_length,
                    'expiration_month'=>$this->expiration_month,
                    'expiration_year'=>$this->expiration_year,
                    'date_due'=>$this->date_due,
                    'cardholder'=>array(
                        "identification"=>array(
                            'type'=>$this->type,
                            'number'=>$this->number),
                        'name'=>$this->name));

        return json_encode($arr);
    }
    public function setId($id){
        $this->id = $id;
    }

    public function setStatus($status){
        $this->status = $status;
    }
    
    public function setCardNumberLength($card_number_length){
        $this->card_number_length = $card_number_length;
    }

    public function setDateCreated($date_created){
        $this->date_created = $date_created;
    }
    
    public function setBin($bin){
        $this->bin = $bin;
    }

    public function setLastFourDigits($last_four_digits){
        $this->last_four_digits = $last_four_digits;
    }

    public function setSecurityCodeLength($security_code_length){
        $this->security_code_length = $security_code_length;
    }

    public function setExpirationMonth($expiration_month){
        $this->expiration_month = $expiration_month;
    }

    public function setExpirationyear($expiration_year){
        $this->expiration_year = $expiration_year;
    }

    public function setDateDue($date_due){
        $this->date_due = $date_due;
    }

    public function setType($type){
        $this->type = $type;
    }

    public function setNumber($number){
        $this->number = $number;
    }

    public function setName($name){
        $this->name = $name;
    }

}