<?php

namespace App\Http\Response;

use Illuminate\Contracts\Support\Jsonable;

class Payment3dsResponse implements Jsonable{
    private $id;
    private $status;
    private $timeout;
    private $target = array();
    private $http = array();

    public function toJson($options = 0){
        $arr = array(
            'id' =>$this->id,
            'status'=>$this->status,
            'timeout'=>$this->timeout,
            'target'=>$this->target,
            'http'=>$this->http
        );
        return json_encode($arr);
    }

    public function setID($id){
        $this->id = $id;
    }

    public function setStatus($status){
        $this->status = $status;
    }

    public function setTimeOut($timeOut){
        $this->timeout = $timeOut;
    }

    public function setTarget(array $target){
        $this->target = $target;
    }

    public function setHttp(array $http){
        $this->http = $http;
    }
}
