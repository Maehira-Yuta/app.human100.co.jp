<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class ExternalUser extends Authenticatable
{
    protected $fillable = ['id'];

    public function __construct($id = null)
    {
        parent::__construct();

        if ($id) {
            $this->id = $id;
        }
    }

    public function getAuthIdentifierName()
    {
        return 'id';
    }

    public function getAuthIdentifier()
    {
        return $this->id;
    }
}