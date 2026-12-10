<?php
namespace  Ksyun\Client\Aicp\V20251114\Models;

use Ksyun\Common\BaseModel;

class DescribeMemorySummaryArtifactFieldsResponse extends BaseModel
{
         /** 请求追踪 ID**/
         public  $RequestId;

         /**Object Definition 元数据列表**/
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
            if (array_key_exists("Items",$param) and $param["Items"] !== null) {
                $this->Items = $param["Items"];
            }

        }
}