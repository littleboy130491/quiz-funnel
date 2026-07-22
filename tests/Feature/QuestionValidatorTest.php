<?php

use App\Services\Quiz\QuestionValidator;

it('validates email answers', function (): void {
    $validator = new QuestionValidator();

    expect($validator->validate('email', 'respondent@example.com'))->toBeTrue();
    expect($validator->validate('email', 'not-an-email'))->toBeFalse();
});
