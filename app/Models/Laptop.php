<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    use HasFactory;
    // Tambahkan baris di bawah ini
    protected $fillable = [
        'name',
        'brand',
        'category',
        'price',
        'description',
        'image',
    ];
}