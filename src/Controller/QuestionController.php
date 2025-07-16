<?php

namespace App\Controller;

use App\Entity\Question;
use App\Repository\QuestionRepository;
use App\Service\MarkdownHelper;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Twig\Environment;



#this is test time

use Symfony\Bundle\FrameworkBundle\Controller\RedirectController;
use Symfony\Component\HttpFoundation\Request;

class QuestionController extends AbstractController
{
    /**
     * @Route("/", name="app_homepage")
     */
    public function homepage(QuestionRepository $repository)
    {
        // we used EntityManager to get this $entityManager instance
        // $repository = $entityManager->getRepository(Question::class);

        // $questions = $repository->findBy([], ['askedAt' => 'DESC']);
        $questions = $repository->findAllAskedOrderByNewest();
        // // fun example of using the Twig service directly!
        // $html = $twigEnvironment->render('question/homepage.html.twig');

        // return new Response($html);
        // 


        return $this->render('question/homepage.html.twig', [
            'questions' => $questions
        ]);
    }

    /**
     * @Route("/questions/new", name="app_question_new")
     */
    public function new(EntityManagerInterface $entityManager): Response
    {
        //         $question = new Question();
        //         $question->setName('Missing pants')
        //             ->setSlug('missing-pants-' . rand(1, 1000))
        //             ->setQuestion(
        //                 <<<EOF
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


        //         $entityManager->persist($question);
        //         $entityManager->flush();

        // return new Response(sprintf(
        //     'Well hallo! The shiny new question is id #%d, slug: %s',
        //     $question->getId(),
        //     $question->getSlug()
        // ));

        return new Response('sounds like a great feature for V2!');
    }


    /**
     * @Route("/questions/{slug}", name="app_question_show")
     */
    public function show(Question $question, MarkdownHelper $markdownHelper, EntityManagerInterface $entityManager)
    {
        // if ($this->isDebug) {
        //     $this->logger->info('We are in debug mode!');
        // }
        // $repository = $entityManager->getRepository(Question::class);
        // /** @var  Question|null $question */
        // $question = $repository->findOneBy(['slug' => $slug]);

        // if (!$question) {
        //     throw $this->createNotFoundException(sprintf('No question found for slug %s', $slug));
        // }

        $answers = [
            'Make sure your cat is sitting `purrrfectly` still 🤣',
            'Honestly, I like furry shoes better than MY cat',
            'Maybe... try saying the spell backwards?',
        ];

        // $questionText = 'Ive been turned into a cat, any *thoughts* on how to turn back? While I\'m **adorable**, I don\'t really care for cat food.';
        // $parsedQuestionText = $markdownHelper->parse($questionText);



        return $this->render('question/show.html.twig', [
            'question' => $question,
            'answers' => $answers,
            // 'questionText' => $parsedQuestionText
        ]);
    }

    /**
     * 
     * @Route("/questions/{slug}/vote", name="app_question_vote", methods="POST")
     */
    public function QuestionVote(Question $question, Request $request, EntityManagerInterface $entity_manager)
    {
        $direction = $request->request->get('direction');

        if ($direction === 'up') {
            $question->upVote();
        } elseif ($direction === 'down') {
            $question->downVote();
        }

        $entity_manager->flush();

        return $this->redirectToRoute('app_question_show', [
            'slug' => $question->getSlug()
        ]);
    }
}
