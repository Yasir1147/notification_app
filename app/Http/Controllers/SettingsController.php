<?php

namespace App\Http\Controllers;

use App\Traits\ShopifyTrait;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Contracts\ShopRepository;
use App\Contracts\SettingRepository;
use App\Validators\SettingValidator;

/**
 * Class SettingsController.
 *
 * @package namespace App\Http\Controllers;
 */
class SettingsController extends Controller
{
    use ShopifyTrait;

    /**
     * @var SettingRepository
     */
    protected $repository;

    /**
     * @var shopRespository
     */
    protected $shopRepo;

    /**
     * @var SettingValidator
     */
    protected $validator;

    /**
     * SettingsController constructor.
     *
     * @param SettingRepository $repository
     * @param ShopRepository $shopRepository
     */
    public function __construct(SettingRepository $repository, ShopRepository $shopRepository)
    {
        $this->repository = $repository;
        $this->shopRepo = $shopRepository;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request $request
     *
     * @return void
     * @throws \Exception
     */
    public function store(Request $request)
    {
        $shop = $request->session()->get('shop');
        $shop = $this->shopRepo->findByField('name', $shop)->first();
        $shopify = $this->getShopifyObj($shop);
        $shopInfo = $shopify->call(['URL' => 'shop.json', 'METHOD' => 'GET']);
        $setting = $this->repository->save($request, $shopInfo);
        return $setting;
    }

    public function statusUpdate(Request $request)
    {
        $setting = $this->repository->statusUpdate($request);
        return $setting;
    }

    public function delete(Request $request)
    {
        try {
            if ($request->id) {
                    $setting = $this->repository->delete($request->id);
                if ($setting){
                    return ['status' => 'success', 'message' => 'Delete successfully'];
                }
            }
          } catch (\Exception $e){
             return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function getPopups(Request $request)
    {
        $shop = $request->session()->get('shop');
        $shop = $this->shopRepo->findByField('name', $shop)->first();
        $settings = [];

        if (count($shop->setting) > 0) {
            foreach ($shop->setting as $crntSetting) {
                if($crntSetting->popup_type == $request->type) {
                   // $settings = $crntSetting;
                    $settings[] = $crntSetting->transform();
                }
            }
            return $settings;
        }
    }
    public function get(Request $request)
    {
        try {
            // send all save settings for listing
            $shop = $request->session()->get('shop');
            $shop = $this->shopRepo->findByField('name', $shop)->first();
            $shopify = $this->getShopifyObj($shop);

            $page = json_decode($shop->time_setting)->eventFromLastValue;
            $ordersObj = $shopify->call(['URL' => '/admin/orders.json?limit='.$page, 'METHOD' => 'GET']);

            $this->repository->saveAutoProduct('', $ordersObj, $shop, $shopify);

            $settings = [];
            if (count($shop->setting) > 0) {
                foreach ($shop->setting as $crntSetting) {
                    if($crntSetting->popup_type == $request->type) {
                        $settings[] = $crntSetting->transform();
                    }
                }
                return $settings;
            }
        } catch (\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function getProducts(Request $request)
    {
        $shop = $request->session()->get('shop');
        $shop = $this->shopRepo->findByField('name', $shop)->first();
        $shopify = $this->getShopifyObj($shop, '');
        if (strpos($request->search, 'ids_') !== false) {
            $shopifyResponse = $shopify->call(['URL' => 'admin/products.json?fields=handle,id,title,variants,options,image,&ids='. ($request->search == 'null' ? '' : urlencode(rtrim(str_replace("ids_", '', $request->search), ','))) , 'METHOD' => 'GET']);
        } else {
            $shopifyResponse = $shopify->call(['URL' => 'admin/products.json?fields=handle,id,title,variants,options,image,&title='. ($request->search == 'null' ? '' : urlencode($request->search)) , 'METHOD' => 'GET']);
        }
        $result = $shopifyResponse->products;
        return response()->json([
            'status' => true,
            'shop_time_setting'=>$shop->time_setting,
            'shop_name'=>$shop->name,
            'data' => $result
        ]);
    }
}
