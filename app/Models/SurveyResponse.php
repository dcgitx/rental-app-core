<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyResponse extends Model
{
    protected $guarded = ['id'];

    /**
     * question
     *
     * @return BelongsTo<SurveyQuestion, SurveyResponse>
     */
    public function surveyQuestion(): BelongsTo
    {
        /** @var BelongsTo<SurveyQuestion, SurveyResponse> */
        return $this->belongsTo(SurveyQuestion::class);
    }
}
