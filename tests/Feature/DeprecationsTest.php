<?php

use Livewire\Livewire;
use Tests\Fixtures\TestWithLayoutForm;
use Wotz\LivewireForms\Fields\EmailField;
use Wotz\LivewireForms\FormController;

beforeEach(function () {
    $this->deprecations = [];
    $this->previousErrorReporting = error_reporting(E_ALL);

    set_error_handler(function (int $errno, string $message, string $file, int $line) {
        $this->deprecations[] = "{$message} in {$file}:{$line}";

        return true;
    }, E_DEPRECATED | E_USER_DEPRECATED);
});

afterEach(function () {
    restore_error_handler();
    error_reporting($this->previousErrorReporting);
});

it('renders a form without deprecations', function () {
    Livewire::test(FormController::class, [
        'formClass' => TestWithLayoutForm::class,
    ])
        ->assertSeeHtml('Your account')
        ->assertSeeHtml('class="h3"');

    expect($this->deprecations)->toBe([]);
});

it('keeps fluent attributes and config defaults without dynamic properties', function () {
    config(['livewire-forms.defaults.divClass' => 'default-div']);

    $field = EmailField::make('email')->rules('required')->required();

    expect($field)
        ->name->toBe('email')
        ->label->toBe('email')
        ->rules->toBe('required')
        ->required->toBeTrue()
        ->and($field->divClass)->toBe('default-div')
        ->and(isset($field->rules))->toBeTrue()
        ->and(isset($field->divClass))->toBeFalse()
        ->and(get_object_vars($field))->not->toHaveKey('rules');

    expect($this->deprecations)->toBe([]);
});
