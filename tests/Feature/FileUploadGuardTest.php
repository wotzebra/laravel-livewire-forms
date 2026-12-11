<?php

use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use Tests\TestForm;
use Tests\TestFormController;
use Tests\TestWithFileForm;
use Tests\TestWithFileStepForm;

test('an upload can not be started on a form without file fields', function () {
    Livewire::test(TestFormController::class, [
        'formClass' => TestForm::class,
    ])
        ->call('startUpload', 'files.payload', [['name' => 'shell.php', 'size' => 64, 'type' => 'text/x-php']], false)
        ->assertStatus(403);
});

test('an upload can not be started for a key that is not a file field', function () {
    Livewire::test(TestFormController::class, [
        'formClass' => TestWithFileForm::class,
    ])
        ->call('startUpload', 'files.payload', [['name' => 'shell.php', 'size' => 64, 'type' => 'text/x-php']], false)
        ->assertStatus(403);
});

test('an upload can not be started outside the files property', function () {
    Livewire::test(TestFormController::class, [
        'formClass' => TestWithFileForm::class,
    ])
        ->call('startUpload', 'fields.image', [['name' => 'image.jpg', 'size' => 64, 'type' => 'image/jpeg']], false)
        ->assertStatus(403);
});

test('an upload can not be finished for a key that is not a file field', function () {
    Livewire::test(TestFormController::class, [
        'formClass' => TestWithFileForm::class,
    ])
        ->call('finishUpload', 'files.payload', ['shell.php'], false)
        ->assertStatus(403);
});

test('an upload can be started for a file field', function () {
    Livewire::test(TestFormController::class, [
        'formClass' => TestWithFileForm::class,
    ])
        ->call('startUpload', 'files.image', [['name' => 'image.jpg', 'size' => 64, 'type' => 'image/jpeg']], false)
        ->assertStatus(200)
        ->assertEmitted('upload:generatedSignedUrl');
});

test('an upload can be started for a file field inside a step', function () {
    Livewire::test(TestFormController::class, [
        'formClass' => TestWithFileStepForm::class,
    ])
        ->call('startUpload', 'files.image', [['name' => 'image.jpg', 'size' => 64, 'type' => 'image/jpeg']], true)
        ->assertStatus(200);
});

test('files for keys that are not file fields are not stored', function () {
    $saved = [];

    UploadedFile::macro('upload', function () use (&$saved) {
        $saved[] = $this->getClientOriginalName();

        return null;
    });

    $form = new TestFormController('test');
    $form->formClass = TestWithFileForm::class;
    $form->files = [
        'image' => UploadedFile::fake()->image('image.jpg'),
        'payload' => UploadedFile::fake()->create('shell.php', 1, 'text/x-php'),
    ];

    $form->saveUploadedFiles();

    expect($saved)->toBe(['image.jpg'])
        ->and(array_keys($form->files))->toBe(['image']);
});
