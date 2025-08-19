<?php

namespace App\Http\Response;

use Illuminate\Contracts\Support\Jsonable;

class CryptogramErrorResponse implements Jsonable{
    
    private $title;
    private $description;
    private $code;
    private $type;
    private $trace_id;
    private $span_Id;


    public function toJson($options = 0){
        $arr = array('title'=>$this->title,
                    'description'=>$this->description,
                    'code'=>$this->code,
                    'type'=>$this->type,
                    'trace_id'=>$this->trace_id,
                    'span_id'=>$this->span_Id,
                );

        return json_encode($arr);
    }

    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function setDescription($description)
    {
        $this->description = $description;
    }

    public function setCode($code)
    {
        $this->code = $code;
    }

    public function setType($type)
    {
        $this->type = $type;
    }

    public function setTraceId($traceId)
    {
        $this->trace_id = $traceId;
    }

    public function setSpanId($spanId)
    {
        $this->span_Id = $spanId;
    }

   
}