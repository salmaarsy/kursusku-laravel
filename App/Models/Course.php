<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Course extends Model
{ public function enrollments(): HasMany
{
    return $this->hasMany(Enrollment::class);
}
public function participants(): BelongsToMany
{
    return $this->belongsToMany(Participant::class, 'enrollments')
        ->withPivot('status')
        ->withTimestamps();
}
    /**
     * Kolom yang boleh diisi secara mass assignment.
     */
    protected $fillable = [
        'code',
        'name',
        'description',
        'fee',
        'quota',
        'start_date',
        'status',
    ];
    /**
     * Tipe data atribut model.
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
        ];
    }
}
