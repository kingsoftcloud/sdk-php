<?php
namespace  Ksyun\Client\Aicp\V20251114\Models;

use Ksyun\Common\BaseModel;

class DescribeMemorySummaryArtifactsResponse extends BaseModel
{
         /** 请求追踪 ID**/
         public  $RequestId;

         /** 实例总数**/
         public  $Total;

         /**Object 实例列表**/
         public  $Items;

         public function __construct()
         {

         }

        public function unserialize($param)
        {
            if ($param === null) {
                return;
            }
            if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
                $this->RequestId = $param["RequestId"];
            }
            if (array_key_exists("Total",$param) and $param["Total"] !== null) {
                $this->Total = $param["Total"];
            }
            if (array_key_exists("Items",$param) and $param["Items"] !== null) {
                $this->Items = $param["Items"];
            }

        }
}