<?php

namespace App\Form;

use App\Entity\Appartenance;
use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AppartenanceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateDebut')
            ->add('dateFin')
            ->add('User'
            , EntityType::class, [
                'class' => User::class,
                'query_builder' => function (UserRepository $er) {
                    return $er->createQueryBuilder('u')
                        ->orderBy('u.roles', 'ASC')
                        ->where('u.roles LIKE :role')
                        ->setParameter('role','%"'.'ROLE_MERCHANDISER'.'"%');
                        
                },
                'choice_label' => function(User $utilisateur) {
                    return $utilisateur->getFirstname() . ' ' . $utilisateur->getLastname();
                     }, 
                // 'expanded' => true,
                // 'multiple' => true,
            ]
            )  
            ->add('GroupeMerchandiser')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Appartenance::class,
        ]);
    }
}
