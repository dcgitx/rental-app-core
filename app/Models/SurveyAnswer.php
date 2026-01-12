<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SurveyAnswer extends Model
{
    protected $guarded = ['id'];

    /**
     * @return BelongsTo<SurveyQuestion, SurveyAnswer>
     */
    public function surveyQuestion(): BelongsTo
    {
        /** @var BelongsTo<SurveyQuestion, SurveyAnswer> */
        return $this->belongsTo(SurveyQuestion::class);
    }

    /**
     * @return hasMany<SurveyAnswer, SurveyResponse>
     */
    public function responses(): HasMany
    {
        return $this->hasMany(SurveyResponse::class);
    }
}
