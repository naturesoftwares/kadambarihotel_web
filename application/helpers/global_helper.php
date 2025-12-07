<?php

if (!defined("BASEPATH")) {
    exit("No direct script access allowed");
}

if (!function_exists("demo")) {
    function auth()
    {
        // get main CodeIgniter object
        $ci = get_instance();

        // Write your logic as per requirement
        return "data from healer";
    }
}

if (!function_exists("getVideoID")) {
    function getVideoID($url)
    {
        # code...
        if (!filter_var($url, FILTER_VALIDATE_URL)) return;

        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
        return $match[1];
    }
}
