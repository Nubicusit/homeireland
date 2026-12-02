<?php

namespace App\Models;

use App\Support\LegacyTableName;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Adverisement extends Model
{
    use HasFactory;
    public static function tableName(): string
    {
        return (new self())->getTable();
    }

    public function getTable()
    {
        return $this->table ?? LegacyTableName::resolve($this->getConnection(), 'adverisement', 'Adverisement');
    }
    protected $primaryKey = 'id';
}
