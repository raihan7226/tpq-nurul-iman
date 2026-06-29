<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;
    protected $fillable = ['nip', 'nama'];

    public function salaries()
    {
        return $this->hasMany(TeacherSalary::class);
    }
}