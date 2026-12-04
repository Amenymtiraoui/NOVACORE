<?php

namespace App\Form;

use App\Entity\Oeuvre;
use App\Entity\Temoignage;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Formulaire de dépôt d'un témoignage dans le livre d'or.
 *
 * Seuls les champs que le visiteur peut remplir sont exposés : la date et le
 * statut de publication sont posés par le contrôleur, jamais par le client.
 */
class TemoignageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('pseudo', TextType::class, [
                'label' => 'Votre pseudo',
                'attr' => [
                    'class' => 'mh-form-control',
                    'maxlength' => 80,
                    'autocomplete' => 'nickname',
                    'placeholder' => 'Par exemple : Camille',
                ],
                'help' => 'Il apparaîtra dans le livre d’or. Évitez votre nom complet.',
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Votre témoignage',
                'attr' => [
                    'class' => 'mh-form-control',
                    'rows' => 6,
                    'maxlength' => 2000,
                    'placeholder' => 'Ce que la visite vous a laissé, une question, une idée…',
                ],
                'help' => 'Deux mille caractères au maximum. Votre message est relu avant publication.',
            ])
            ->add('oeuvre', EntityType::class, [
                'class' => Oeuvre::class,
                'label' => 'Une œuvre en particulier ?',
                'required' => false,
                'placeholder' => 'Aucune œuvre en particulier',
                'choice_label' => 'titre',
                'attr' => ['class' => 'mh-form-select'],
                'query_builder' => static fn ($repository) => $repository
                    ->createQueryBuilder('o')
                    ->orderBy('o.annee', 'DESC')
                    ->addOrderBy('o.titre', 'ASC'),
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Temoignage::class,
            'translation_domain' => 'fr',
        ]);
    }
}
