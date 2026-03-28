<?php

declare(strict_types =1);

namespace App\Controller;


use ApiPlatform\Validator\ValidatorInterface;
use App\Component\Company\CompanyManager;
use App\Entity\Company;
use App\Repository\CompanyRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Clock\DatePoint;
use Symfony\Component\HttpFoundation\Request;

class CompanyUpdateAction extends AbstractController
{
    public function __construct(private CompanyManager $companyManager, private ValidatorInterface $validator)
    {
    }

    public function __invoke(Request $request, Company $companyNew, CompanyRepository $companyRepository,)
    {
        $id = $request->get('id');
        $company = $companyRepository->find($id);
        $company->setName($companyNew->getName());
        $company->setEmail($companyNew->getEmail());
        $company->setPassword($companyNew->getPassword());
        $company->setUpdatedAt(new DatePoint());

        $this->validator->validate($company);
        $this->companyManager->save($company, true);

        return $company;
    }
}
