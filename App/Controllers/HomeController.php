<?php


namespace App\Controllers;

use Core\Controllers\Controller;
use Core\Exception\ConnectionException;
use Core\Exception\CSRFExeption;
use Core\Exception\ValidationException;
use Core\Helper\Data;
use Core\Routing\Http\Request;
use Core\Routing\Http\Response;
use Core\Routing\RouteException;
use Core\System\CSRF;
use Core\System\Session;
use Core\ViewEngine\View;

class HomeController extends Controller
{
    public function home(): Response
    {
        $this->data = [
            'view' => 'home.php',
            'label' => 'views',
            'has_footer' => true,
            'message' => $this->data['message'] ?? "",
            'portal_link' => "http://pfsense.idosr.net:8002/index.php?zone=ista",
            'csrf_token' => $this->data['csrf_token'] ?? CSRF::generateToken(),
            'xData' => "{menuOpen: false }",
        ];
        return View::response(
            'views',
            'home.php',
            $this->data
        );
    }
    public function about(): Response
    {
        $this->data = [
            'has_footer' => true,
            'portal_link' => "http://pfsense.idosr.net:8002/index.php?zone=ista",
        ];
        return View::response(
            'views',
            'about.php',
            $this->data
        );
    }
}
