<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Contracts\impressionRepository;
use App\Models\Impression;
use App\Validators\ImpressionValidator;

/**
 * Class ImpressionRepositoryEloquent.
 *
 * @package namespace App\Repositories;
 */
class ImpressionRepositoryEloquent extends BaseRepository implements ImpressionRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Impression::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
