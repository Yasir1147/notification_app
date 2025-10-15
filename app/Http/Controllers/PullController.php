<?php

namespace App\Http\Controllers;

use App\Contracts\SettingRepository;
use App\Contracts\ShopRepository;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PullController extends Controller
{

    /**
     * @var SettingRepository
     */
    protected $settingRepository;

    /**
     * @var ShopRepository
     */
    protected $repository;

    public function __construct(ShopRepository $repository, SettingRepository $settingRepository)
    {
      
        $this->repository = $repository;
        $this->settingRepository = $settingRepository;
    }

    /**
     * load minimal footprint to see if the theme injection is loaded
     * if loaded, abort, else load hooks manually and also trigger integrity check
     * @param $shop
     * @return mixed
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function lazy($shop)
    {
         
        $shop = $this->repository->findByField('name', $shop)->first();
        
        $props = [
            'app' => env('APP_NAME'),
            'base' => env('APP_URL'),
            'shop' => $shop->name
        ];

        return response(
            'var lazyTargetGDPR = '.json_encode($props).';'.PHP_EOL
            .Storage::disk('local')->get('hook/lazy.js'),
            200
        )->header('Content-Type', 'text/javascript');
    }

    /**
     * @param $shop
     * @param bool $integrity
     * @return mixed
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function js($shop, $integrity = false)
    {
        $integrity = boolval($integrity);
        $shop = $this->repository->findByField('name', $shop)->first();
        if ($shop == null) {
            return response(
                'var '.env('APP_NAME').' = "uninstalled";',
                200
            )->header('Content-Type', 'text/javascript');
        }

        $hook = Storage::disk('local')->get('hook/hook.min.js');

        return response(
            'var sales_popup = '.$this->getParams($shop).';'.'var sales_time_sett= '.$this->getTimeConfig($shop).';'.PHP_EOL

            .PHP_EOL.PHP_EOL
            .'// ----- hook code'
            .PHP_EOL
            .$hook,
            200
        )->header('Content-Type', 'text/javascript');
    }

    /**
     * @param $shop
     * @return mixed
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function css($shop)
    {
        $shop = $this->repository->findByField('name', $shop)->first();
        if ($shop == null) {
            return response(
                '.'.env('APP_NAME').' { "content" : "uninstalled"; }',
                200
            )->header('Content-Type', 'text/css');
        }

        $hook = Storage::disk('local')->get('hook/hook.css');
        return response($hook, 200)
            ->header('Content-Type', 'text/css');
    }

    /**
     * load any data you want to be passed to hook
     * @param Shop $shop
     * @return string
     */
    public function getTimeConfig(Shop $shop)
    {
      
        
         $shop = $this->repository->findByField('id', $shop->id)->first();
         return $shop->time_setting;
        
    }
    public function getParams(Shop $shop)
    {
        
        // get active settings
        
      
            
            
           $shopSetting  =  $this->settingRepository->getSaledPopups($shop->id);
           //dd($shopSetting);
        //$shopSetting = $this->settingRepository->findWhere(array('shop_id'=> $shop->id, 'status' => '0'))->first();
       
        if (!is_null($shopSetting)) {
            return ($shopSetting);
        } else {
            return json_encode(array_merge([
                'maxSelectOptions' => intval(env('Shopify_MAX_SELECT_OPTIONS'))
            ], array()));
        }

    }
}
