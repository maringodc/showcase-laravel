<?php

namespace App\Form;

use Kris\LaravelFormBuilder\Field;
use Kris\LaravelFormBuilder\Form;

class ProjectForm extends Form
{
    public function buildForm()
    {
        $this
            ->add('title', Field::TEXT, [
                'label' => 'Titel',
                'rules' => 'required',
            ])
            ->add('description', Field::TEXT, [
                'label' => 'Omschrijving',
                'rules' => 'required',
            ])
            ->add('image', Field::IMAGE, [
                'label' => 'Afbeelding',
            ])
            ->add('visibility', 'choice', [
                'choices' => ['Zichtbaar' => 'Zichtbaar', 'Niet Zichtbaar' => 'Niet Zichtbaar'],
                'choice_options' => [
                    'wrapper' => ['class' => 'choice-wrapper'],
                    'label_attr' => ['class' => 'label-class'],
                ],
                'expanded' => true,
                'multiple' => false,
            ]);
    }
}
