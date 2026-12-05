<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleOrganization extends Model
{
    use HasFactory;

    protected $table = 'role_organization';
    public $timestamps = false;
    protected $fillable = ['uuid', 'name'];

    public function users()
    {
        return $this->hasMany(Pengguna::class, 'id_organization');
    }
}
