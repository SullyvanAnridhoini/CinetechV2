<?php

namespace App\Form;

use App\Entity\Movie;
use App\Entity\Category;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MovieType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'Titre', 'empty_data' => ''])
            ->add('synopsis', TextareaType::class, ['label' => 'Synopsis', 'required' => false])
            ->add('duration', IntegerType::class, ['label' => 'Durée (minutes)'])
            ->add('releaseDate', DateType::class, ['label' => 'Date de sortie', 'widget' => 'single_text', 'input' => 'datetime_immutable'])
            ->add('rating', NumberType::class, ['label' => 'Note sur 5', 'required' => false])
            ->add('poster', UrlType::class, ['label' => "URL de l'affiche", 'required' => false, 'default_protocol' => null])
            ->add('category', EntityType::class, ['label' => 'Catégorie', 'class' => Category::class, 'choice_label' => 'name']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Movie::class]);
    }
}
