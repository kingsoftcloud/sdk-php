<?php
namespace  Ksyun\Client\Aicp\V20260401\Models;

use Ksyun\Common\BaseModel;

class GetSandboxTemplateListResponse extends BaseModel
{
         /** **/
         public  $RequestId;

         /** **/
         public  $Data;

         /** 沙箱运行时后端（KCI/MicroVM）**/
         public  $RuntimeBackend;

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
            if (array_key_exists("Data",$param) and $param["Data"] !== null) {
                $this->Data = $param["Data"];
            }
            if (array_key_exists("RuntimeBackend",$param) and $param["RuntimeBackend"] !== null) {
                $this->RuntimeBackend = $param["RuntimeBackend"];
            }

        }
}