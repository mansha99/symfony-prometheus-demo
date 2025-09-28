<?php

namespace App\Controller;

use App\Service\Prometheus;
use App\Service\PrometheusCounterService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LoginController extends AbstractController
{
    #[Route('/login', name: 'user-login')]
    public function register(PrometheusCounterService $prometheusCounterService): Response
    {
        //BEGIN: Logic here for login
        //END: Logic here for login
        // Increment counter using Prometheus
        $prometheusCounterService->incrementLoginCount();
        return new Response('Logged in!');
    }
}
