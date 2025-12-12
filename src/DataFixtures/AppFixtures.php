<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Category;
use App\Entity\Product;
class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $category1 = new Category();
        $category1->setName('Category 1 chaussure');
        $category1->setSlug('category-1');
        $category1->setDescription('Description de la category 1');
        $manager->persist($category1);

        $category2 = new Category();
        $category2->setName('Category 2 shampoing');
        $category2->setSlug('category-2');
        $category2->setDescription('Description de la category 2');
        $manager->persist($category2);

        $product1 = new Product();
        $product1->setDesignation('Product 1 bascket');
        $product1->setDescription('Description du produit 1');
        $product1->setPrice(100);
        $product1->setImgUrl('https://via.placeholder.com/150');
        $product1->setCategory($category1);
        $manager->persist($product1);

        $product2 = new Product();
        $product2->setDesignation('Product 2 demelant');
        $product2->setDescription('Description du produit 2');
        $product2->setPrice(200);
        $product2->setImgUrl('https://via.placeholder.com/150');
        $product2->setCategory($category2);
        $manager->persist($product2);
        $manager->flush();
    }
}
