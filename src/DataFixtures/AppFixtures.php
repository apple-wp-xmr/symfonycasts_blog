<?php

namespace App\DataFixtures;

use App\Entity\Answer;
use App\Entity\Tag;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Question;
use App\Factory\AnswerFactory;
use App\Factory\QuestionFactory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        //         $question = new Question();
        //         $question->setName('Missing pants')
        //             ->setSlug('missing-pants-' . rand(1, 1000))
        //             ->setQuestion(
        // <<<EOF
        // Hi! So... I'm having a *weird* day. Yesterday, I cast a spell
        // to make my dishes wash themselves. But while I was casting it,
        // I slipped a little and I think `I also hit my pants with the spell`.
        // When I woke up this morning, I caught a quick glimpse of my pants
        // opening the front door and walking out! I've been out all afternoon
        // (with no pants mind you) searching for them.
        // Does anyone have a spell to call your pants back?
        // EOF
        //             );

        //         if (rand(1, 10) > 2) {
        //             $question->setAskedAt(new \DateTime(sprintf('-%d days', rand(1, 100))));
        //         }

        //         $question->setVotes(rand(-20, 50));
        //         $manager->persist($question);
        //         $manager->flush();

        $questions =  QuestionFactory::new()->createMany(20);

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

        $question = QuestionFactory::createOne()->object();

        $tag1 = new Tag();
        $tag1->setName('dinosaurs');
        $tag2 = new Tag();
        $tag2->setName('monster trucks');

        $tag1->addQuestion($question);
        $tag2->addQuestion($question);

        $manager->persist($tag1);
        $manager->persist($tag2);

        $manager->flush();
        $manager->flush();
    }
}
