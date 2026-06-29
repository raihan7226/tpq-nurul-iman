<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherSalary extends Model
{
    use HasFactory;
    protected $fillable = ['teacher_id', 'bulan', 'tahun', 'status'];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}