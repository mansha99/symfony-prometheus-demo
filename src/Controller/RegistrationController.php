<?php

namespace App\Controller;

use App\Service\Prometheus;
use App\Service\PrometheusCounterService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'user-registration')]
    public function register(PrometheusCounterService $prometheusCounterService): Response
    {
        //BEGIN: Logic here for registration
        //END: Logic here for registration
        // Increment counter using Prometheus
        $prometheusCounterService->incrementRegistrationCount();
        return new Response('User registered!');
    }
}
