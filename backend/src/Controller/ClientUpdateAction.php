<?php

declare(strict_types = 1);


namespace App\Controller;

use ApiPlatform\Validator\ValidatorInterface;
use App\Component\Client\ClientManager;
use App\Entity\Client;
use App\Repository\ClientRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Clock\DatePoint;
use Symfony\Component\HttpFoundation\Request;

class ClientUpdateAction extends AbstractController
{
    public function __construct(private ClientManager $clientManager,
                                private ValidatorInterface $validator)
    {
    }

    public function __invoke(Request $request, Client $clientNew, ClientRepository $clientRepository)
    {
        $id = $request->get('id');
        $client = $clientRepository->find($id);

        $client->setGivenName($clientNew->getGivenName());
        $client->setEmail($clientNew->getEmail());
        $client->setCompany($clientNew->getCompany());
        $client->setPassword($clientNew->getPassword());
        $client->setUpdatedAt(new DatePoint());

        $this->validator->validate($client);

        $this->clientManager->save($client, true);

        return $client;
    }

}
