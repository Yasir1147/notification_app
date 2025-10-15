<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Jenssegers\Mongodb\Eloquent\Model as Eloquent;

/**
 * Class View.
 *
 * @package namespace App\Models;
 */
class View extends Eloquent
{
    protected $connection = 'mongodb';
    protected $collection = 'views';

    protected $fillable = [
        'shop_id', 'view_hit'
    ];
}
