<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Student extends Model
{
protected $table='tb_student';
protected $fillable = [
'stdid',
'stdname',
'major',
'telephone'
];
}