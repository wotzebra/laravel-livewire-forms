<?php

namespace Tests\Fixtures;

use Wotz\LivewireForms\Fields\Button;
use Wotz\LivewireForms\Fields\EmailField;
use Wotz\LivewireForms\Fields\Group;
use Wotz\LivewireForms\Fields\PasswordField;
use Wotz\LivewireForms\Fields\Row;
use Wotz\LivewireForms\Fields\SelectField;
use Wotz\LivewireForms\Fields\Step;
use Wotz\LivewireForms\Fields\TextField;
use Wotz\LivewireForms\Fields\Title;
use Wotz\LivewireForms\Form;

class TestWithLayoutForm extends Form
{
    public function fields()
    {
        return [
            Step::make('step 1')
                ->step(1)
                ->fields([
                    Title::make('Your account')->headingClass('h3'),
                    Row::make([
                        EmailField::make('email')->rules('required|email')->help('We never share it'),
                        PasswordField::make('password')->rules('required')->divClass('col-6'),
                    ]),
                    Group::make('address')
                        ->rowClass('row')
                        ->fields([
                            TextField::make('street')->placeholder('Street'),
                            SelectField::make('country')->options(['be' => 'Belgium']),
                        ]),
                    Button::make('Submit')->class('btn')->action('submit'),
                ]),
        ];
    }
}
