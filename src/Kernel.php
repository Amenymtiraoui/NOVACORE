<?php

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    /**
     * Le musee est en France : on force l'heure de Paris quel que soit le
     * fuseau du serveur, afin que les dates d'exposition soient lisibles.
     */
    public function boot(): void
    {
        date_default_timezone_set('Europe/Paris');

        parent::boot();
    }
}
