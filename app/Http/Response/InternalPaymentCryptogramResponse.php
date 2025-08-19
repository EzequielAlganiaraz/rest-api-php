<?php

namespace App\Http\Response;

use Illuminate\Contracts\Support\Jsonable;

class InternalPaymentCryptogramResponse implements Jsonable{

    private $charge_id;
    private $amount;
    private $currency;
    private $status;
    private $status_details = array();
    private $date;
    private $installments;
    private $first_installment_expiration_date;
    private $sub_payments = array();
    private $fraud_detection = array();
    private $trace_id;
    private $span_Id;


    public function toJson($options = 0){
        $arr = array('charge_id'=>$this->charge_id,
                    'amount'=>$this->amount,
                    'currency'=>$this->currency,
                    'status'=>$this->status,
                    'status_details'=>$this->status_details,
                    'date'=>$this->date,
                    'installments'=>$this->installments,
                    'first_installment_expiration_date'=>$this->first_installment_expiration_date,
                    'sub_payments'=>$this->sub_payments,
                    'fraud_detection'=>$this->fraud_detection,
                    'trace_id'=>$this->trace_id,
                    'span_id'=>$this->span_id,
                );

        return json_encode($arr);
    }

    public function setChargeId($charge_id) {
        $this->charge_id = $charge_id;
      }
      
      public function setAmount($amount) {
        $this->amount = $amount;
      }
      
      public function setCurrency($currency) {
        $this->currency = $currency;
      }
      
      public function setStatus($status) {
        $this->status = $status;
      }
      
      public function setStatusDetails(array $status_details) {
        $this->status_details = $status_details;
      }
      
      public function setDate($date) {
        $this->date = $date;
      }
      
      public function setInstallments($installments) {
        $this->installments = $installments;
      }
      
      public function setFirstInstallmentExpirationDate($first_installment_expiration_date) {
        $this->first_installment_expiration_date = $first_installment_expiration_date;
      }
      
      public function setSubPayments( array $sub_payments) {
        $this->sub_payments = $sub_payments;
      }
      
      public function setFraudDetection( array $fraud_detection) {
        $this->fraud_detection = $fraud_detection;
      }
      
      public function setTraceId($trace_id) {
        $this->trace_id = $trace_id;
      }
      
      public function setSpanId($span_id) {
        $this->span_id = $span_id;
      }

}