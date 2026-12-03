<?php

use Livewire\Livewire;
use Tests\Fixtures\TestWithLayoutForm;
use Wotz\LivewireForms\FormController;

it('falls back to the package texts when the app has none', function (string $locale, string $text) {
    app()->setLocale($locale);

    expect(livewireFormsTrans('select an option'))->toBe($text);
})->with([
    ['en', 'Select an option'],
    ['nl', 'Selecteer een optie'],
    ['fr', 'Sélectionnez une option'],
]);

it('prefers the app translation of the form key', function () {
    app('translator')->addLines(['form.select an option' => 'Pick one'], 'en');

    expect(livewireFormsTrans('select an option'))->toBe('Pick one');
});

it('falls back to the package text when the app translation is empty', function () {
    app('translator')->addLines(['form.submit' => ''], 'en');

    expect(livewireFormsTrans('submit'))->toBe('Submit');
});

it('shows the package placeholder in a select field', function () {
    Livewire::test(FormController::class, [
        'formClass' => TestWithLayoutForm::class,
    ])
        ->assertSeeHtml('<option value="">Select an option</option>')
        ->assertDontSeeHtml('form.select an option');
});
