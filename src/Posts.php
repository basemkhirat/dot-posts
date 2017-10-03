<?php

namespace Dot\Posts;

use Dot\Platform\Facades\Plugin;
use function foo\func;
use Gate;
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

            if (Gate::allows("posts.manage")) {

                $menu->item('posts', trans("posts::posts.posts"), URL::to(ADMIN . '/posts'))
                    ->order(0)
                    ->icon("fa-newspaper-o");

            }

        });
    }

    /**
     * install plugin
     */
    function install()
    {
        parent::install();
    }


    /**
     *  uninstall plugin
     */
    function uninstall()
    {
        parent::uninstall();
    }
}
