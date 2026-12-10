<?php
namespace  Ksyun\Client\Aicp\V20240612\Models;

use Ksyun\Common\BaseModel;
use Ksyun\Common\Http\HttpOptions;

class DescribeNotebooksRequest extends BaseModel
{
    public $RequestParams = [
         /**String**/
        "Name" => null,
         /**Int**/
        "Page" => null,
         /**Int**/
        "PageSize" => null,
         /**String**/
        "QueueId" => null,
         /**Boolean**/
        "EnableVolume" => null,
         /**String**/
        "Scope" => null,
    ];

     /**特殊参数类型:Filter**/
    public $NotebookId = [];
      /**特殊参数类型:Filter**/
    public $Filter = [];
 
    public function __construct(HttpOptions $httpOptions)
    {
        $httpOptions->setHeaderContentType("application/x-www-form-urlencoded");
    }

    public function setParams($param = [])
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("NotebookId",$param) and $param["NotebookId"] !== null) {
            $res = $this->formatFilterParams("NotebookId",$param["NotebookId"]);
            $this->_unserialize("NotebookId",$res);
        }
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            if(is_bool($param["Name"])){
                $this->RequestParams["Name"] = $param["Name"] ? "true" : "false";
            } else {
                $this->RequestParams["Name"] = $param["Name"];
            }
        }
        if (array_key_exists("Page",$param) and $param["Page"] !== null) {
            if(is_bool($param["Page"])){
                $this->RequestParams["Page"] = $param["Page"] ? "true" : "false";
            } else {
                $this->RequestParams["Page"] = $param["Page"];
            }
        }
        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            if(is_bool($param["PageSize"])){
                $this->RequestParams["PageSize"] = $param["PageSize"] ? "true" : "false";
            } else {
                $this->RequestParams["PageSize"] = $param["PageSize"];
            }
        }
        if (array_key_exists("Filter",$param) and $param["Filter"] !== null) {
            $res = $this->formatFilterParams("Filter",$param["Filter"]);
            $this->_unserialize("Filter",$res);
        }
        if (array_key_exists("QueueId",$param) and $param["QueueId"] !== null) {
            if(is_bool($param["QueueId"])){
                $this->RequestParams["QueueId"] = $param["QueueId"] ? "true" : "false";
            } else {
                $this->RequestParams["QueueId"] = $param["QueueId"];
            }
        }
        if (array_key_exists("EnableVolume",$param) and $param["EnableVolume"] !== null) {
            if(is_bool($param["EnableVolume"])){
                $this->RequestParams["EnableVolume"] = $param["EnableVolume"] ? "true" : "false";
            } else {
                $this->RequestParams["EnableVolume"] = $param["EnableVolume"];
            }
        }
        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            if(is_bool($param["Scope"])){
                $this->RequestParams["Scope"] = $param["Scope"] ? "true" : "false";
            } else {
                $this->RequestParams["Scope"] = $param["Scope"];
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