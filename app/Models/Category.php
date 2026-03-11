<?php

namespace App\Models;
use App\Lib\Helper;

class Category {
    use Helper;
    protected static $table_name = "categories";

    protected $id = 0;
    protected $cat;

    public function __construct($cat) {

        $this->cat = $cat;
    }
}