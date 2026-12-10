<?php
namespace  Ksyun\Client\Aicp\V20251114\Models;

use Ksyun\Common\BaseModel;
use Ksyun\Common\Http\HttpOptions;

class ListMemorySummaryUsersRequest extends BaseModel
{
    public $RequestParams = [
         /**String**/
        "MemoryCollectionId" => null,
         /**String**/
        "UserIdKeyword" => null,
         /**String**/
        "SortBy" => null,
         /**String**/
        "SortOrder" => null,
         /**Int**/
        "Page" => null,
         /**Int**/
        "PageSize" => null,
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
        if (array_key_exists("UserIdKeyword",$param) and $param["UserIdKeyword"] !== null) {
            if(is_bool($param["UserIdKeyword"])){
                $this->RequestParams["UserIdKeyword"] = $param["UserIdKeyword"] ? "true" : "false";
            } else {
                $this->RequestParams["UserIdKeyword"] = $param["UserIdKeyword"];
            }
        }
        if (array_key_exists("SortBy",$param) and $param["SortBy"] !== null) {
            if(is_bool($param["SortBy"])){
                $this->RequestParams["SortBy"] = $param["SortBy"] ? "true" : "false";
            } else {
                $this->RequestParams["SortBy"] = $param["SortBy"];
            }
        }
        if (array_key_exists("SortOrder",$param) and $param["SortOrder"] !== null) {
            if(is_bool($param["SortOrder"])){
                $this->RequestParams["SortOrder"] = $param["SortOrder"] ? "true" : "false";
            } else {
                $this->RequestParams["SortOrder"] = $param["SortOrder"];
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