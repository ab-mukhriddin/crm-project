<?php

declare(strict_types = 1);

namespace App\Controller;

use ApiPlatform\Validator\ValidatorInterface;
use App\Component\User\UserManager;
use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Clock\DatePoint;
use Symfony\Component\HttpFoundation\Request;

class UserUpdateAction extends AbstractController
{
    public function __construct(private UserManager $userManager,
                                private ValidatorInterface $validator)
    {
    }

    public function __invoke(Request $request, User $userNew, UserRepository $userRepository)
    {
        $id = $request->get('id');

        $user = $userRepository->find($id);

        $user->setGivenName($userNew->getGivenName());
        $user->setEmail($userNew->getEmail());
        $user->setPassword($userNew->getPassword());
        $user->setUpdatedAt(new DatePoint());

        $this->validator->validate($user);

        $this->userManager->save($user, true);

        return $user;
    }
}
