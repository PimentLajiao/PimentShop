<?php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\String\Slugger\SluggerInterface;
use Vich\UploaderBundle\FileAbstraction\ReplacingFile;

class ProductFixtures extends Fixture
{
    public function __construct(
        private readonly SluggerInterface $slugger,
    ) {
    }

    private const array PRODUCTS = [
        [
            'name' => 'Piment d\'Espelette',
            'price' => 1.99,
            'image' => 'piment-d-espelette.jpg',
            'description' => 'Originaire du Pays basque (France), ce piment doux et parfumé est un incontournable de la gastronomie locale. Échelle de Scoville : 1 500 à 4 000 SHU.',
        ],
        [
            'name' => 'Jalapeño',
            'price' => 2.99,
            'image' => 'jalapeno.webp',
            'description' => 'Piment mexicain croquant et légèrement fumé, star des cuisines tex-mex. Échelle de Scoville : 2 500 à 8 000 SHU.',
        ],
        [
            'name' => 'Serrano',
            'price' => 3.99,
            'image' => 'serrano.jpg',
            'description' => 'Petit piment mexicain nettement plus relevé que le jalapeño, à la saveur vive et fraîche. Échelle de Scoville : 10 000 à 25 000 SHU.',
        ],
        [
            'name' => 'Cayenne',
            'price' => 4.99,
            'image' => 'cayenne.jpg',
            'description' => 'Piment fin et allongé originaire d\'Amérique du Sud (Guyane), largement utilisé séché et moulu. Échelle de Scoville : 30 000 à 50 000 SHU.',
        ],
        [
            'name' => 'Piri-Piri',
            'price' => 5.99,
            'image' => 'piri-piri.jpg',
            'description' => 'Petit piment d\'Afrique australe popularisé par la cuisine portugaise, à la chaleur vive et fruitée. Échelle de Scoville : 50 000 à 175 000 SHU.',
        ],
        [
            'name' => 'Thaï (Bird\'s Eye)',
            'price' => 6.99,
            'image' => 'thai-bird-s-eye.jpg',
            'description' => 'Minuscule piment très piquant originaire de Thaïlande, omniprésent dans la cuisine asiatique. Échelle de Scoville : 50 000 à 100 000 SHU.',
        ],
        [
            'name' => 'Malagueta',
            'price' => 7.99,
            'image' => 'malagueta.jpg',
            'description' => 'Piment brésilien piquant et acidulé, ingrédient phare de la cuisine bahianaise. Échelle de Scoville : 60 000 à 100 000 SHU.',
        ],
        [
            'name' => 'Habanero',
            'price' => 8.99,
            'image' => 'habanero.jpg',
            'description' => 'Originaire du Yucatán (Mexique), reconnaissable à son parfum fruité et sa chaleur intense. Échelle de Scoville : 100 000 à 350 000 SHU.',
        ],
        [
            'name' => 'Scotch Bonnet',
            'price' => 9.99,
            'image' => 'scotch-bonnet.png',
            'description' => 'Piment emblématique des Caraïbes et de la Jamaïque, à la saveur sucrée et à la chaleur puissante. Échelle de Scoville : 100 000 à 350 000 SHU.',
        ],
        [
            'name' => 'Fatalii',
            'price' => 10.99,
            'image' => 'fatalii.png',
            'description' => 'Piment originaire de République centrafricaine, au goût acidulé et à la chaleur très intense. Échelle de Scoville : 125 000 à 325 000 SHU.',
        ],
        [
            'name' => '7 Pot',
            'price' => 11.99,
            'image' => '7-pot.jpg',
            'description' => 'Piment extrême originaire de Trinité-et-Tobago, dont un seul fruit suffirait à relever sept marmites. Échelle de Scoville : 800 000 à 1 000 000 SHU.',
        ],
        [
            'name' => 'Carolina Reaper',
            'price' => 12.99,
            'image' => 'carolina-reaper.jpg',
            'description' => 'Créé en Caroline du Sud (États-Unis), il détient le record du monde du piment le plus fort. Échelle de Scoville : 1 400 000 à 2 200 000 SHU.',
        ],
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::PRODUCTS as $data) {
            $product = new Product();
            $product->setName($data['name']);
            $product->setSlug((string) $this->slugger->slug($data['name'])->lower());
            $product->setDescription($data['description']);
            $product->setPrice($data['price']);

            $sourcePath = __DIR__.'/images/'.$data['image'];
            $product->setImageFile(new ReplacingFile($sourcePath));

            $manager->persist($product);
        }

        $manager->flush();
    }
}
