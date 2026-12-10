<?php
namespace  Ksyun\Client\Aicp\V20260401\Models;

use Ksyun\Common\BaseModel;
use Ksyun\Common\Http\HttpOptions;

class UpdateSandboxSnapshotRequest extends BaseModel
{
    public $RequestParams = [
         /**String**/
        "SnapshotId" => null,
         /**Int**/
        "InstanceQuota" => null,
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
        if (array_key_exists("SnapshotId",$param) and $param["SnapshotId"] !== null) {
            if(is_bool($param["SnapshotId"])){
                $this->RequestParams["SnapshotId"] = $param["SnapshotId"] ? "true" : "false";
            } else {
                $this->RequestParams["SnapshotId"] = $param["SnapshotId"];
            }
        }
        if (array_key_exists("InstanceQuota",$param) and $param["InstanceQuota"] !== null) {
            if(is_bool($param["InstanceQuota"])){
                $this->RequestParams["InstanceQuota"] = $param["InstanceQuota"] ? "true" : "false";
            } else {
                $this->RequestParams["InstanceQuota"] = $param["InstanceQuota"];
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