<?php

namespace App\Http\Middleware;

use App\Contracts\ShopRepository;
use App\Services\BillingService;
use App\Traits\ShopifyTrait;
use Closure;
use Illuminate\Http\Request;

class Payment
{
    use ShopifyTrait;

    /**
     * @var ShopRepository
     */
    protected $shopRepository;

    /**
     * @var BillingService
     */
    protected $billingService;


    public function __construct(ShopRepository $shopRepository, BillingService $billingService)
    {
        $this->shopRepository = $shopRepository;
        $this->billingService = $billingService;
    }

    /**
     * Only proceed if billing is enable, and we find a record in billings table
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $shop = $request->has('shop') ? $request->get('shop') : ($request->shop != null ? $request->shop : null);
        $shopObj = $this->shopRepository->findByField('name', $shop)->first();

        if (env('SHOPIFY_CHARGE') && $shopObj != null && $shopObj->billing != null) {

            $this->billingService->setShop($shopObj);
            if ($this->billingService->getStatus() != 'active') {
                return $this->requestBilling($request);
            }
        }

        return $next($request);
    }

    /**
     * @param Request $request
     * @return string
     */
    private function requestBilling(Request $request)
    {
        $uri = $request->getRequestUri();
        if (starts_with($uri, '/pull')) {
            return response('// App billing not configured.');
        } else {
			$request->session()->put('shop', $request->get('shop'));
            return redirect()->route('pages.requestBilling');
        }
    }
}
