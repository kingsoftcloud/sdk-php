<?php
namespace  Ksyun\Client\Aicp\V20251114\Models;

use Ksyun\Common\BaseModel;
use Ksyun\Common\Http\HttpOptions;

class ImportKcbaseDocumentsRequest extends BaseModel
{
    public $RequestParams = [
         /**String**/
        "DatasetId" => null,
         /**String**/
        "SourceType" => null,
         /**Array**/
        "Ks3Paths" => null,
         /**Array**/
        "Ks3Files" => null,
         /**Array**/
        "WpsFiles" => null,
         /**Array**/
        "WpsUrls" => null,
         /**Array**/
        "Publinks" => null,
         /**Object**/
        "Ks3Credential" => null,
         /**String**/
        "ParserId" => null,
         /**Boolean**/
        "SecurityProcessingEnabled" => null,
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
        if (array_key_exists("DatasetId",$param) and $param["DatasetId"] !== null) {
            if(is_bool($param["DatasetId"])){
                $this->RequestParams["DatasetId"] = $param["DatasetId"] ? "true" : "false";
            } else {
                $this->RequestParams["DatasetId"] = $param["DatasetId"];
            }
        }
        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            if(is_bool($param["SourceType"])){
                $this->RequestParams["SourceType"] = $param["SourceType"] ? "true" : "false";
            } else {
                $this->RequestParams["SourceType"] = $param["SourceType"];
            }
        }
        if (array_key_exists("Ks3Paths",$param) and $param["Ks3Paths"] !== null) {
            if(is_bool($param["Ks3Paths"])){
                $this->RequestParams["Ks3Paths"] = $param["Ks3Paths"] ? "true" : "false";
            } else {
                $this->RequestParams["Ks3Paths"] = $param["Ks3Paths"];
            }
        }
        if (array_key_exists("Ks3Files",$param) and $param["Ks3Files"] !== null) {
            if(is_bool($param["Ks3Files"])){
                $this->RequestParams["Ks3Files"] = $param["Ks3Files"] ? "true" : "false";
            } else {
                $this->RequestParams["Ks3Files"] = $param["Ks3Files"];
            }
        }
        if (array_key_exists("WpsFiles",$param) and $param["WpsFiles"] !== null) {
            if(is_bool($param["WpsFiles"])){
                $this->RequestParams["WpsFiles"] = $param["WpsFiles"] ? "true" : "false";
            } else {
                $this->RequestParams["WpsFiles"] = $param["WpsFiles"];
            }
        }
        if (array_key_exists("WpsUrls",$param) and $param["WpsUrls"] !== null) {
            if(is_bool($param["WpsUrls"])){
                $this->RequestParams["WpsUrls"] = $param["WpsUrls"] ? "true" : "false";
            } else {
                $this->RequestParams["WpsUrls"] = $param["WpsUrls"];
            }
        }
        if (array_key_exists("Publinks",$param) and $param["Publinks"] !== null) {
            if(is_bool($param["Publinks"])){
                $this->RequestParams["Publinks"] = $param["Publinks"] ? "true" : "false";
            } else {
                $this->RequestParams["Publinks"] = $param["Publinks"];
            }
        }
        if (array_key_exists("Ks3Credential",$param) and $param["Ks3Credential"] !== null) {
            if(is_bool($param["Ks3Credential"])){
                $this->RequestParams["Ks3Credential"] = $param["Ks3Credential"] ? "true" : "false";
            } else {
                $this->RequestParams["Ks3Credential"] = $param["Ks3Credential"];
            }
        }
        if (array_key_exists("ParserId",$param) and $param["ParserId"] !== null) {
            if(is_bool($param["ParserId"])){
                $this->RequestParams["ParserId"] = $param["ParserId"] ? "true" : "false";
            } else {
                $this->RequestParams["ParserId"] = $param["ParserId"];
            }
        }
        if (array_key_exists("SecurityProcessingEnabled",$param) and $param["SecurityProcessingEnabled"] !== null) {
            if(is_bool($param["SecurityProcessingEnabled"])){
                $this->RequestParams["SecurityProcessingEnabled"] = $param["SecurityProcessingEnabled"] ? "true" : "false";
            } else {
                $this->RequestParams["SecurityProcessingEnabled"] = $param["SecurityProcessingEnabled"];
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