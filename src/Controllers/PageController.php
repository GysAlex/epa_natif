<?php

namespace App\Controllers;

function view($viewname)
{
    return require_once(__DIR__."/../Views/".$viewname.".php");
}


class PageController
{
    public static function home()
    {
        return view('home');
    }

    public static function contact()
    {
        return view('contact');
    }

    public static function about()
    {
        return view('about');
    }

    public static function services()
    {
        return view('services');
    }

    public static function projects()
    {
        return view('projets');
    }

    public static function notFound()
    {
        return view('notFound');
    }

}


