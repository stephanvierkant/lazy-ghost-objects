<?php

namespace App\Command;

use App\Entity\Category;
use App\Entity\CustomProperty;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:create-product'
)]
final class CreateProductCommand extends Command
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    public function __invoke(SymfonyStyle $style): int
    {
        $category = new Category();
        $category->name = 'Smartphones';

        $customProperty = new CustomProperty();
        $customProperty->name = 'OS';
        $customProperty->setCategory($category);

        $this->entityManager->persist($customProperty);

        $category->addProperty($customProperty);
        $this->entityManager->persist($category);

        $product = new Product();
        $product->name = 'Pixel 10';
        $product->category = $category;
        $product->OS = 'Android';

        $this->entityManager->persist($product);
        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
