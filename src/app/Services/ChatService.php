<?php

namespace Firewwdev\App\Services;

use Gemini;
use Firewwdev\App\Services\IntentClassifier;
use Firewwdev\App\Services\AiService;
use Gemini\Requests\GenerativeModel\GenerateContentRequest;

class ChatService
{
    
    private string $business_prompt;

    public function __construct(
        private IntentClassifier $intentClassifier,
        private AiService $aiService,
    )
    {
        $this -> business_prompt = require __DIR__ . '/../Config/business.php';
    }

    public function AiResponse(string $user_question)
    {

        $intent = $this -> intentClassifier -> classify($user_question);

        $resposta = [];

        match($intent) {
            'SUPPORT' => $resposta = $this -> aiService -> generate($user_question, $this -> business_prompt),
            'OUT_OF_SCOPE' => 'Posso te ajudar apenas com assuntos relacionados ao atendimento.',
            'HUMAN' => 'Vou encaminhar você para um atendente.',
            default => 'Não consegui compreender sua solicitação.'
        };

        $resposta_final = '';

        foreach($resposta -> parts() as $part){
            if($part -> text !== null && $part -> thought !== true){
                $resposta_final .= $part -> text;
            }
        }

        return $resposta_final;

    }

}