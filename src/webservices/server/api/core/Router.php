<?php

namespace app\webservices\server\api\core;

class Router
{
    // Petición HTTP ya interpretada por Request.php.
    private Request $request;

    // Recibe el Request para conocer qué servicio fue solicitado.
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    // Resuelve el servicio solicitado.
    public function resolve()
    {
        // Obtiene el servicio desde la URL.
        $servicio = strtolower(trim($this->request->getUrl()));

        // Si no llegó servicio, no hay nada que resolver.
        if (empty($servicio)) {
            return null;
        }

        // Solo permitimos nombres en minúsculas.
        if (!preg_match('/^[a-z]+$/', $servicio)) {
            return null;
        }

        // Construye el namespace completo del Webservice.
        $claseServicio = 'app\\webservices\\servidor\\servicios\\' . $servicio . '\\' . ucfirst($servicio) . 'Webservice';

        // class_exists activa el autoload.
        if (!class_exists($claseServicio)) {
            return null;
        }

        // Regresa la clase lista para ser usada por index.php.
        return $claseServicio;
    }
}
