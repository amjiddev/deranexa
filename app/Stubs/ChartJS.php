<?php
/**
 * Chart.js Stub Declaration
 * 
 * This file provides type hints for Chart.js library which is loaded via CDN in Blade templates.
 * The Chart class is a JavaScript global object and not a PHP class, but we provide this stub
 * to prevent IDE warnings when Chart is referenced in PHP code.
 * 
 * @see https://www.chartjs.org/
 */

/** @noinspection ALL */

/**
 * Chart.js Chart class stub for IDE support
 * This is a JavaScript class loaded from CDN, not a PHP class
 */
class Chart
{
    public static $defaults;
    
    public function __construct($context, $config = []) {}
}
