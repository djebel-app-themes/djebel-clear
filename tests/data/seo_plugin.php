<?php

/**
 * Stands in for the SEO plugin, which this suite does not load: it hands out the page title a test
 * gave it.
 */
class Djebel_Plugin_SEO
{
    public $content_title = '';

    public static function getInstance()
    {
        static $instance = null;

        if (is_null($instance)) {
            $instance = new static();
        }

        return $instance;
    }

    /**
     * @return string
     */
    public function getContentTitle()
    {
        return $this->content_title;
    }
}
