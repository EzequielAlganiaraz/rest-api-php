<?php

namespace App\Http\Response;

use Illuminate\Contracts\Support\Jsonable;

class BatchClosureResponse implements Jsonable{
    private $batch_id;
    private $file_name;
    private $errors = array();

    public function toJson($options = 0){
        $arr = array('batch_id'=>$this->batch_id,
                    'file_name'=>$this->file_name,
                    'errors'=>$this->errors); 

        return json_encode($arr);
    }

    public function setBatchId($batchId){
        $this->batch_id = $batchId;
    }

    public function setFileName($fileName){
        $this->file_name = $fileName;
    }

    public function setErrors(array $errors = null){
        $this->errors = $errors;
    }
}