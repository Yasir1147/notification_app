<?php

namespace App\Transformers;

use League\Fractal\TransformerAbstract;
use App\Models\Setting;

/**
 * Class SettingTransformer.
 *
 * @package namespace App\Transformers;
 */
class SettingTransformer extends TransformerAbstract
{
    /**
     * Transform the Setting entity.
     *
     * @param \App\Models\Setting $model
     *
     * @return array
     */
    public function transform(Setting $model)
    {
        $setting = [];
        $setting ['id'] =$model->id;
        $setting ['product_name'] =$model->product_name;
        $setting ['status'] = $model->status == 0 ? false : true;
        $setting ['popup_type'] = $model->popup_type;


        $setting ['details'] = json_decode($model->details, true);
        return $setting;
    }
}
