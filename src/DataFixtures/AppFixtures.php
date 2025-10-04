<?php

namespace App\DataFixtures;


use App\Factory\QuestionTagFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Factory\TagFactory;
use App\Factory\AnswerFactory;
use App\Factory\QuestionFactory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {

        TagFactory::createMany(100);


        $questions =  QuestionFactory::new()->createMany(20, function(){
           return  [
                'questionTags' => QuestionTagFactory::new(function(){
                    return [
                        'tag' => TagFactory::random(),
                    ];
                })->many(1, 5)
           ];
        });

        QuestionFactory::new()->unpublished()->many(5)->create();

        AnswerFactory::createMany(100, function () use ($questions){
            return [
                'question' => $questions[array_rand($questions)],
            ];
        });

        AnswerFactory::new(
            function () use ($questions){
                return [
                    'question' => $questions[array_rand($questions)],
                ];
            }
        )->needsApproval()->many(20)->create();

       $manager->flush();
    }
}
