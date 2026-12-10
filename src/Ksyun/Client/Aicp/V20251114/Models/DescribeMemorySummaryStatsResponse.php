<?php
namespace  Ksyun\Client\Aicp\V20251114\Models;

use Ksyun\Common\BaseModel;

class DescribeMemorySummaryStatsResponse extends BaseModel
{
         /** 请求追踪 ID**/
         public  $RequestId;

         /** 用户 ID**/
         public  $UserId;

         /** 制品总数**/
         public  $ArtifactCount;

         /** 最近制品更新时间（毫秒时间戳）**/
         public  $LastArtifactUpdatedAt;

         /**Object 四类模块统计：profile | insight | foresight | skill**/
         public  $Kinds;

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
            if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
                $this->UserId = $param["UserId"];
            }
            if (array_key_exists("ArtifactCount",$param) and $param["ArtifactCount"] !== null) {
                $this->ArtifactCount = $param["ArtifactCount"];
            }
            if (array_key_exists("LastArtifactUpdatedAt",$param) and $param["LastArtifactUpdatedAt"] !== null) {
                $this->LastArtifactUpdatedAt = $param["LastArtifactUpdatedAt"];
            }
            if (array_key_exists("Kinds",$param) and $param["Kinds"] !== null) {
                $this->Kinds = $param["Kinds"];
            }

        }
}