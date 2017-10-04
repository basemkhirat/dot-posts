<?php

namespace Dot\Posts;

use Illuminate\Support\Facades\Auth;
use Navigation;
use URL;

class Posts extends \Dot\Platform\Plugin
{

    /**
     * @var array
     */
    protected $permissions = [
        "manage"
    ];

    /**
     *  initialize plugin
     */
    function boot()
    {

        parent::boot();

        Navigation::menu("sidebar", function ($menu) {

            if (Auth::user()->can("posts.manage")) {

                $menu->item('posts', trans("posts::posts.posts"), URL::to(ADMIN . '/posts'))
                    ->order(0)
                    ->icon("fa-newspaper-o");
            }

        });
    }
}
