<?php

namespace App\Http\Response;

use Illuminate\Contracts\Support\Jsonable;

class PaymentResponse implements Jsonable{
    private $id;
    private $site_transaction_id;
    private $payment_method_id;
    private $card_brand;
    private $amount;
    private $currency;
    private $status;
    private $date;
    private $customer;
    private $bin;
    private $installments;
    private $first_installment_expiration_date;
    private $payment_type;
    private $sub_payments = array();
    private $site_id;
    private $fraud_detection;
    private $aggregate_data;
    private $establishment_name;
    private $spv;
    private $confirmed;
    private $pan;
    private $customer_token;
    private $card_data;
    private $token;
    private $status_details = array();
    private $auth_3ds_response = array();

    public function toJson($options = 0){
        $arr = array('id'=>$this->id,
                    'site_transaction_id'=>$this->site_transaction_id,
                    'payment_method_id'=>$this->payment_method_id,
                    'card_brand'=>$this->card_brand,
                    'amount'=>$this->amount,
                    'currency'=>$this->currency,
                    'status'=>$this->status,
                    'date'=>$this->date,
                    'customer'=>$this->customer,
                    'bin'=>$this->bin,
                    'installments'=>$this->installments,
                    'first_installment_expiration_date'=>$this->first_installment_expiration_date,
                    'payment_type'=>$this->payment_type,
                    'sub_payments'=>$this->sub_payments,
                    'site_id'=>$this->site_id,
                    'fraud_detection'=>$this->fraud_detection,
                    'aggregate_data'=>$this->aggregate_data,
                    'establishment_name'=>$this->establishment_name,
                    'spv'=>$this->spv,
                    'confirmed'=>$this->confirmed,
                    'pan'=>$this->pan,
                    'customer_token'=>$this->customer_token,
                    'card_data'=>$this->card_data,
                    'token'=>$this->token,
                    'status_details'=>$this->status_details,
                    'auth_3ds_response'=>$this->auth_3ds_response,
                ); 

        return json_encode($arr);
    }

    public function setId($id){
        $this->id = $id;
    }

    public function setSiteTransactionId($site_transaction_id){
        $this->site_transaction_id = $site_transaction_id;
    }

    public function setPaymentMethodId($payment_method_id){
        $this->payment_method_id = $payment_method_id;
    }

    public function setCardBrand($card_brand){
        $this->card_brand = $card_brand;
    }

    public function setAmount($amount){
        $this->amount = $amount;
    }

    public function setCurrency($currency){
        $this->currency = $currency;
    }

    public function setStatus($status){
        $this->status = $status;
    }

    public function setDate($date){
        $this->date = $date;
    }

    public function setCustomer($customer){
        $this->customer = $customer;
    }

    public function setBin($bin){
        $this->bin = $bin;
    }

    public function setInstallments($installments){
        $this->installments = $installments;
    }

    public function setFirstInstallmentExpirationDate($first_installment_expiration_date){
        $this->first_installment_expiration_date = $first_installment_expiration_date;
    }

    public function setPaymentType($payment_type){
        $this->payment_type = $payment_type;
    }

    public function setSubPayments(array $sub_payments){
        $this->sub_payments = $sub_payments;
    }

    public function setSiteId($site_id){
        $this->site_id = $site_id;
    }

    public function setFraudDetection($fraud_detection){
        $this->fraud_detection = $fraud_detection;
    }

    public function setAggregateData($aggregate_data){
        $this->aggregate_data = $aggregate_data;
    }

    public function setEstablishmentName($establishment_name){
        $this->establishment_name = $establishment_name;
    }

    public function setSpv($spv){
        $this->spv = $spv;
    }

    public function setConfirmed($confirmed){
        $this->confirmed = $confirmed;
    }

    public function setPan($pan){
        $this->pan = $pan;
    }

    public function setCustomerToken($customer_token){
        $this->customer_token = $customer_token;
    }

    public function setCardData($card_data){
        $this->card_data = $card_data;
    }

    public function setToken($token){
        $this->token = $token;
    }

    public function setStatusDetails(array $status_details){
        $this->status_details = $status_details;
    }

    public function setAuth3dsResponse (array $auth_3ds_response){
        $this->auth_3ds_response = $auth_3ds_response;
    }
}