<?php
// app/Helpers/url_helper.php

if (!function_exists('is_active')) {
    /**
     * Check if current URL matches the given path
     * 
     * @param string $path The path to check
     * @param string $activeClass CSS class for active state
     * @param string $defaultClass CSS class for inactive state
     * @return string
     */
    function is_active($path, $activeClass = 'active', $defaultClass = '')
    {
        $currentPath = uri_string();
        
        // For root URL
        if ($path === '/' && $currentPath === '') {
            return $activeClass;
        }
        
        // Check if current path starts with the given path
        if (strpos($currentPath, $path) === 0) {
            return $activeClass;
        }
        
        return $defaultClass;
    }
}

if (!function_exists('is_exact_active')) {
    /**
     * Check if current URL exactly matches the given path
     */
    function is_exact_active($path, $activeClass = 'active', $defaultClass = '')
    {
        return uri_string() === $path ? $activeClass : $defaultClass;
    }
}

if (!function_exists('is_active_segment')) {
    /**
     * Check if specific URI segment matches
     */
    function is_active_segment($segmentNumber, $value, $activeClass = 'active', $defaultClass = '')
    {
        $segments = service('request')->getUri()->getSegments();
        return isset($segments[$segmentNumber]) && $segments[$segmentNumber] === $value 
            ? $activeClass 
            : $defaultClass;
    }
}