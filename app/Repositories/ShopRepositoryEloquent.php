<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Contracts\ShopRepository;
use App\Models\Shop;
use DateTime;
use App\Validators\ShopValidator;

/**
 * Class ShopRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class ShopRepositoryEloquent extends BaseRepository implements ShopRepository {

    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model() {
        return Shop::class;
    }

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot() {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    public function save($request) {
        try {
            // get the shop name
            $shop = $request->session()->get('shop');
            $shop = $this->findByField('name', $shop)->first();
            $attributes = $request->all();

            unset($attributes['originalData'],$attributes['errors']);
            if (is_null($attributes)) {
                return ['status' => 'error', 'message' => 'Filed are empty'];
            } else {
                $this->updateOrCreate(
                    [
                        'id'=>$shop->id,
                    ],
                    [
                        'time_setting' =>json_encode($attributes),
                    ]
                );
                
                return [
                    'status' => 'success',
                    'message' => 'Configuration saved successfully.'
                ];
            }
        } catch (Exception $e) {
            return [
                'status' => 'failure',
                'message' => $e
            ];
        }
    }
    public function popup_sett(){
         $today =new DateTime('today');
        $p_sett =array(
            'endDate'=> (date_format($today, 'Y-m-d')),
            'startDate'=>(date_format($today, 'Y-m-d')),
            'posMobileVal'=>'left',
            'posDeskTabVal'=>'left',
            'animiMobileVal'=>'pulsate',
            'animiDeskTabVal'=>'pulsate',
            'mobileEnableVal'=>'true',
            'showCloseButton'=>'true',
            'notDurationValue'=>'10',
            'repeatNotificaon'=>'false',
            'eventFromLastValue'=>'10',
            'maxNotificationVal'=>'10',
            'firstNotificationDelayVal'=>'5'
        );

        return json_encode($p_sett);
    }
}
