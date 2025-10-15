<?php

namespace App\Http\Controllers;

use App\Models\Impression;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Requests\ImpressionCreateRequest;
use App\Http\Requests\ImpressionUpdateRequest;
use App\Contracts\ImpressionRepository;


/**
 * Class ImpressionsController.
 *
 * @package namespace App\Http\Controllers;
 */
class ImpressionsController extends Controller
{
    /**
     * @var ImpressionRepository
     */
    protected $repository;



    public function __construct(ImpressionRepository $repository)
    {
        $this->repository = $repository;
     }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    }
    public function store(Request $request)
    {
        $impree = new Impression();
        $impree->hit_impre = "1";
        $impree->save();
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
    public function show($id)
    {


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
     * @param  ImpressionUpdateRequest $request
     * @param  string            $id
     *
     * @return Response
     *
     * @throws \Prettus\Validator\Exceptions\ValidatorException
     */
    public function update(ImpressionUpdateRequest $request, $id)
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
