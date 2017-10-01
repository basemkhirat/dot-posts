<?php

namespace Dot\Posts;

use Gate;
use Navigation;
use URL;

class Plugin extends \Dot\Platform\Plugin
{

    /**
     * @var array
     */
    public $permissions = [
        "manage"
    ];

    /**
     *  initialize plugin
     */
    function boot()
    {

        Navigation::menu("sidebar", function ($menu) {

            if (Gate::allows("posts.manage")) {
                $menu->item('posts', trans("posts::posts.posts"), URL::to(ADMIN . '/posts'))
                    ->order(0)
                    ->icon("fa-newspaper-o");
            }

        });

        include __DIR__ . "/routes.php";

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
