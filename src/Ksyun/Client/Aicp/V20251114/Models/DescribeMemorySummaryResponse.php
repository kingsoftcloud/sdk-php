<?php
namespace  Ksyun\Client\Aicp\V20251114\Models;

use Ksyun\Common\BaseModel;

class DescribeMemorySummaryResponse extends BaseModel
{
         /** 请求追踪 ID**/
         public  $RequestId;

         /** 最近一次摘要生成时间（毫秒时间戳），可空**/
         public  $LastSummaryGeneratedAt;

         /** 最近一次生成任务 ID，可空**/
         public  $LatestTaskId;

         /**Object 摘要列表**/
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
            if (array_key_exists("LastSummaryGeneratedAt",$param) and $param["LastSummaryGeneratedAt"] !== null) {
                $this->LastSummaryGeneratedAt = $param["LastSummaryGeneratedAt"];
            }
            if (array_key_exists("LatestTaskId",$param) and $param["LatestTaskId"] !== null) {
                $this->LatestTaskId = $param["LatestTaskId"];
            }
            if (array_key_exists("Items",$param) and $param["Items"] !== null) {
                $this->Items = $param["Items"];
            }

        }
}