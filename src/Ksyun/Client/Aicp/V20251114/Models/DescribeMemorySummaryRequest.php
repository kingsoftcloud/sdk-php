<?php
namespace  Ksyun\Client\Aicp\V20251114\Models;

use Ksyun\Common\BaseModel;
use Ksyun\Common\Http\HttpOptions;

class DescribeMemorySummaryRequest extends BaseModel
{
    public $RequestParams = [
         /**String**/
        "MemoryCollectionId" => null,
         /**String**/
        "MemoryUserId" => null,
         /**String**/
        "Kind" => null,
         /**String**/
        "DefinitionKey" => null,
    ];


    public function __construct(HttpOptions $httpOptions)
    {
        $httpOptions->setHeaderContentType("application/json");
    }

    public function setParams($param = [])
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("MemoryCollectionId",$param) and $param["MemoryCollectionId"] !== null) {
            if(is_bool($param["MemoryCollectionId"])){
                $this->RequestParams["MemoryCollectionId"] = $param["MemoryCollectionId"] ? "true" : "false";
            } else {
                $this->RequestParams["MemoryCollectionId"] = $param["MemoryCollectionId"];
            }
        }
        if (array_key_exists("MemoryUserId",$param) and $param["MemoryUserId"] !== null) {
            if(is_bool($param["MemoryUserId"])){
                $this->RequestParams["MemoryUserId"] = $param["MemoryUserId"] ? "true" : "false";
            } else {
                $this->RequestParams["MemoryUserId"] = $param["MemoryUserId"];
            }
        }
        if (array_key_exists("Kind",$param) and $param["Kind"] !== null) {
            if(is_bool($param["Kind"])){
                $this->RequestParams["Kind"] = $param["Kind"] ? "true" : "false";
            } else {
                $this->RequestParams["Kind"] = $param["Kind"];
            }
        }
        if (array_key_exists("DefinitionKey",$param) and $param["DefinitionKey"] !== null) {
            if(is_bool($param["DefinitionKey"])){
                $this->RequestParams["DefinitionKey"] = $param["DefinitionKey"] ? "true" : "false";
            } else {
                $this->RequestParams["DefinitionKey"] = $param["DefinitionKey"];
            }
        }

    }

    private function _unserialize($name,$params)
    {
        if ($params === null) {
            return;
        }
        foreach ($params as $key => $value){
            $this->$name[$key] = $value;
        }

    }
}