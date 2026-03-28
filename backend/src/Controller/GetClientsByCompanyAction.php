<?php

declare(strict_types = 1);

namespace App\Controller;

use App\Repository\ClientRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;

class GetClientsByCompanyAction extends AbstractController
{

    public function __invoke(Request $request, ClientRepository $clientRepository): array
    {

        $givenName = $request->get('givenName');
        $email = $request->get('email');
        $password = $request->get('password');
        $updatedAt = $request->get('updatedAt');
        $company = $request->get('company');
        return $clientRepository->findByClientsFiled($givenName, $email, $password, $company, $updatedAt);
    }

}
