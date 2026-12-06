<?php

namespace App\Form;

use App\Entity\WatchlistItem;
use App\Entity\Movie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WatchlistItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if (!$options['is_edit']) {
            $builder->add('movie', EntityType::class, [
                'label' => 'Film', 'class' => Movie::class, 'choice_label' => 'title',
            ]);
        }

        $builder
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => ['À voir' => WatchlistItem::STATUS_TO_WATCH, 'Déjà vu' => WatchlistItem::STATUS_WATCHED],
            ])
            ->add('note', TextareaType::class, ['label' => 'Note personnelle', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => WatchlistItem::class, 'is_edit' => false]);
    }
}
