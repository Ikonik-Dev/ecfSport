<?php

namespace App\DataFixtures;

use App\Entity\Equipment;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);

        // tableau de données à insérer: 10 equipements de sport avec name, description, price, img.
        $equipements = [
            [
                'name' => 'Tapis de course',
                'description' => 'Un tapis de course pour vos séances de cardio à domicile.',
                'price' => 499.99,
                'img' => 'https://cdn.manomano.com/images/images_products/1045889/P/59358442_4.jpg',
            ],
            [
                'name' => 'Vélo elliptique',
                'description' => 'Un vélo elliptique pour un entraînement complet du corps.',
                'price' => 699.99,
                'img' => 'https://www.gymcompany.fr/media/catalog/product/cache/551743ac2071e63a916eec6b5b3bc25e/e/8/e800_3.jpg',
            ],
            [
                'name' => 'Rameur',
                'description' => 'Un rameur pour renforcer votre endurance et votre force.',
                'price' => 399.99,
                'img' => 'https://www.lafontainefitness.com/wp-content/uploads/2021/08/6A6A0111.jpg',
            ],
            [
                'name' => 'Haltères réglables',
                'description' => 'Des haltères réglables pour un entraînement de musculation polyvalent.',
                'price' => 149.99,
                'img' => 'https://contents.mediadecathlon.com/m22836443/k$846a55124b3125f347ac3679dce7876a/picture.jpg',
            ],
            [
                'name' => 'Banc de musculation',
                'description' => 'Un banc de musculation pour vos exercices de développé couché et plus encore.',
                'price' => 299.99,
                'img' => 'https://media.carrefour.fr/medias/869b22e42f5b4b9b9991d82f8405c877/p_1500x1500/8da51c797aa3400eb72e065c3042d6a9_image.jpg',
            ],
            [
                'name' => 'Corde à sauter',
                'description' => 'Une corde à sauter pour améliorer votre coordination et votre cardio.',
                'price' => 19.99,
                'img' => 'https://www.cdiscount.com/pdt2/2/6/2/1/700x700/tec5846377536262/rw/td-r-corde-a-sauter-lestee-en-fil-d-acier-regla.jpg',
            ],
            [
                'name' => 'Kettlebell',
                'description' => 'Un kettlebell pour des exercices de force et de conditionnement physique.',
                'price' => 89.99,
                'img' => 'https://assets.roguefitness.com/f_auto,q_auto,c_limit,w_521,b_rgb:f8f8f8/catalog/Conditioning/Strength%20Equipment/Kettlebells/IP0670/IP0670-H_ov75ii.png',
            ],
            [
                'name' => 'Tapis de yoga',
                'description' => "Un tapis de yoga confortable pour vos séances de yoga et d'étirement.",
                'price' => 29.99,
                'img' => "https://resources.fitshop.com/bilder/taurus/kleingeraete/tpe%20yoga%20mat/taurus_tpe_yoga_mat_001_d.jpg",
            ],
            [
                'name' => "Ballon d'exercice",
                "description" => "Un ballon d'exercice pour renforcer votre tronc et améliorer votre équilibre.",
                "price" => 39.99,
                "img" => "https://images-eu.ssl-images-amazon.com/images/I/81P2sz-+FKL._AC_UL495_SR435,495_.jpg",
            ],
            [
                "name" => "Rouleau de massage",
                "description" => "Un rouleau de massage pour soulager les muscles tendus et améliorer la récupération.",
                "price" => 24.99,
                "img" => "https://m.media-amazon.com/images/I/61frnV2aOZL.jpg",
            ],
        ];

        foreach ($equipements as $equipementData) {
            $equipement = new Equipment();
            $equipement->setName($equipementData['name']);
            $equipement->setDescription($equipementData['description']);
            $equipement->setPrice($equipementData['price']);
            $equipement->setImg($equipementData['img']);
            $manager->persist($equipement);
        }
    

        $manager->flush();
    }
}
