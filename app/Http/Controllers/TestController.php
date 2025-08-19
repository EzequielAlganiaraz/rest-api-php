<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Decidir\Connector;
use App\Http\Response\PaymentResponse; // es como un using
use App\Http\Response\Payment3dsResponse;
use App\Http\Response\RefundResponse; // es como un using
use App\Http\Response\DeleteRefundResponse;
use App\Http\Response\TokenResponse;
use App\Http\Response\BatchClosureResponse;
use App\Http\Response\CheckoutResponse;
use App\Http\Response\InternalTokenResponse;
use App\Http\Response\InternalPaymentCryptogramResponse;
use Illuminate\Validation\Rules\Exists;
use App\Http\Response\CryptogramErrorResponse;

class TestController extends Controller
{
    public function healthcheck()
    {
        $keys_data = array(
            'public_key' => '',
            'private_key' => ''
        );

        $ambient = "test"; //valores posibles: "test" , "qa" o  "prod"
        
        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");
        $healthCheckResponse = $connector->healthcheck()->getStatus();
        $response = array(
            'name' => $healthCheckResponse->getName(),
            'version' => $healthCheckResponse->getVersion(),
            'buildTime' => $healthCheckResponse->getBuildTime()
        );
        return $response;
    }

    public static function batchClosure(Request $request){
        $bodyContent = $request->getContent();
        $privateKey = $request->header('apiKey');
        $keys_data = array(
            'public_key' => '',
            'private_key' => $privateKey
        );
        $ambient = "test"; //valores posibles: "test" , "test" o  "prod"
        $data = json_decode($bodyContent, true, 16);
        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");

        try{
            $response = $connector->batchClosure()->batchClosure($data);
        } catch( \Exception $e ) {
            return response()->json(['error' => $e->getMessage() ], 403);
        }

        $respuesta = new BatchClosureResponse();

        $respuesta->setBatchId($response->get('batch_id',null));
        $respuesta->setFileName($response->get('file_name',null));
        $respuesta->setErrors($response->get('errors',null));
        
        return $respuesta->toJson();
    }

    public static function token(Request $request){
        $bodyContent = $request->getContent();
        $publicKey = $request->header('apiKey');
        $keys_data = array(
            'public_key' => $publicKey,
            'private_key' => ''
        );
        $ambient = "test"; //valores posibles: "test" , "test" o  "prod"
        $data = json_decode($bodyContent, true, 16);
        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");

        try{
            $response = $connector->token()->token($data);
            $respuesta = new TokenResponse();
            $respuesta->setId($response->get('id',null));
            $respuesta->setStatus($response->get('status',null));
            $respuesta->setCardNumberLength($response->get('card_number_length', null));
            $respuesta->setDateCreated($response->get('date_created', null));
            $respuesta->setBin($response->get('bin', null));
            $respuesta->setLastFourDigits($response->get('last_four_digits', null));
            $respuesta->setSecurityCodeLength($response->get('security_code_length', null));
            $respuesta->setExpirationMonth($response->get('expiration_month', null));
            $respuesta->setExpirationYear($response->get('expiration_year', null));
            $respuesta->setDateDue($response->get('date_due', null));
            $cardHolder = $response->get('cardholder', null);
            $respuesta->setType($cardHolder['identification']['type']);
            $respuesta->setNumber($cardHolder['identification']['number']);
            $respuesta->setName($cardHolder['name']);
            // return $respuesta->toJson();
            return response()->json($respuesta, 201);
        } catch( \Exception $e ) {
            $msgError = strstr($e->getMessage(),'Undefined');
            if ($msgError){
                return response()->json(['error' => 'Campo/s invalido/s' ], 400);
            }else{
                return response()->json(['error' => $e->getMessage() ], 403);
            }
        }
        
    }

    public static function tokenCs(Request $request){
        $bodyContent = $request->getContent();
        $publicKey = $request->header('apiKey');
        $keys_data = array(
            'public_key' => $publicKey,
            'private_key' => ''
        );
        $ambient = "test"; //valores posibles: "test" , "qa" o  "prod"
        $data = json_decode($bodyContent, true, 16);
        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");

        try{
            $response = $connector->token()->tokenCs($data);
            $respuesta = new TokenResponse();
            $respuesta->setId($response->get('id',null));
            $respuesta->setStatus($response->get('status',null));
            $respuesta->setCardNumberLength($response->get('card_number_length', null));
            $respuesta->setDateCreated($response->get('date_created', null));
            $respuesta->setBin($response->get('bin', null));
            $respuesta->setLastFourDigits($response->get('last_four_digits', null));
            $respuesta->setSecurityCodeLength($response->get('security_code_length', null));
            $respuesta->setExpirationMonth($response->get('expiration_month', null));
            $respuesta->setExpirationYear($response->get('expiration_year', null));
            $respuesta->setDateDue($response->get('date_due', null));
            $cardHolder = $response->get('cardholder', null);
            $respuesta->setType($cardHolder['identification']['type']);
            $respuesta->setNumber($cardHolder['identification']['number']);
            $respuesta->setName($cardHolder['name']);
            return $respuesta->toJson();
        } catch( \Exception $e ) {
            $msgError = strstr($e->getMessage(),'Undefined');
            if ($msgError){
                return response()->json(['error' => 'Campo/s invalido/s' ], 400);
            }else{
                return response()->json(['error' => $e->getMessage() ], 403);
            }
        }
    }

    public static function executePaymentParams(Request $request)
    {
        // Obtenemos el body y el apiKey del header
        $bodyContent = $request->getContent();
        $privateKey = $request->header('apiKey');
        

        // Se arma el array de claves, la publica no se necesita ya que esto es un pago
        // y la publica solo se usa para generar tokens
        $keys_data = array(
            'public_key' => '',
            'private_key' => $privateKey
        );

        $ambient = "test"; //valores posibles: "test" , "qa" o  "prod"

        $data = json_decode($bodyContent, true, 16);
        $customer = array(
            "email" => "usuario@test.com",
            "ip_address" => "192.168.100.2"
        );
        $customerArr = array(
            "customer" => $customer
        );

        if (array_key_exists("card_data", $data)){
            $dataToPayment =$data;
        } else {
            // Con esto se pone el customer al inicio del array de elementos
            $dataToPayment = array_merge($customerArr, $data);
        }

        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");
        try{
            $response = $connector->payment()->ExecutePayment($dataToPayment);
            $respuesta3ds = null;
            if ($response->getStatus('status') == "CHALLENGE PENDING"|| $response->getStatus('status') == "FINGERPRINT PENDING"){
                $respuesta = new Payment3dsResponse;
                $respuesta->setId($response->get('id',null));
                $respuesta->setStatus($response->get('status',null));
                $respuesta->setTimeout($response->get('timeout',null));
                $respuesta->setTarget($response->get('target',null));
                $respuesta->setHttp($response->get('http',null));
            }else{
                $respuesta = new PaymentResponse();
                // Hay que obtener uno por uno todos los campos
                $respuesta->setid($response->get('id',null));
                $respuesta->setSiteTransactionId($response->get('site_transaction_id', null));
                $respuesta->setPaymentMethodId($response->get('payment_method_id', null));
                $respuesta->setCardBrand($response->get('card_brand', null));
                $respuesta->setamount($response->get('amount',null));
                $respuesta->setCurrency($response->get('currency', null));
                $respuesta->setStatus($response->get('status',null));
                $respuesta->setDate($response->get('date',null));
                $respuesta->setCustomer($response->get('customer', null));
                $respuesta->setBin($response->get('bin',null));
                $respuesta->setInstallments($response->get('installments', null));
                $respuesta->setFirstInstallmentExpirationDate($response->get('first_installment_expiration_date', null));
                $respuesta->setPaymentType($response->get('payment_type', null));
                $respuesta->setSubPayments($response->get('sub_payments', null));
                $respuesta->setSiteId($response->get('site_id',null));
                $respuesta->setFraudDetection($response->get('fraud_detection', null));
                $respuesta->setAggregateData($response->get('aggregate_data', null));
                $respuesta->setEstablishmentName($response->get('establishment_name', null));
                $respuesta->setSpv($response->get('spv',null));
                $respuesta->setConfirmed($response->get('confirmed', null));
                $respuesta->setPan($response->get('pan',null));
                $respuesta->setCustomerToken($response->get('customer_token', null));
                $respuesta->setCardData($response->get('card_data', null));
                $respuesta->setToken($response->get('token',null));
                $respuesta->setStatusDetails($response->get('status_details', null));
                if (array_key_exists('cardholder_auth_required',$dataToPayment) && $dataToPayment['cardholder_auth_required'] == true){
                    if (!empty($response->get('auth_3ds_response', null))){
                        $respuesta->setAuth3dsResponse($response->get('auth_3ds_response', null));
                    }
                }
            }
            $respuesta3ds = $respuesta;
            if($response->getStatus('status') === "rejected"){
                return response()->json($respuesta3ds, 402);
            }
            return response()->json($respuesta3ds, 201);
            
        } catch( \Exception $e ) {
            if (!empty($e->getCode())){
                return response()->json($e->getData(), $e->getCode());

            }else if (!empty($e->getData())){
                return response()->json(['error' => $e->getData() ], 401);
            }
            // $msgError = strstr($e->getMessage(),'Undefined');
            // if ($msgError){
            //     return response()->json(['error' => 'Campo/s invalido/s' ], 400);
            // }else{
            //     if (!empty($e->getData())){
            //         return response()->json(['error' => $e->getData() ], 401);
            //     }
            //     return response()->json(['error' => $e->getMessage() ], 403);
            // }
        }
        
    }

    

    public static function confirmPaymentParams(Request $request, $id)
    {
        // Obtenemos el body y el apiKey del header
        $bodyContent = $request->getContent();
        $privateKey = $request->header('apiKey');

        // Se arma el array de claves, la publica no se necesita ya que esto es un pago
        // y la publica solo se usa para generar tokens
        $keys_data = array(
            'public_key' => '',
            'private_key' => $privateKey
        );

        $bodyParsed = json_decode($bodyContent, true, 16);

        $ambient = "test"; //valores posibles: "test" , "test" o  "prod"

        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");

        try{
            $response = $connector->payment()->CapturePayment($id, $bodyParsed);
        } catch( \Exception $e ) {
            return response()->json(['error' => $e->getMessage() ], 403);
        }

        $respuesta = new PaymentResponse();

        // Hay que obtener uno por uno todos los campos
        $respuesta->setid($response->get('id',null));
        $respuesta->setSiteTransactionId($response->get('site_transaction_id', null));
        $respuesta->setPaymentMethodId($response->get('payment_method_id', null));
        $respuesta->setCardBrand($response->get('card_brand', null));
        $respuesta->setamount($response->get('amount',null));
        $respuesta->setCurrency($response->get('currency', null));
        $respuesta->setStatus($response->get('status',null));
        $respuesta->setDate($response->get('date',null));
        $respuesta->setCustomer($response->get('customer', null));
        $respuesta->setBin($response->get('bin',null));
        $respuesta->setInstallments($response->get('installments', null));
        $respuesta->setFirstInstallmentExpirationDate($response->get('first_installment_expiration_date', null));
        $respuesta->setPaymentType($response->get('payment_type', null));
        $respuesta->setSubPayments($response->get('sub_payments', null));
        $respuesta->setSiteId($response->get('site_id',null));
        $respuesta->setFraudDetection($response->get('fraud_detection', null));
        $respuesta->setAggregateData($response->get('aggregate_data', null));
        $respuesta->setEstablishmentName($response->get('establishment_name', null));
        $respuesta->setSpv($response->get('spv',null));
        $respuesta->setConfirmed($response->get('confirmed', null));
        $respuesta->setPan($response->get('pan',null));
        $respuesta->setCustomerToken($response->get('customer_token', null));
        $respuesta->setCardData($response->get('card_data', null));
        $respuesta->setToken($response->get('token',null));
        $respuesta->setStatusDetails($response->get('status_details', null));

        return $respuesta->toJson();
    }

    public static function totalAndPartialRefund(Request $request, $id)
    {
        // Obtenemos el body y el apiKey del header
        $bodyContent = $request->getContent();
        $privateKey = $request->header('apiKey');

        // Se arma el array de claves, la publica no se necesita ya que esto es un pago
        // y la publica solo se usa para generar tokens
        $keys_data = array(
            'public_key' => '',
            'private_key' => $privateKey
        );

        $ambient = "test"; //valores posibles: "test" , "test" o  "prod"

        $bodyParsed = json_decode($bodyContent, true, 16);

        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");

        try{
            if (array_key_exists('sub_payments',$bodyParsed)){
                $subPayments = $bodyParsed['sub_payments'];
                $data = $bodyParsed;
            } else {
                if (array_key_exists('amount',$bodyParsed)){
                    $data = $bodyParsed;
                }else{
                    $data = array();
                }
                
            }

            $response = $connector->payment()->Refund($data, $id);
        } catch( \Exception $e ) {
            return response()->json(['error' => $e->getMessage() ], 403);
        }

        $respuesta = new RefundResponse();

        // Hay que obtener uno por uno todos los campos
        $respuesta->setid($response->get('id',null));
        $respuesta->setamount($response->get('amount',null));
        $respuesta->setError($response->get('error',null));
        $respuesta->setSubPayments($response->get('sub_payments', null));
        $respuesta->setStatus($response->get('status',null));
        $respuesta->setStatusDetails($response->get('status_details', null));

        return $respuesta->toJson();
    }

    public static function cancelTotalAndPartialRefund(Request $request, $id, $refund_id)
    {
        // Obtenemos el body y el apiKey del header
        $bodyContent = $request->getContent();
        $privateKey = $request->header('apiKey');

        // Se arma el array de claves, la publica no se necesita ya que esto es un pago
        // y la publica solo se usa para generar tokens
        $keys_data = array(
            'public_key' => '',
            'private_key' => $privateKey
        );
        if ($bodyContent == null || $bodyContent = '{}'){
            $bodyParsed = [];
        }else{
            $bodyParsed = json_decode($bodyContent);
        }
        

        $ambient = "test"; //valores posibles: "test" , "test" o  "prod"

        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");

        try{
            $response = $connector->payment()->deleteRefund($bodyParsed, $id, $refund_id);
            $respuesta = new DeleteRefundResponse();

            // Hay que obtener uno por uno todos los campos
            $respuesta->setid($response->get('id',null));
            $respuesta->setamount($response->get('amount',null));
            $respuesta->setError($response->get('error',null));
            //$respuesta->setSubPayments($response->get('sub_payments', null));
            $respuesta->setStatus($response->get('status',null));
            $respuesta->setStatusDetails($response->get('status_details', null));

            return $respuesta->toJson();
        } catch( \Exception $e ) {
            $msgError = strstr($e->getMessage(),'Undefined');
            if ($msgError){
                return response()->json(['error' => 'Campo/s invalido/s' ], 400);
            }else{
                return response()->json(['error' => $e->getMessage() ], 403);
            }
        }

        
    }

    public static function executePaymentOffline(Request $request)
    {
        // Obtenemos el body y el apiKey del header
        $bodyContent = $request->getContent();
        $privateKey = $request->header('apiKey');

        // Se arma el array de claves, la publica no se necesita ya que esto es un pago
        // y la publica solo se usa para generar tokens
        $keys_data = array(
            'public_key' => '',
            'private_key' => $privateKey
        );

        $ambient = "test"; //valores posibles: "test" , "test" o  "prod"

        $data = json_decode($bodyContent, true, 16);


        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");

        try{
            $response = $connector->payment()->ExecutePaymentOffline($data);
        } catch( \Exception $e ) {
            return response()->json(['error' => $e->getMessage() ], 403);
        }

        $respuesta = new PaymentResponse();

        // Hay que obtener uno por uno todos los campos
        $respuesta->setid($response->get('id',null));
        $respuesta->setSiteTransactionId($response->get('site_transaction_id', null));
        $respuesta->setPaymentMethodId($response->get('payment_method_id', null));
        $respuesta->setCardBrand($response->get('card_brand', null));
        $respuesta->setamount($response->get('amount',null));
        $respuesta->setCurrency($response->get('currency', null));
        $respuesta->setStatus($response->get('status',null));
        $respuesta->setDate($response->get('date',null));
        $respuesta->setCustomer($response->get('customer', null));
        $respuesta->setBin($response->get('bin',null));
        $respuesta->setInstallments($response->get('installments', null));
        $respuesta->setFirstInstallmentExpirationDate($response->get('first_installment_expiration_date', null));
        $respuesta->setPaymentType($response->get('payment_type', null));
        $respuesta->setSubPayments($response->get('sub_payments', null));
        $respuesta->setSiteId($response->get('site_id',null));
        $respuesta->setFraudDetection($response->get('fraud_detection', null));
        $respuesta->setAggregateData($response->get('aggregate_data', null));
        $respuesta->setEstablishmentName($response->get('establishment_name', null));
        $respuesta->setSpv($response->get('spv',null));
        $respuesta->setConfirmed($response->get('confirmed', null));
        $respuesta->setPan($response->get('pan',null));
        $respuesta->setCustomerToken($response->get('customer_token', null));
        $respuesta->setCardData($response->get('card_data', null));
        $respuesta->setToken($response->get('token',null));
        $respuesta->setStatusDetails($response->get('status_details', null));

        return $respuesta->toJson();
    }

    public static function threedsInstruction(Request $request)
    {
        // Obtenemos el body y el apiKey del header
        $bodyContent = $request->getContent();
        $privateKey = $request->header('apiKey');
        $xConsumer = $request->header('X-Consumer-Username');
        // Se arma el array de claves, la publica no se necesita ya que esto es un pago
        // y la publica solo se usa para generar tokens
        $keys_data = array(
            'public_key' => '',
            'private_key' => $privateKey,
            'x_consumer_username' => $xConsumer
        );

        $ambient = "test"; //valores posibles: "test" , "test" o  "prod"

        $data = json_decode($bodyContent, true, 16);


        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");

        try{
            $response = $connector->threedsChallenge()->threedsChallenge($data);
        } catch( \Exception $e ) {
            $errorCode = $e->getCode();
            $dataResponse = $e->getData();
            if ($dataResponse['code'] == 'conflict'){
                $errorCode = 409;
            }
            return response()->json(['error' => $e->getData() ], $errorCode);
        }

        $respuesta3ds = null;
        if ($response->getStatus('status') == "CHALLENGE PENDING" || $response->getStatus('status') == "FINGERPRINT PENDING"){
            $respuesta = new Payment3dsResponse;
            $respuesta->setId($response->get('id',null));
            $respuesta->setStatus($response->get('status',null));
            $respuesta->setTimeout($response->get('timeout',null));
            $respuesta->setTarget($response->get('target',null));
            $respuesta->setHttp($response->get('http',null));
        }else{
            $respuesta = new PaymentResponse();
            // Hay que obtener uno por uno todos los campos
            $respuesta->setid($response->get('id',null));
            $respuesta->setSiteTransactionId($response->get('site_transaction_id', null));
            $respuesta->setPaymentMethodId($response->get('payment_method_id', null));
            $respuesta->setCardBrand($response->get('card_brand', null));
            $respuesta->setamount($response->get('amount',null));
            $respuesta->setCurrency($response->get('currency', null));
            $respuesta->setStatus($response->get('status',null));
            $respuesta->setDate($response->get('date',null));
            $respuesta->setCustomer($response->get('customer', null));
            $respuesta->setBin($response->get('bin',null));
            $respuesta->setInstallments($response->get('installments', null));
            $respuesta->setFirstInstallmentExpirationDate($response->get('first_installment_expiration_date', null));
            $respuesta->setPaymentType($response->get('payment_type', null));
            $respuesta->setSubPayments($response->get('sub_payments', null));
            $respuesta->setSiteId($response->get('site_id',null));
            $respuesta->setFraudDetection($response->get('fraud_detection', null));
            $respuesta->setAggregateData($response->get('aggregate_data', null));
            $respuesta->setEstablishmentName($response->get('establishment_name', null));
            $respuesta->setSpv($response->get('spv',null));
            $respuesta->setConfirmed($response->get('confirmed', null));
            $respuesta->setPan($response->get('pan',null));
            $respuesta->setCustomerToken($response->get('customer_token', null));
            $respuesta->setCardData($response->get('card_data', null));
            $respuesta->setToken($response->get('token',null));
            $respuesta->setStatusDetails($response->get('status_details', null));
            $threedResp = $response->get('auth_3ds_response', null);
            if (!empty($threedResp)){
                $respuesta->setAuth3dsResponse($threedResp);
            }
        }
        $respuesta3ds = $respuesta;

        return $respuesta->toJson();
    }

    public static function generateLink(Request $request){
        $bodyContent = $request->getContent();
        $privateKey = $request->header('apiKey');
        $keys_data = array(
            'public_key' => '',
            'private_key' => $privateKey
        );
        $ambient = "test"; //valores posibles: "test" , "qa" o  "prod"
        $data = json_decode($bodyContent, true, 16);
        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");

        try{
            $response = $connector->payment()->GenerateLink($data);
            $respuesta = new CheckoutResponse();

            $respuesta->setPaymentId($response->get('payment_id',null));
            $respuesta->setStatus($response->get('status',null));
            
            return $respuesta->toJson();
        } catch( \Exception $e ) {
            $msgError = strstr($e->getMessage(),'Undefined');
            if ($msgError){
                return response()->json(['error' => 'Campo/s invalido/s' ], 400);
            }else{
                return response()->json(['error' => $e->getMessage() ], 403);
            }
            
        }

       
    }

    public static function internalToken(Request $request){
        $bodyContent = $request->getContent();
        $privateKey = $request->header('apiKey');
        $keys_data = array(
            'public_key' => '',
            'private_key' => $privateKey
        );
        $ambient = "test"; //valores posibles: "test" , "qa" o  "prod"
        $data = json_decode($bodyContent, true, 16);
        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");

        try{
            $response = $connector->internalTokenization()->token($data);
            $respuesta = new InternalTokenResponse();
            $respuesta->setTokenId($response->get('token_id',null));
            $respuesta->setBrand($response->get('brand',null));
            $respuesta->setCardType($response->get('card_type', null));
            $respuesta->setLastFourDigits($response->get('last_four_digits', null));
            $respuesta->setTraceId($response->get('trace_id', null));
            $respuesta->setSpanId($response->get('span_id', null));
            
            return response()->json($respuesta, 201);
        } catch( \Exception $e ) {
            $msgError = strstr($e->getMessage(),'Undefined');
            if ($msgError){
                return response()->json(['error' => 'Campo/s invalido/s' ], 400);
            }else{
                return response()->json(['error' => $e->getMessage() ], 403);
            }
        }
        
    }

    public static function internalCryptogram(Request $request){
        $bodyContent = $request->getContent();
        $privateKey = $request->header('apiKey');
        $keys_data = array(
            'public_key' => '',
            'private_key' => $privateKey
        );
        $ambient = "test"; //valores posibles: "test" , "test" o  "prod"
        $data = json_decode($bodyContent, true, 16);
        $connector = new \Decidir\Connector($keys_data, $ambient, "", "", "SDK-PHP");

        try{
            $response = $connector->internalTokenization()->cryptogram($data);
            $respuesta = new InternalPaymentCryptogramResponse();
            $respuesta->setChargeId($response->get('charge_id',null));
            $respuesta->setAmount($response->get('amount',null));
            $respuesta->setCurrency($response->get('currency', null));
            $respuesta->setStatus($response->get('status', null));
            $respuesta->setStatusDetails($response->get('status_details', null));
            $respuesta->setDate($response->get('date', null));
            $respuesta->setInstallments($response->get('installments', null));
            $respuesta->setFirstInstallmentExpirationDate($response->get('first_installment_expiration_date', null));
            $respuesta->setSubPayments($response->get('sub_payments', null));
            $respuesta->setFraudDetection($response->get('fraud_detection', null));
            $respuesta->setTraceId($response->get('trace_id', null));
            $respuesta->setSpanId($response->get('span_id', null));
            return response()->json($respuesta, 201);
        } catch( \Exception $e ) {
            $msgError = strstr($e->getMessage(),'Undefined');
            if ($msgError){
                $errorResponse = new CryptogramErrorResponse();
                $errorResponse->setTitle($response->get('title', null));
                $errorResponse->setDescription($response->get('description', null));
                $errorResponse->setCode($response->get('code', null));
                $errorResponse->setType($response->get('type', null));
                $errorResponse->setTraceId($response->get('trace_id',null));
                $errorResponse->setSpanId($response->get('span_id',null));
                return response()->json($errorResponse, 400);
            }else{
                return response()->json(['error' => $e->getMessage() ], 403);
            }
        }
        
    }


}
