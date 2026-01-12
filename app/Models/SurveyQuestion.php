<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SurveyQuestion extends Model
{
    protected $guarded = ['id'];

    protected $with = ['answers'];

    protected $hidden = ['created_at', 'updated_at'];

    /**
     * @return HasMany<SurveyResponse, SurveyQuestion>
     */
    public function responses(): HasMany
    {
        /** @var HasMany<SurveyResponse, SurveyQuestion> */
        return $this->hasMany(SurveyResponse::class);
    }

    /**
     * @return HasMany<SurveyAnswer, SurveyQuestion>
     */
    public function answers(): HasMany
    {
        /** @var HasMany<SurveyAnswer, SurveyQuestion> */
        return $this->hasMany(SurveyAnswer::class);
    }

    /**
     * @return BelongsTo<SurveyQuestionCategory, SurveyQuestionCategory>
     */
    public function questionCategory(): BelongsTo
    {
        return $this->belongsTo(SurveyQuestionCategory::class, 'survey_question_category_id');
    }
}
