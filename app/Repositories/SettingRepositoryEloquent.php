<?php

namespace App\Repositories;

use App\Contracts\ShopRepository;
use Illuminate\Container\Container as Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Contracts\settingRepository;
use App\Models\Setting;
use App\Validators\SettingValidator;



/**
 * Class SettingRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */

class SettingRepositoryEloquent extends BaseRepository implements SettingRepository
{

    /**
     * @var ShopRepository
     */
    protected $shopRepository;

    public function __construct(Application $app, ShopRepository $shopRepository)
    {
        parent::__construct($app);
        $this->shopRepository = $shopRepository;
    }

    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Setting::class;
    }

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }

    public function statusUpdate(Request $request) {
        try {
            $shop = $request->session()->get('shop');
            $shop = $this->shopRepository->findByField('name', $shop)->first();
            if ($request->crntActiveStatus) {
                DB::statement("UPDATE settings SET status = (case when id = '" .$request->crntActiveId. "' then '1' when id <>  '" .$request->crntActiveId. "' then '0' end) where shop_id =".$shop->id);
            } else {
                $this->update(
                    [
                        'status' => '0'
                    ],
                    $request->crntActiveId
                );
            }
        } catch (Exception $e) {
            return [
                'status' => 'failure',
                'message' => $e
            ];
        }

    }

    public function save(Request $request, $shopData)
    {




        try {
            // get the shop name


            $shop = $request->session()->get('shop');
            $shop = $this->shopRepository->findByField('name', $shop)->first();
            $attributes = $request->all();

            // check if product name is already exist then do not save

            $productName =  $attributes['details']['productNameValue']['title'];
            $cityName = $attributes['details']['cityNameVal'];
            $pro_state_name = $attributes['details']['provienceValue'];
            $countryName = $attributes['details']['productNameValue'];
            $productUrl = $attributes['details']['productUrl'];
            $imageUrl = $attributes['details']['imageUrl'];
            $messageBox = $attributes['details']['msgBoxValue'];
            $popid = $attributes['details']['id'];
            $popup_type =$attributes['details']['popup_type'];

            if(is_null($productName) ||  is_null($productUrl) || is_null($imageUrl)){
                return ['status' => 'error', 'message' => 'Fields are empty'];
            }
            $details = json_encode(
                array_merge([
                    'shop_currency' => $shopData->shop->money_format,
                    'timezone' => $shopData->shop->iana_timezone
                ], $attributes['details'])
            );

            if ($popid !=null){
                $this->update(
                    [
                        'details' => $details,
                        'product_name'=>$productName,
                        'popup_type'=>$popup_type
                    ],
                    $popid
                );
            } else {
                $this->updateOrCreate(
                    [
                        'shop_id'=>$shop->id,
                        'product_name'=>$productName,
                        'popup_type'=>$popup_type
                    ],
                    [
                        'details' => $details
                    ]
                );

            }
            return [
                'status' => 'success',
                'message' => 'Configuration saved successfully.'
            ];
        } catch (Exception $e) {
            return [
                'status' => 'failure',
                'message' => $e
            ];
        }

    }

    public function saveAutoProduct($request, $ordersObj, $shop, $shopify){

        foreach ($ordersObj->orders as $order){
            foreach ($order->line_items as $item){
                $product = $shopify->call(['URL' => '/admin/products/'.$item->product_id .'.json', 'METHOD' => 'GET']);
                $product = $product->product;

                $cityName="";$countryName="";$provience="";
                $product_url = "https://".$shop->name.'/products/'.$product->handle;
                $linkTitle = "<a href='".$product_url."'>".$product->title."</a>";
                if($request!=""){
                    $cityName  = ($request->input('billing_address.city')=='null'?$request->input('billing_address.province'):$request->input('billing_address.city'));
                    $countryName =  ($request->input('billing_address.country')==''?'Canada':$request->input('billing_address.country'));
                    $provience = ($request->input('billing_address.province')=='null'? $request->input('customer.state') :$request->input('billing_address.province'));
                }
                $details =array(
                    'timeAgo' =>'2 MINUTES AGO',
                    'imageUrl' =>$product->images[0]->src,
                    'productUrl' =>$product_url,
                    'cityNameVal'=>($cityName==''?'Toronto':$cityName),
                    'msgBoxValue'=>'Someone from [CITY], [COUNTRY] recently purchased [TITLE-WITH-LINK] [TIME-AGO]',
                    'countryValue'=>($countryName==''?'Canada':$countryName),
                    'provienceValue'=>($provience==''?'Toronto':$provience),
                    'productNameValue'=>$product->title,
                    'selesPopupData'=>'Someone from  '.$cityName.','.$countryName.'recently purchased '.$linkTitle,
                );
                $details['popupBackgroundColorValue']['hex']='#393932';
                $details['textColorValue']['hex']='#fff';
                $details['linkTextColorValue']['hex']='#fff';
                $details['timeStampColorValue']['hex']='#fff';

                $this->updateOrCreate(
                    [
                        'shop_id'=>$shop->id,
                        'product_name'=>$product->title,
                        'popup_type'=>'auto'
                    ],
                    [
                        'details' => json_encode($details),
                    ]
                );

            }
        }
      return $details;
    }

    public function getSaledPopups($shop_id){
        $shop = $this->shopRepository->findByField('id', $shop_id)->first();
        $timeSetting = json_decode($shop->time_setting);
        if(!is_null($timeSetting)){

            $sh_setting = Setting::whereDate('created_at','>=',$timeSetting->startDate)
                ->whereDate('created_at','<=',$timeSetting->endDate)
                ->get(['details'])->take($timeSetting->eventFromLastValue);


            return $sh_setting;
        }else{
            return;
        }
    }
}
