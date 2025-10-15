<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\Model as Eloquent;

/**
 * Class Impression.
 *
 * @package namespace App\Models;
 */

class Impression extends Eloquent
{
    protected $connection = 'mongodb';
    protected $collection = 'impression';

    protected $fillable = [
        'shop_id', 'hit_impre'
    ];
}
