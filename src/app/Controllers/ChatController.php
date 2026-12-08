<?php

namespace Firewwdev\App\Controllers;

use Firewwdev\Router\Response;
use Firewwdev\App\Services\ChatService;

class ChatController
{

    public function __construct(
        private ChatService $chatService
    )
    {}

    public function response()
    {

        $pergunta = $_POST['pergunta'];

        $resposta = $this -> chatService -> AiResponse($pergunta);

        return Response::html($resposta);

    }

}