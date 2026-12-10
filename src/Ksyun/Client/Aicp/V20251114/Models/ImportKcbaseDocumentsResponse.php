<?php
namespace  Ksyun\Client\Aicp\V20251114\Models;

use Ksyun\Common\BaseModel;

class ImportKcbaseDocumentsResponse extends BaseModel
{
         /** **/
         public  $RequestId;

         /**Object **/
         public  $Documents;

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
            if (array_key_exists("Documents",$param) and $param["Documents"] !== null) {
                $this->Documents = $param["Documents"];
            }

        }
}