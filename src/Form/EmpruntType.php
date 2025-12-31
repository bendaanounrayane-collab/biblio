<?php

namespace App\Form;

use App\Entity\Emprunt;
use App\Entity\livre;
use App\Entity\utilisateur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmpruntType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateemprunt', null, [
                'label' => 'Date d\'emprunt',
                'widget' => 'single_text',
            ])
            ->add('dateretour', null, [
                'label' => 'Date de retour',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('utilisateurs', EntityType::class, [
                'class' => utilisateur::class,
                'choice_label' => function($utilisateur) {
                    return $utilisateur->getNom() . ' ' . $utilisateur->getPrenom();
                },
                'label' => 'Utilisateur',
            ])
            ->add('livre', EntityType::class, [
                'class' => livre::class,
                'choice_label' => function($livre) {
                    return $livre->getTitre() . ' - ' . $livre->getAuteur()->getNom();
                },
                'label' => 'Livre',
                'query_builder' => function($er) {
                    return $er->createQueryBuilder('l')
                        ->where('l.disponible = :disponible')
                        ->setParameter('disponible', true);
                },
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Emprunt::class,
        ]);
    }
}
