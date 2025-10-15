<?php

namespace App\Http\Controllers;

use App\Contracts\ShopRepository;
use App\Services\IntegrityService;
use App\Traits\ShopifyTrait;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Input;
use RocketCode\Shopify\API;

class IntegrityController extends BaseController {

    use ShopifyTrait;

    /**
     * @var ShopRepositoryEloquent
     */
    protected $repository;
    
    
    
    /**
     * @var IntegrityService
     */
    protected $integrity;

    public function __construct(ShopRepository $repository, IntegrityService $integrityService) {

        $this->repository = $repository;
        $this->integrity = $integrityService;
      
        
    }

    /**
     * @param Request $request
     * @return bool
     * @throws \Exception
     */
    public function check(Request $request) {

        $shop = $request->session()->get('shop');
        return response()->json($this->integrity->check($shop));
    }

    public function fix(Request $request) {

        $shop = $request->session()->get('shop');
        return response()->json($this->integrity->fix($shop));
    }

    /** hook method to remove shop from shops table
     * @param Request $request
     * @return void
     */
    public function uninstall(Request $request) {

        $shop = $request->input('myshopify_domain');
        return $this->integrity->uninstall($shop);
    }

    public function cleanUninstall(Request $request) {

        return $this->integrity->cleanUninstall($request);
    }

    /** GDPR hook method to remove customer data from App
     * @param Request $request
     * @return void
     */
    public function eraseCustomers(Request $request) {

        return $this->integrity->eraseCustomers($request);
    }

    /** GDPR hook method to remove shop data from App
     * @param Request $request
     * @return void
     */
    public function eraseShop(Request $request) {

        return $this->integrity->eraseShop($request);
    }

    public function requestBilling(Request $request) {
        $reuestBillingData = $this->integrity->acceptBillingStatus($request);
        return view('accept-billing', $reuestBillingData);
    }

 public function order(Request $request)
    {
     
        // get shop name and create order history for shop
      //$shop = $request->input('myshopify_domain');
        //$shop  = $request->headers->get('X-Shopify-Shop-Domain');
      //  $shopData = $this->repository->findByField('name', $shop)->first();
        
          // $response['status'] =  $request->input('id');
        //return $response; 
       return $this->integrity->fillOrder($request);
    }

}
