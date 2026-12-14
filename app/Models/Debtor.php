<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debtor extends Model
{
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function getFullName()
    {
        return $this->lname.', '.$this->fname;
    }

    public function getFullAddress()
    {
        return $this->address.', '.$this->city.', '.$this->state.' '.$this->zip;
    }
}
