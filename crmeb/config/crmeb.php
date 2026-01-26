<?php

use think\facade\Env;

return [
    'app_id' => Env::get('CRMEB_APP_ID'),
    'app_key' => Env::get('CRMEB_APP_KEY'),
];
