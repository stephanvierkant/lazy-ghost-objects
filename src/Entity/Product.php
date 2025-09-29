<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[ApiResource]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    public ?string $name = null;

    /**
     * @var Collection<int, ProductProperty>
     */
    #[ORM\OneToMany(mappedBy: 'product', targetEntity: ProductProperty::class, cascade: ['persist'], orphanRemoval: true)]
    public Collection $productProperties;

    #[ORM\ManyToOne(inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    public ?Category $category = null;

    public function __construct()
    {
        $this->productProperties = new ArrayCollection();
    }

    public function __get(string $name)
    {
        return $this->getCustomProperty($name)->getValue();
    }

    public function __set(string $name, $value)
    {
        $property = $this->getCustomProperty($name);
        if ($property instanceof ProductProperty) {
            $property->setValue((string) $value);

            return;
        }

        $property = $this->category->getProperties()
            ->filter(fn (CustomProperty $property) : bool => $property->name === $name)
            ->first();

        if ($value !== false && $property instanceof CustomProperty) {
            $productProperty = new ProductProperty();
            $productProperty->setProperty($property);
            $productProperty->setProduct($this);
            $productProperty->setValue((string) $value);

            $this->productProperties->add($productProperty);
        }
    }

    private function getCustomProperty(string $name): ?ProductProperty
    {
        $properties = $this->productProperties->filter(
            static fn (ProductProperty $productProperty) : bool => $productProperty->getProperty()->name === $name
        );
        if ($properties->count() === 1) {
            return $properties->first();
        }

        return null;
    }
}
