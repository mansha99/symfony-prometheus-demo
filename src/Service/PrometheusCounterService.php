<?php

namespace App\Service;

use Prometheus\CollectorRegistry;
use Prometheus\Storage\InMemory;


class PrometheusCounterService
{
    private $registry;
    public function __construct()
    {
        $this->registry = new CollectorRegistry(new InMemory());
    }
    public function incrementRegistrationCount(): void
    {

        // Get named counter
        $counter = $this->registry->getOrRegisterCounter(
            'auth',   // The namespace of the metric
            'registraion',               // The name of the metric
            'Total number of user registered' // Help message
        );
        $counter->inc();
    }
    public function incrementLoginCount(): void
    {
        // Get named counter
        $counter = $this->registry->getOrRegisterCounter(
            'auth',   // The namespace of the metric
            'login',  // The name of the metric
            'Total number of login' // Help message
        );
        $counter->inc();
    }
    
}
