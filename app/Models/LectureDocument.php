<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LectureDocument extends Model
{
    use HasFactory;
    protected $table            = 'lecture_documents';
    protected $fillable         = ['lecture_id', 'document'];

    public function setdDcumentAttribute($video)
    {
        $fileName = time() . '.' . $video->getClientOriginalExtension();
        $this->attributes['document'] = $this->uploadImage($video, $fileName, 'uploads/lectures/');
    }

    public function getDocumentAttribute()
    {
        return  isset($this->attributes['document']) ?
        asset('uploads/lectures/' . $this->attributes['document']) : NULL;
    }

    public function lecture()
    {
        return $this->belongsTo(Lecture::class);
    }
}
