<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    //inisiasi nama table yang mau kita ambil
    protected $table = 'siswas';

    //mendefinisikan primary key dari table
    //ini hanya berlaku jika primary key bukan 'id'
    //protected $primaryKey = 'idsiswa';

    //field yang bisa kita isi
    protected $fillable = ['nama','kelas','jurusan'];
    // field yang tidak kita isi
    //protected $guarded = ['jurusan'];

}
