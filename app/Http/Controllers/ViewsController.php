<?php

namespace App\Http\Controllers;

use http\Env\Response;
use Illuminate\Http\Request;
use App\Models\View;
use App\Models\Impression;
use App\Http\Requests;
use App\Contracts\ShopRepository;
use App\Http\Requests\ViewCreateRequest;
use App\Http\Requests\ViewUpdateRequest;
use App\Contracts\ViewRepository;
use DateTime;



/**
 * Class ViewsController.
 *
 * @package namespace App\Http\Controllers;
 */
class ViewsController extends Controller
{
    /**
     * @var ViewRepository
     */
    protected $repository;


    protected $shopRepo;

    /**
     * @var ViewValidator
     */
    protected $view;


    protected $impre;


    /**
     * ViewsController constructor.
     *
     * @param ViewRepository $repository
     * @param ViewValidator $validator
     */

    public function __construct(ViewRepository $repository, ShopRepository $shopRepository)
    {

        $this->repository = $repository;
        $this->shopRepo = $shopRepository;
        $this->view = new View();
        $this->impre = new Impression;

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  ViewCreateRequest $request
     *
     * @return \Illuminate\Http\Response
     *
     * @throws \Prettus\Validator\Exceptions\ValidatorException
     */
    public function store(Request $request)
    {
        $this->repository->view_hit = "1";
        $this->view->save();
        return response()
            ->json("Sucess");

    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function getStatics(Request $request)
    {


        //dd($this->view::where('created_at', '=',new DateTime('2019-05-28'))->toSql());

        if($request->view_dur =='yesterday'){

            $today_view = $this->view::where('created_at', '>=', new DateTime('today'))->count();
            $yesterday_view = $this->view::where('created_at', '>=', new DateTime('yesterday'))->count();

            $today_impree =   $this->impre::where('created_at', '>=', new DateTime('today'))->count();
            $yesterday_impree =   $this->impre::where('created_at', '>=', new DateTime('yesterday'))->count();

            $total_views=$this->convert(($yesterday_view-$today_view));
            $total_impree=$this->convert(($yesterday_impree-$today_impree));

        }else{

            $total_views = $this->convert($this->view::where('created_at', '>=', new DateTime($request->view_dur))->count());
            $total_impree = $this->convert($this->impre::where('created_at', '>=', new DateTime($request->view_dur))->count());

        }

        return ['total_views' =>$total_views,'total_impre'=>$total_impree];

    }
    public function convert($value)
    {
        if ($value >= 1000) {
            return round($value / 1000, 1) . "k";
        } else {
            return $value;
        }
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  ViewUpdateRequest $request
     * @param  string            $id
     *
     * @return Response
     *
     * @throws \Prettus\Validator\Exceptions\ValidatorException
     */
    public function update(ViewUpdateRequest $request, $id)
    {

    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
    }
}
