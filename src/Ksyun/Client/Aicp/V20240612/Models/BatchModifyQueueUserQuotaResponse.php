<?php
namespace  Ksyun\Client\Aicp\V20240612\Models;

use Ksyun\Common\BaseModel;

class BatchModifyQueueUserQuotaResponse extends BaseModel
{
         /** 请求Id**/
         public  $RequestId;

         /** 队列Id**/
         public  $QueueId;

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
            if (array_key_exists("QueueId",$param) and $param["QueueId"] !== null) {
                $this->QueueId = $param["QueueId"];
            }

        }
}