<?php

/*
 * WEB
 */
Route::group(array(
    "prefix" => ADMIN,
    "middleware" => ["web", "auth", "can:posts.manage"],
        ), function($route) {
    $route->group(array("prefix" => "posts"), function($route) {
        $route->any('/', array("as" => "admin.posts.show", "uses" => "Dot\Posts\Controllers\PostsController@index"));
        $route->any('/create', array("as" => "admin.posts.create", "uses" => "Dot\Posts\Controllers\PostsController@create"));
        $route->any('/{id}/edit', array("as" => "admin.posts.edit", "uses" => "Dot\Posts\Controllers\PostsController@edit"));
        $route->any('/delete', array("as" => "admin.posts.delete", "uses" => "Dot\Posts\Controllers\PostsController@delete"));
        $route->any('/{status}/status', array("as" => "admin.posts.status", "uses" => "Dot\Posts\Controllers\PostsController@status"));
        $route->post('newSlug', 'Dot\Posts\Controllers\PostsController@new_slug');
    });
});

/*
 * API
 */
Route::group([
    "prefix" => API,
    "middleware" => ["auth:api"]
], function ($route) {
    $route->get("/posts/show", "Dot\Posts\Controllers\PostsApiController@show");
    $route->post("/posts/create", "Dot\Posts\Controllers\PostsApiController@create");
    $route->post("/posts/update", "Dot\Posts\Controllers\PostsApiController@update");
    $route->post("/posts/views", "Dot\Posts\Controllers\PostsApiController@views");
    $route->post("/posts/destroy", "Dot\Posts\Controllers\PostsApiController@destroy");
});


