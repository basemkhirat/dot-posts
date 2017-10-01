<?php

namespace Dot\Posts\Models;

use Dot\Platform\Model;

/**
 * Class PostMeta
 */
class PostMeta extends Model
{

    /**
     * @var string
     */
    protected $table = "posts_meta";

    /**
     * @var bool
     */
    public $timestamps = false;

}
